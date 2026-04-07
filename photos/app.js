const API = 'api.php';
let currentAlbum = 1;
let photos = [];
let galleryItems = [];
let lightboxIndex = 0;
let lightboxSource = 'photos'; // 'photos' or 'gallery'
let currentView = 'photos'; // 'photos', 'results', 'gallery'
let pendingResults = []; // uploaded photos awaiting review

// ===== INIT =====
document.addEventListener('DOMContentLoaded', () => {
    checkAuth();
    initUpload();
});

async function api(action, data = {}, method = 'GET') {
    let opts = { method };
    let url = `${API}?action=${action}`;
    if (method === 'POST') {
        if (data instanceof FormData) {
            opts.body = data;
        } else {
            const fd = new FormData();
            Object.entries(data).forEach(([k, v]) => fd.append(k, v));
            opts.body = fd;
        }
    } else {
        Object.entries(data).forEach(([k, v]) => url += `&${k}=${encodeURIComponent(v)}`);
    }
    const res = await fetch(url, opts);
    return res.json();
}

// ===== AUTH =====
async function checkAuth() {
    const res = await api('check_auth');
    if (res.authed) showApp();
}

async function doLogin(e) {
    e.preventDefault();
    const pass = document.getElementById('login-pass').value;
    const res = await api('login', { password: pass }, 'POST');
    if (res.ok) {
        showApp();
    } else {
        const err = document.getElementById('login-error');
        err.textContent = 'Wrong password';
        err.style.display = 'block';
    }
}

function showApp() {
    document.getElementById('login-screen').style.display = 'none';
    document.getElementById('app-header').style.display = 'flex';
    showPhotosView();
}

async function doLogout() {
    await api('logout');
    location.reload();
}

// ===== NAVIGATION =====
function showPhotosView() {
    currentView = 'photos';
    document.getElementById('photos-view').style.display = 'flex';
    document.getElementById('results-view').style.display = 'none';
    document.getElementById('gallery-view').style.display = 'none';
    document.getElementById('nav-photos-btn').classList.add('btn-active');
    document.getElementById('nav-gallery-btn').classList.remove('btn-active');
    document.getElementById('header-title').textContent = '📷 Jack Family Photos';
    loadAlbums();
}

function showGalleryView() {
    currentView = 'gallery';
    document.getElementById('photos-view').style.display = 'none';
    document.getElementById('results-view').style.display = 'none';
    document.getElementById('gallery-view').style.display = 'block';
    document.getElementById('nav-photos-btn').classList.remove('btn-active');
    document.getElementById('nav-gallery-btn').classList.add('btn-active');
    document.getElementById('header-title').textContent = '🖼️ Gallery';
    loadGallery();
}

function showResultsView() {
    currentView = 'results';
    document.getElementById('photos-view').style.display = 'none';
    document.getElementById('results-view').style.display = 'block';
    document.getElementById('gallery-view').style.display = 'none';
}

function closeResults() {
    pendingResults = [];
    showPhotosView();
}

// ===== ALBUMS =====
async function loadAlbums() {
    const albums = await api('albums');
    const list = document.getElementById('album-list');
    list.innerHTML = '';
    albums.forEach(a => {
        const div = document.createElement('div');
        div.className = `album-item${a.id == currentAlbum ? ' active' : ''}`;
        div.innerHTML = `
            <span class="name">${esc(a.name)}</span>
            <span class="count">${a.photo_count}</span>
            <span class="album-actions">
                ${a.id > 1 ? `
                    <button class="album-act-btn" onclick="event.stopPropagation();renameAlbum(${a.id},'${esc(a.name)}')" title="Rename">✏️</button>
                    <button class="album-act-btn" onclick="event.stopPropagation();deleteAlbum(${a.id},'${esc(a.name)}')" title="Delete">🗑️</button>
                ` : ''}
            </span>`;
        div.onclick = () => selectAlbum(a.id);
        list.appendChild(div);
    });
    loadPhotos();
}

function selectAlbum(id) {
    currentAlbum = id;
    loadAlbums();
}

async function createAlbum() {
    const name = prompt('Album name:');
    if (!name) return;
    await api('album_create', { name }, 'POST');
    loadAlbums();
}

async function renameAlbum(id, oldName) {
    const name = prompt('Rename album:', oldName);
    if (!name || name === oldName) return;
    await api('album_rename', { id, name }, 'POST');
    loadAlbums();
}

