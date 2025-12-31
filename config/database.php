<?php
// config/database.php - Konfigurasi database
class Database {
    private $host = 'localhost';
    private $db_name = 'db_nailart';
    private $username = 'root'; // Sesuaikan dengan username MySQL Anda
    private $password = '';     // Sesuaikan dengan password MySQL Anda
    private $conn;

    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch(PDOException $e) {
            echo "Connection error: " . $e->getMessage();
        }
        
        return $this->conn;
    }
}
?>