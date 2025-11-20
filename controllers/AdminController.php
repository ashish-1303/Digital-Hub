<?php
include_once __DIR__ . "/../models/Admin.php";

class AdminController 
{
    private $conn;
    private $adminModel;

    public function __construct($conn) 
    {
        $this->conn = $conn;
        $this->adminModel = new Admin($conn);
    }

    // Admin Login
    public function login($email, $password) 
    {
        $admin = $this->adminModel->getAdminByEmail($email);

        if ($admin && $admin['Password'] === md5($password)) 
        {
            session_start();
            $_SESSION['admin_id'] = $admin['Admin_ID'];
            $_SESSION['admin_name'] = $admin['Name'];
            header("Location: admin_dashboard.php");
            exit;
        } 
        else 
        {
            return "Invalid email or password!";
        }
    }

    // Admin Logout
    public function logout() 
    {
        session_start();
        session_destroy();
        header("Location: admin_login.php");
        exit;
    }
}
?>
