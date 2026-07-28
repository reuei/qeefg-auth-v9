<div class="card">
    <?php if (!empty($orders)): ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>订单号</th>
                    <th>用户</th>
                    <th>产品</th>
                    <th>金额</th>
                    <th>状态</th>
                    <th>创建时间</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td style="font-family: monospace;"><?= htmlspecialchars($o['order_no']) ?></td>
                    <td><?= htmlspecialchars($o['username'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($o['product_name'] ?? '-') ?></td>
                    <td>¥<?= htmlspecialchars($o['price']) ?></td>
                    <td>
                        <?php if ($o['status'] == 2): ?>
                            <span class="badge badge-success">已完成</span>
                        <?php elseif ($o['status'] == 1): ?>
                            <span class="badge badge-warning">待处理</span>
                        <?php else: ?>
                            <span class="badge badge-danger">已取消</span>
                        <?php endif; ?>
                    </td>
                    <td><?= !empty($o['created_at']) ? date('Y-m-d H:i:s', $o['created_at']) : '-' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($pagination) && $pagination['totalPages'] > 1): ?>
    <div class="pagination">
        <?php if ($pagination['page'] > 1): ?>
        <a class="page-link" href="?page=<?= $pagination['page'] - 1 ?>">上一页</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
        <a class="page-link<?= $i == $pagination['page'] ? ' active' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($pagination['page'] < $pagination['totalPages']): ?>
        <a class="page-link" href="?page=<?= $pagination['page'] + 1 ?>">下一页</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php else: ?>
    <div class="empty-state">
        <svg width="48" height="48"><use href="#i-orders"/></svg>
        <p>暂无订单记录</p>
    </div>
    <?php endif; ?>
</div>