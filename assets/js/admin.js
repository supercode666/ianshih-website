(function () {
    'use strict';

    const loginSection = document.getElementById('admin-login');
    const dashSection  = document.getElementById('admin-dashboard');
    const loginForm    = document.getElementById('admin-login-form');
    const passInput    = document.getElementById('admin-password');
    const loginError   = document.getElementById('admin-login-error');
    const logoutBtn    = document.getElementById('admin-logout-btn');

    // Default JS-level password
    const ADMIN_PASS = 'admin123';

    function isAuth() {
        return sessionStorage.getItem('is_admin') === 'true';
    }

    function updateAuthUI() {
        if (!loginSection || !dashSection) return;
        if (isAuth()) {
            loginSection.style.display = 'none';
            dashSection.style.display  = 'block';
            loadAdminData();
        } else {
            loginSection.style.display = 'block';
            dashSection.style.display  = 'none';
        }
    }

    if (loginForm) {
        loginForm.addEventListener('submit', e => {
            e.preventDefault();
            const pass = passInput.value.trim();
            if (pass === ADMIN_PASS || pass === 'admin') {
                sessionStorage.setItem('is_admin', 'true');
                if (loginError) loginError.style.display = 'none';
                updateAuthUI();
                showToast('Welcome back, Admin!');
            } else {
                if (loginError) {
                    loginError.textContent = 'Invalid password. Try "admin123"';
                    loginError.style.display = 'block';
                }
            }
        });
    }

    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            sessionStorage.removeItem('is_admin');
            updateAuthUI();
            showToast('Logged out successfully.');
        });
    }

    // Tab switching
    const tabBtns   = document.querySelectorAll('.admin-tab-btn');
    const tabPanels = document.querySelectorAll('.admin-tab-panel');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanels.forEach(p => p.classList.remove('active'));

            btn.classList.add('active');
            const target = document.getElementById(btn.dataset.tab);
            if (target) target.classList.add('active');
        });
    });

    // Toast notification
    function showToast(msg, type = 'success') {
        let toast = document.getElementById('admin-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'admin-toast';
            toast.className = 'admin-toast';
            document.body.appendChild(toast);
        }
        toast.textContent = msg;
        toast.classList.add('show', type);
        setTimeout(() => {
            toast.classList.remove('show', type);
        }, 3000);
    }

    // Custom Confirmation Dialog helper (prevents browser popup suppression / quick-dismiss bugs)
    function showConfirmModal(message, title = 'Confirm Action') {
        return new Promise((resolve) => {
            let modal = document.getElementById('admin-confirm-modal');
            if (!modal) {
                modal = document.createElement('div');
                modal.id = 'admin-confirm-modal';
                modal.className = 'admin-modal-overlay';
                modal.innerHTML = `
                    <div class="admin-modal-box">
                        <h3 id="confirm-modal-title">Confirm Action</h3>
                        <p id="confirm-modal-msg"></p>
                        <div class="admin-modal-actions">
                            <button type="button" class="btn btn-outline btn-sm" id="confirm-modal-cancel">Cancel</button>
                            <button type="button" class="btn-danger btn-sm" id="confirm-modal-ok">Yes, Delete</button>
                        </div>
                    </div>
                `;
                document.body.appendChild(modal);
            }

            document.getElementById('confirm-modal-title').textContent = title;
            document.getElementById('confirm-modal-msg').textContent = message;

            const okBtn = document.getElementById('confirm-modal-ok');
            const cancelBtn = document.getElementById('confirm-modal-cancel');

            function cleanup(result) {
                modal.classList.remove('open');
                okBtn.onclick = null;
                cancelBtn.onclick = null;
                modal.onclick = null;
                resolve(result);
            }

            okBtn.onclick = () => cleanup(true);
            cancelBtn.onclick = () => cleanup(false);
            modal.onclick = (e) => { if (e.target === modal) cleanup(false); };

            modal.classList.add('open');
        });
    }

    // API Calls
    let state = { categories: [], photos: [], videos: [], experience: [] };

    async function loadAdminData() {
        try {
            const res = await fetch('api/admin_handler.php?action=get_data');
            const data = await res.json();
            if (data.success) {
                state.categories = data.categories || [];
                state.photos     = data.photos || [];
                state.videos     = data.videos || [];
                state.experience = data.experience || [];
                renderCategories();
                renderCategorySelect();
                renderPhotos();
                renderVideos();
                renderExperience();
            }
        } catch (err) {
            console.error('Failed to load admin data:', err);
        }
    }

    // Render Categories
    function renderCategories() {
        const list = document.getElementById('admin-category-list');
        if (!list) return;

        if (!state.categories.length) {
            list.innerHTML = '<p class="empty-msg">No categories found.</p>';
            return;
        }

        list.innerHTML = state.categories.map(c => {
            const count = state.photos.filter(p => p.cat === c.key).length;
            return `
                <div class="admin-cat-card">
                    <div class="cat-info">
                        <span class="cat-name">${escapeHtml(c.name)}</span>
                        <span class="cat-meta">Key: <code>${escapeHtml(c.key)}</code> | Prefix: <code class="prefix-badge">${escapeHtml(c.prefix)}</code></span>
                    </div>
                    <div class="cat-count">${count} photos</div>
                </div>
            `;
        }).join('');
    }

    function renderCategorySelect() {
        const select = document.getElementById('photo-category-select');
        const filter = document.getElementById('admin-photo-filter');
        if (select) {
            select.innerHTML = state.categories.map(c => 
                `<option value="${escapeHtml(c.key)}">${escapeHtml(c.name)} (Prefix: ${escapeHtml(c.prefix)})</option>`
            ).join('');
        }
        if (filter) {
            filter.innerHTML = '<option value="all">All Categories</option>' + state.categories.map(c =>
                `<option value="${escapeHtml(c.key)}">${escapeHtml(c.name)}</option>`
            ).join('');
        }
    }

    // Render Photos
    function renderPhotos(filterCat = 'all') {
        const grid = document.getElementById('admin-photo-grid');
        if (!grid) return;

        const filtered = filterCat === 'all' 
            ? state.photos 
            : state.photos.filter(p => p.cat === filterCat);

        if (!filtered.length) {
            grid.innerHTML = '<p class="empty-msg">No photos found in this category.</p>';
            return;
        }

        grid.innerHTML = filtered.map(p => {
            const catObj = state.categories.find(c => c.key === p.cat);
            const catName = catObj ? catObj.name : p.cat;
            const filename = p.src.split('/').pop();
            return `
                <div class="admin-photo-card" data-id="${p.id}">
                    <div class="photo-thumb">
                        <img src="${p.src}" alt="${escapeHtml(p.alt)}" loading="lazy">
                        <span class="file-name-badge">${filename}</span>
                    </div>
                    <div class="photo-body">
                        <span class="photo-title">${escapeHtml(p.alt)}</span>
                        <span class="photo-cat">${escapeHtml(catName)}</span>
                        <button type="button" class="btn-danger btn-sm delete-photo-btn" data-id="${p.id}">Delete</button>
                    </div>
                </div>
            `;
        }).join('');

        // Delete photo handlers
        grid.querySelectorAll('.delete-photo-btn').forEach(btn => {
            btn.addEventListener('click', async e => {
                e.preventDefault();
                e.stopPropagation();
                const id = btn.dataset.id;
                if (!id) return;
                const confirmed = await showConfirmModal('Are you sure you want to delete this photo?', 'Delete Photo');
                if (!confirmed) return;

                btn.disabled = true;
                const formData = new FormData();
                formData.append('action', 'delete_photo');
                formData.append('id', id);

                try {
                    const res = await fetch('api/admin_handler.php', { method: 'POST', body: formData });
                    const rawText = await res.text();
                    let data;
                    try { data = JSON.parse(rawText); } catch(err) { data = {}; }
                    if (data.success) {
                        showToast('Photo deleted.');
                        loadAdminData();
                    } else {
                        showToast(data.error || 'Failed to delete photo', 'error');
                        btn.disabled = false;
                    }
                } catch (err) {
                    console.error('[Delete Photo Exception]:', err);
                    showToast('Failed to delete photo', 'error');
                    btn.disabled = false;
                }
            });
        });
    }

    // Render Videos
    function renderVideos() {
        const list = document.getElementById('admin-video-list');
        if (!list) return;

        if (!state.videos.length) {
            list.innerHTML = '<p class="empty-msg">No video projects found.</p>';
            return;
        }

        list.innerHTML = state.videos.map(v => `
            <div class="admin-video-card">
                <img src="${v.thumb}" alt="${escapeHtml(v.title)}" class="video-preview-thumb">
                <div class="video-details">
                    <h4>${escapeHtml(v.title)} <span class="badge">${escapeHtml(v.year)}</span></h4>
                    <p class="meta">${escapeHtml(v.type)} • ${escapeHtml(v.duration)}${v.youtube_url ? ` • <a href="${escapeHtml(v.youtube_url)}" target="_blank" style="color:var(--accent); text-decoration:underline; font-size:0.8rem;">YouTube Link ↗</a>` : ''}</p>
                    <p class="desc">${escapeHtml(v.desc)}</p>
                </div>
                <button type="button" class="btn-danger btn-sm delete-video-btn" data-id="${v.id}">Delete</button>
            </div>
        `).join('');

        list.querySelectorAll('.delete-video-btn').forEach(btn => {
            btn.addEventListener('click', async e => {
                e.preventDefault();
                e.stopPropagation();
                const id = btn.dataset.id;
                if (!id) return;
                const confirmed = await showConfirmModal('Are you sure you want to delete this video project?', 'Delete Video');
                if (!confirmed) return;

                btn.disabled = true;
                const formData = new FormData();
                formData.append('action', 'delete_video');
                formData.append('id', id);

                try {
                    const res = await fetch('api/admin_handler.php', { method: 'POST', body: formData });
                    const rawText = await res.text();
                    let data;
                    try { data = JSON.parse(rawText); } catch(err) { data = {}; }
                    if (data.success) {
                        showToast('Video project deleted.');
                        loadAdminData();
                    } else {
                        showToast(data.error || 'Failed to delete video', 'error');
                        btn.disabled = false;
                    }
                } catch (err) {
                    console.error('[Delete Video Exception]:', err);
                    showToast('Failed to delete video project', 'error');
                    btn.disabled = false;
                }
            });
        });
    }

    // Forms
    const addCatForm   = document.getElementById('add-category-form');
    const addPhotoForm = document.getElementById('add-photo-form');
    const addVideoForm = document.getElementById('add-video-form');
    const photoFilter  = document.getElementById('admin-photo-filter');

    if (photoFilter) {
        photoFilter.addEventListener('change', e => {
            renderPhotos(e.target.value);
        });
    }

    if (addCatForm) {
        addCatForm.addEventListener('submit', async e => {
            e.preventDefault();
            const formData = new FormData(addCatForm);
            formData.append('action', 'add_category');

            const res = await fetch('api/admin_handler.php', { method: 'POST', body: formData });
            const data = await res.json();

            if (data.success) {
                showToast(`Category "${data.category.name}" added with prefix "${data.category.prefix}"!`);
                addCatForm.reset();
                loadAdminData();
            } else {
                showToast(data.error || 'Failed to add category', 'error');
            }
        });
    }

    function compressImageFile(file, maxDim = 1600, quality = 0.82) {
        return new Promise((resolve) => {
            if (!file || !file.type.startsWith('image/')) return resolve(file);

            const img = new Image();
            const url = URL.createObjectURL(file);

            img.onload = () => {
                URL.revokeObjectURL(url);
                let w = img.naturalWidth || img.width;
                let h = img.naturalHeight || img.height;

                if (w > maxDim || h > maxDim) {
                    const ratio = Math.min(maxDim / w, maxDim / h);
                    w = Math.round(w * ratio);
                    h = Math.round(h * ratio);
                }

                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, w, h);

                canvas.toBlob(blob => {
                    if (blob) {
                        const compressedFile = new File([blob], file.name.replace(/\.[^/.]+$/, "") + ".jpg", {
                            type: 'image/jpeg',
                            lastModified: Date.now()
                        });
                        console.log(`[Client Compress] Original: ${(file.size / 1024 / 1024).toFixed(2)}MB -> Compressed: ${(compressedFile.size / 1024).toFixed(1)}KB`);
                        resolve(compressedFile);
                    } else {
                        resolve(file);
                    }
                }, 'image/jpeg', quality);
            };

            img.onerror = () => {
                URL.revokeObjectURL(url);
                resolve(file);
            };

            img.src = url;
        });
    }

    if (addPhotoForm) {
        addPhotoForm.addEventListener('submit', async e => {
            e.preventDefault();
            const btn = addPhotoForm.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'Optimizing & Uploading...';

            try {
                const rawFile = addPhotoForm.querySelector('input[name="image"]').files[0];
                if (!rawFile) {
                    showToast('Please select a photo to upload.', 'error');
                    return;
                }

                console.log('[Admin Upload] Original file selected:', rawFile.name, (rawFile.size / 1024 / 1024).toFixed(2) + 'MB');
                const readyFile = await compressImageFile(rawFile, 1600, 0.82);

                const formData = new FormData();
                formData.append('action', 'add_photo');
                formData.append('category', document.getElementById('photo-category-select').value);
                formData.append('alt', document.getElementById('photo-alt').value);
                formData.append('image', readyFile, readyFile.name);

                console.log('[Admin Upload] Submitting photo payload:', {
                    category: formData.get('category'),
                    alt: formData.get('alt'),
                    fileName: readyFile.name,
                    fileSize: (readyFile.size / 1024).toFixed(1) + ' KB'
                });

                const res = await fetch('api/admin_handler.php', { method: 'POST', body: formData });
                console.log('[Admin Upload HTTP Status]:', res.status, res.statusText);

                const rawText = await res.text();
                console.log('[Admin Upload Raw Response]:', rawText);

                let data;
                try {
                    data = JSON.parse(rawText);
                } catch (jsonErr) {
                    console.error('[Admin Upload JSON Error] Raw server output was not valid JSON:', rawText);
                    showToast('Server error: output was not JSON. Check browser Console.', 'error');
                    return;
                }

                if (data.success) {
                    const filename = data.photo.src.split('/').pop();
                    console.log('[Admin Upload SUCCESS]: Photo saved as', filename, data.photo);
                    showToast(`Photo saved and auto-renamed to ${filename}!`);
                    addPhotoForm.reset();
                    loadAdminData();
                } else {
                    console.error('[Admin Upload FAILED]:', data.error);
                    showToast(data.error || 'Failed to upload photo', 'error');
                }
            } catch (err) {
                console.error('[Admin Upload EXCEPTION]:', err);
                showToast(`Upload error: ${err.message}`, 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Upload & Auto-Rename Photo';
            }
        });
    }

    if (addVideoForm) {
        addVideoForm.addEventListener('submit', async e => {
            e.preventDefault();
            const btn = addVideoForm.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'Saving Video...';

            const formData = new FormData(addVideoForm);
            formData.append('action', 'add_video');

            console.log('[Admin Video Upload] Submitting video:', {
                title: formData.get('title'),
                youtubeUrl: formData.get('youtube_url'),
                type: formData.get('type')
            });

            try {
                const res = await fetch('api/admin_handler.php', { method: 'POST', body: formData });
                console.log('[Admin Video Upload HTTP Status]:', res.status, res.statusText);

                const rawText = await res.text();
                console.log('[Admin Video Upload Raw Response]:', rawText);

                let data;
                try {
                    data = JSON.parse(rawText);
                } catch (jsonErr) {
                    console.error('[Admin Video Upload JSON Error] Output was not JSON:', rawText);
                    showToast('Server error: output was not valid JSON.', 'error');
                    return;
                }

                if (data.success) {
                    console.log('[Admin Video Upload SUCCESS]:', data.video);
                    showToast(`Video "${data.video.title}" added successfully!`);
                    addVideoForm.reset();
                    loadAdminData();
                } else {
                    console.error('[Admin Video Upload FAILED]:', data.error);
                    showToast(data.error || 'Failed to add video project', 'error');
                }
            } catch (err) {
                console.error('[Admin Video Upload EXCEPTION]:', err);
                showToast(`Save error: ${err.message}`, 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Add Video Project';
            }
        });
    }

    // Render Experience Milestones
    function renderExperience() {
        const list = document.getElementById('admin-experience-list');
        if (!list) return;

        if (!state.experience.length) {
            list.innerHTML = '<p class="empty-msg">No experience milestones found.</p>';
            return;
        }

        list.innerHTML = state.experience.map(e => `
            <div class="admin-video-card">
                ${e.photo ? `<img src="${e.photo}" alt="${escapeHtml(e.role)}" class="video-preview-thumb">` : '<div class="video-preview-thumb" style="background:#222; display:flex; align-items:center; justify-content:center; color:#666; font-size:0.8rem;">No Photo</div>'}
                <div class="video-details">
                    <h4>${escapeHtml(e.role)} <span class="badge">${escapeHtml(e.year)}</span></h4>
                    <p class="meta">${escapeHtml(e.org)}</p>
                    <p class="desc">${escapeHtml(e.detail)}</p>
                </div>
                <button type="button" class="btn-danger btn-sm delete-exp-btn" data-id="${e.id}">Delete</button>
            </div>
        `).join('');

        list.querySelectorAll('.delete-exp-btn').forEach(btn => {
            btn.addEventListener('click', async evt => {
                evt.preventDefault();
                evt.stopPropagation();
                const id = btn.dataset.id;
                if (!id) return;
                const confirmed = await showConfirmModal('Are you sure you want to delete this milestone?', 'Delete Milestone');
                if (!confirmed) return;

                btn.disabled = true;
                const formData = new FormData();
                formData.append('action', 'delete_experience');
                formData.append('id', id);

                try {
                    const res = await fetch('api/admin_handler.php', { method: 'POST', body: formData });
                    const rawText = await res.text();
                    let data;
                    try { data = JSON.parse(rawText); } catch(err) { data = {}; }
                    if (data.success) {
                        showToast('Milestone deleted.');
                        loadAdminData();
                    } else {
                        showToast(data.error || 'Failed to delete milestone', 'error');
                        btn.disabled = false;
                    }
                } catch (err) {
                    console.error('[Delete Exp Exception]:', err);
                    showToast('Failed to delete milestone', 'error');
                    btn.disabled = false;
                }
            });
        });
    }

    const addExpForm = document.getElementById('add-experience-form');

    if (addExpForm) {
        addExpForm.addEventListener('submit', async e => {
            e.preventDefault();
            const btn = addExpForm.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'Saving Milestone...';

            try {
                const rawFile = addExpForm.querySelector('input[name="photo"]').files[0];
                let readyFile = null;
                if (rawFile) {
                    readyFile = await compressImageFile(rawFile, 1600, 0.82);
                }

                const formData = new FormData();
                formData.append('action', 'add_experience');
                formData.append('year', document.getElementById('exp-year').value);
                formData.append('role', document.getElementById('exp-role').value);
                formData.append('org', document.getElementById('exp-org').value);
                formData.append('detail', document.getElementById('exp-detail').value);
                if (readyFile) {
                    formData.append('photo', readyFile, readyFile.name);
                }

                const res = await fetch('api/admin_handler.php', { method: 'POST', body: formData });
                const rawText = await res.text();
                let data;
                try { data = JSON.parse(rawText); } catch(err) { data = {}; }

                if (data.success) {
                    showToast(`Milestone "${data.experience.role}" added!`);
                    addExpForm.reset();
                    loadAdminData();
                } else {
                    showToast(data.error || 'Failed to add milestone', 'error');
                }
            } catch (err) {
                console.error('[Add Exp Exception]:', err);
                showToast(`Save error: ${err.message}`, 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Add Milestone Story';
            }
        });
    }

    function escapeHtml(str) {
        return (str || '').toString()
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // Initialize on page load
    updateAuthUI();

})();
