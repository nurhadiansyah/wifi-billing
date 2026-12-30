/**
 * DreamNet Indonesia Shared Interactive Engine
 * Handles theme switching (Light/Dark), accessible mobile drawer,
 * desktop portal rail collapse, password toggle, and scroll-reveal.
 */
(function () {
    'use strict';

    const THEME_KEY = 'dn_theme';
    const RAIL_KEY = 'dn_rail_collapsed';

    function getCurrentTheme() {
        return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        const next = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', next);
        try {
            localStorage.setItem(THEME_KEY, next);
        } catch (e) {
            // Storage blocked; keep session state
        }

        document.querySelectorAll('[data-dn-theme-toggle]').forEach((btn) => {
            const isDark = next === 'dark';
            btn.setAttribute('aria-pressed', String(isDark));
            btn.setAttribute('aria-label', isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
            const label = btn.querySelector('[data-dn-theme-label]');
            if (label) {
                label.textContent = isDark ? 'Terang' : 'Gelap';
            }
            const iconSun = btn.querySelector('[data-dn-icon="sun"]');
            const iconMoon = btn.querySelector('[data-dn-icon="moon"]');
            if (iconSun && iconMoon) {
                iconSun.style.display = isDark ? 'inline-block' : 'none';
                iconMoon.style.display = isDark ? 'none' : 'inline-block';
            }
        });
    }

    function initThemeToggle() {
        applyTheme(getCurrentTheme());
        document.querySelectorAll('[data-dn-theme-toggle]').forEach((btn) => {
            btn.addEventListener('click', () => {
                applyTheme(getCurrentTheme() === 'dark' ? 'light' : 'dark');
            });
        });
    }

    function initMobileDrawer() {
        const trigger = document.querySelector('[data-dn-drawer-open]');
        const drawer = document.getElementById('dn-mobile-drawer');
        const backdrop = document.getElementById('dn-drawer-backdrop');
        const closeBtn = document.querySelector('[data-dn-drawer-close]');
        if (!trigger || !drawer || !backdrop) return;

        let lastFocused = null;

        function getFocusable() {
            return drawer.querySelectorAll('a[href], button:not(:disabled), input:not(:disabled), [tabindex]:not([tabindex="-1"])');
        }

        function openDrawer() {
            lastFocused = document.activeElement;
            drawer.classList.add('is-open');
            backdrop.classList.add('is-open');
            drawer.setAttribute('aria-hidden', 'false');
            trigger.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
            const focusable = getFocusable();
            if (focusable.length) focusable[0].focus();
        }

        function closeDrawer() {
            drawer.classList.remove('is-open');
            backdrop.classList.remove('is-open');
            drawer.setAttribute('aria-hidden', 'true');
            trigger.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
            if (lastFocused && typeof lastFocused.focus === 'function') {
                lastFocused.focus();
            } else {
                trigger.focus();
            }
        }

        trigger.addEventListener('click', () => {
            if (drawer.classList.contains('is-open')) {
                closeDrawer();
            } else {
                openDrawer();
            }
        });

        if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
        backdrop.addEventListener('click', closeDrawer);

        drawer.querySelectorAll('a[href]').forEach((link) => {
            link.addEventListener('click', closeDrawer);
        });

        document.addEventListener('keydown', (e) => {
            if (!drawer.classList.contains('is-open')) return;
            if (e.key === 'Escape') {
                e.preventDefault();
                closeDrawer();
                return;
            }
            if (e.key === 'Tab') {
                const focusable = getFocusable();
                if (!focusable.length) return;
                const first = focusable[0];
                const last = focusable[focusable.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });
    }

    function initPasswordToggles() {
        document.querySelectorAll('[data-dn-pass-toggle]').forEach((btn) => {
            const targetId = btn.getAttribute('data-dn-pass-toggle');
            const input = document.getElementById(targetId);
            if (!input) return;

            btn.addEventListener('click', () => {
                const showing = input.type === 'text';
                input.type = showing ? 'password' : 'text';
                btn.setAttribute('aria-pressed', String(!showing));
                btn.setAttribute('aria-label', showing ? 'Tampilkan password' : 'Sembunyikan password');
                const eyeOpen = btn.querySelector('[data-eye="open"]');
                const eyeClosed = btn.querySelector('[data-eye="closed"]');
                if (eyeOpen && eyeClosed) {
                    eyeOpen.style.display = showing ? 'inline-block' : 'none';
                    eyeClosed.style.display = showing ? 'none' : 'inline-block';
                }
            });
        });
    }

    function initScrollReveal() {
        const nodes = document.querySelectorAll('.dn-reveal');
        if (!nodes.length) return;

        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduced || !('IntersectionObserver' in window)) {
            nodes.forEach((n) => n.classList.add('is-visible'));
            return;
        }

        document.documentElement.classList.add('js-dn-anim');

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -32px 0px' }
        );

        nodes.forEach((node) => {
            const rect = node.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.92) {
                node.classList.add('is-visible');
            } else {
                observer.observe(node);
            }
        });
    }

    function initPortalRail() {
        const railBtn = document.querySelector('[data-dn-rail-toggle]');
        if (!railBtn) return;

        try {
            if (localStorage.getItem(RAIL_KEY) === '1') {
                document.documentElement.classList.add('dn-rail-collapsed');
                railBtn.setAttribute('aria-expanded', 'false');
            }
        } catch (e) {
            // Ignore storage errors
        }

        railBtn.addEventListener('click', () => {
            const collapsed = document.documentElement.classList.toggle('dn-rail-collapsed');
            railBtn.setAttribute('aria-expanded', String(!collapsed));
            try {
                localStorage.setItem(RAIL_KEY, collapsed ? '1' : '0');
            } catch (e) {
                // Ignore
            }
        });

        // Escape key closes mobile Sneat drawer if open
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && document.documentElement.classList.contains('layout-menu-expanded')) {
                const mobileTrigger = document.querySelector('[data-dn-mobile-menu-trigger]');
                if (window.Helpers && typeof window.Helpers.toggleCollapsed === 'function') {
                    window.Helpers.toggleCollapsed(false);
                } else {
                    document.documentElement.classList.remove('layout-menu-expanded');
                }
                if (mobileTrigger) {
                    mobileTrigger.setAttribute('aria-expanded', 'false');
                    mobileTrigger.focus();
                }
            }
        });
    }

    function initReadOnlyGuard() {
        if (document.body.getAttribute('data-dn-readonly') !== 'true') return;
        const main = document.getElementById('main-content');
        if (!main) return;

        const lockEl = (el) => {
            el.setAttribute('disabled', 'disabled');
            el.setAttribute('aria-disabled', 'true');
            el.setAttribute('title', 'Dinonaktifkan pada mode lihat saja (read-only)');
        };

        main.querySelectorAll('form').forEach((form) => {
            const method = (form.getAttribute('method') || 'GET').toUpperCase();
            if (method === 'GET') return;
            form.querySelectorAll('button, input[type="submit"], input[type="file"]').forEach(lockEl);
            form.addEventListener('submit', (e) => e.preventDefault());
        });

        main.querySelectorAll('[data-bs-toggle="modal"]').forEach(lockEl);
    }

    document.addEventListener('DOMContentLoaded', () => {
        initThemeToggle();
        initMobileDrawer();
        initPasswordToggles();
        initScrollReveal();
        initPortalRail();
        initReadOnlyGuard();
    });
})();
