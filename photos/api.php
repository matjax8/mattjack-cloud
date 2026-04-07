<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';

// Login doesn't require auth
if ($action === 'login') {
    $pass = $_POST['password'] ?? '';
    if ($pass === SITE_PASSWORD) {
        $_SESSION['authed'] = true;
        echo json_encode(['ok' => true]);
    } else {
        http_response_code(403);
        echo json_encode(['error' => 'Wrong password']);
    }
    exit;
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(['ok' => true]);
    exit;
}

if ($action === 'check_auth') {
    echo json_encode(['authed' => isLoggedIn()]);
    exit;
}

// Everything else requires auth
requireAuth();

switch ($action) {

    // ===== ALBUMS =====
    case 'albums':
        $albums = db()->query("SELECT a.*, COUNT(p.id) as photo_count FROM albums a LEFT JOIN photos p ON p.album_id = a.id GROUP BY a.id ORDER BY a.created_at")->fetchAll();
        echo json_encode($albums);
        break;

    case 'album_create':
        $name = trim($_POST['name'] ?? '');
        if (!$name) { http_response_code(400); echo json_encode(['error' => 'Name required']); exit; }
        $stmt = db()->prepare("INSERT INTO albums (name) VALUES (?)");
        $stmt->execute([$name]);
        echo json_encode(['ok' => true, 'id' => db()->lastInsertId()]);
        break;

    case 'album_rename':
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        if (!$id || !$name) { http_response_code(400); echo json_encode(['error' => 'ID and name required']); exit; }
        db()->prepare("UPDATE albums SET name = ? WHERE id = ?")->execute([$name, $id]);
        echo json_encode(['ok' => true]);
        break;

    case 'album_delete':
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 1) { http_response_code(400); echo json_encode(['error' => 'Cannot delete default album']); exit; }
        $photos = db()->prepare("SELECT filename, enhanced_file, stylised_file FROM photos WHERE album_id = ?");
        $photos->execute([$id]);
        foreach ($photos->fetchAll() as $p) {
            @unlink(UPLOAD_DIR . $p['filename']);
            @unlink(THUMB_DIR . $p['filename']);
            if ($p['enhanced_file']) @unlink(ENHANCED_DIR . $p['enhanced_file']);
            if ($p['stylised_file']) @unlink(STYLISED_DIR . $p['stylised_file']);
        }
        db()->prepare("DELETE FROM albums WHERE id = ?")->execute([$id]);
        echo json_encode(['ok' => true]);
        break;

    // ===== PHOTOS =====
    case 'photos':
        $album_id = (int)($_GET['album_id'] ?? 1);
        $photos = db()->prepare("SELECT * FROM photos WHERE album_id = ? ORDER BY created_at DESC");
        $photos->execute([$album_id]);
        echo json_encode($photos->fetchAll());
        break;

    case 'photo':
        $id = (int)($_GET['id'] ?? 0);
        $photo = db()->prepare("SELECT * FROM photos WHERE id = ?");
        $photo->execute([$id]);
        $p = $photo->fetch();
        if (!$p) { http_response_code(404); echo json_encode(['error' => 'Not found']); exit; }
        echo json_encode($p);
        break;

    case 'upload':
        $album_id = (int)($_POST['album_id'] ?? 1);
        $caption = trim($_POST['caption'] ?? '');
        
        if (empty($_FILES['photo'])) {
            http_response_code(400);
            echo json_encode(['error' => 'No file uploaded']);
            exit;
        }

        $file = $_FILES['photo'];
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowed)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid file type']);
            exit;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $base = uniqid('img_');
        $filename = $base . '.' . strtolower($ext);
        $dest = UPLOAD_DIR . $filename;
        $thumb = THUMB_DIR . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            http_response_code(500);
            echo json_encode(['error' => 'Upload failed']);
            exit;
        }

        // Get dimensions
        $info = @getimagesize($dest);
        $w = $info[0] ?? 0;
        $h = $info[1] ?? 0;

        // Generate thumbnail
        exec(sprintf('%s %s -resize %dx -quality 85 %s 2>&1',
            escapeshellarg(CONVERT_BIN), escapeshellarg($dest), THUMB_WIDTH, escapeshellarg($thumb)));

        // ===== ENHANCED VERSION (traditional restore) =====
        $enhancedFile = $base . '_enhanced.jpg';
        $enhancedPath = ENHANCED_DIR . $enhancedFile;
        
        // Analyse the image for colour cast
        $rMean = (float)trim(shell_exec(sprintf('%s %s -format "%%[fx:mean.r]" info: 2>/dev/null', escapeshellarg(CONVERT_BIN), escapeshellarg($dest))));
        $gMean = (float)trim(shell_exec(sprintf('%s %s -format "%%[fx:mean.g]" info: 2>/dev/null', escapeshellarg(CONVERT_BIN), escapeshellarg($dest))));
        $bMean = (float)trim(shell_exec(sprintf('%s %s -format "%%[fx:mean.b]" info: 2>/dev/null', escapeshellarg(CONVERT_BIN), escapeshellarg($dest))));
        
        // Target neutral grey based on average luminance
        $lum = 0.299 * $rMean + 0.587 * $gMean + 0.114 * $bMean;
        if ($lum < 0.01) $lum = 0.3; // fallback
        
        // Calculate per-channel correction to neutralise colour cast
        $rCorr = ($rMean > 0.001) ? ($lum / $rMean) : 1.0;
        $gCorr = ($gMean > 0.001) ? ($lum / $gMean) : 1.0;
        $bCorr = ($bMean > 0.001) ? ($lum / $bMean) : 1.0;
        
        // Clamp corrections (don't over-correct)
        $rCorr = max(0.5, min(2.0, $rCorr));
        $gCorr = max(0.5, min(2.0, $gCorr));
        $bCorr = max(0.5, min(2.0, $bCorr));
        
        // Blend: 70% corrected, 30% original (keep some warmth)
        $rCorr = 1.0 + ($rCorr - 1.0) * 0.7;
        $gCorr = 1.0 + ($gCorr - 1.0) * 0.7;
        $bCorr = 1.0 + ($bCorr - 1.0) * 0.7;
        
        // Enhanced: colour correct + light sharpen + slight contrast boost
        $enhCmd = sprintf(
            '%s %s -channel R -evaluate multiply %.4f -channel G -evaluate multiply %.4f -channel B -evaluate multiply %.4f +channel -modulate 100,110,100 -brightness-contrast 3x5 -unsharp 0x1+0.5+0.02 -quality 95 %s 2>&1',
            escapeshellarg(CONVERT_BIN), escapeshellarg($dest),
            $rCorr, $gCorr, $bCorr,
            escapeshellarg($enhancedPath)
        );
        exec($enhCmd);

        // ===== STYLISED VERSION (modern cinematic) =====
        $stylisedFile = $base . '_stylised.jpg';
        $stylisedPath = STYLISED_DIR . $stylisedFile;
        
        // Stylised: stronger correction + boost saturation + vignette + more contrast + warmth
        $sRCorr = 1.0 + ($rCorr - 1.0) * 1.1; // push correction slightly further
        $sGCorr = 1.0 + ($gCorr - 1.0) * 1.1;
        $sBCorr = 1.0 + ($bCorr - 1.0) * 1.1;
        
        $styCmd = sprintf(
            '%s %s ' .
            '-channel R -evaluate multiply %.4f -channel G -evaluate multiply %.4f -channel B -evaluate multiply %.4f +channel ' .
            '-modulate 102,130,100 ' .        // slight brightness + saturation boost
            '-brightness-contrast 5x12 ' .    // stronger contrast
            '-unsharp 0x2+0.8+0.02 ' .        // sharper
            '-fill "rgba(255,200,50,0.04)" -colorize 4 ' .  // warm tone overlay
            '\( +clone -fill black -colorize 100 -fill white -draw "ellipse %%[fx:w/2],%%[fx:h/2] %%[fx:w*0.45],%%[fx:h*0.45] 0,360" -blur 0x40 \) -compose multiply -composite ' . // vignette
            '-quality 95 %s 2>&1',
            escapeshellarg(CONVERT_BIN), escapeshellarg($dest),
            $sRCorr, $sGCorr, $sBCorr,
            escapeshellarg($stylisedPath)
        );
        $styResult = exec($styCmd, $styOutput, $styRet);
        
        // Fallback if vignette syntax fails (ImageMagick 6 vs 7 differences)
        if ($styRet !== 0 || !file_exists($stylisedPath)) {
            $styCmd2 = sprintf(
                '%s %s ' .
                '-channel R -evaluate multiply %.4f -channel G -evaluate multiply %.4f -channel B -evaluate multiply %.4f +channel ' .
                '-modulate 102,130,100 ' .
                '-brightness-contrast 5x12 ' .
                '-unsharp 0x2+0.8+0.02 ' .
                '-fill "rgba(255,200,50,0.04)" -colorize 4 ' .
                '-quality 95 %s 2>&1',
                escapeshellarg(CONVERT_BIN), escapeshellarg($dest),
                $sRCorr, $sGCorr, $sBCorr,
                escapeshellarg($stylisedPath)
            );
            exec($styCmd2);
        }

        // Insert DB record
        $stmt = db()->prepare("INSERT INTO photos (album_id, filename, original_name, caption, width, height, file_size, enhanced_file, stylised_file, processed) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $stmt->execute([$album_id, $filename, $file['name'], $caption, $w, $h, $file['size'], $enhancedFile, $stylisedFile]);
        $photoId = db()->lastInsertId();

        echo json_encode([
            'ok' => true,
            'id' => $photoId,
            'filename' => $filename,
            'enhanced_file' => $enhancedFile,
            'stylised_file' => $stylisedFile
        ]);
        break;

    case 'photo_delete':
        $id = (int)($_POST['id'] ?? 0);
        $photo = db()->prepare("SELECT filename, enhanced_file, stylised_file FROM photos WHERE id = ?");
        $photo->execute([$id]);
        $p = $photo->fetch();
        if ($p) {
            @unlink(UPLOAD_DIR . $p['filename']);
            @unlink(THUMB_DIR . $p['filename']);
            if ($p['enhanced_file']) @unlink(ENHANCED_DIR . $p['enhanced_file']);
            if ($p['stylised_file']) @unlink(STYLISED_DIR . $p['stylised_file']);
            db()->prepare("DELETE FROM photos WHERE id = ?")->execute([$id]);
        }
        echo json_encode(['ok' => true]);
        break;

    case 'photo_move':
        $id = (int)($_POST['id'] ?? 0);
        $album_id = (int)($_POST['album_id'] ?? 0);
        if (!$id || !$album_id) { http_response_code(400); echo json_encode(['error' => 'ID and album required']); exit; }
        db()->prepare("UPDATE photos SET album_id = ? WHERE id = ?")->execute([$album_id, $id]);
        echo json_encode(['ok' => true]);
        break;

    case 'photo_caption':
        $id = (int)($_POST['id'] ?? 0);
        $caption = trim($_POST['caption'] ?? '');
        db()->prepare("UPDATE photos SET caption = ? WHERE id = ?")->execute([$caption, $id]);
        echo json_encode(['ok' => true]);
        break;

    // ===== GALLERY =====
    case 'gallery_list':
        $items = db()->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
        echo json_encode($items);
        break;

    case 'gallery_add':
        $photo_id = (int)($_POST['photo_id'] ?? 0);
        $source_type = $_POST['source_type'] ?? ''; // 'enhanced' or 'stylised'
        $caption = trim($_POST['caption'] ?? '');
        
        if (!$photo_id || !in_array($source_type, ['enhanced', 'stylised'])) {
            http_response_code(400);
            echo json_encode(['error' => 'photo_id and source_type (enhanced|stylised) required']);
            exit;
        }
        
        // Check already in gallery
        $check = db()->prepare("SELECT id FROM gallery WHERE source_photo_id = ? AND source_type = ?");
        $check->execute([$photo_id, $source_type]);
        if ($check->fetch()) {
            echo json_encode(['ok' => true, 'already' => true]);
            exit;
        }
        
        // Get source photo
        $photo = db()->prepare("SELECT * FROM photos WHERE id = ?");
        $photo->execute([$photo_id]);
        $p = $photo->fetch();
        if (!$p) { http_response_code(404); echo json_encode(['error' => 'Photo not found']); exit; }
        
        $srcField = ($source_type === 'enhanced') ? 'enhanced_file' : 'stylised_file';
        $srcDir = ($source_type === 'enhanced') ? ENHANCED_DIR : STYLISED_DIR;
        $srcFile = $p[$srcField];
        
        if (!$srcFile || !file_exists($srcDir . $srcFile)) {
            http_response_code(400);
            echo json_encode(['error' => 'Processed file not found']);
            exit;
        }
        
        // Copy to gallery
        $galleryFile = uniqid('gal_') . '.jpg';
        copy($srcDir . $srcFile, GALLERY_DIR . $galleryFile);
        
        // Generate gallery thumbnail
        exec(sprintf('%s %s -resize %dx -quality 85 %s 2>&1',
            escapeshellarg(CONVERT_BIN),
            escapeshellarg(GALLERY_DIR . $galleryFile),
            THUMB_WIDTH,
            escapeshellarg(GALLERY_THUMB_DIR . $galleryFile)));
        
        $info = @getimagesize(GALLERY_DIR . $galleryFile);
        $gw = $info[0] ?? 0;
        $gh = $info[1] ?? 0;
        $gSize = filesize(GALLERY_DIR . $galleryFile);
        
        $capText = $caption ?: $p['original_name'];
        
        $stmt = db()->prepare("INSERT INTO gallery (filename, original_name, caption, source_type, source_photo_id, width, height, file_size) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$galleryFile, $p['original_name'], $capText, $source_type, $photo_id, $gw, $gh, $gSize]);
        
        echo json_encode(['ok' => true, 'id' => db()->lastInsertId()]);
        break;

    case 'gallery_remove':
        $id = (int)($_POST['id'] ?? 0);
        $item = db()->prepare("SELECT filename FROM gallery WHERE id = ?");
        $item->execute([$id]);
        $g = $item->fetch();
        if ($g) {
            @unlink(GALLERY_DIR . $g['filename']);
            @unlink(GALLERY_THUMB_DIR . $g['filename']);
            db()->prepare("DELETE FROM gallery WHERE id = ?")->execute([$id]);
        }
        echo json_encode(['ok' => true]);
        break;

    case 'gallery_check':
        // Check if a photo+type combo is already in gallery
        $photo_id = (int)($_GET['photo_id'] ?? 0);
        $enhanced = false;
        $stylised = false;
        if ($photo_id) {
            $check = db()->prepare("SELECT source_type FROM gallery WHERE source_photo_id = ?");
            $check->execute([$photo_id]);
            foreach ($check->fetchAll() as $row) {
                if ($row['source_type'] === 'enhanced') $enhanced = true;
                if ($row['source_type'] === 'stylised') $stylised = true;
            }
        }
        echo json_encode(['enhanced' => $enhanced, 'stylised' => $stylised]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action']);
}
