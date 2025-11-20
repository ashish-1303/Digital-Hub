<?php
session_start();

// Include config and controller
include_once __DIR__ . "/../../config/config.php";
include_once __DIR__ . "/../../controllers/ProductController.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Initialize controller
$productController = new ProductController($conn);
$msg = '';
$editData = null;

// Edit product
if (isset($_GET['edit'])) {
    $editData = $productController->getProductById($_GET['edit']);
}

// Add product
if (isset($_POST['add_product'])) {
    $msg = $productController->addProduct($_POST, $_FILES);
}

// Update product
if (isset($_POST['update_product'])) {
    $productController->updateProducts($_POST, $_FILES);
    header("Location: manage_products.php");
    exit;
}

// Delete product
if (isset($_GET['delete'])) {
    $productController->deleteProduct($_GET['delete']);
    header("Location: manage_products.php");
    exit;
}

// Fetch all products
$products = $productController->getAllProducts();

// Include view
include __DIR__ . "/manage_products_view.php";
?>
