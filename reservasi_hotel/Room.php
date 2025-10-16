<?php
require_once "config.php";

class Room {
    private $conn;
    private $table = "rooms";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    
    public function create($room_number, $room_type, $price_per_night, $capacity, $status, $description, $image) {
        // ✅ PERBAIKAN: NAMA KOLOM, BUKAN NILAI
        $sql = "INSERT INTO $this->table 
                (room_number, room_type, price_per_night, capacity, status, description, image) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            error_log("Prepare failed: " . $this->conn->error);
            return false;
        }
        
        // ✅ PERBAIKAN: "ssdisss" untuk 7 parameters
        $stmt->bind_param("ssdisss", $room_number, $room_type, $price_per_night, $capacity, $status, $description, $image);
        
        $result = $stmt->execute();
        
        if (!$result) {
            error_log("Execute failed: " . $stmt->error);
            return false;
        }
        
        return $result;
    }

    // Ambil semua rooms
    public function getAll() {
        $sql = "SELECT * FROM $this->table";
        $result = $this->conn->query($sql);
        
        if (!$result) {
            error_log("Query failed: " . $this->conn->error);
            return [];
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Ambil kamar yang tersedia (available)
    public function getAvailableRooms() {
        $sql = "SELECT * FROM $this->table WHERE status = 'available'";
        $result = $this->conn->query($sql);
        
        if (!$result) {
            error_log("Query failed: " . $this->conn->error);
            return [];
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Hitung total kamar available
    public function getAvailableRoomsCount() {
        $sql = "SELECT COUNT(*) as total FROM $this->table WHERE status = 'available'";
        $result = $this->conn->query($sql);
        
        if (!$result) {
            error_log("Query failed: " . $this->conn->error);
            return 0;
        }
        
        $data = $result->fetch_assoc();
        return $data['total'] ?? 0;
    }

    // Hitung total semua kamar
    public function getTotalRoomsCount() {
        $sql = "SELECT COUNT(*) as total FROM $this->table";
        $result = $this->conn->query($sql);
        
        if (!$result) {
            error_log("Query failed: " . $this->conn->error);
            return 0;
        }
        
        $data = $result->fetch_assoc();
        return $data['total'] ?? 0;
    }

    // Ambil detail room
    public function getById($id) {
        $sql = "SELECT * FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            error_log("Prepare failed: " . $this->conn->error);
            return null;
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }

    // Update room
    public function update($id, $room_number, $room_type, $price_per_night, $capacity, $status, $description, $image) {
        $sql = "UPDATE $this->table 
                SET room_number=?, room_type=?, price_per_night=?, capacity=?, status=?, description=?, image=? 
                WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            error_log("Prepare failed: " . $this->conn->error);
            return false;
        }
        
        // ✅ PERBAIKAN: "ssdisssi" untuk 8 parameters
        $stmt->bind_param("ssdisssi", $room_number, $room_type, $price_per_night, $capacity, $status, $description, $image, $id);
        
        $result = $stmt->execute();
        
        if (!$result) {
            error_log("Execute failed: " . $stmt->error);
            return false;
        }
        
        return $result;
    }

    // Hapus room
    public function delete($id) {
        $sql = "DELETE FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            error_log("Prepare failed: " . $this->conn->error);
            return false;
        }
        
        $stmt->bind_param("i", $id);
        
        $result = $stmt->execute();
        
        if (!$result) {
            error_log("Execute failed: " . $stmt->error);
            return false;
        }
        
        return $result;
    }

    // Tambahkan di class Room (setelah method delete)
    public function getError() {
        return $this->conn->error;
    }
}
?>