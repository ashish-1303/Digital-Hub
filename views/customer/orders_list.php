<?php
session_start();

include_once __DIR__ . "/../../config/config.php";
include_once __DIR__ . "/../../controllers/OrderController.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$orderController = new OrderController($conn);
$customerId = $_SESSION['customer_id'];
$orders = $orderController->getOrdersByCustomer($customerId);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Orders</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f9fafb;
    margin: 0;
    padding: 0;
}
nav {
    background: #007ffa;
    padding: 12px 20px;
    display: flex;
    justify-content: end;
    gap: 10px;
}
nav a {
    color: #fff;
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 6px;
    transition: background 0.3s;
    font-weight: bold;
}
nav a:hover {
    background: #8ec3f9ff;
}
table {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}
th, td {
    padding: 10px;
    text-align: center;
    border: 1px solid #ddd;
}
th {
    background-color: #007ffa;
    color: white;
}
tr:nth-child(even) {
    background-color: #f2f2f2;
}
</style>
</head>
<body>

<nav>
    <a href="index.php">Home</a>
    <a href="cart.php">Cart</a>
    <a href="../products.php">Products</a>
    <a href="logout.php">Logout</a>
</nav>

<h2 style="text-align:center; margin-top:20px;">Your Orders</h2>

<table>
<tr>
    <th>Order ID</th>
    <th>Product</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Status</th>
    <th>Order Date</th>
</tr>

<?php if($orders && count($orders) > 0): ?>
    <?php foreach($orders as $order): ?>
    <tr>
        <td><?= htmlspecialchars($order['order_ID']); ?></td>
        <td><?= htmlspecialchars($order['product_name']); ?></td>
        <td><?= htmlspecialchars($order['quantity']); ?></td>
        <td>₹<?= htmlspecialchars($order['total_amount']); ?></td>
        <td><?= htmlspecialchars($order['status']); ?></td>
        <td><?= htmlspecialchars($order['order_date']); ?></td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="6">No orders found.</td></tr>
<?php endif; ?>
</table>

</body>
</html>
