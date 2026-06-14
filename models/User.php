<?php
/**
 * models/User.php
 * Model xử lý dữ liệu liên quan đến người dùng
 */

class User
{
    private $conn;
    private $table = 'users';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Đăng ký người dùng mới - mật khẩu được mã hóa bằng password_hash()
     */
    public function register($fullName, $email, $password, $phone = null, $address = null)
    {
        // Kiểm tra email đã tồn tại
        if ($this->findByEmail($email)) {
            return ['success' => false, 'message' => 'Email đã được sử dụng.'];
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO {$this->table} (full_name, email, password, phone, address, role)
                VALUES (:full_name, :email, :password, :phone, :address, 'user')";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'full_name' => $fullName,
            'email' => $email,
            'password' => $hashedPassword,
            'phone' => $phone,
            'address' => $address
        ]);

        return ['success' => true, 'message' => 'Đăng ký thành công!'];
    }

    /**
     * Đăng nhập - kiểm tra mật khẩu bằng password_verify()
     */
    public function login($email, $password)
    {
        $user = $this->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Email hoặc mật khẩu không đúng.'];
        }

        return ['success' => true, 'user' => $user];
    }

    /**
     * Tìm người dùng theo email
     */
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Tìm người dùng theo ID
     */
    public function findById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Cập nhật thông tin hồ sơ
     */
    public function updateProfile($id, $fullName, $phone, $address, $avatar = null)
    {
        if ($avatar) {
            $sql = "UPDATE {$this->table}
                    SET full_name = :full_name, phone = :phone, address = :address, avatar = :avatar
                    WHERE id = :id";
            $params = [
                'full_name' => $fullName, 'phone' => $phone,
                'address' => $address, 'avatar' => $avatar, 'id' => $id
            ];
        } else {
            $sql = "UPDATE {$this->table}
                    SET full_name = :full_name, phone = :phone, address = :address
                    WHERE id = :id";
            $params = ['full_name' => $fullName, 'phone' => $phone, 'address' => $address, 'id' => $id];
        }

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Đổi mật khẩu - kiểm tra mật khẩu cũ trước khi đổi
     */
    public function changePassword($id, $oldPassword, $newPassword)
    {
        $user = $this->findById($id);

        if (!password_verify($oldPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Mật khẩu cũ không đúng.'];
        }

        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE {$this->table} SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['password' => $hashed, 'id' => $id]);

        return ['success' => true, 'message' => 'Đổi mật khẩu thành công.'];
    }

    /* ============ DÙNG CHO ADMIN ============ */

    /**
     * Lấy danh sách tất cả người dùng
     */
    public function getAll()
    {
        $sql = "SELECT id, full_name, email, phone, role, created_at FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Xóa người dùng
     */
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Đổi quyền (role) người dùng
     */
    public function updateRole($id, $role)
    {
        $sql = "UPDATE {$this->table} SET role = :role WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['role' => $role, 'id' => $id]);
    }
}
