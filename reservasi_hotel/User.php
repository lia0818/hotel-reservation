<?php
require_once "config.php";

class User {
    private $conn;
    private $table = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Register user
    public function register($name, $email, $password, $phone, $role = "customer") {
        // Cek apakah email sudah ada
        if ($this->isEmailExists($email)) {
            return "email_exists";
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO $this->table (name, email, password, phone, role) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $email, $hashedPassword, $phone, $role);
        
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Login
    public function login($email, $password) {
        $sql = "SELECT * FROM $this->table WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                return $row; // sukses login, return data user
            }
        }
        return false; // gagal login
    }

    // Cek apakah email sudah terdaftar
    private function isEmailExists($email) {
        $sql = "SELECT id FROM $this->table WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    // Ambil semua user (kecuali password)
    public function getAll() {
        $sql = "SELECT id, name, email, phone, role, created_at FROM $this->table";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Ambil user by ID
    public function getById($id) {
        $sql = "SELECT id, name, email, phone, role, created_at FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Update profile
    public function updateProfile($id, $name, $phone) {
        $sql = "UPDATE $this->table SET name = ?, phone = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $name, $phone, $id);
        return $stmt->execute();
    }
}
?>