async function deleteAlbum(id, name) {
    if (!confirm(`Delete album "${name}" and all its photos?`)) return;
    await api('album_delete', { id }, 'POST');
    if (currentAlbum === id) currentAlbum = 1;
    loadAlbums();
}

// ===== PHOTOS =====
async function loadPhotos() {
    photos = await api('photos', { album_id: currentAlbum });
    const grid = document.getElementById('photo-grid');
    
    if (photos.length === 0) {
        grid.innerHTML = `<div class="empty-state"><div class="icon">📷</div><p>No photos yet. Click Upload to add some.</p></div>`;
        return;
    }

    grid.innerHTML = '';
    photos.forEach((p, i) => {
        const div = document.createElement('div');
        div.className = 'grid-item';
        div.innerHTML = `
            <img src="thumbnails/${p.filename}" alt="${esc(p.caption || p.original_name)}" loading="lazy">
            <div class="overlay">
                <span class="caption">${esc(p.caption || '')}</span>
                <span class="item-actions">
                    ${p.processed ? `<button class="item-btn" onclick="event.stopPropagation();viewResults(${p.id})" title="View versions">👁️</button>` : ''}
                    <button class="item-btn" onclick="event.stopPropagation();movePhoto(${p.id})" title="Move">📁</button>
                    <button class="item-btn" onclick="event.stopPropagation();deletePhoto(${p.id})" title="Delete">🗑️</button>
                </span>
            </div>`;
        div.onclick = () => openLightbox(i, 'photos');
        grid.appendChild(div);
    });
}

async function deletePhoto(id) {
    if (!confirm('Delete this photo?')) return;
    await api('photo_delete', { id }, 'POST');
    loadPhotos();
}

async function movePhoto(id) {
    const albums = await api('albums');
    const names = albums.map(a => `${a.id}: ${a.name}`).join('\n');
    const input = prompt(`Move to which album?\n\n${names}\n\nEnter album number:`);
    if (!input) return;
    const album_id = parseInt(input);
    if (!album_id) return;
    await api('photo_move', { id, album_id }, 'POST');
    loadPhotos();
}

// ===== VIEW RESULTS (single photo) =====
async function viewResults(photoId) {
    const photo = await api('photo', { id: photoId });
    if (!photo || photo.error) return;
    pendingResults = [photo];
    renderResults();
    showResultsView();
}

// ===== UPLOAD =====
let uploadVisible = false;

function toggleUpload() {
    if (currentView !== 'photos') showPhotosView();
    uploadVisible = !uploadVisible;
    document.getElementById('upload-zone').classList.toggle('visible', uploadVisible);
}

function initUpload() {
    const zone = document.getElementById('upload-zone');
    const input = document.getElementById('file-input');

    zone.onclick = (e) => {
        if (e.target === zone || e.target.closest('.upload-zone') && !e.target.closest('.upload-progress'))
            input.click();
    };

    zone.ondragover = (e) => { e.preventDefault(); zone.classList.add('dragover'); };
    zone.ondragleave = () => zone.classList.remove('dragover');
    zone.ondrop = (e) => {
        e.preventDefault();
        zone.classList.remove('dragover');
        handleFiles(e.dataTransfer.files);
    };
    input.onchange = () => handleFiles(input.files);
}

