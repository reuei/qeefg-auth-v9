(function(){
    'use strict';

    function $(sel, ctx) { return (ctx || document).querySelector(sel); }
    function $$(sel, ctx) { return Array.from((ctx || document).querySelectorAll(sel)); }

    // ============= TOAST (Centered, 3s auto-dismiss) =============
    window.showToast = function(msg, type) {
        type = type || 'info';
        var container = $('#toastCenter');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-center';
            container.id = 'toastCenter';
            document.body.appendChild(container);
        }
        var iconSvg = '';
        if (type === 'success') iconSvg = '<svg width="20" height="20"><use href="#i-check"/></svg>';
        else if (type === 'error') iconSvg = '<svg width="20" height="20"><use href="#i-x"/></svg>';
        else iconSvg = '<svg width="20" height="20"><use href="#i-info"/></svg>';

        var toast = document.createElement('div');
        toast.className = 'toast toast-center-item toast-' + type;
        toast.innerHTML = '<div class="toast-icon">' + iconSvg + '</div><div class="toast-body"></div>';
        toast.querySelector('.toast-body').textContent = msg;
        container.appendChild(toast);

        requestAnimationFrame(function(){ toast.classList.add('show'); });

        setTimeout(function(){
            toast.classList.remove('show');
            toast.classList.add('hide');
            setTimeout(function(){ if (toast.parentNode) toast.parentNode.removeChild(toast); }, 350);
        }, 3000);
    };

    // Legacy alias
    window.showNotification = window.showToast;
    window.showError = function(msg) { return window.showToast(msg, 'error'); };
    window.showSuccess = function(msg) { return window.showToast(msg, 'success'); };

    // ============= THEME TOGGLE =============
    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        try { localStorage.setItem('qeefg_theme', theme); } catch(e) {}
        var icons = $$('#themeToggle svg use');
        if (icons.length) {
            icons.forEach(function(u){
                u.setAttribute('href', theme === 'dark' ? '#i-sun' : '#i-moon');
            });
        }
        var btn = $('#themeToggle');
        if (btn) {
            var mainSvg = btn.querySelector('use');
            if (mainSvg) mainSvg.setAttribute('href', theme === 'dark' ? '#i-sun' : '#i-moon');
        }
    }

    function initTheme() {
        var theme = 'light';
        try { theme = localStorage.getItem('qeefg_theme') || 'light'; } catch(e) {}
        applyTheme(theme);

        $('#themeToggle') && $('#themeToggle').addEventListener('click', function(e){
            e.preventDefault();
            var current = document.documentElement.getAttribute('data-theme');
            applyTheme(current === 'dark' ? 'light' : 'dark');
        });
    }

    // ============= MOBILE NAV (public) =============
    function initMobileNav() {
        var btn = $('#mobileMenuBtn');
        var nav = $('#mobileNav');
        if (!btn || !nav) return;
        btn.addEventListener('click', function(e){
            e.preventDefault();
            nav.classList.toggle('show');
        });
    }

    // ============= HAMBURGER MENU (user/admin) =============
    function initHamburger() {
        var toggle = $('#hamburgerToggle');
        var sidebar = $('#userSidebar');
        var overlay = $('#sidebarOverlay');
        var closeBtn = $('#sidebarClose');

        if (!sidebar) return;

        function openSidebar() {
            sidebar.classList.add('show');
            overlay && overlay.classList.add('show');
        }
        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay && overlay.classList.remove('show');
        }

        if (toggle) toggle.addEventListener('click', function(e){ e.preventDefault(); openSidebar(); });
        if (closeBtn) closeBtn.addEventListener('click', function(e){ e.preventDefault(); closeSidebar(); });
        if (overlay) overlay.addEventListener('click', closeSidebar);

        // Close on resize to desktop
        window.addEventListener('resize', function(){
            if (window.innerWidth > 1024) closeSidebar();
        });

        // Submenu toggles
        $$('.submenu-toggle', sidebar).forEach(function(btn){
            btn.addEventListener('click', function(e){
                e.preventDefault();
                var group = btn.closest('.has-submenu');
                if (group) group.classList.toggle('open');
            });
        });
    }

    // ============= CAPTCHA REFRESH =============
    function refreshCaptcha(img) {
        if (!img) return;
        var base = img.getAttribute('data-captcha-url') || '/captcha';
        var sep = base.indexOf('?') >= 0 ? '&' : '?';
        img.src = base + sep + '_r=' + Date.now();
    }

    function initCaptcha() {
        $$('.captcha-img').forEach(function(img){
            img.addEventListener('click', function(){
                refreshCaptcha(img);
            });
            img.addEventListener('error', function(){
                img.alt = 'Captcha';
            });
        });
    }

    // ============= AJAX FORMS =============
    function initAjaxForms() {
        $$('form[data-ajax]').forEach(function(form){
            form.addEventListener('submit', function(e){
                e.preventDefault();
                var btn = form.querySelector('button[type="submit"]');
                if (btn) { btn.disabled = true; btn.dataset.originText = btn.textContent; btn.textContent = btn.dataset.loading || '...'; }

                var data = new FormData(form);
                fetch(form.action, {
                    method: 'POST',
                    body: data,
                    headers: { 'Accept': 'application/json' }
                })
                .then(function(r){ return r.json(); })
                .then(function(json){
                    if (json.success) {
                        window.showToast(json.msg || 'Success', 'success');
                        if (json.redirect) setTimeout(function(){ window.location.href = json.redirect; }, 600);
                    } else {
                        window.showToast(json.msg || 'Error', 'error');
                        if (json.refreshCaptcha) {
                            $$('.captcha-img').forEach(refreshCaptcha);
                        }
                    }
                })
                .catch(function(){
                    window.showToast('Network error', 'error');
                })
                .finally(function(){
                    if (btn) { btn.disabled = false; btn.textContent = btn.dataset.originText || 'Submit'; }
                });
            });
        });
    }

    // ============= CONFIRM LINKS =============
    function initConfirmLinks() {
        $$('a[data-confirm]').forEach(function(link){
            link.addEventListener('click', function(e){
                if (!confirm(link.dataset.confirm)) { e.preventDefault(); return false; }
            });
        });
    }

    // ============= INIT =============
    document.addEventListener('DOMContentLoaded', function(){
        initTheme();
        initMobileNav();
        initHamburger();
        initCaptcha();
        initAjaxForms();
        initConfirmLinks();
    });

})();
