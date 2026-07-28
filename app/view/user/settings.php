<div class="card" style="max-width: 600px;">
    <h3 style="margin: 0 0 16px; font-size: 16px;">账户信息</h3>

    <form action="/user/updateSettings" method="post" data-ajax>
        <div class="form-group">
            <label class="form-label">用户名</label>
            <input type="text" class="form-input" value="<?= htmlspecialchars($user['username'] ?? '') ?>" disabled>
            <p style="color: var(--text-muted); font-size: 12px; margin: 4px 0 0;">用户名不可修改</p>
        </div>
        <div class="form-group">
            <label class="form-label">邮箱</label>
            <input type="email" name="email" class="form-input" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">昵称</label>
            <input type="text" name="nickname" class="form-input" value="<?= htmlspecialchars($user['nickname'] ?? '') ?>" placeholder="请输入昵称">
        </div>
        <div class="form-group">
            <label class="form-label">注册时间</label>
            <input type="text" class="form-input" value="<?= !empty($user['created_at']) ? date('Y-m-d H:i:s', $user['created_at']) : '-' ?>" disabled>
        </div>
        <button type="submit" class="btn-primary btn" data-loading="保存中...">
            <svg width="16" height="16"><use href="#i-check"/></svg>
            <span>保存修改</span>
        </button>
    </form>
</div>