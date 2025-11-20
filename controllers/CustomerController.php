<?php
include_once __DIR__ . "/../models/Customer.php";

class CustomerController 
{
    private $conn;
    private $customerModel;

    public function __construct($conn) 
    {
        $this->conn = $conn;
        $this->customerModel = new Customer($conn);
    }

    // Registration
    public function register($data) 
    {
        $name = trim($data['name']);
        $email = trim($data['email']);
        $password = trim($data['password']);
        $phone = trim($data['phone']);
        $address = trim($data['address']);

        // Check if email exists
        if ($this->emailExists($email)) 
        {
            return "Email already exists!";
        }

        // Add new user
        if ($this->customerModel->register($name, $email, $password, $phone, $address)) 
        {
            return "Registration successful! You can now login.";
        }
        return "Error registering user.";
    }

    // Check if email exists
    private function emailExists($email) {
        $stmt = $this->conn->prepare("SELECT * FROM customer WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    // Login
    public function login($email, $password) 
    {
        $customer = $this->customerModel->login($email, $password);
        if ($customer) {
            session_start();
            $_SESSION['customer_id'] = $customer['Customer_ID'];
            $_SESSION['customer_name'] = $customer['Name'];
            header("Location: ./products.php");
            exit;
        } else {
            return "Invalid email or password!";
        }
    }

    public function getCustomerById($id) 
    {
        return $this->customerModel->getCustomerById($id);
    }
    
    public function getCustomerCount() 
    {
      $result = $this->conn->query("SELECT COUNT(*) AS total FROM customer");
      $row = $result->fetch_assoc();
      return $row['total'] ?? 0;
    }

    public function logout() 
    {
        session_start();
        session_destroy();
        header("Location: login.php");
        exit;
    }
}
?>