async function handleFiles(files) {
    if (!files.length) return;
    const prog = document.getElementById('upload-progress');
    prog.style.display = 'block';
    prog.innerHTML = '';

    pendingResults = [];
    const totalFiles = files.length;
    let completed = 0;

    for (const file of files) {
        const item = document.createElement('div');
        item.className = 'progress-item';
        item.innerHTML = `
            <span class="progress-name">${esc(file.name)}</span>
            <span class="progress-status">Uploading…</span>
            <div class="progress-bar-wrap"><div class="progress-bar"></div></div>`;
        prog.appendChild(item);
        const bar = item.querySelector('.progress-bar');
        const status = item.querySelector('.progress-status');

        const fd = new FormData();
        fd.append('action', 'upload');
        fd.append('photo', file);
        fd.append('album_id', currentAlbum);

        try {
            const result = await new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', API + '?action=upload');
                xhr.upload.onprogress = (e) => {
                    if (e.lengthComputable) {
                        const pct = (e.loaded / e.total * 100);
                        bar.style.width = pct + '%';
                        if (pct >= 100) status.textContent = 'Processing…';
                    }
                };
                xhr.onload = () => {
                    bar.style.width = '100%';
                    bar.style.background = 'var(--success)';
                    status.textContent = '✓ Done';
                    try { resolve(JSON.parse(xhr.responseText)); } catch(e) { resolve({}); }
                };
                xhr.onerror = () => {
                    bar.style.background = 'var(--danger)';
                    status.textContent = '✗ Failed';
                    reject(new Error('Upload failed'));
                };
                xhr.send(fd);
            });

            if (result.ok && result.id) {
                // Fetch full photo data for results
                const photo = await api('photo', { id: result.id });
                if (photo && !photo.error) pendingResults.push(photo);
            }
            completed++;
        } catch (e) {
            completed++;
        }
    }

    // Show results page
    if (pendingResults.length > 0) {
        setTimeout(() => {
            prog.style.display = 'none';
            prog.innerHTML = '';
            uploadVisible = false;
            document.getElementById('upload-zone').classList.remove('visible');
            renderResults();
            showResultsView();
        }, 800);
    } else {
        setTimeout(() => { prog.style.display = 'none'; prog.innerHTML = ''; }, 2000);
        loadPhotos();
    }
    
    document.getElementById('file-input').value = '';
}

// ===== RESULTS PAGE =====
async function renderResults() {
    const container = document.getElementById('results-list');
    container.innerHTML = '';

    if (pendingResults.length > 1) {
        container.innerHTML = `<div class="results-header">
            <h2>✨ ${pendingResults.length} Photos Processed</h2>
            <p class="results-subtitle">Each photo has two versions. Pick your favourites and add them to your Gallery.</p>
        </div>`;
    }

    for (const photo of pendingResults) {
        // Check gallery status
        const galStatus = await api('gallery_check', { photo_id: photo.id });

        const card = document.createElement('div');
        card.className = 'result-card';
        card.innerHTML = `
            <div class="result-original-label">
                <span class="result-filename">${esc(photo.original_name)}</span>
            </div>
            <div class="result-versions">
                <div class="result-version" id="result-enhanced-${photo.id}">
                    <div class="version-label">
                        <span class="version-tag tag-enhanced">Enhanced</span>
                        <span class="version-desc">Colour-corrected & cleaned up — faithful to the original</span>
                    </div>
                    <div class="version-img-wrap">
                        <img src="enhanced/${esc(photo.enhanced_file)}" alt="Enhanced version" loading="lazy" onclick="openSingleLightbox('enhanced/${esc(photo.enhanced_file)}', 'Enhanced — ${esc(photo.original_name)}')">
                    </div>
                    <div class="version-actions">
                        <a href="enhanced/${esc(photo.enhanced_file)}" download="${esc(photo.original_name)}" class="btn btn-sm">↓ Download</a>
                        <button class="btn btn-sm btn-gallery ${galStatus.enhanced ? 'btn-gallery-added' : ''}" 
                                id="gal-btn-enhanced-${photo.id}"
                                onclick="addToGallery(${photo.id}, 'enhanced', this)"
                                ${galStatus.enhanced ? 'disabled' : ''}>
                            ${galStatus.enhanced ? '✓ In Gallery' : '+ Add to Gallery'}
                        </button>
                    </div>
                </div>
                <div class="result-version" id="result-stylised-${photo.id}">
                    <div class="version-label">
                        <span class="version-tag tag-stylised">Stylised</span>
                        <span class="version-desc">Modern look — boosted colours, contrast & cinematic feel</span>
                    </div>
                    <div class="version-img-wrap">
                        <img src="stylised/${esc(photo.stylised_file)}" alt="Stylised version" loading="lazy" onclick="openSingleLightbox('stylised/${esc(photo.stylised_file)}', 'Stylised — ${esc(photo.original_name)}')">
                    </div>
                    <div class="version-actions">
                        <a href="stylised/${esc(photo.stylised_file)}" download="${esc(photo.original_name)}" class="btn btn-sm">↓ Download</a>
                        <button class="btn btn-sm btn-gallery ${galStatus.stylised ? 'btn-gallery-added' : ''}" 
                                id="gal-btn-stylised-${photo.id}"
                                onclick="addToGallery(${photo.id}, 'stylised', this)"
                                ${galStatus.stylised ? 'disabled' : ''}>
                            ${galStatus.stylised ? '✓ In Gallery' : '+ Add to Gallery'}
                        </button>
                    </div>
                </div>
            </div>`;
        container.appendChild(card);
    }
}

