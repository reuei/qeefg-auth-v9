<div class="stat-grid" style="margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="24" height="24"><use href="#i-credit"/></svg>
        </div>
        <div>
            <div class="stat-value">¥<?= htmlspecialchars($stats['balance'] ?? '0.00') ?></div>
            <div class="stat-label">账户余额</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="24" height="24"><use href="#i-box"/></svg>
        </div>
        <div>
            <div class="stat-value"><?= (int)($stats['products_count'] ?? 0) ?></div>
            <div class="stat-label">已购产品</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="24" height="24"><use href="#i-list"/></svg>
        </div>
        <div>
            <div class="stat-value"><?= (int)($stats['orders_count'] ?? 0) ?></div>
            <div class="stat-label">订单数量</div>
        </div>
    </div>
</div>

<div class="card">
    <h3 style="margin: 0 0 16px; font-size: 16px;">快捷操作</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px;">
        <a href="/user/products" class="btn btn-outline" style="justify-content: flex-start;">
            <svg width="16" height="16"><use href="#i-cart"/></svg>
            <span>购买产品</span>
        </a>
        <a href="/user/my-products" class="btn btn-outline" style="justify-content: flex-start;">
            <svg width="16" height="16"><use href="#i-box"/></svg>
            <span>我的产品</span>
        </a>
        <a href="/user/balance" class="btn btn-outline" style="justify-content: flex-start;">
            <svg width="16" height="16"><use href="#i-credit"/></svg>
            <span>余额明细</span>
        </a>
        <a href="/user/settings" class="btn btn-outline" style="justify-content: flex-start;">
            <svg width="16" height="16"><use href="#i-settings"/></svg>
            <span>账户设置</span>
        </a>
    </div>
</div>