<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Review.php';

$database = new Database();
$pdo = $database->connect();
$productModel = new Product($pdo);
$reviewModel = new Review($pdo);

$slug = $_GET['slug'] ?? '';
$product = $productModel->getBySlug($slug);

if (!$product) {
    redirectWithMessage(BASE_URL . 'views/products/list.php', 'Sản phẩm không tồn tại.', 'error');
}

$images = $productModel->getImages($product['id']);
$reviews = $reviewModel->getByProduct($product['id']);
$reviewStats = $reviewModel->getStats($product['id']);

$hasSale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
$displayPrice = $hasSale ? $product['sale_price'] : $product['price'];

$pageTitle = $product['name'];
include __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <a href="<?= BASE_URL ?>views/products/list.php" style="color:var(--color-gray);font-size:14px;">&larr; Quay lại danh sách</a>
</div>

<div class="product-detail">
    <!-- Gallery -->
    <div class="product-detail-gallery">
        <div class="main-image" id="mainImage">
            <?php if (!empty($product['thumbnail'])): ?>
                <img src="<?= BASE_URL ?>uploads/products/<?= e($product['thumbnail']) ?>" alt="<?= e($product['name']) ?>"
                     onerror="this.parentElement.innerHTML='📱'">
            <?php else: ?>
                📱
            <?php endif; ?>
        </div>
        <?php if (!empty($images)): ?>
            <div class="thumb-row">
                <div class="thumb active" onclick="changeMainImage('<?= BASE_URL ?>uploads/products/<?= e($product['thumbnail']) ?>', this)">
                    <img src="<?= BASE_URL ?>uploads/products/<?= e($product['thumbnail']) ?>" alt="" onerror="this.style.display='none'">
                </div>
                <?php foreach ($images as $img): ?>
                    <div class="thumb" onclick="changeMainImage('<?= BASE_URL ?>uploads/products/<?= e($img['image_path']) ?>', this)">
                        <img src="<?= BASE_URL ?>uploads/products/<?= e($img['image_path']) ?>" alt="" onerror="this.style.display='none'">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Info -->
    <div class="product-detail-info">
        <span class="category-tag"><?= e($product['category_name']) ?></span>
        <h1><?= e($product['name']) ?></h1>

        <?php if ($reviewStats['total'] > 0): ?>
            <div class="product-card-rating">
                <span class="stars"><?= str_repeat('⭐', round($reviewStats['avg_rating'])) ?></span>
                <?= $reviewStats['avg_rating'] ?>/5 (<?= $reviewStats['total'] ?> đánh giá)
            </div>
        <?php endif; ?>

        <div class="price-block">
            <span class="price-current"><?= formatPrice($displayPrice) ?></span>
            <?php if ($hasSale): ?>
                <span class="price-original"><?= formatPrice($product['price']) ?></span>
            <?php endif; ?>
        </div>

        <p><?= e($product['description']) ?></p>

        <div class="spec-list">
            <div class="spec-item"><span class="spec-label">CPU</span><span class="spec-value"><?= e($product['cpu']) ?></span></div>
            <div class="spec-item"><span class="spec-label">RAM</span><span class="spec-value"><?= e($product['ram']) ?></span></div>
            <div class="spec-item"><span class="spec-label">Bộ nhớ</span><span class="spec-value"><?= e($product['storage']) ?></span></div>
            <div class="spec-item"><span class="spec-label">Camera</span><span class="spec-value"><?= e($product['camera']) ?></span></div>
            <div class="spec-item"><span class="spec-label">Pin</span><span class="spec-value"><?= e($product['battery']) ?></span></div>
            <div class="spec-item"><span class="spec-label">Màn hình</span><span class="spec-value"><?= e($product['screen']) ?></span></div>
            <div class="spec-item"><span class="spec-label">Hệ điều hành</span><span class="spec-value"><?= e($product['os']) ?></span></div>
            <div class="spec-item"><span class="spec-label">Tình trạng</span><span class="spec-value"><?= $product['stock'] > 0 ? 'Còn ' . $product['stock'] . ' sản phẩm' : 'Hết hàng' ?></span></div>
        </div>

        <?php if (isLoggedIn() && $product['stock'] > 0): ?>
            <form action="<?= BASE_URL ?>controllers/cart_controller.php?action=add" method="POST">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <label style="font-weight:600;font-size:14px;display:block;margin-bottom:8px;">Số lượng</label>
                <div class="qty-selector">
                    <button type="button" onclick="changeQty(-1)">-</button>
                    <input type="number" name="quantity" id="qtyInput" value="1" min="1" max="<?= $product['stock'] ?>">
                    <button type="button" onclick="changeQty(1)">+</button>
                </div>
                <div class="detail-actions">
                    <button type="submit" class="btn btn-primary">🛒 Thêm vào giỏ hàng</button>
                    <a href="<?= BASE_URL ?>views/compare/index.php?id1=<?= $product['id'] ?>" class="btn btn-outline">So sánh sản phẩm này</a>
                </div>
            </form>
        <?php elseif (!isLoggedIn()): ?>
            <a href="<?= BASE_URL ?>views/user/login.php" class="btn btn-primary">Đăng nhập để mua hàng</a>
        <?php else: ?>
            <button class="btn btn-secondary" disabled>Hết hàng</button>
        <?php endif; ?>
    </div>
