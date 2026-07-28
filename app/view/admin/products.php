<div style="display: grid; grid-template-columns: 1fr 400px; gap: 24px; align-items: start;">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="margin: 0; font-size: 16px;">产品列表</h3>
        </div>

        <?php if (!empty($products)): ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>产品名称</th>
                        <th>价格</th>
                        <th>状态</th>
                        <th>创建时间</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr data-product-id="<?= (int)$p['id'] ?>">
                        <td><?= (int)$p['id'] ?></td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td>¥<?= htmlspecialchars($p['price']) ?></td>
                        <td>
                            <?php if ($p['status'] == 1): ?>
                                <span class="badge badge-success">上架</span>
                            <?php else: ?>
                                <span class="badge badge-warning">下架</span>
                            <?php endif; ?>
                        </td>
                        <td><?= !empty($p['created_at']) ? date('Y-m-d H:i:s', $p['created_at']) : '-' ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline btn-edit" data-id="<?= (int)$p['id'] ?>" data-name="<?= htmlspecialchars($p['name']) ?>" data-price="<?= htmlspecialchars($p['price']) ?>" data-desc="<?= htmlspecialchars($p['description'] ?? '') ?>" data-status="<?= (int)$p['status'] ?>">编辑</button>
                            <button class="btn btn-sm btn-danger btn-delete" data-id="<?= (int)$p['id'] ?>">删除</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <svg width="48" height="48"><use href="#i-products"/></svg>
            <p>暂无产品，请添加</p>
        </div>
        <?php endif; ?>
    </div>

    <div class="card" id="productFormCard">
        <h3 style="margin: 0 0 16px; font-size: 16px;" id="formTitle">添加产品</h3>

        <form action="/admin/addProduct" method="post" data-ajax id="productForm">
            <input type="hidden" name="id" id="productId" value="">
            <div class="form-group">
                <label class="form-label">产品名称</label>
                <input type="text" name="name" id="productName" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">价格</label>
                <input type="number" name="price" id="productPrice" class="form-input" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label">描述</label>
                <textarea name="description" id="productDesc" class="form-textarea" placeholder="产品描述信息" style="min-height: 80px;"></textarea>
            </div>
            <div class="form-group" id="statusGroup" style="display: none;">
                <label class="form-label">状态</label>
                <select name="status" id="productStatus" class="form-select">
                    <option value="1">上架</option>
                    <option value="0">下架</option>
                </select>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn-primary btn btn-block" data-loading="保存中..." id="submitBtn">
                    <span>添加产品</span>
                </button>
                <button type="button" class="btn btn-block" id="cancelEdit" style="display: none;">取消</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    var form = document.getElementById('productForm');
    var formTitle = document.getElementById('formTitle');
    var productId = document.getElementById('productId');
    var productName = document.getElementById('productName');
    var productPrice = document.getElementById('productPrice');
    var productDesc = document.getElementById('productDesc');
    var productStatus = document.getElementById('productStatus');
    var statusGroup = document.getElementById('statusGroup');
    var submitBtn = document.getElementById('submitBtn');
    var cancelBtn = document.getElementById('cancelEdit');

    function resetForm(){
        form.action = '/admin/addProduct';
        formTitle.textContent = '添加产品';
        productId.value = '';
        productName.value = '';
        productPrice.value = '';
        productDesc.value = '';
        productStatus.value = '1';
        statusGroup.style.display = 'none';
        submitBtn.querySelector('span').textContent = '添加产品';
        submitBtn.setAttribute('data-loading', '添加中...');
        cancelBtn.style.display = 'none';
    }

    document.querySelectorAll('.btn-edit').forEach(function(btn){
        btn.addEventListener('click', function(){
            form.action = '/admin/editProduct';
            formTitle.textContent = '编辑产品 #' + btn.dataset.id;
            productId.value = btn.dataset.id;
            productName.value = btn.dataset.name;
            productPrice.value = btn.dataset.price;
            productDesc.value = btn.dataset.desc;
            productStatus.value = btn.dataset.status;
            statusGroup.style.display = '';
            submitBtn.querySelector('span').textContent = '保存修改';
            submitBtn.setAttribute('data-loading', '保存中...');
            cancelBtn.style.display = '';
            document.getElementById('productFormCard').scrollIntoView({behavior:'smooth', block:'start'});
        });
    });

    document.querySelectorAll('.btn-delete').forEach(function(btn){
        btn.addEventListener('click', function(){
            if (!confirm('确定要删除此产品吗？此操作不可恢复。')) return;
            var id = btn.dataset.id;
            fetch('/admin/deleteProduct', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json'},
                body: 'id=' + encodeURIComponent(id)
            }).then(function(r){ return r.json(); }).then(function(json){
                if (json.code === 1) {
                    showToast('删除成功', 'success');
                    setTimeout(function(){ location.reload(); }, 600);
                } else {
                    showToast(json.msg || '删除失败', 'error');
                }
            }).catch(function(){ showToast('网络错误', 'error'); });
        });
    });

    cancelBtn.addEventListener('click', resetForm);
});
</script>