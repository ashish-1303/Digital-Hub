<?php
session_start();
include_once __DIR__ . "/../../config/config.php";
include_once __DIR__ . "/../../models/Product.php";
include_once __DIR__ . "/../../controllers/ProductController.php";

if (!isset($_SESSION['admin_id'])) 
{
    header("Location: admin_login.php");
    exit;
}

$productController = new ProductController($conn);

if (!isset($_GET['edit'])) {
    die("Product ID not provided.");
}

$productId = $_GET['edit'];
$product = $productController->getProductById($productId);

if (!$product) 
{
    die("Product not found.");
}

if (isset($_POST['update_product'])) 
{
    $productController->updateProducts($_POST, $_FILES);
    header("Location: manage_products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product</title>
<style>
  :root {
    --primary: #0077ff;
    --primary-dark: #0056cc;
    --bg: #f4f6f8;
    --white: #fff;
    --shadow: rgba(0, 0, 0, 0.1);
  }

  body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: var(--bg);
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
  }

  .container {
    width: 100%;
    max-width: 600px;
    background: var(--white);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px var(--shadow);
  }

  h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
  }

  label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
  }

  input, textarea, button {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
  }

  textarea {
    resize: vertical;
    min-height: 90px;
  }

  button {
    background: var(--primary);
    color: var(--white);
    border: none;
    font-weight: bold;
    transition: background 0.3s;
    cursor: pointer;
  }

  button:hover {
    background: var(--primary-dark);
  }

  img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin-bottom: 10px;
  }

  a {
    display: inline-block;
    text-align: center;
    width: 100%;
    padding: 10px;
    background-color: #e0e0e0;
    color: #333;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.3s;
  }

  a:hover {
    background-color: #ccc;
  }

  /* Responsive adjustments */
  @media (max-width: 480px) {
    body {
      padding: 10px;
    }

    .container {
      padding: 15px;
    }

    h2 {
      font-size: 1.4rem;
    }

    button, input, textarea, a {
      font-size: 15px;
    }
  }
</style>
</head>
<body>

<div class="container">
  <h2>Edit Product</h2>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="pid" value="<?= htmlspecialchars($product['id']); ?>">

    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>" required>

    <label>Brand</label>
    <input type="text" name="brand" value="<?= htmlspecialchars($product['brand']); ?>" required>

    <label>Price (₹)</label>
    <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']); ?>" required>

    <label>Stock</label>
    <input type="number" name="stock" value="<?= htmlspecialchars($product['stock']); ?>" required>

    <label>Description</label>
    <textarea name="description" required><?= htmlspecialchars($product['description']); ?></textarea>

    <label>Current Image</label>
    <img src="../../<?= htmlspecialchars($product['image']); ?>" alt="Product Image">

    <label>Upload New Image (optional)</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit" name="update_product">Update Product</button>
  </form>

  <a href="manage_products.php">← Back to Products</a>
</div>

</body>
</html>
