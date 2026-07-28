<div class="card">
    <?php if (!empty($orders)): ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>订单号</th>
                    <th>产品名称</th>
                    <th>支付金额</th>
                    <th>状态</th>
                    <th>购买时间</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['order_no']) ?></td>
                    <td><?= htmlspecialchars($order['product_name']) ?></td>
                    <td>¥<?= htmlspecialchars($order['price']) ?></td>
                    <td>
                        <span class="badge badge-success">已完成</span>
                    </td>
                    <td><?= !empty($order['created_at']) ? date('Y-m-d H:i:s', $order['created_at']) : '-' ?></td>
                    <td>
                        <?php if (!empty($order['download_file'])): ?>
                        <a href="/download?id=<?= (int)$order['id'] ?>" class="btn-primary btn btn-sm">
                            <svg width="14" height="14"><use href="#i-download"/></svg>
                            <span>下载</span>
                        </a>
                        <?php else: ?>
                        <span class="badge">暂无文件</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <svg width="48" height="48"><use href="#i-box"/></svg>
        <p>暂无已购买的产品</p>
        <a href="/user/products" class="btn-primary btn btn-sm" style="margin-top: 12px;">去购买</a>
    </div>
    <?php endif; ?>
</div>