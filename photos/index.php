<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photo Library — Jack Family</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- LOGIN SCREEN -->
<div id="login-screen" class="login-wrap">
    <div class="login-box">
        <h1>📷 Photos</h1>
        <p>Jack Family Photo Library</p>
        <form onsubmit="doLogin(event)">
            <input type="password" id="login-pass" placeholder="Family password" autocomplete="current-password">
            <button type="submit">Enter</button>
        </form>
        <div id="login-error" class="login-error"></div>
    </div>
</div>

<!-- HEADER -->
<div id="app-header" class="header" style="display:none">
    <h1 id="header-title">📷 Jack Family Photos</h1>
    <div class="header-actions">
        <button class="btn" id="nav-photos-btn" onclick="showPhotosView()">📁 Photos</button>
        <button class="btn" id="nav-gallery-btn" onclick="showGalleryView()">🖼️ Gallery</button>
        <button class="btn btn-accent" onclick="toggleUpload()">⬆ Upload</button>
        <button class="btn" onclick="doLogout()">Logout</button>
    </div>
</div>

<!-- PHOTOS VIEW (albums + grid) -->
<div id="photos-view" class="app-layout" style="display:none">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-title">Albums</div>
        <div id="album-list"></div>
        <button class="new-album-btn" onclick="createAlbum()">+ New Album</button>
    </div>

    <!-- MAIN -->
    <div class="main">
        <div id="upload-zone" class="upload-zone">
            <div class="icon">📤</div>
            <p>Drag & drop photos here or click to browse</p>
            <input type="file" id="file-input" multiple accept="image/*" style="display:none">
            <div id="upload-progress" class="upload-progress"></div>
        </div>
        <div id="photo-grid" class="grid"></div>
    </div>
</div>

<!-- RESULTS VIEW (post-upload comparison) -->
<div id="results-view" style="display:none">
    <div class="results-container">
        <button class="btn results-back" onclick="closeResults()">← Back to Photos</button>
        <div id="results-list"></div>
    </div>
</div>

<!-- GALLERY VIEW -->
<div id="gallery-view" style="display:none">
    <div class="gallery-container">
        <div id="gallery-empty" class="empty-state" style="display:none">
            <div class="icon">🖼️</div>
            <p>Your gallery is empty. Upload photos and add your favourites here.</p>
        </div>
        <div id="gallery-grid" class="grid"></div>
    </div>
</div>

<!-- LIGHTBOX -->
<div id="lightbox" class="lightbox">
    <button class="lightbox-close" onclick="closeLightbox()">×</button>
    <button class="lightbox-nav lightbox-prev" onclick="lightboxPrev()">‹</button>
    <button class="lightbox-nav lightbox-next" onclick="lightboxNext()">›</button>
    <img id="lightbox-img" src="" alt="">
    <div class="lightbox-info">
        <span id="lightbox-caption" class="lightbox-caption"></span>
        <a id="lightbox-dl" class="lightbox-download" href="" download>↓ Download</a>
    </div>
</div>

<script src="app.js"></script>
</body>
</html>
