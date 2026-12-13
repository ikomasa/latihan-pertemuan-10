<?php
class Database {
    private $host = 'localhost', $db = 'perpustakaan',   // sama dengan database/Database.php
            $user = 'root', $pass = '';

    public function connect(): PDO {
        $pdo = new PDO("mysql:host=$this->host;dbname=$this->db;charset=utf8mb4",
                       $this->user, $this->pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }
}
