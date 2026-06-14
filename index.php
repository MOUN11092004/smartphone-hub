<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Product.php';

$database = new Database();
$pdo = $database->connect();
$productModel = new Product($pdo);

$featured = $productModel->getFeatured(8);
$categories = $productModel->getAllCategories();

$pageTitle = 'Trang chủ';
include __DIR__ . '/views/layouts/header.php';
?>

<!-- HERO BANNER -->
<div class="hero">
    <div class="hero-content">
        <div class="eyebrow">SmartPhone Hub</div>
        <h1>Tìm chiếc điện thoại hoàn hảo cho bạn theo ý muốn</h1>
        <p>So sánh thông số, nhận tư vấn theo ngân sách và nhu cầu, mua sắm dễ dàng với giá tốt nhất.</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="<?= BASE_URL ?>views/products/list.php" class="btn" style="background:white;color:var(--color-primary);">Khám phá sản phẩm</a>
            <a href="<?= BASE_URL ?>views/consult/index.php" class="btn" style="background:rgba(255,255,255,0.15);color:white;border:1.5px solid rgba(255,255,255,0.4);">Nhận tư vấn ngay</a>
        </div>
    </div>
    <div class="hero-visual">
        <div class="phone-mock phone-mock-2"></div>
        <div class="phone-mock"></div>
    </div>
</div>

<!-- CATEGORIES -->
<div class="section">
    <div class="section-header">
        <div>
            <h2>Danh mục nổi bật</h2>
            <p>Chọn theo hãng điện thoại bạn yêu thích</p>
        </div>
    </div>
    <div class="product-grid" style="grid-template-columns:repeat(5,1fr);">
        <?php foreach ($categories as $cat): ?>
            <a href="<?= BASE_URL ?>views/products/list.php?category_id=<?= $cat['id'] ?>" class="product-card" style="text-align:center;padding:24px 12px;">
                <div style="font-size:36px;margin-bottom:8px;">📱</div>
                <div style="font-weight:700;font-family:var(--font-heading);"><?= e($cat['name']) ?></div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- FEATURED PRODUCTS -->
<div class="section">
    <div class="section-header">
        <div>
            <h2>Sản phẩm mới nhất</h2>
            <p>Những mẫu điện thoại được cập nhật gần đây</p>
        </div>
        <a href="<?= BASE_URL ?>views/products/list.php">Xem tất cả &rarr;</a>
    </div>
    <div class="product-grid">
        <?php foreach ($featured as $p): include __DIR__ . '/views/products/_card.php'; endforeach; ?>
    </div>
</div>

<!-- CONSULT CTA -->
<div class="section">
    <div class="hero" style="grid-template-columns:1fr;text-align:center;background:linear-gradient(135deg, #1E293B 0%, #334155 100%);padding:48px;">
        <div class="hero-content" style="margin:0 auto;">
            <div class="eyebrow">🤖 Chưa biết chọn máy nào?</div>
            <h1>Để chúng tôi tư vấn giúp bạn</h1>
            <p style="margin:0 auto 24px;">Chỉ cần chọn ngân sách và nhu cầu sử dụng, hệ thống sẽ gợi ý ngay những mẫu điện thoại phù hợp nhất.</p>
            <a href="<?= BASE_URL ?>views/consult/index.php" class="btn" style="background:white;color:var(--color-primary);margin:0 auto;">Bắt đầu tư vấn</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>
