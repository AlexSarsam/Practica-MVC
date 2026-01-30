<?php
class Database {
    private $host = "db"; 
    private $db_name = "blog_db";
    private $username = "blog_user";
    private $password = "blog_pass";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        
        $maxRetries = 5;
        $retryCount = 0;
        
        while ($retryCount < $maxRetries) {
            try {
                $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
                ];
                
                $this->conn = new PDO($dsn, $this->username, $this->password, $options);
                break; // Conexión exitosa, salir del bucle
                
            } catch(PDOException $e) {
                $retryCount++;
                if ($retryCount >= $maxRetries) {
                    die("Error de conexión después de $maxRetries intentos: " . $e->getMessage());
                }
                sleep(1); // Esperar 1 segundo antes de reintentar
            }
        }
        
        return $this->conn;
    }
}