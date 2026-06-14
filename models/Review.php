<?php
/**
 * models/Review.php
 * Model xử lý đánh giá sản phẩm
 */

class Review
{
    private $conn;
    private $table = 'reviews';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Thêm đánh giá mới (chấm sao 1-5 + bình luận)
     */
    public function add($productId, $userId, $rating, $comment)
    {
        $sql = "INSERT INTO {$this->table} (product_id, user_id, rating, comment)
                VALUES (:product_id, :user_id, :rating, :comment)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'product_id' => $productId,
            'user_id' => $userId,
            'rating' => $rating,
            'comment' => $comment
        ]);
    }

    /**
     * Lấy tất cả đánh giá của 1 sản phẩm, kèm tên người đánh giá
     */
    public function getByProduct($productId)
    {
        $sql = "SELECT r.*, u.full_name FROM {$this->table} r
                JOIN users u ON r.user_id = u.id
                WHERE r.product_id = :product_id
                ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetchAll();
    }

    /**
     * Tính điểm đánh giá trung bình + số lượng đánh giá
     */
    public function getStats($productId)
    {
        $sql = "SELECT ROUND(AVG(rating),1) AS avg_rating, COUNT(*) AS total
                FROM {$this->table} WHERE product_id = :product_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetch();
    }

    /**
     * Kiểm tra user đã mua sản phẩm này chưa (chỉ cho phép review nếu đã mua)
     */
    public function hasPurchased($userId, $productId)
    {
        $sql = "SELECT COUNT(*) AS total FROM order_details od
                JOIN orders o ON od.order_id = o.id
                WHERE o.user_id = :user_id AND od.product_id = :product_id
                  AND o.status = 'completed'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId, 'product_id' => $productId]);
        return $stmt->fetch()['total'] > 0;
    }
}
