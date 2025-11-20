<?php
session_start();
include_once __DIR__ . "/../../config/config.php";
include_once __DIR__ . "/../../controllers/OrderController.php";
include_once __DIR__ . "/../../controllers/CustomerController.php";

// Admin session check
if (!isset($_SESSION['admin_id'])) 
{
    header("Location: admin_login.php");
    exit;
}

// Controllers
$orderController = new OrderController($conn);
$customerController = new CustomerController($conn);

// Fetch orders
$orders = $orderController->getAllOrders();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Orders - Admin</title>
<style>
    body 
    {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        margin: 0;
        padding: 0;
    }

    h2 
    {
        color: black;
        padding: 15px;
        text-align: center;
    }

    nav 
    {
        background-color: #0077ff;
        padding: 10px;
        text-align: end;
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
        background-color: #0562cbff;
    }

    .container 
    {
        width: 95%;
        margin: 20px auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h1 
    {
        text-align: center;
        color: #333;
    }

    table 
    {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    th, td 
    {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: left;
    }

    th 
    {
        background-color: #0077ff;
        color: white;
    }

    tr:nth-child(even) 
    {
        background-color: #f9f9f9;
    }

    select 
    {
        padding: 5px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }

    button 
    {
        padding: 5px 10px;
        border: none;
        border-radius: 4px;
        background-color: #28a745;
        color: white;
        cursor: pointer;
    }

    button:hover 
    {
        background-color: #218838;
    }

</style>
</head>
<body>

<h2>All Orders</h2>

<nav>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="all_products.php">All Products</a>
    <a href="manage_products.php">Manage Products</a>
    <a href="admin_logout.php"> Logout</a>
</nav>

<div class="container">
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Order Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($orders)): ?>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['order_ID']); ?></td>
                    <td><?= htmlspecialchars($order['customer_name']); ?></td>
                    <td><?= htmlspecialchars($order['product_name']); ?></td>
                    <td><?= htmlspecialchars($order['quantity']); ?></td>
                    <td>₹<?= htmlspecialchars($order['total_amount']); ?></td>
                    <td><?= htmlspecialchars($order['status']); ?></td>
                    <td><?= htmlspecialchars($order['order_date']); ?></td>
                    <td>
                        <form method="post" style="display:inline-block;">
                            <input type="hidden" name="order_id" value="<?= $order['order_ID']; ?>">
                            <select name="status">
                                <option value="Pending" <?= $order['status']=='Pending'?'selected':'' ?>>Pending</option>
                                <option value="Processing" <?= $order['status']=='Processing'?'selected':'' ?>>Processing</option>
                                <option value="Delivered" <?= $order['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                                <option value="Cancelled" <?= $order['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="8" style="text-align:center;">No orders found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