</div>

<!-- REVIEWS -->
<div class="section">
    <div class="section-header">
        <div>
            <h2>Đánh giá sản phẩm</h2>
            <p><?= $reviewStats['total'] ?> đánh giá - Trung bình <?= $reviewStats['avg_rating'] ?? 0 ?>/5 ⭐</p>
        </div>
    </div>

    <div class="form-card" style="max-width:100%;margin:0 0 24px;">
        <?php if (isLoggedIn()): ?>
            <h3 style="margin-bottom:16px;">Viết đánh giá của bạn</h3>
            <form action="<?= BASE_URL ?>controllers/review_controller.php?action=add" method="POST">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                <div class="form-group">
                    <label>Chấm sao</label>
                    <div class="rating-input" id="ratingInput">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="star" data-value="<?= $i ?>" onclick="setRating(<?= $i ?>)">★</span>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="rating" id="ratingValue" value="5" required>
                </div>

                <div class="form-group">
                    <label for="comment">Bình luận</label>
                    <textarea name="comment" id="comment" class="form-control" placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm..." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
            </form>
        <?php else: ?>
            <p><a href="<?= BASE_URL ?>views/user/login.php" style="color:var(--color-primary);font-weight:600;">Đăng nhập</a> để viết đánh giá.</p>
        <?php endif; ?>
    </div>

    <div class="table-wrap" style="padding: 8px 20px;">
        <?php if (empty($reviews)): ?>
            <div class="empty-state">
                <div class="icon">💬</div>
                <p>Chưa có đánh giá nào cho sản phẩm này.</p>
            </div>
        <?php else: ?>
            <?php foreach ($reviews as $r): ?>
                <div class="review-item">
                    <div style="display:flex;justify-content:space-between;">
                        <span class="review-author"><?= e($r['full_name']) ?></span>
                        <span class="review-date"><?= date('d/m/Y', strtotime($r['created_at'])) ?></span>
                    </div>
                    <div class="stars"><?= str_repeat('★', $r['rating']) . str_repeat('☆', 5 - $r['rating']) ?></div>
                    <p style="margin-top:6px;"><?= e($r['comment']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function changeMainImage(src, el) {
    document.getElementById('mainImage').innerHTML = '<img src="' + src + '" alt="">';
    document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}

function changeQty(delta) {
    const input = document.getElementById('qtyInput');
    let val = parseInt(input.value) + delta;
    const max = parseInt(input.max);
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
}

function setRating(value) {
    document.getElementById('ratingValue').value = value;
    document.querySelectorAll('#ratingInput .star').forEach(star => {
        star.classList.toggle('active', star.dataset.value <= value);
    });
}
// Set default rating display = 5
document.addEventListener('DOMContentLoaded', () => setRating(5));
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
