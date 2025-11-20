<?php
session_start();
include_once __DIR__ . "/../../config/config.php";
include_once __DIR__ . "/../../models/Product.php";
include_once __DIR__ . "/../../controllers/ProductController.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

if (!isset($_GET['delete'])) {
    die("Product ID missing!");
}

$productController = new ProductController($conn);
$product = $productController->getProductById($_GET['delete']);

if (!$product) {
    die("Product not found!");
}

// Handle confirmation
if (isset($_POST['confirm_delete'])) {
    $productController->deleteProduct($_GET['id']);
    header("Location: manage_products.php?msg=Product+deleted+successfully");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Product</title>
<style>
  body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: #f4f6f8;
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
  }

  .container {
    width: 100%;
    max-width: 500px;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
  }

  h2 {
    color: #d93025;
  }

  p {
    color: #333;
    margin-bottom: 20px;
  }

  img {
    max-width: 90%;
    border-radius: 8px;
    margin-bottom: 15px;
  }

  button {
    width: 48%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    font-weight: bold;
    cursor: pointer;
    font-size: 16px;
  }

  .confirm {
    background-color: #d93025;
    color: white;
  }

  .confirm:hover {
    background-color: #b7221d;
  }

  .cancel {
    background-color: #ccc;
  }

  .cancel:hover {
    background-color: #999;
  }

  @media (max-width: 480px) {
    .container {
      padding: 20px;
    }

    button {
      width: 100%;
      margin-bottom: 10px;
      font-size: 15px;
    }
  }
</style>
</head>
<body>

<div class="container">
  <h2>Delete Product</h2>
  <p>Are you sure you want to delete <strong><?= htmlspecialchars($product['name']); ?></strong>?</p>
  <img src="../../<?= htmlspecialchars($product['image']); ?>" alt="Product Image">

  <form method="POST">
    <button type="submit" name="confirm_delete" class="confirm">Yes, Delete</button>
    <a href="manage_products.php"><button type="button" class="cancel">Cancel</button></a>
  </form>
</div>

</body>
</html>
