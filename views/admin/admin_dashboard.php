<?php
session_start();
include_once "../../config/config.php";
include_once "../../controllers/AdminController.php";
include_once "../../controllers/ProductController.php";
include_once "../../controllers/OrderController.php";
include_once "../../controllers/CustomerController.php";

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$adminName = $_SESSION['admin_name'] ?? "Admin";

// Create controller objects
$productController = new ProductController($conn);
$orderController = new OrderController($conn);
$customerController = new CustomerController($conn);

// Fetch dashboard data
$totalProducts = $productController->getProductCount();
$totalOrders = $orderController->getOrderCount();
$totalCustomers = $customerController->getCustomerCount();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f7fb;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: #0077ff;
      color: white;
      padding: 15px 20px;
      text-align: center;
    }

    .container {
      width: 90%;
      margin: 30px auto;
    }

    h1 
    {
      text-align: center;
      color: #fff;
    }

    .stats 
    {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      margin-top: 40px;
    }

    .card 
    {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 30px;
      width: 280px;
      text-align: center;
      margin: 15px;
      transition: transform 0.3s ease;
    }

    .card:hover 
    {
      transform: translateY(-5px);
    }

    .card h2 
    {
      color: #0078D7;
      margin-bottom: 10px;
    }

    .card p 
    {
      font-size: 24px;
      color: #333;
      font-weight: bold;
    }

    nav 
    {
      background: #007fff;
      text-align: center;
      padding: 10px;
    }

    nav a 
    {
      color: white;
      text-decoration: none;
      margin: 0 10px;
      font-weight: bold;
      padding: 8px 12px;
      border-radius: 6px;
      transition: background 0.3s;
    }

    nav a:hover 
    {
      background: #30a4f6ff;
    }
  </style>
</head>
<body>

<header>
  <h1>Welcome, <?= htmlspecialchars($adminName); ?></h1>
</header>

<nav>
  <a href="all_products.php">All Products</a>
  <a href="manage_products.php"> Manage Products</a>
  <a href="view_orders.php">View Orders</a>
  <a href="admin_logout.php">Logout</a>
</nav>

<div class="container">
  <h1 style="color:black">Admin Dashboard Overview</h1>

  <div class="stats">
    <div class="card">
      <h2>Total Products</h2>
      <p><?= $totalProducts; ?></p>
    </div>

    <div class="card">
      <h2>Total Orders</h2>
      <p><?= $totalOrders; ?></p>
    </div>

    <div class="card">
      <h2>Total Customers</h2>
      <p><?= $totalCustomers; ?></p>
    </div>
  </div>
</div>

</body>
</html>
