<section class="hero">
    <div class="container">
        <h1>QEEFG授权站</h1>
        <p>专业的软件授权管理平台，为您的产品提供安全、便捷的授权解决方案</p>
        <div class="hero-actions">
            <a href="/register" class="btn-primary btn btn-lg">
                <svg width="16" height="16"><use href="#i-user"/></svg>
                <span>立即注册</span>
            </a>
            <a href="/license-query" class="btn btn-outline btn-lg">
                <svg width="16" height="16"><use href="#i-key"/></svg>
                <span>查询授权</span>
            </a>
        </div>
        <svg class="hero-illus" viewBox="0 0 480 240" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="g1" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#667eea"/>
                    <stop offset="100%" stop-color="#8b5cf6"/>
                </linearGradient>
            </defs>
            <rect x="60" y="40" width="360" height="180" rx="8" fill="none" stroke="url(#g1)" stroke-width="2"/>
            <rect x="80" y="60" width="200" height="16" rx="2" fill="url(#g1)" opacity="0.3"/>
            <rect x="80" y="84" width="280" height="8" rx="2" fill="#e2e8f0"/>
            <rect x="80" y="100" width="240" height="8" rx="2" fill="#e2e8f0"/>
            <rect x="80" y="116" width="260" height="8" rx="2" fill="#e2e8f0"/>
            <rect x="80" y="150" width="100" height="36" rx="4" fill="url(#g1)"/>
            <rect x="200" y="150" width="100" height="36" rx="4" fill="none" stroke="url(#g1)" stroke-width="2"/>
            <circle cx="380" cy="60" r="20" fill="url(#g1)" opacity="0.2"/>
            <circle cx="100" cy="200" r="14" fill="url(#g1)" opacity="0.15"/>
        </svg>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2 class="section-title">为什么选择我们</h2>
        <p class="section-sub">三大核心优势，为您的业务保驾护航</p>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="24" height="24"><use href="#i-globe"/></svg>
                </div>
                <h3>便捷易用</h3>
                <p>简洁直观的操作界面，一键生成和管理授权码，无需复杂配置即可快速上手</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="24" height="24"><use href="#i-lock"/></svg>
                </div>
                <h3>安全可靠</h3>
                <p>采用加密算法生成授权码，支持机器绑定和在线验证，有效防止盗版和滥用</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="24" height="24"><use href="#i-info"/></svg>
                </div>
                <h3>极速响应</h3>
                <p>高性能服务器架构，授权验证毫秒级响应，为您的用户提供流畅的使用体验</p>
            </div>
        </div>
    </div>
</section>

<section class="products">
    <div class="container">
        <h2 class="section-title">热门产品</h2>
        <p class="section-sub">优质产品，精选推荐</p>
        <?php if (!empty($products)): ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
            <div class="product-card">
                <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                <p class="product-desc"><?= htmlspecialchars($product['description'] ?? '暂无描述') ?></p>
                <div class="product-footer">
                    <span class="product-price">¥<?= htmlspecialchars($product['price']) ?></span>
                    <a href="/login" class="btn-primary btn btn-sm">
                        <svg width="14" height="14"><use href="#i-user"/></svg>
                        <span>立即购买</span>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <svg width="48" height="48"><use href="#i-info"/></svg>
            <p>暂无产品</p>
        </div>
        <?php endif; ?>
    </div>
</section>