<div class="card">
    <?php if (!empty($users)): ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>用户名</th>
                    <th>邮箱</th>
                    <th>余额</th>
                    <th>状态</th>
                    <th>注册时间</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td><?= htmlspecialchars($u['username']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>¥<?= htmlspecialchars($u['balance']) ?></td>
                    <td>
                        <?php if ($u['status'] == 1): ?>
                            <span class="badge badge-success">正常</span>
                        <?php else: ?>
                            <span class="badge badge-danger">禁用</span>
                        <?php endif; ?>
                    </td>
                    <td><?= !empty($u['created_at']) ? date('Y-m-d H:i:s', $u['created_at']) : '-' ?></td>
                    <td>
                        <?php if ($u['status'] == 1): ?>
                        <a href="/admin/updateUserStatus?id=<?= (int)$u['id'] ?>&status=0" class="btn btn-sm" data-ajax data-confirm="确定要禁用此用户吗？">禁用</a>
                        <?php else: ?>
                        <a href="/admin/updateUserStatus?id=<?= (int)$u['id'] ?>&status=1" class="btn btn-sm btn-outline" data-ajax>启用</a>
                        <?php endif; ?>
                    </td>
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
        <svg width="48" height="48"><use href="#i-users"/></svg>
        <p>暂无用户</p>
    </div>
    <?php endif; ?>
</div>