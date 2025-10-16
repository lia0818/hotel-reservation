<?php
require_once "config.php";

class Payment {
    private $conn;
    private $table = "payments";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Tambah pembayaran
    public function create($reservation_id, $amount, $payment_method, $payment_status = "pending") {
        $sql = "INSERT INTO $this->table 
                (reservation_id, amount, payment_method, payment_status) 
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("idss", $reservation_id, $amount, $payment_method, $payment_status);
        return $stmt->execute();
    }

    // Ambil semua pembayaran
    public function getAll() {
        $sql = "SELECT p.*, r.id as reservation_id, u.name as customer
                FROM $this->table p
                JOIN reservations r ON p.reservation_id = r.id
                JOIN users u ON r.user_id = u.id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Ambil detail pembayaran
    public function getById($id) {
        $sql = "SELECT * FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Update pembayaran
    public function update($id, $amount, $payment_method, $payment_status) {
        // ✅ VALIDASI: Pastikan payment_status sesuai ENUM di database
        $allowed_status = ['pending', 'paid', 'failed', 'confirmed'];
        if (!in_array($payment_status, $allowed_status)) {
            $payment_status = 'pending'; // fallback ke default
        }
        
        $sql = "UPDATE $this->table 
                SET amount=?, payment_method=?, payment_status=? 
                WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("dssi", $amount, $payment_method, $payment_status, $id);
        return $stmt->execute();
    }

    // Hapus pembayaran
    public function delete($id) {
        $sql = "DELETE FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>