async function addToGallery(photoId, sourceType, btn) {
    btn.disabled = true;
    btn.textContent = 'Adding…';
    
    const res = await api('gallery_add', { photo_id: photoId, source_type: sourceType }, 'POST');
    
    if (res.ok) {
        btn.textContent = '✓ In Gallery';
        btn.classList.add('btn-gallery-added');
    } else {
        btn.textContent = '✗ Error';
        btn.disabled = false;
        setTimeout(() => { btn.textContent = '+ Add to Gallery'; }, 2000);
    }
}

// ===== GALLERY =====
async function loadGallery() {
    galleryItems = await api('gallery_list');
    const grid = document.getElementById('gallery-grid');
    const empty = document.getElementById('gallery-empty');
    
    if (galleryItems.length === 0) {
        grid.innerHTML = '';
        empty.style.display = 'block';
        return;
    }
    
    empty.style.display = 'none';
    grid.innerHTML = '';
    
    galleryItems.forEach((g, i) => {
        const div = document.createElement('div');
        div.className = 'grid-item';
        const tagClass = g.source_type === 'enhanced' ? 'tag-enhanced' : 'tag-stylised';
        const tagLabel = g.source_type === 'enhanced' ? 'Enhanced' : 'Stylised';
        div.innerHTML = `
            <img src="gallery_thumbs/${g.filename}" alt="${esc(g.caption || g.original_name)}" loading="lazy">
            <div class="grid-tag ${tagClass}">${tagLabel}</div>
            <div class="overlay">
                <span class="caption">${esc(g.caption || '')}</span>
                <span class="item-actions">
                    <button class="item-btn" onclick="event.stopPropagation();removeFromGallery(${g.id})" title="Remove">🗑️</button>
                </span>
            </div>`;
        div.onclick = () => openLightbox(i, 'gallery');
        grid.appendChild(div);
    });
}

async function removeFromGallery(id) {
    if (!confirm('Remove from gallery?')) return;
    await api('gallery_remove', { id }, 'POST');
    loadGallery();
}

// ===== LIGHTBOX =====
function openSingleLightbox(src, caption) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').textContent = caption;
    document.getElementById('lightbox-dl').href = src;
    document.getElementById('lightbox-dl').download = caption;
    document.getElementById('lightbox').classList.add('active');
    document.querySelector('.lightbox-prev').style.display = 'none';
    document.querySelector('.lightbox-next').style.display = 'none';
    document.body.style.overflow = 'hidden';
}

function openLightbox(index, source) {
    lightboxIndex = index;
    lightboxSource = source;
    document.querySelector('.lightbox-prev').style.display = '';
    document.querySelector('.lightbox-next').style.display = '';
    updateLightbox();
    document.getElementById('lightbox').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.body.style.overflow = '';
}

function lightboxPrev() {
    const list = lightboxSource === 'gallery' ? galleryItems : photos;
    lightboxIndex = (lightboxIndex - 1 + list.length) % list.length;
    updateLightbox();
}

function lightboxNext() {
    const list = lightboxSource === 'gallery' ? galleryItems : photos;
    lightboxIndex = (lightboxIndex + 1) % list.length;
    updateLightbox();
}

function updateLightbox() {
    const list = lightboxSource === 'gallery' ? galleryItems : photos;
    const p = list[lightboxIndex];
    if (!p) return;
    
    let src, name;
    if (lightboxSource === 'gallery') {
        src = 'gallery_files/' + p.filename;
        name = p.caption || p.original_name;
    } else {
        src = 'uploads/' + p.filename;
        name = p.caption || p.original_name;
    }
    
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').textContent = name;
    document.getElementById('lightbox-dl').href = src;
    document.getElementById('lightbox-dl').download = name;
}

// Keyboard nav
document.addEventListener('keydown', (e) => {
    if (!document.getElementById('lightbox').classList.contains('active')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') lightboxPrev();
    if (e.key === 'ArrowRight') lightboxNext();
});

function esc(s) {
    const d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
}
