<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang ?? 'zh') ?>" data-theme="<?= htmlspecialchars($theme ?? 'light') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($siteSettings['site_description'] ?? 'QEEFG授权站') ?>">
    <title><?= htmlspecialchars($siteSettings['site_name'] ?? 'QEEFG授权站') ?></title>
    <link rel="stylesheet" href="/static/css/style.css">
</head>
<body>

<svg style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true">
    <defs>
        <symbol id="i-home" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></symbol>
        <symbol id="i-key" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 11-7.778 7.778 5.5 5.5 0 017.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></symbol>
        <symbol id="i-doc" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></symbol>
        <symbol id="i-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
        <symbol id="i-lock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></symbol>
        <symbol id="i-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></symbol>
        <symbol id="i-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></symbol>
        <symbol id="i-globe" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></symbol>
        <symbol id="i-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></symbol>
        <symbol id="i-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></symbol>
        <symbol id="i-arrow-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></symbol>
        <symbol id="i-bell" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></symbol>
        <symbol id="i-info" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></symbol>
        <symbol id="i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></symbol>
        <symbol id="i-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></symbol>
        <symbol id="i-credit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></symbol>
        <symbol id="i-cart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></symbol>
        <symbol id="i-download" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></symbol>
        <symbol id="i-box" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></symbol>
        <symbol id="i-products" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></symbol>
    </defs>
</svg>

<header class="site-header">
    <div class="container header-inner">
        <a href="/" class="logo">
            <span class="logo-mark">Q</span>
            <span><?= htmlspecialchars($siteSettings['site_name'] ?? 'QEEFG授权站') ?></span>
        </a>

        <nav class="main-nav" id="mainNav">
            <a href="/" class="nav-link<?= ($currentUrl === '/') ? ' active' : '' ?>">
                <svg width="16" height="16"><use href="#i-home"/></svg>
                <span><?= $lang === 'en' ? 'Home' : '首页' ?></span>
            </a>
            <a href="/license-query" class="nav-link<?= ($currentUrl === '/license-query') ? ' active' : '' ?>">
                <svg width="16" height="16"><use href="#i-key"/></svg>
                <span><?= $lang === 'en' ? 'License Query' : '授权查询' ?></span>
            </a>
            <a href="/documents" class="nav-link<?= ($currentUrl === '/documents') ? ' active' : '' ?>">
                <svg width="16" height="16"><use href="#i-doc"/></svg>
                <span><?= $lang === 'en' ? 'Documents' : '开发文档' ?></span>
            </a>
        </nav>

        <div class="header-actions">
            <a href="/lang?to=<?= $lang === 'zh' ? 'en' : 'zh' ?>" class="btn-ghost" title="Language">
                <svg width="16" height="16"><use href="#i-globe"/></svg>
                <span><?= $lang === 'zh' ? '中' : 'EN' ?></span>
            </a>

            <button class="btn-ghost" id="themeToggle" title="Theme">
                <svg class="icon-sun" width="16" height="16"><use href="#i-sun"/></svg>
            </button>

            <?php if (!empty($user)): ?>
                <a href="/dashboard" class="btn-primary btn-sm">
                    <svg width="14" height="14"><use href="#i-user"/></svg>
                    <span><?= htmlspecialchars($user['username']) ?></span>
                </a>
            <?php else: ?>
                <div class="auth-links">
                    <a href="/login" class="btn-ghost btn-sm"><?= $lang === 'en' ? 'Login' : '登录' ?></a>
                    <a href="/register" class="btn-primary btn-sm"><?= $lang === 'en' ? 'Register' : '注册' ?></a>
                </div>
            <?php endif; ?>

            <button class="btn-ghost btn-sm hamburger-btn" id="hamburgerBtn" aria-label="Menu">
                <svg width="18" height="18"><use href="#i-menu"/></svg>
            </button>
        </div>
    </div>

    <div class="mobile-nav" id="mobileNav">
        <a href="/" class="mobile-nav-link<?= ($currentUrl === '/') ? ' active' : '' ?>"><?= $lang === 'en' ? 'Home' : '首页' ?></a>
        <a href="/license-query" class="mobile-nav-link<?= ($currentUrl === '/license-query') ? ' active' : '' ?>"><?= $lang === 'en' ? 'License Query' : '授权查询' ?></a>
        <a href="/documents" class="mobile-nav-link<?= ($currentUrl === '/documents') ? ' active' : '' ?>"><?= $lang === 'en' ? 'Documents' : '开发文档' ?></a>
        <?php if (!empty($user)): ?>
            <a href="/dashboard" class="mobile-nav-link"><?= $lang === 'en' ? 'Dashboard' : '控制台' ?></a>
            <a href="/logout" class="mobile-nav-link"><?= $lang === 'en' ? 'Logout' : '退出' ?></a>
        <?php else: ?>
            <a href="/login" class="mobile-nav-link"><?= $lang === 'en' ? 'Login' : '登录' ?></a>
            <a href="/register" class="mobile-nav-link"><?= $lang === 'en' ? 'Register' : '注册' ?></a>
        <?php endif; ?>
    </div>
</header>

<?php if (!empty($siteSettings['global_notice'])): ?>
<div class="notice-bar">
    <div class="container notice-inner">
        <svg width="16" height="16"><use href="#i-bell"/></svg>
        <span><?= htmlspecialchars($siteSettings['global_notice']) ?></span>
    </div>
</div>
<?php endif; ?>

<main class="site-main">
    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <span class="logo-mark">Q</span>
            <span><?= htmlspecialchars($siteSettings['site_name'] ?? 'QEEFG授权站') ?></span>
        </div>
        <div class="footer-links">
            <a href="/"><?= $lang === 'en' ? 'Home' : '首页' ?></a>
            <a href="/license-query"><?= $lang === 'en' ? 'License Query' : '授权查询' ?></a>
            <a href="/documents"><?= $lang === 'en' ? 'Documents' : '开发文档' ?></a>
        </div>
        <div class="footer-copy">
            &copy; <?= date('Y') ?> <?= htmlspecialchars($siteSettings['site_name'] ?? 'QEEFG授权站') ?>. <?= $lang === 'en' ? 'All rights reserved.' : '保留所有权利。' ?>
        </div>
    </div>
</footer>

<div class="toast-center" id="toastCenter"></div>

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
