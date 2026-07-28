<section class="container" style="padding: 40px 20px;">
    <div class="auth-container" style="min-height: auto; display: block; padding: 0;">
        <div class="auth-card" style="max-width: 600px; margin: 0 auto;">
            <div class="auth-icon">
                <svg width="32" height="32"><use href="#i-key"/></svg>
            </div>
            <h2 class="auth-title">授权码查询</h2>
            <p class="auth-desc">输入授权码查询详细信息</p>

            <form method="get" action="/license-query" class="data-ajax" id="queryForm">
                <div class="form-group">
                    <label class="form-label">授权码</label>
                    <input type="text" name="key" class="form-input" placeholder="请输入授权码，如：XXXX-XXXX-XXXX-XXXX" required value="<?= htmlspecialchars($queryKey ?? '') ?>">
                </div>
                <button type="submit" class="btn-primary btn btn-block">
                    <svg width="16" height="16"><use href="#i-key"/></svg>
                <span>查询</span>
                </button>
            </form>

            <?php if (!empty($license)): ?>
            <div class="card" style="margin-top: 24px;">
                <h3 style="margin: 0 0 16px; font-size: 16px;">查询结果</h3>
                <table class="table" style="margin: 0;">
                    <tr>
                        <th style="width: 120px;">授权码</th>
                        <td><?= htmlspecialchars($license['license_key']) ?></td>
                    </tr>
                    <tr>
                        <th>产品名称</th>
                        <td><?= htmlspecialchars($license['product_name'] ?? '未知产品') ?></td>
                    </tr>
                    <tr>
                        <th>状态</th>
                        <td>
                            <?php if ($license['status'] == 1): ?>
                                <span class="badge badge-success">有效</span>
                            <?php else: ?>
                                <span class="badge badge-danger">已失效</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>创建时间</th>
                        <td><?= !empty($license['created_at']) ? date('Y-m-d H:i:s', $license['created_at']) : '-' ?></td>
                    </tr>
                </table>
            </div>
            <?php elseif (!empty($queryKey)): ?>
            <div class="empty-state" style="margin-top: 24px;">
                <svg width="48" height="48"><use href="#i-info"/></svg>
                <p>未找到该授权码信息</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>