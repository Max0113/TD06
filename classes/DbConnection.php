<?php

class DbConnection {
    private static $instance = null;
    private $conn;

    private function __construct() {
        $host = 'localhost';
        $dbname = 'ETUDIANTS';
        $user = 'root';
        $pass = 'root';
        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

        try {
            $this->conn = new PDO($dsn, $user, $pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            try {
                $this->conn = new PDO($dsn, $user, '');
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e2) {
                die("Erreur critique de connexion base de donnÃ©es : " . $e2->getMessage());
            }
        }
    }
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new DbConnection();
        }
        return self::$instance;
    }
    public function getConnection() {
        return $this->conn;
    }
}
?>
