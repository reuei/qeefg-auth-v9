<div class="stat-grid" style="margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="24" height="24"><use href="#i-users"/></svg>
        </div>
        <div>
            <div class="stat-value"><?= (int)($stats['users'] ?? 0) ?></div>
            <div class="stat-label">用户总数</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="24" height="24"><use href="#i-products"/></svg>
        </div>
        <div>
            <div class="stat-value"><?= (int)($stats['products'] ?? 0) ?></div>
            <div class="stat-label">产品总数</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="24" height="24"><use href="#i-orders"/></svg>
        </div>
        <div>
            <div class="stat-value"><?= (int)($stats['orders'] ?? 0) ?></div>
            <div class="stat-label">订单总数</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="24" height="24"><use href="#i-key"/></svg>
        </div>
        <div>
            <div class="stat-value"><?= (int)($stats['licenses'] ?? 0) ?></div>
            <div class="stat-label">授权总数</div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
    <a href="/admin/users" class="card" style="text-decoration: none; color: var(--text); transition: all var(--transition);">
        <h4 style="margin: 0 0 8px; font-size: 14px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16"><use href="#i-users"/></svg>
            用户管理
        </h4>
        <p style="color: var(--text-secondary); margin: 0; font-size: 13px;">管理系统用户，查看用户详情</p>
    </a>
    <a href="/admin/products" class="card" style="text-decoration: none; color: var(--text); transition: all var(--transition);">
        <h4 style="margin: 0 0 8px; font-size: 14px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16"><use href="#i-products"/></svg>
            产品管理
        </h4>
        <p style="color: var(--text-secondary); margin: 0; font-size: 13px;">添加、编辑和删除产品</p>
    </a>
    <a href="/admin/licenses" class="card" style="text-decoration: none; color: var(--text); transition: all var(--transition);">
        <h4 style="margin: 0 0 8px; font-size: 14px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16"><use href="#i-key"/></svg>
            授权管理
        </h4>
        <p style="color: var(--text-secondary); margin: 0; font-size: 13px;">生成和管理授权码</p>
    </a>
    <a href="/admin/orders" class="card" style="text-decoration: none; color: var(--text); transition: all var(--transition);">
        <h4 style="margin: 0 0 8px; font-size: 14px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16"><use href="#i-orders"/></svg>
            订单管理
        </h4>
        <p style="color: var(--text-secondary); margin: 0; font-size: 13px;">查看所有订单记录</p>
    </a>
</div>