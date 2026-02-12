<?php

class Database
{
    private $db_server = "127.0.0.1";
    private $db_user   = "root";
    private $db_pass   = "";
    private $db_name   = "userdata";
    private $db_port   = "3307";

    protected $conn;

    // constructor
    public function __construct()
    {
        try {
            $dsn = "mysql:host={$this->db_server};port={$this->db_port};dbname={$this->db_name};charset=utf8";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_PERSISTENT         => true
            ];

            $this->conn = new PDO(
                $dsn,
                $this->db_user,
                $this->db_pass,
                $options
            );

        } catch (PDOException $e) {
            die("Database Connection Error: " . $e->getMessage());
        }
    }
}
