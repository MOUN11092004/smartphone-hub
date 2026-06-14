<?php
/**
 * views/products/_card.php
 * Partial hiển thị 1 thẻ sản phẩm (product card)
 * Biến đầu vào: $p (mảng thông tin sản phẩm)
 */
$hasSale = !empty($p['sale_price']) && $p['sale_price'] < $p['price'];
$displayPrice = $hasSale ? $p['sale_price'] : $p['price'];
?>
<div class="product-card">
    <?php if ($hasSale): ?>
        <span class="badge-sale">SALE</span>
    <?php endif; ?>

    <a href="<?= BASE_URL ?>views/products/detail.php?slug=<?= e($p['slug']) ?>">
        <div class="product-card-image">
            <?php if (!empty($p['thumbnail'])): ?>
                <img src="<?= BASE_URL ?>uploads/products/<?= e($p['thumbnail']) ?>" alt="<?= e($p['name']) ?>"
                     onerror="this.parentElement.innerHTML='<span class=\'placeholder-icon\'>📱</span>'">
            <?php else: ?>
                <span class="placeholder-icon">📱</span>
            <?php endif; ?>
        </div>
    </a>

    <div class="product-card-body">
        <span class="product-card-category"><?= e($p['category_name']) ?></span>
        <a href="<?= BASE_URL ?>views/products/detail.php?slug=<?= e($p['slug']) ?>">
            <h3 class="product-card-title"><?= e($p['name']) ?></h3>
        </a>

        <?php if (!empty($p['avg_rating'])): ?>
            <div class="product-card-rating">
                ⭐ <?= $p['avg_rating'] ?> <span class="count">(<?= $p['review_count'] ?? 0 ?> đánh giá)</span>
            </div>
        <?php endif; ?>

        <div class="product-card-price">
            <span class="price-current"><?= formatPrice($displayPrice) ?></span>
            <?php if ($hasSale): ?>
                <span class="price-original"><?= formatPrice($p['price']) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="product-card-footer">
        <a href="<?= BASE_URL ?>views/products/detail.php?slug=<?= e($p['slug']) ?>" class="btn btn-outline">Xem chi tiết</a>
        <?php if (isLoggedIn()): ?>
            <form action="<?= BASE_URL ?>controllers/cart_controller.php?action=add" method="POST" style="flex:1;">
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                <button type="submit" class="btn btn-primary btn-block">Thêm vào giỏ</button>
            </form>
        <?php else: ?>
            <a href="<?= BASE_URL ?>views/user/login.php" class="btn btn-primary">Đăng nhập</a>
        <?php endif; ?>
    </div>
</div>
