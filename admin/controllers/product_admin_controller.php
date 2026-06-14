<?php
/**
 * admin/controllers/product_admin_controller.php
 * Xử lý: thêm, sửa, xóa sản phẩm (chỉ admin)
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Product.php';

requireAdmin();

$database = new Database();
$pdo = $database->connect();
$productModel = new Product($pdo);

$action = $_GET['action'] ?? '';

/**
 * Tạo slug tự động từ tên sản phẩm
 */
function generateSlug($string)
{
    $string = strtolower(trim($string));
    // Chuyển ký tự có dấu tiếng Việt thành không dấu (cơ bản)
    $string = preg_replace('/[áàảãạăắằẳẵặâấầẩẫậ]/u', 'a', $string);
    $string = preg_replace('/[éèẻẽẹêếềểễệ]/u', 'e', $string);
    $string = preg_replace('/[íìỉĩị]/u', 'i', $string);
    $string = preg_replace('/[óòỏõọôốồổỗộơớờởỡợ]/u', 'o', $string);
    $string = preg_replace('/[úùủũụưứừửữự]/u', 'u', $string);
    $string = preg_replace('/[ýỳỷỹỵ]/u', 'y', $string);
    $string = preg_replace('/đ/u', 'd', $string);
    $string = preg_replace('/[^a-z0-9]+/', '-', $string);
    $string = trim($string, '-');
    return $string . '-' . substr(md5(microtime()), 0, 5); // thêm hậu tố tránh trùng slug
}

/**
 * Xử lý upload ảnh thumbnail
 */
function handleThumbnailUpload($file)
{
    if (empty($file['name'])) {
        return null;
    }
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt)) {
        return null;
    }

    $newName = 'product_' . time() . '_' . substr(md5(uniqid()), 0, 8) . '.' . $ext;
    $targetPath = __DIR__ . '/../../uploads/products/' . $newName;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $newName;
    }
    return null;
}

switch ($action) {

    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');

            if (empty($name)) {
                redirectWithMessage(BASE_URL . 'admin/products.php?action=add', 'Tên sản phẩm không được để trống.', 'error');
            }

            $thumbnail = handleThumbnailUpload($_FILES['thumbnail'] ?? []);

            $data = [
                'category_id' => (int)$_POST['category_id'],
                'name' => $name,
                'slug' => generateSlug($name),
                'description' => trim($_POST['description'] ?? ''),
                'price' => (float)$_POST['price'],
                'sale_price' => !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null,
                'stock' => (int)$_POST['stock'],
                'cpu' => trim($_POST['cpu'] ?? ''),
                'ram' => trim($_POST['ram'] ?? ''),
                'storage' => trim($_POST['storage'] ?? ''),
                'camera' => trim($_POST['camera'] ?? ''),
                'battery' => trim($_POST['battery'] ?? ''),
                'screen' => trim($_POST['screen'] ?? ''),
                'os' => trim($_POST['os'] ?? ''),
                'usage_tags' => trim($_POST['usage_tags'] ?? ''),
                'thumbnail' => $thumbnail
            ];

            $productModel->create($data);
            redirectWithMessage(BASE_URL . 'admin/products.php', 'Thêm sản phẩm thành công.', 'success');
        }
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['id'];
            $name = trim($_POST['name'] ?? '');

            if (empty($name)) {
                redirectWithMessage(BASE_URL . 'admin/products.php?action=edit&id=' . $id, 'Tên sản phẩm không được để trống.', 'error');
            }

            $existing = $productModel->getById($id);
            $slug = $existing['slug']; // giữ slug cũ khi sửa

            $thumbnail = handleThumbnailUpload($_FILES['thumbnail'] ?? []);

            $data = [
                'category_id' => (int)$_POST['category_id'],
                'name' => $name,
                'slug' => $slug,
                'description' => trim($_POST['description'] ?? ''),
                'price' => (float)$_POST['price'],
                'sale_price' => !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null,
                'stock' => (int)$_POST['stock'],
                'cpu' => trim($_POST['cpu'] ?? ''),
                'ram' => trim($_POST['ram'] ?? ''),
                'storage' => trim($_POST['storage'] ?? ''),
                'camera' => trim($_POST['camera'] ?? ''),
                'battery' => trim($_POST['battery'] ?? ''),
                'screen' => trim($_POST['screen'] ?? ''),
                'os' => trim($_POST['os'] ?? ''),
                'usage_tags' => trim($_POST['usage_tags'] ?? '')
            ];

            if ($thumbnail) {
                $data['thumbnail'] = $thumbnail;
            }

            $productModel->update($id, $data);
            redirectWithMessage(BASE_URL . 'admin/products.php', 'Cập nhật sản phẩm thành công.', 'success');
        }
        break;

    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        $productModel->delete($id);
        redirectWithMessage(BASE_URL . 'admin/products.php', 'Đã xóa sản phẩm.', 'success');
        break;

    default:
        header('Location: ' . BASE_URL . 'admin/products.php');
        exit;
}
