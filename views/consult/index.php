<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Product.php';

$database = new Database();
$pdo = $database->connect();
$productModel = new Product($pdo);

$results = [];
$submitted = false;

$budget = $_GET['budget'] ?? '';
$usage = $_GET['usage'] ?? '';

if (!empty($budget) && !empty($usage)) {
    $submitted = true;
    $results = $productModel->consult((int)$budget, $usage);
}

// Danh sách nhu cầu sử dụng
$usageOptions = [
    'gaming' => '🎮 Chơi game',
    'camera' => '📷 Chụp ảnh / quay video',
    'pin_trau' => '🔋 Pin trâu, dùng cả ngày',
    'van_phong' => '💼 Học tập / văn phòng',
    'cao_cap' => '✨ Trải nghiệm cao cấp'
];

$pageTitle = 'Tư vấn chọn điện thoại';
include __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h1>🤖 Tư vấn chọn điện thoại phù hợp</h1>
    <p>Chọn ngân sách và nhu cầu sử dụng, hệ thống sẽ gợi ý điện thoại phù hợp nhất với bạn.</p>
</div>

<div class="consult-box">
    <form action="<?= BASE_URL ?>views/consult/index.php" method="GET">
        <div class="consult-form-grid">
            <div class="form-group" style="margin-bottom:0;">
                <label for="budget">Ngân sách của bạn (VNĐ)</label>
                <select name="budget" id="budget" class="form-control" required>
                    <option value="">-- Chọn ngân sách --</option>
                    <option value="7000000" <?= $budget == '7000000' ? 'selected' : '' ?>>Dưới 7 triệu</option>
                    <option value="10000000" <?= $budget == '10000000' ? 'selected' : '' ?>>Dưới 10 triệu</option>
                    <option value="15000000" <?= $budget == '15000000' ? 'selected' : '' ?>>Dưới 15 triệu</option>
                    <option value="20000000" <?= $budget == '20000000' ? 'selected' : '' ?>>Dưới 20 triệu</option>
                    <option value="30000000" <?= $budget == '30000000' ? 'selected' : '' ?>>Dưới 30 triệu</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label for="usage">Nhu cầu sử dụng chính</label>
                <select name="usage" id="usage" class="form-control" required>
                    <option value="">-- Chọn nhu cầu --</option>
                    <?php foreach ($usageOptions as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $usage === $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Gợi ý ngay</button>
        </div>
    </form>
</div>

<?php if ($submitted): ?>
    <div class="section-header">
        <div>
            <h2>Kết quả gợi ý</h2>
            <p>Dựa trên ngân sách dưới <?= formatPrice($budget) ?> và nhu cầu "<?= e($usageOptions[$usage] ?? $usage) ?>"</p>
        </div>
    </div>

    <?php if (empty($results)): ?>
        <div class="empty-state">
            <div class="icon">🔍</div>
            <h3>Không tìm thấy sản phẩm phù hợp</h3>
            <p>Hãy thử tăng ngân sách hoặc chọn nhu cầu khác.</p>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($results as $p): include __DIR__ . '/../products/_card.php'; endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
