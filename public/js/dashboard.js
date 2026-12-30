/* =====================================================================
   حامد سمير | Hamed Sameer — Shared Interactive JS
   - نظام المظهر (نهاري Sage & Cream / ليلي Charcoal & Sage / تلقائي النظام)
   - القائمة الجانبية للموبايل وقائمة الموقع العام
   - معاينة الصور قبل الحفظ
   - معرض صور المشاريع (Lightbox)
   - تصفية مشاريع الموقع العام حسب التصنيف
   - تأكيد الحذف/الاستعادة ومؤشر تحميل لطيف
   ===================================================================== */

(function () {
    'use strict';

    const THEME_KEY = 'hs_portfolio_theme'; // 'light' | 'dark' | 'system'
    const root = document.documentElement;
    const mediaQuery = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

    function getStoredThemeMode() {
        try {
            const saved = localStorage.getItem(THEME_KEY);
            if (saved === 'light' || saved === 'dark' || saved === 'system') {
                return saved;
            }
        } catch (e) {}
        return root.getAttribute('data-theme-mode') || 'dark';
    }

    function resolveTheme(mode) {
        if (mode === 'system') {
            return (mediaQuery && mediaQuery.matches) ? 'dark' : 'light';
        }
        return mode === 'light' ? 'light' : 'dark';
    }

    function applyThemeMode(mode, persist) {
        const normalizedMode = (mode === 'light' || mode === 'dark' || mode === 'system') ? mode : 'dark';
        const effective = resolveTheme(normalizedMode);

        root.setAttribute('data-theme', effective);
        root.setAttribute('data-theme-mode', normalizedMode);

        if (persist) {
            try {
                localStorage.setItem(THEME_KEY, normalizedMode);
            } catch (e) {}
        }

        // تحديث زر تبديل المظهر في الشريط العلوي
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            const sun = btn.querySelector('.icon-sun');
            const moon = btn.querySelector('.icon-moon');
            const text = btn.querySelector('.label-text');
            if (effective === 'dark') {
                if (sun) sun.style.display = 'inline-flex';
                if (moon) moon.style.display = 'none';
                if (text && btn.dataset.lightLabel) text.textContent = btn.dataset.lightLabel;
                btn.setAttribute('aria-label', btn.dataset.lightLabel || 'Light Mode');
            } else {
                if (sun) sun.style.display = 'none';
                if (moon) moon.style.display = 'inline-flex';
                if (text && btn.dataset.darkLabel) text.textContent = btn.dataset.darkLabel;
                btn.setAttribute('aria-label', btn.dataset.darkLabel || 'Dark Mode');
            }
        });

        // تحديث أزرار اختيار المظهر في صفحة الإعدادات
        document.querySelectorAll('[data-set-theme]').forEach(function (btn) {
            btn.classList.toggle('active', btn.dataset.setTheme === normalizedMode);
        });
    }

    applyThemeMode(getStoredThemeMode(), false);

    if (mediaQuery && typeof mediaQuery.addEventListener === 'function') {
        mediaQuery.addEventListener('change', function () {
            if (getStoredThemeMode() === 'system') {
                applyThemeMode('system', false);
            }
        });
    }

    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const currentEffective = root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
            applyThemeMode(currentEffective === 'dark' ? 'light' : 'dark', true);
        });
    });

    document.querySelectorAll('[data-set-theme]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            applyThemeMode(btn.dataset.setTheme, true);
        });
    });

    // ==================== ADMIN SIDEBAR DRAWER ====================
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const openBtn = document.getElementById('menuOpenBtn');
    const closeBtn = document.getElementById('menuCloseBtn');

    function openSidebar() {
        if (!sidebar || !overlay) return;
        sidebar.classList.add('open');
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        if (!sidebar || !overlay) return;
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    if (openBtn) openBtn.addEventListener('click', openSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);

    // ==================== PUBLIC MOBILE MENU ====================
    const pubMenuBtn = document.getElementById('publicMenuBtn');
    const pubDrawer = document.getElementById('publicMobileDrawer');
    if (pubMenuBtn && pubDrawer) {
        pubMenuBtn.addEventListener('click', function () {
            const isOpen = pubDrawer.classList.toggle('open');
            pubMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        pubDrawer.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                pubDrawer.classList.remove('open');
                pubMenuBtn.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // ==================== IMAGE PREVIEW BEFORE SAVE ====================
    document.querySelectorAll('input[type="file"][data-image-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            const targetId = input.dataset.imagePreview;
            const container = document.getElementById(targetId);
            if (!container || !input.files || !input.files[0]) return;

            const file = input.files[0];
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = function (ev) {
                let img = container.querySelector('img');
                if (!img) {
                    container.innerHTML = '';
                    img = document.createElement('img');
                    img.alt = 'Preview';
                    container.appendChild(img);
                }
                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    });

    // ==================== PROJECT GALLERY LIGHTBOX ====================
    const lightbox = document.getElementById('imageLightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxCaption = document.getElementById('lightboxCaption');
    const lightboxClose = document.getElementById('lightboxClose');

    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
        if (lightboxImg) lightboxImg.src = '';
    }

    if (lightbox) {
        document.querySelectorAll('[data-lightbox-src]').forEach(function (el) {
            el.addEventListener('click', function () {
                if (!lightboxImg) return;
                lightboxImg.src = el.dataset.lightboxSrc;
                if (lightboxCaption) lightboxCaption.textContent = el.dataset.lightboxCaption || '';
                lightbox.classList.add('open');
                document.body.style.overflow = 'hidden';
            });
        });
        if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox) closeLightbox();
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeSidebar();
            closeLightbox();
        }
    });

    // ==================== PUBLIC PROJECT CATEGORY FILTER ====================
    document.querySelectorAll('[data-project-filter]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const cat = btn.dataset.projectFilter;
            document.querySelectorAll('[data-project-filter]').forEach(function (b) {
                b.classList.toggle('btn-primary', b === btn);
                b.classList.toggle('btn-secondary', b !== btn);
            });
            document.querySelectorAll('[data-project-item]').forEach(function (card) {
                const match = cat === 'all' || (card.dataset.projectCategory || '') === cat;
                card.style.display = match ? '' : 'none';
            });
        });
    });

    // ==================== SETTINGS 9 TABS ====================
    const tabBtns = document.querySelectorAll('[data-settings-tab]');
    const tabPanels = document.querySelectorAll('[data-settings-panel]');
    if (tabBtns.length && tabPanels.length) {
        tabBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const key = btn.dataset.settingsTab;
                tabBtns.forEach(function (b) { b.classList.toggle('active', b === btn); });
                tabPanels.forEach(function (p) { p.style.display = (p.dataset.settingsPanel === key) ? '' : 'none'; });
                try {
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', key);
                    window.history.replaceState({}, '', url.toString());
                } catch (e) {}
            });
        });
    }

    // ==================== CONFIRMATION & SUBMIT LOADING ====================
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    const loadBar = document.getElementById('pageLoadingBar');
    document.querySelectorAll('form[data-loading-submit]').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                const label = btn.dataset.loadingText;
                if (label) btn.textContent = label;
            }
            if (loadBar) loadBar.style.width = '70%';
        });
    });

    // ==================== AUTO-DISMISS SUCCESS ALERTS ====================
    document.querySelectorAll('.alert[data-autodismiss]').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-6px)';
            setTimeout(function () { el.remove(); }, 380);
        }, 5000);
    });

    // ==================== SUBTLE SCROLL REVEAL ====================
    const revealEls = document.querySelectorAll('.reveal');
    if (revealEls.length && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        revealEls.forEach(function (el) { io.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }
})();
