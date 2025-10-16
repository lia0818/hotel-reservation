<?php
require_once "config.php";

class Reservation {
    private $conn;
    private $table = "reservations";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Tambah reservasi
    public function create($user_id, $room_id, $check_in, $check_out, $total_price, $status = "pending") {
        $sql = "INSERT INTO $this->table 
                (user_id, room_id, check_in, check_out, total_price, status) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iissds", $user_id, $room_id, $check_in, $check_out, $total_price, $status);
        return $stmt->execute();
    }

    // Ambil semua reservasi
    public function getAll() {
        $sql = "SELECT r.*, u.name as customer, rm.room_number 
                FROM $this->table r
                JOIN users u ON r.user_id = u.id
                JOIN rooms rm ON r.room_id = rm.id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ✅ TAMBAHKAN METHOD INI: Ambil reservasi by user_id
    public function getByUserId($user_id) {
        $sql = "SELECT r.*, rm.room_number, rm.room_type 
                FROM $this->table r
                JOIN rooms rm ON r.room_id = rm.id
                WHERE r.user_id = ?
                ORDER BY r.created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Ambil detail reservasi
    public function getById($id) {
        $sql = "SELECT * FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Update reservasi
    public function update($id, $check_in, $check_out, $total_price, $status) {
        $sql = "UPDATE $this->table 
                SET check_in=?, check_out=?, total_price=?, status=? 
                WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssdsi", $check_in, $check_out, $total_price, $status, $id);
        return $stmt->execute();
    }

    // Hapus reservasi
    public function delete($id) {
        $sql = "DELETE FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>