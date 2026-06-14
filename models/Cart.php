<?php
/**
 * models/Cart.php
 * Model xử lý giỏ hàng
 */

class Cart
{
    private $conn;
    private $table = 'cart';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Thêm sản phẩm vào giỏ hàng.
     * Nếu sản phẩm đã có trong giỏ -> tăng số lượng (ON DUPLICATE KEY)
     */
    public function add($userId, $productId, $quantity = 1)
    {
        $sql = "INSERT INTO {$this->table} (user_id, product_id, quantity)
                VALUES (:user_id, :product_id, :quantity)
                ON DUPLICATE KEY UPDATE quantity = quantity + :quantity2";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'quantity2' => $quantity
        ]);
    }

    /**
     * Lấy toàn bộ giỏ hàng của 1 user, kèm thông tin sản phẩm
     */
    public function getByUser($userId)
    {
        $sql = "SELECT c.id AS cart_id, c.quantity, p.id AS product_id, p.name, p.slug,
                       COALESCE(p.sale_price, p.price) AS price, p.thumbnail, p.stock
                FROM {$this->table} c
                JOIN products p ON c.product_id = p.id
                WHERE c.user_id = :user_id
                ORDER BY c.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Cập nhật số lượng sản phẩm trong giỏ
     */
    public function updateQuantity($cartId, $userId, $quantity)
    {
        if ($quantity <= 0) {
            return $this->remove($cartId, $userId);
        }
        $sql = "UPDATE {$this->table} SET quantity = :quantity WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['quantity' => $quantity, 'id' => $cartId, 'user_id' => $userId]);
    }

    /**
     * Xóa 1 sản phẩm khỏi giỏ hàng
     */
    public function remove($cartId, $userId)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $cartId, 'user_id' => $userId]);
    }

    /**
     * Xóa toàn bộ giỏ hàng của user (sau khi đặt hàng thành công)
     */
    public function clear($userId)
    {
        $sql = "DELETE FROM {$this->table} WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['user_id' => $userId]);
    }

    /**
     * Tính tổng tiền giỏ hàng
     */
    public function getTotal($userId)
    {
        $items = $this->getByUser($userId);
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    /**
     * Đếm tổng số sản phẩm trong giỏ (hiển thị badge trên navbar)
     */
    public function countItems($userId)
    {
        $sql = "SELECT COALESCE(SUM(quantity), 0) AS total FROM {$this->table} WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return (int)$stmt->fetch()['total'];
    }
}
