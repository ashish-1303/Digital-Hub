<?php
class Customer {
    private $conn;

    public function __construct($conn) 
    {
        $this->conn = $conn;
    }

    // Register new customer
    public function register($name, $email, $password, $phone, $address) 
    {
        $hashedPassword = md5($password);
        $stmt = $this->conn->prepare("INSERT INTO customer (Name, Email, Password, Phone_No, Address) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $hashedPassword, $phone, $address);
        return $stmt->execute();
    }

    // Login existing customer
    public function login($email, $password) 
    {
        $hashedPassword = md5($password);
        $stmt = $this->conn->prepare("SELECT * FROM customer WHERE Email=? AND Password=?");
        $stmt->bind_param("ss", $email, $hashedPassword);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Get customer by ID
    public function getCustomerById($id) 
    {
        $stmt = $this->conn->prepare("SELECT * FROM customer WHERE Customer_ID=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>
