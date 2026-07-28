<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang ?? 'zh') ?>" data-theme="<?= htmlspecialchars($theme ?? 'light') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteSettings['site_name'] ?? 'QEEFG授权站') ?> - <?= $lang === 'en' ? 'User Center' : '用户中心' ?></title>
    <link rel="stylesheet" href="/static/css/style.css">
</head>
<body class="user-body">

<svg style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true">
    <defs>
        <symbol id="i-home" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></symbol>
        <symbol id="i-chart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></symbol>
        <symbol id="i-box" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></symbol>
        <symbol id="i-credit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></symbol>
        <symbol id="i-list" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></symbol>
        <symbol id="i-log" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></symbol>
        <symbol id="i-settings" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></symbol>
        <symbol id="i-feedback" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></symbol>
        <symbol id="i-logout" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4m7 14l5-5-5-5m5 5H9"/></symbol>
        <symbol id="i-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></symbol>
        <symbol id="i-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></symbol>
        <symbol id="i-globe" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></symbol>
        <symbol id="i-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></symbol>
        <symbol id="i-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></symbol>
        <symbol id="i-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></symbol>
        <symbol id="i-dashboard" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></symbol>
        <symbol id="i-products" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></symbol>
        <symbol id="i-cart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></symbol>
        <symbol id="i-download" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></symbol>
        <symbol id="i-info" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></symbol>
        <symbol id="i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></symbol>
        <symbol id="i-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></symbol>
    </defs>
</svg>

