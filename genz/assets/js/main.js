(function () {
    'use strict';

    // ── Cursor blob ──────────────────────────────────────
    const blob = document.getElementById('cursorBlob');
    if (blob && window.matchMedia('(pointer: fine)').matches) {
        let bx = 0, by = 0, cx = 0, cy = 0;
        document.addEventListener('mousemove', e => { bx = e.clientX; by = e.clientY; });
        (function loop() {
            cx += (bx - cx) * 0.08;
            cy += (by - cy) * 0.08;
            blob.style.left = cx + 'px';
            blob.style.top  = cy + 'px';
            requestAnimationFrame(loop);
        })();
    } else if (blob) blob.style.display = 'none';

    // ── Mobile menu ──────────────────────────────────────
    const menuBtn   = document.getElementById('menuBtn');
    const mobileNav = document.getElementById('mobileNav');
    if (menuBtn && mobileNav) {
        menuBtn.addEventListener('click', () => {
            const open = mobileNav.classList.toggle('open');
            document.body.style.overflow = open ? 'hidden' : '';
        });
        mobileNav.querySelectorAll('a').forEach(a =>
            a.addEventListener('click', () => {
                mobileNav.classList.remove('open');
                document.body.style.overflow = '';
            })
        );
    }

    // ── Work filter ──────────────────────────────────────
    const chips = document.querySelectorAll('.chip');
    const cards = document.querySelectorAll('.work-card');
    if (chips.length && cards.length) {
        chips.forEach(c => {
            c.addEventListener('click', () => {
                chips.forEach(b => b.classList.remove('active'));
                c.classList.add('active');
                const f = c.dataset.filter;
                cards.forEach(card => {
                    card.classList.toggle('hidden', f !== 'all' && card.dataset.cat !== f);
                });
            });
        });
    }

    // ── Lightbox ─────────────────────────────────────────
    const lb    = document.getElementById('lightbox');
    const lbImg = document.getElementById('lbz-img');
    const lbCap = document.getElementById('lbz-cap');

    let imgs = [], cur = 0;

    function gather() {
        const figures = document.querySelectorAll('.work-card:not(.hidden), .bento-item');
        imgs = Array.from(figures).map(f => ({
            src: f.querySelector('img')?.src || '',
            alt: f.querySelector('img')?.alt || ''
        })).filter(i => i.src);
    }

    function openLB(i)  { gather(); cur = i; showLB(); lb.classList.add('open'); document.body.style.overflow = 'hidden'; }
    function closeLB()   { lb.classList.remove('open'); document.body.style.overflow = ''; }
    function showLB()    { if (!imgs.length) return; cur = (cur + imgs.length) % imgs.length; lbImg.src = imgs[cur].src; lbImg.alt = imgs[cur].alt; if (lbCap) lbCap.textContent = imgs[cur].alt; }

    document.querySelectorAll('.work-card, .bento-item').forEach(el => {
        el.addEventListener('click', e => {
            e.preventDefault();
            gather();
            const s = el.querySelector('img')?.src;
            const idx = imgs.findIndex(x => x.src === s);
            openLB(idx >= 0 ? idx : 0);
        });
    });

    lb?.querySelector('.lbz-close')?.addEventListener('click', closeLB);
    lb?.querySelector('.lbz-prev')?.addEventListener('click', () => showLB(--cur));
    lb?.querySelector('.lbz-next')?.addEventListener('click', () => showLB(++cur));
    lb?.addEventListener('click', e => { if (e.target === lb) closeLB(); });

    document.addEventListener('keydown', e => {
        if (!lb?.classList.contains('open')) return;
        if (e.key === 'Escape')    closeLB();
        if (e.key === 'ArrowLeft') { cur--; showLB(); }
        if (e.key === 'ArrowRight'){ cur++; showLB(); }
    });

    // ── Scroll reveal ────────────────────────────────────
    const revealTargets = document.querySelectorAll(
        '.bento-item, .stat-card, .work-card, .about-block, .about-gear, .vibe-tag, .contact-card, .gear-item'
    );
    if ('IntersectionObserver' in window && revealTargets.length) {
        const io = new IntersectionObserver(entries => {
            entries.forEach((e, i) => {
                if (e.isIntersecting) {
                    e.target.classList.add('reveal', 'visible');
                    e.target.style.transitionDelay = (i * 0.04) + 's';
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.1 });

        revealTargets.forEach(el => {
            el.classList.add('reveal');
            io.observe(el);
        });
    }

})();
