<?php
class DBConnection {

    private $host = "localhost";
    private $username = "root";
    private $password = ""; // XAMPP default password blank hota hai
    private $database = "cbsphp";

    public $conn;

    public function __construct() {
        try {
            $this->conn = new mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->database
            );

            if ($this->conn->connect_error) {
                die("Database Connection Failed: " . $this->conn->connect_error);
            }

        } catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }
}
?>
