<?php
session_start();
include_once "../config/config.php";
include_once "../models/Order.php";
include_once "../controllers/OrderController.php";
include_once "../models/Cart.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$orderController = new OrderController($conn);
$cartModel = new Cart($conn);

$customerId = $_SESSION['customer_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $orderController->placeOrder($customer_Id, $cartItems);
}

$cartItems = $cartModel->getCartItems($customerId);
include "../views/customer/orders.php";
?>
