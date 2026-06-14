<?php
/**
 * config/database.php
 * Kết nối cơ sở dữ liệu bằng PDO
 */

class Database
{
    private $host = "localhost";
    private $db_name = "smartphone_hub";
    private $username = "root";
    private $password = ""; // Mặc định XAMPP: rỗng
    public $conn;

    public function connect()
    {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Lỗi kết nối CSDL: " . $e->getMessage());
        }
        return $this->conn;
    }
}