<div class="user-app">
    <!-- Hamburger Button -->
    <button class="hamburger-toggle" id="hamburgerToggle" aria-label="Menu">
        <svg width="22" height="22"><use href="#i-menu"/></svg>
    </button>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="user-sidebar" id="userSidebar">
        <div class="sidebar-header">
            <span class="logo-mark">Q</span>
            <span class="sidebar-brand"><?= htmlspecialchars($siteSettings['site_name'] ?? 'QEEFG') ?></span>
            <button class="sidebar-close" id="sidebarClose" aria-label="Close">
                <svg width="18" height="18"><use href="#i-close"/></svg>
            </button>
        </div>

        <nav class="sidebar-nav">
            <!-- Dashboard -->
            <div class="menu-group">
                <a href="/dashboard" class="menu-item<?= ($activeMenu ?? '') === 'dashboard' ? ' active' : '' ?>">
                    <svg width="18" height="18"><use href="#i-dashboard"/></svg>
                    <span><?= $lang === 'en' ? 'Dashboard' : '控制台' ?></span>
                </a>
            </div>

            <!-- Workplace with submenu -->
            <div class="menu-group has-submenu">
                <button class="menu-item submenu-toggle<?= ($activeMenu ?? '') === 'workplace' ? ' active' : '' ?>">
                    <svg width="18" height="18"><use href="#i-chart"/></svg>
                    <span><?= $lang === 'en' ? 'Workplace' : '工作台' ?></span>
                    <svg class="chevron" width="14" height="14"><use href="#i-chevron"/></svg>
                </button>
                <div class="submenu">
                    <a href="/workplace" class="submenu-item<?= ($subMenu ?? '') === 'workplace-index' ? ' active' : '' ?>"><?= $lang === 'en' ? 'Overview' : '总览' ?></a>
                    <a href="/user/balance" class="submenu-item<?= ($subMenu ?? '') === 'balance' ? ' active' : '' ?>"><?= $lang === 'en' ? 'Balance' : '余额充值' ?></a>
                    <a href="/user/settings" class="submenu-item<?= ($subMenu ?? '') === 'settings' ? ' active' : '' ?>"><?= $lang === 'en' ? 'Settings' : '账户设置' ?></a>
                </div>
            </div>

            <!-- Products with submenu -->
            <div class="menu-group has-submenu">
                <button class="menu-item submenu-toggle<?= ($activeMenu ?? '') === 'products' ? ' active' : '' ?>">
                    <svg width="18" height="18"><use href="#i-products"/></svg>
                    <span><?= $lang === 'en' ? 'Products' : '产品中心' ?></span>
                    <svg class="chevron" width="14" height="14"><use href="#i-chevron"/></svg>
                </button>
                <div class="submenu">
                    <a href="/user/products" class="submenu-item<?= ($subMenu ?? '') === 'buy-products' ? ' active' : '' ?>"><?= $lang === 'en' ? 'Buy Products' : '购买产品' ?></a>
                    <a href="/user/my-products" class="submenu-item<?= ($subMenu ?? '') === 'my-products' ? ' active' : '' ?>"><?= $lang === 'en' ? 'My Products' : '我的产品' ?></a>
                </div>
            </div>

            <!-- Finance with submenu -->
            <div class="menu-group has-submenu">
                <button class="menu-item submenu-toggle<?= ($activeMenu ?? '') === 'finance' ? ' active' : '' ?>">
                    <svg width="18" height="18"><use href="#i-credit"/></svg>
                    <span><?= $lang === 'en' ? 'Finance' : '财务中心' ?></span>
                    <svg class="chevron" width="14" height="14"><use href="#i-chevron"/></svg>
                </button>
                <div class="submenu">
                    <a href="/user/balance" class="submenu-item<?= ($subMenu ?? '') === 'balance-log' ? ' active' : '' ?>"><?= $lang === 'en' ? 'Balance Log' : '余额明细' ?></a>
                </div>
            </div>

            <!-- Logs with submenu -->
            <div class="menu-group has-submenu">
                <button class="menu-item submenu-toggle<?= ($activeMenu ?? '') === 'logs' ? ' active' : '' ?>">
                    <svg width="18" height="18"><use href="#i-log"/></svg>
                    <span><?= $lang === 'en' ? 'Logs' : '日志查询' ?></span>
                    <svg class="chevron" width="14" height="14"><use href="#i-chevron"/></svg>
                </button>
                <div class="submenu">
                    <a href="/user/feedback" class="submenu-item"><?= $lang === 'en' ? 'Feedback' : '意见反馈' ?></a>
                </div>
            </div>

            <!-- Settings -->
            <div class="menu-group">
                <a href="/user/settings" class="menu-item<?= ($activeMenu ?? '') === 'user-settings' ? ' active' : '' ?>">
                    <svg width="18" height="18"><use href="#i-settings"/></svg>
                    <span><?= $lang === 'en' ? 'Account' : '账户设置' ?></span>
                </a>
            </div>

            <!-- Admin Entry -->
            <?php if (!empty($admin)): ?>
            <div class="menu-group">
                <a href="/admin/dashboard" class="menu-item">
                    <svg width="18" height="18"><use href="#i-dashboard"/></svg>
                    <span><?= $lang === 'en' ? 'Admin Panel' : '管理后台' ?></span>
                </a>
            </div>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <a href="/logout" class="menu-item danger">
                <svg width="18" height="18"><use href="#i-logout"/></svg>
                <span><?= $lang === 'en' ? 'Logout' : '退出登录' ?></span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="user-main">
        <!-- Top Bar -->
        <div class="user-topbar">
            <div class="topbar-left">
                <h1 class="page-title"><?= $pageTitle ?? ($lang === 'en' ? 'Dashboard' : '控制台') ?></h1>
                <span class="page-subtitle"><?= $pageSubtitle ?? '' ?></span>
            </div>
            <div class="topbar-actions">
                <a href="/lang?to=<?= $lang === 'zh' ? 'en' : 'zh' ?>" class="btn-ghost btn-sm" title="Language">
                    <svg width="16" height="16"><use href="#i-globe"/></svg>
                    <span><?= $lang === 'zh' ? '中' : 'EN' ?></span>
                </a>
                <button class="btn-ghost btn-sm" id="themeToggle" title="Theme">
                    <svg width="16" height="16"><use href="#i-sun"/></svg>
                </button>
                <div class="user-chip">
                    <span class="avatar"><?= mb_substr($user['username'] ?? 'U', 0, 1) ?></span>
                    <span><?= htmlspecialchars($user['username'] ?? 'User') ?></span>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="user-content">
            <?= $content ?>
        </div>
    </div>
</div>

<!-- Centered Toast -->
<div class="toast-center" id="toastCenter">
    <?php if (!empty($toast)): ?>
    <div class="toast toast-center-item toast-<?= htmlspecialchars($toast['type']) ?>">
        <div class="toast-icon"><svg width="20" height="20"><use href="#i-<?= $toast['type'] === 'success' ? 'check' : ($toast['type'] === 'error' ? 'x' : 'info') ?>"/></svg></div>
        <div class="toast-body"><?= htmlspecialchars($toast['msg']) ?></div>
    </div>
    <?php endif; ?>
</div>

<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-box">
        <div class="loading-spinner"></div>
    </div>
</div>

<script src="/static/js/main.js"></script>
<?php if (!empty($toast)): ?>
<script>setTimeout(function(){window.showToast(<?= json_encode($toast['msg']) ?>, <?= json_encode($toast['type']) ?>);},100);</script>
<?php endif; ?>
</body>
</html>
