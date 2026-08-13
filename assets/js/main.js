(function () {
    'use strict';

    // ── Scroll header ─────────────────────────────────────────────
    const header = document.querySelector('header');
    if (header) {
        const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 40);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // ── Hero load class ────────────────────────────────────────────
    document.body.classList.add('loaded');

    // ── Mobile nav ────────────────────────────────────────────────
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('open');
            toggle.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', open);
            document.body.style.overflow = open ? 'hidden' : '';
        });
        nav.querySelectorAll('a').forEach(a =>
            a.addEventListener('click', () => {
                nav.classList.remove('open');
                toggle.classList.remove('open');
                toggle.setAttribute('aria-expanded', false);
                document.body.style.overflow = '';
            })
        );
    }

    // ── Photo Lazy Load & Skeleton Blur-In ────────────────────────
    function loadSingleImage(img) {
        if (!img) return;
        const realSrc = img.dataset.src;

        const markLoaded = () => {
            img.classList.add('is-loaded');
            const parent = img.closest('.grid-item');
            if (parent) parent.classList.add('is-loaded');
        };

        if (realSrc) {
            // Listen specifically for when the REAL high-res image finishes loading
            img.addEventListener('load', markLoaded, { once: true });
            img.addEventListener('error', markLoaded, { once: true });
            img.src = realSrc;
            img.removeAttribute('data-src');
        } else {
            if (img.complete && img.naturalWidth > 0) {
                markLoaded();
            } else {
                img.addEventListener('load', markLoaded, { once: true });
                img.addEventListener('error', markLoaded, { once: true });
            }
        }
    }

    function initPhotoLazyLoading() {
        const gridItems = document.querySelectorAll('.grid-item');
        if (!gridItems.length) return;

        gridItems.forEach(item => {
            const img = item.querySelector('img');
            if (!img) return;

            // ONLY mark non-lazy (eager) images on initial setup
            if (!img.dataset.src) {
                if (img.complete && img.naturalWidth > 0) {
                    img.classList.add('is-loaded');
                    item.classList.add('is-loaded');
                } else {
                    img.addEventListener('load', () => {
                        img.classList.add('is-loaded');
                        item.classList.add('is-loaded');
                    }, { once: true });
                    img.addEventListener('error', () => {
                        img.classList.add('is-loaded');
                        item.classList.add('is-loaded');
                    }, { once: true });
                }
            }
        });

        const lazyImgs = document.querySelectorAll('.grid-item img[data-src]');
        if (!lazyImgs.length) return;

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        loadSingleImage(entry.target);
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                rootMargin: '150px 0px 150px 0px',
                threshold: 0.01
            });

            lazyImgs.forEach(img => observer.observe(img));
        } else {
            lazyImgs.forEach(img => loadSingleImage(img));
        }
    }

    initPhotoLazyLoading();

    // ── Portfolio filter ──────────────────────────────────────────
    const filters = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.grid-item');
    const gridContainer = document.querySelector('.portfolio-grid');

    if (filters.length && items.length && gridContainer) {
        filters.forEach(btn => {
            btn.addEventListener('click', () => {
                filters.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const cat = btn.dataset.filter;

                // Randomize item order on filter selection
                const itemArray = Array.from(items);
                itemArray.sort(() => Math.random() - 0.5);

                itemArray.forEach(item => {
                    const isVisible = cat === 'all' || item.dataset.category === cat;
                    item.classList.toggle('hidden', !isVisible);
                    gridContainer.appendChild(item);
                    if (isVisible) {
                        const img = item.querySelector('img[data-src]');
                        if (img) loadSingleImage(img);
                    }
                });
            });
        });
    }

    // ── Lightbox ──────────────────────────────────────────────────
    const lb = document.getElementById('lightbox');
    const lbImg = document.getElementById('lb-img');
    const lbCap = document.getElementById('lb-caption');
    const lbClose = lb?.querySelector('.lb-close');
    const lbPrev = lb?.querySelector('.lb-prev');
    const lbNext = lb?.querySelector('.lb-next');

    let allImages = [];
    let current = 0;

    function buildImageList() {
        const figures = document.querySelectorAll('.grid-item:not(.hidden), .featured-item');
        allImages = Array.from(figures).map(fig => {
            const img = fig.querySelector('img');
            return {
                src: img?.dataset.src || img?.src || '',
                alt: img?.alt || '',
            };
        }).filter(i => i.src && !i.src.startsWith('data:image/svg'));
    }

    function openLightbox(index) {
        buildImageList();
        current = index;
        show(current);
        lb.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lb.classList.remove('open');
        document.body.style.overflow = '';
    }

    function show(idx) {
        if (!allImages.length) return;
        current = (idx + allImages.length) % allImages.length;
        lbImg.src = allImages[current].src;
        lbImg.alt = allImages[current].alt;
        if (lbCap) lbCap.textContent = allImages[current].alt;
    }

    // Open on click
    document.querySelectorAll('.grid-item, .featured-item').forEach((fig) => {
        fig.addEventListener('click', () => {
            buildImageList();
            const img = fig.querySelector('img');
            const targetSrc = img?.dataset.src || img?.src;
            const clickedIdx = allImages.findIndex(i => i.src === targetSrc);
            openLightbox(clickedIdx >= 0 ? clickedIdx : 0);
        });
    });

    if (lbClose) lbClose.addEventListener('click', closeLightbox);
    if (lbPrev) lbPrev.addEventListener('click', () => show(current - 1));
    if (lbNext) lbNext.addEventListener('click', () => show(current + 1));

    if (lb) {
        lb.addEventListener('click', e => { if (e.target === lb) closeLightbox(); });
    }

    document.addEventListener('keydown', e => {
        if (!lb?.classList.contains('open')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') show(current - 1);
        if (e.key === 'ArrowRight') show(current + 1);
    });

    // ── YouTube Video Modal ───────────────────────────────────────
    const vmContainer = document.getElementById('vm-iframe-container');
    const vmModal = document.getElementById('video-modal');
    const vmClose = document.getElementById('vm-close');

    function parseYouTubeId(url) {
        if (!url) return '';
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|shorts\/|watch\?v=|\&v=)([^#\&\?]*).*/;
        const match = url.match(regExp);
        return (match && match[2].length === 11) ? match[2] : url;
    }

    function openVideoModal(ytId, videoUrl, isPortrait = false) {
        if (!vmContainer || !vmModal) return;

        const targetUrl = videoUrl || ytId || '';
        const isInstagram = targetUrl.includes('instagram.com') || targetUrl.startsWith('DRq');

        if (isInstagram) {
            vmModal.classList.add('portrait-mode');
            let reelId = targetUrl;
            const match = targetUrl.match(/instagram\.com\/(?:reel|p)\/([A-Za-z0-9_-]+)/);
            if (match) reelId = match[1];

            vmContainer.innerHTML = `<iframe src="https://www.instagram.com/reel/${reelId}/embed/" width="100%" height="100%" frameborder="0" scrolling="no" allowtransparency="true" allowfullscreen style="border:none; width:100%; height:100%; border-radius:12px; display:block;"></iframe>`;
            vmModal.classList.add('open');
            document.body.style.overflow = 'hidden';
            return;
        }

        // Handle YouTube
        vmModal.classList.remove('portrait-mode');
        const cleanYtId = parseYouTubeId(ytId || videoUrl);
        if (!cleanYtId) return;

        vmContainer.innerHTML = `<iframe src="https://www.youtube.com/embed/${cleanYtId}?autoplay=1&rel=0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
        vmModal.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeVideoModal() {
        if (!vmModal) return;
        vmModal.classList.remove('open');
        vmModal.classList.remove('portrait-mode');
        if (vmContainer) vmContainer.innerHTML = '';
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.video-card').forEach(card => {
        card.addEventListener('click', () => {
            const ytId = card.dataset.youtubeId;
            const videoUrl = card.dataset.youtubeUrl;
            const isPortrait = card.dataset.isPortrait === 'true' || card.classList.contains('portrait-video');
            openVideoModal(ytId, videoUrl, isPortrait);
        });
    });

    // Delegate clicks for experience reel video buttons (.btn-exp-video)
    document.addEventListener('click', e => {
        const btn = e.target.closest('.btn-exp-video, .open-exp-video');
        if (btn) {
            e.preventDefault();
            e.stopPropagation();
            const videoUrl = btn.dataset.videoUrl || btn.dataset.youtubeUrl || btn.dataset.youtubeId || '';
            if (videoUrl) {
                openVideoModal('', videoUrl, true);
            }
        }
    });

    if (vmClose) vmClose.addEventListener('click', closeVideoModal);
    if (vmModal) {
        vmModal.addEventListener('click', e => {
            if (e.target === vmModal) closeVideoModal();
        });
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && vmModal?.classList.contains('open')) {
            closeVideoModal();
        }
    });

    // ── Experience Carousel Auto-Dissolve ─────────────────────
    const carousels = document.querySelectorAll('.exp-carousel[data-carousel]');

    carousels.forEach(carousel => {
        const slides = carousel.querySelectorAll('.exp-slide');
        const dots = carousel.querySelectorAll('.carousel-dots .dot');
        if (slides.length <= 1) return;

        let currentIndex = 0;
        let timer = null;

        function goToSlide(nextIndex) {
            slides[currentIndex].classList.remove('active');
            if (dots[currentIndex]) dots[currentIndex].classList.remove('active');

            currentIndex = (nextIndex + slides.length) % slides.length;

            slides[currentIndex].classList.add('active');
            if (dots[currentIndex]) dots[currentIndex].classList.add('active');
        }

        function startAutoPlay() {
            stopAutoPlay();
            timer = setInterval(() => {
                goToSlide(currentIndex + 1);
            }, 3200);
        }

        function stopAutoPlay() {
            if (timer) clearInterval(timer);
        }

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', e => {
                e.preventDefault();
                e.stopPropagation();
                goToSlide(idx);
                startAutoPlay();
            });
        });

        carousel.addEventListener('mouseenter', stopAutoPlay);
        carousel.addEventListener('mouseleave', startAutoPlay);

        startAutoPlay();
    });

})();
