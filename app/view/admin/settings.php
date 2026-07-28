<div class="card" style="max-width: 600px;">
    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
        <div class="feature-icon" style="margin-bottom: 0;">
            <svg width="24" height="24"><use href="#i-settings"/></svg>
        </div>
        <h3 style="margin: 0; font-size: 16px;">系统设置</h3>
    </div>

    <form action="/admin/saveSettings" method="post" data-ajax>
        <div class="form-group">
            <label class="form-label">站点名称</label>
            <input type="text" name="settings[site_name]" class="form-input" value="<?= htmlspecialchars($settings['site_name'] ?? 'QEEFG授权站') ?>">
        </div>
        <div class="form-group">
            <label class="form-label">站点描述</label>
            <input type="text" name="settings[site_description]" class="form-input" value="<?= htmlspecialchars($settings['site_description'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="form-label">全局公告</label>
            <textarea name="settings[global_notice]" class="form-textarea" placeholder="在站点顶部显示的公告内容" style="min-height: 80px;"><?= htmlspecialchars($settings['global_notice'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label class="form-label">备案号</label>
            <input type="text" name="settings[icp]" class="form-input" value="<?= htmlspecialchars($settings['icp'] ?? '') ?>" placeholder="ICP备案号">
        </div>
        <button type="submit" class="btn-primary btn" data-loading="保存中...">
            <svg width="16" height="16"><use href="#i-check"/></svg>
            <span>保存设置</span>
        </button>
    </form>
</div>