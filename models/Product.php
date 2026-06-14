<?php
/**
 * models/Product.php
 * Model xử lý dữ liệu sản phẩm điện thoại
 */

class Product
{
    private $conn;
    private $table = 'products';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Lấy danh sách sản phẩm có hỗ trợ:
     * - tìm kiếm theo tên (search)
     * - lọc theo hãng (category_id)
     * - lọc theo khoảng giá (min_price, max_price)
     * - sắp xếp theo giá (sort: price_asc / price_desc)
     */
    public function getAll($filters = [])
    {
        $sql = "SELECT p.*, c.name AS category_name,
                       (SELECT ROUND(AVG(rating),1) FROM reviews r WHERE r.product_id = p.id) AS avg_rating,
                       (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS review_count
                FROM {$this->table} p
                JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'active'";

        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND p.name LIKE :search";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = $filters['category_id'];
        }

        if (!empty($filters['min_price'])) {
            $sql .= " AND COALESCE(p.sale_price, p.price) >= :min_price";
            $params['min_price'] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= " AND COALESCE(p.sale_price, p.price) <= :max_price";
            $params['max_price'] = $filters['max_price'];
        }

        // Sắp xếp
        if (!empty($filters['sort']) && $filters['sort'] === 'price_asc') {
            $sql .= " ORDER BY COALESCE(p.sale_price, p.price) ASC";
        } elseif (!empty($filters['sort']) && $filters['sort'] === 'price_desc') {
            $sql .= " ORDER BY COALESCE(p.sale_price, p.price) DESC";
        } else {
            $sql .= " ORDER BY p.id DESC";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Lấy chi tiết 1 sản phẩm theo slug
     */
    public function getBySlug($slug)
    {
        $sql = "SELECT p.*, c.name AS category_name,
                       (SELECT ROUND(AVG(rating),1) FROM reviews r WHERE r.product_id = p.id) AS avg_rating,
                       (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS review_count
                FROM {$this->table} p
                JOIN categories c ON p.category_id = c.id
                WHERE p.slug = :slug LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }

    /**
     * Lấy chi tiết 1 sản phẩm theo ID
     */
    public function getById($id)
    {
        $sql = "SELECT p.*, c.name AS category_name FROM {$this->table} p
                JOIN categories c ON p.category_id = c.id
                WHERE p.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Lấy ảnh phụ của sản phẩm
     */
    public function getImages($productId)
    {
        $sql = "SELECT * FROM product_images WHERE product_id = :id ORDER BY sort_order ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $productId]);
        return $stmt->fetchAll();
    }

    /**
     * Sản phẩm nổi bật / mới nhất cho trang chủ
     */
    public function getFeatured($limit = 8)
    {
        $sql = "SELECT p.*, c.name AS category_name,
                       (SELECT ROUND(AVG(rating),1) FROM reviews r WHERE r.product_id = p.id) AS avg_rating
                FROM {$this->table} p
                JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'active'
                ORDER BY p.id DESC LIMIT " . (int)$limit;
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Chức năng TƯ VẤN: tìm sản phẩm theo ngân sách + nhu cầu sử dụng
     * usageTag: gaming | camera | pin_trau | van_phong | cao_cap
     */
    public function consult($budget, $usageTag)
    {
        $sql = "SELECT p.*, c.name AS category_name,
                       (SELECT ROUND(AVG(rating),1) FROM reviews r WHERE r.product_id = p.id) AS avg_rating
                FROM {$this->table} p
                JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'active'
                  AND COALESCE(p.sale_price, p.price) <= :budget
                  AND p.usage_tags LIKE :tag
                ORDER BY COALESCE(p.sale_price, p.price) DESC
                LIMIT 6";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'budget' => $budget,
            'tag' => '%' . $usageTag . '%'
        ]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy 2 sản phẩm để so sánh theo ID
     */
    public function getForCompare($id1, $id2)
    {
        $sql = "SELECT p.*, c.name AS category_name FROM {$this->table} p
                JOIN categories c ON p.category_id = c.id
                WHERE p.id IN (:id1, :id2)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id1' => $id1, 'id2' => $id2]);
        return $stmt->fetchAll();
    }

    /* ============ DÙNG CHO ADMIN (CRUD) ============ */

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table}
                (category_id, name, slug, description, price, sale_price, stock, cpu, ram, storage, camera, battery, screen, os, usage_tags, thumbnail)
                VALUES
                (:category_id, :name, :slug, :description, :price, :sale_price, :stock, :cpu, :ram, :storage, :camera, :battery, :screen, :os, :usage_tags, :thumbnail)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($id, $data)
    {
        $data['id'] = $id;
        $sql = "UPDATE {$this->table} SET
                category_id = :category_id, name = :name, slug = :slug, description = :description,
                price = :price, sale_price = :sale_price, stock = :stock, cpu = :cpu, ram = :ram,
                storage = :storage, camera = :camera, battery = :battery, screen = :screen, os = :os,
                usage_tags = :usage_tags";
        if (!empty($data['thumbnail'])) {
            $sql .= ", thumbnail = :thumbnail";
        }
        $sql .= " WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getAllCategories()
    {
        $stmt = $this->conn->prepare("SELECT * FROM categories ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
