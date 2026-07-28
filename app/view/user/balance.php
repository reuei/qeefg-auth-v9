<div class="stat-grid" style="margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="24" height="24"><use href="#i-credit"/></svg>
        </div>
        <div>
            <div class="stat-value">¥<?= htmlspecialchars($user['balance'] ?? '0.00') ?></div>
            <div class="stat-label">当前余额</div>
        </div>
    </div>
</div>

<div class="card">
    <h3 style="margin: 0 0 16px; font-size: 16px;">交易记录</h3>
    <?php if (!empty($logs)): ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>类型</th>
                    <th>金额</th>
                    <th>描述</th>
                    <th>时间</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td>
                        <?php if ($log['type'] === 'buy'): ?>
                            <span class="badge badge-danger">消费</span>
                        <?php elseif ($log['type'] === 'recharge'): ?>
                            <span class="badge badge-success">充值</span>
                        <?php else: ?>
                            <span class="badge"><?= htmlspecialchars($log['type']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="color: <?= (float)$log['amount'] < 0 ? 'var(--danger)' : 'var(--success)' ?>; font-weight: 600;">
                        <?= (float)$log['amount'] < 0 ? '-' : '+' ?>¥<?= htmlspecialchars(abs($log['amount'])) ?>
                    </td>
                    <td><?= htmlspecialchars($log['remark'] ?? '-') ?></td>
                    <td><?= !empty($log['created_at']) ? date('Y-m-d H:i:s', $log['created_at']) : '-' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <svg width="48" height="48"><use href="#i-log"/></svg>
        <p>暂无交易记录</p>
    </div>
    <?php endif; ?>
</div>