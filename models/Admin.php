<?php
class Admin {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Admin login
    public function login($email, $password) 
    {
        $hashedPassword = md5($password);
        $stmt = $this->conn->prepare("SELECT * FROM admin WHERE Email=? AND Password=?");
        $stmt->bind_param("ss", $email, $hashedPassword);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Get admin by ID
    public function getAdminByEmail($email) 
    {
        $stmt = $this->conn->prepare("SELECT * FROM admin WHERE Email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>
