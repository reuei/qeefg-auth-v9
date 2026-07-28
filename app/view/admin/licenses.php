<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h3 style="margin: 0; font-size: 16px;">授权列表</h3>
        <button class="btn-primary btn btn-sm" id="genCodeBtn">
            <svg width="14" height="14"><use href="#i-key"/></svg>
            <span>生成授权</span>
        </button>
    </div>

    <?php if (!empty($licenses)): ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>授权码</th>
                    <th>产品</th>
                    <th>用户</th>
                    <th>状态</th>
                    <th>创建时间</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($licenses as $l): ?>
                <tr>
                    <td><?= (int)$l['id'] ?></td>
                    <td style="font-family: monospace; font-size: 13px;"><?= htmlspecialchars($l['license_key']) ?></td>
                    <td><?= htmlspecialchars($l['product_name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($l['username'] ?? '-') ?></td>
                    <td>
                        <?php if ($l['status'] == 1): ?>
                            <span class="badge badge-success">有效</span>
                        <?php else: ?>
                            <span class="badge badge-danger">已失效</span>
                        <?php endif; ?>
                    </td>
                    <td><?= !empty($l['created_at']) ? date('Y-m-d H:i:s', $l['created_at']) : '-' ?></td>
                    <td>
                        <?php if ($l['status'] == 1): ?>
                        <button class="btn btn-sm btn-toggle-status" data-id="<?= (int)$l['id'] ?>" data-status="0">禁用</button>
                        <?php else: ?>
                        <button class="btn btn-sm btn-outline btn-toggle-status" data-id="<?= (int)$l['id'] ?>" data-status="1">启用</button>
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
        <svg width="48" height="48"><use href="#i-key"/></svg>
        <p>暂无授权记录</p>
    </div>
    <?php endif; ?>
</div>

<div class="card" id="genFormCard" style="margin-top: 24px; display: none;">
    <h3 style="margin: 0 0 16px; font-size: 16px;">生成授权码</h3>
    <form action="/admin/createFeatureCode" method="post" data-ajax id="genForm">
        <div class="form-group">
            <label class="form-label">选择产品</label>
            <select name="product_id" class="form-select" required>
                <option value="">请选择产品</option>
                <?php foreach ($products as $p): ?>
                <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">指定用户（可选）</label>
            <input type="number" name="user_id" class="form-input" placeholder="用户ID，留空为不绑定用户" min="0">
        </div>
        <button type="submit" class="btn-primary btn" data-loading="生成中...">
            <svg width="16" height="16"><use href="#i-key"/></svg>
            <span>生成</span>
        </button>
    </form>
    <div id="genResult" style="margin-top: 16px; display: none;">
        <div style="background: var(--bg-tertiary); padding: 16px; border-radius: 4px;">
            <p style="margin: 0 0 8px; font-weight: 600;">生成结果：</p>
            <div style="font-family: monospace; font-size: 13px; margin-bottom: 4px;">授权码：<span id="resultKey"></span></div>
            <div style="font-family: monospace; font-size: 13px;">特征码：<span id="resultCode"></span></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    var genBtn = document.getElementById('genCodeBtn');
    var genCard = document.getElementById('genFormCard');
    var genForm = document.getElementById('genForm');
    var genResult = document.getElementById('genResult');

    genBtn.addEventListener('click', function(){
        genCard.style.display = genCard.style.display === 'none' ? '' : 'none';
    });

    document.querySelectorAll('.btn-toggle-status').forEach(function(btn){
        btn.addEventListener('click', function(){
            var id = btn.dataset.id;
            var status = btn.dataset.status;
            fetch('/admin/updateFeatureCodeStatus', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json'},
                body: 'id=' + encodeURIComponent(id) + '&status=' + encodeURIComponent(status)
            }).then(function(r){ return r.json(); }).then(function(json){
                if (json.code === 1) {
                    showToast('操作成功', 'success');
                    setTimeout(function(){ location.reload(); }, 600);
                } else {
                    showToast(json.msg || '操作失败', 'error');
                }
            }).catch(function(){ showToast('网络错误', 'error'); });
        });
    });

    genForm.addEventListener('submit', function(e){
        e.preventDefault();
        var btn = genForm.querySelector('button[type=submit]');
        btn.disabled = true;
        btn.textContent = '生成中...';

        var data = new FormData(genForm);
        fetch(genForm.action, {
            method: 'POST',
            body: data,
            headers: {'Accept': 'application/json'}
        }).then(function(r){ return r.json(); }).then(function(json){
            if (json.code === 1) {
                document.getElementById('resultKey').textContent = json.data.license_key;
                document.getElementById('resultCode').textContent = json.data.feature_code;
                genResult.style.display = '';
                showToast('生成成功', 'success');
            } else {
                showToast(json.msg || '生成失败', 'error');
            }
        }).catch(function(){ showToast('网络错误', 'error'); })
        .finally(function(){
            btn.disabled = false;
            btn.innerHTML = '<svg width="16" height="16"><use href="#i-key"/></svg><span>生成</span>';
        });
    });
});
</script>