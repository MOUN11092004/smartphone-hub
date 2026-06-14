<?php
/**
 * models/Order.php
 * Model xử lý đơn hàng
 */

class Order
{
    private $conn;
    private $table = 'orders';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Tạo đơn hàng mới từ giỏ hàng (transaction để đảm bảo toàn vẹn dữ liệu)
     */
    public function create($userId, $fullName, $phone, $address, $note, $paymentMethod, $cartItems)
    {
        try {
            $this->conn->beginTransaction();

            // Tính tổng tiền
            $total = 0;
            foreach ($cartItems as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            // 1. Tạo đơn hàng
            $sql = "INSERT INTO {$this->table} (user_id, full_name, phone, address, note, total_amount, payment_method, status)
                    VALUES (:user_id, :full_name, :phone, :address, :note, :total, :payment_method, 'pending')";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                'user_id' => $userId,
                'full_name' => $fullName,
                'phone' => $phone,
                'address' => $address,
                'note' => $note,
                'total' => $total,
                'payment_method' => $paymentMethod
            ]);
            $orderId = $this->conn->lastInsertId();

            // 2. Thêm chi tiết đơn hàng + trừ stock
            $sqlDetail = "INSERT INTO order_details (order_id, product_id, product_name, price, quantity, subtotal)
                          VALUES (:order_id, :product_id, :product_name, :price, :quantity, :subtotal)";
            $stmtDetail = $this->conn->prepare($sqlDetail);

            $sqlStock = "UPDATE products SET stock = stock - :qty WHERE id = :id AND stock >= :qty2";
            $stmtStock = $this->conn->prepare($sqlStock);

            foreach ($cartItems as $item) {
                $stmtDetail->execute([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity']
                ]);

                $stmtStock->execute([
                    'qty' => $item['quantity'],
                    'id' => $item['product_id'],
                    'qty2' => $item['quantity']
                ]);
            }

            // 3. Xóa giỏ hàng
            $stmtClear = $this->conn->prepare("DELETE FROM cart WHERE user_id = :user_id");
            $stmtClear->execute(['user_id' => $userId]);

            $this->conn->commit();
            return ['success' => true, 'order_id' => $orderId];
        } catch (Exception $e) {
            $this->conn->rollBack();
            return ['success' => false, 'message' => 'Đặt hàng thất bại: ' . $e->getMessage()];
        }
    }

    /**
     * Lấy lịch sử đơn hàng của 1 user
     */
    public function getByUser($userId)
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy chi tiết 1 đơn hàng
     */
    public function getDetails($orderId)
    {
        $sql = "SELECT * FROM order_details WHERE order_id = :order_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy 1 đơn hàng theo ID (kiểm tra quyền sở hữu nếu cần)
     */
    public function getById($orderId, $userId = null)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $params = ['id' => $orderId];
        if ($userId !== null) {
            $sql .= " AND user_id = :user_id";
            $params['user_id'] = $userId;
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    /* ============ DÙNG CHO ADMIN ============ */

    /**
     * Lấy tất cả đơn hàng (kèm tên khách hàng)
     */
    public function getAll()
    {
        $sql = "SELECT o.*, u.email FROM {$this->table} o
                JOIN users u ON o.user_id = u.id
                ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Cập nhật trạng thái đơn hàng
     */
    public function updateStatus($orderId, $status)
    {
        $sql = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['status' => $status, 'id' => $orderId]);
    }

    /**
     * Thống kê doanh thu theo tháng (cho dashboard admin)
     */
    public function getRevenueStats()
    {
        $sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month,
                       SUM(total_amount) AS revenue,
                       COUNT(*) AS total_orders
                FROM {$this->table}
                WHERE status != 'cancelled'
                GROUP BY month
                ORDER BY month DESC
                LIMIT 12";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Tổng quan thống kê (cho dashboard admin)
     */
    public function getSummary()
    {
        $sql = "SELECT
                    COUNT(*) AS total_orders,
                    SUM(CASE WHEN status != 'cancelled' THEN total_amount ELSE 0 END) AS total_revenue,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_orders
                FROM {$this->table}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetch();
    }
}
