<?php if (!empty($products)): ?>
<div class="product-grid">
    <?php foreach ($products as $product): ?>
    <div class="product-card">
        <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
        <p class="product-desc"><?= htmlspecialchars($product['description'] ?? '暂无描述') ?></p>
        <div class="product-footer">
            <span class="product-price">¥<?= htmlspecialchars($product['price']) ?></span>
            <form action="/user/buyProduct" method="post" data-ajax style="margin: 0;">
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                <button type="submit" class="btn-primary btn btn-sm" data-loading="购买中...">
                    <svg width="14" height="14"><use href="#i-cart"/></svg>
                    <span>立即购买</span>
                </button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="empty-state">
    <svg width="48" height="48"><use href="#i-box"/></svg>
    <p>暂无产品可供购买</p>
</div>
<?php endif; ?>