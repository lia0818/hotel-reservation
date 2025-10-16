<?php
class Database {
    private $host = "localhost";
    private $db_name = "hotel";
    private $username = "root"; // ganti sesuai username MySQL kamu
    private $password = "";     // kalau ada password, isi di sini
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->db_name
            );

            if ($this->conn->connect_error) {
                die("Koneksi gagal: " . $this->conn->connect_error);
            }
        } catch (Exception $e) {
            echo "Error saat koneksi: " . $e->getMessage();
        }

        return $this->conn;
    }
}
?>
