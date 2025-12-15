<?php
session_start();
// Database configuration class
class Database {
    private $host;
    private $dbname;
    private $username;
    private $password;
    public $pdo;

    public function __construct() {
        $this->host = 'localhost';
        $this->dbname = 'ecowaste_db';
        $this->username = 'root';
        $this->password = '';
    }

    public function connect() {
        $this->pdo = null;

        try {
            $this->pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname}", 
                $this->username, 
                $this->password
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection error: " . $e->getMessage();
        }

        return $this->pdo;
    }
}
