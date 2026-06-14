<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

requireAdmin();

$database = new Database();
$pdo = $database->connect();
$userModel = new User($pdo);

$users = $userModel->getAll();

$pageTitle = 'Quản lý người dùng';
include __DIR__ . '/views/_header.php';
?>

<div class="page-header">
    <h1>👤 Quản lý người dùng</h1>
    <p>Tổng số: <?= count($users) ?> người dùng</p>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Quyền</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td>#<?= $u['id'] ?></td>
                    <td><?= e($u['full_name']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['phone'] ?? '-') ?></td>
                    <td>
                        <span class="status <?= $u['role'] === 'admin' ? 'status-confirmed' : 'status-pending' ?>">
                            <?= $u['role'] === 'admin' ? 'Quản trị' : 'Khách hàng' ?>
                        </span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                    <td style="display:flex;gap:8px;">
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                            <a href="<?= BASE_URL ?>admin/controllers/user_admin_controller.php?action=toggle_role&id=<?= $u['id'] ?>"
                               class="btn btn-outline btn-sm" onclick="return confirm('Thay đổi quyền của người dùng này?')">
                                <?= $u['role'] === 'admin' ? 'Hạ quyền' : 'Cấp quyền Admin' ?>
                            </a>
                            <a href="<?= BASE_URL ?>admin/controllers/user_admin_controller.php?action=delete&id=<?= $u['id'] ?>"
                               class="btn btn-danger btn-sm" onclick="return confirm('Xóa người dùng này?')">Xóa</a>
                        <?php else: ?>
                            <span style="font-size:12px;color:var(--color-gray);">Tài khoản hiện tại</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/views/_footer.php'; ?>
