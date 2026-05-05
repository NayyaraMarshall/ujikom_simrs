<?php

/**
 * Class DBConnection
 * Membuat koneksi PDO ke database SIMRS
 */
class DBConnection {

    private $host = "localhost";
    private $db   = "db_smirs";
    private $user = "root";
    private $pass = "";
    private $conn;

    /**
     * Membuat koneksi database
     * @return PDO
     */
    public function connect() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=$this->host;dbname=$this->db",
                $this->user,
                $this->pass
            );

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }

        return $this->conn;
    }
}