<?php
session_start();

// Include necessary files
include_once __DIR__ . "/../../config/config.php";
include_once __DIR__ . "/../../controllers/ProductController.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$productController = new ProductController($conn);
$msg = '';

// Handle form submission
if (isset($_POST['add_product'])) {
    $success = $productController->addProduct($_POST, $_FILES);
    if ($success) {
        // Redirect to all_products.php after adding
        header('Location: all_products.php');
        exit;
    } else {
        $msg = "⚠️ Failed to add product. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product - Admin</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f6f8; margin: 0; padding: 0; }
.container { width: 90%; max-width: 500px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
h1 { text-align: center; color: #0077b6; margin-bottom: 20px; }
form { display: flex; flex-direction: column; }
label { margin-bottom: 5px; font-weight: bold; }
input[type="text"], input[type="number"], textarea { padding: 8px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; width: 100%; }
input[type="file"] { margin-bottom: 15px; }
button { padding: 10px; background-color: #0077b6; color: white; border: none; border-radius: 5px; cursor: pointer; }
button:hover { background-color: #005f87; }
.msg { text-align: center; margin-bottom: 15px; color: green; }
@media (max-width: 600px) { .container { width: 95%; margin: 20px auto; padding: 15px; } }
</style>
</head>
<body>

<div class="container">
    <h1>Add New Product</h1>

    <?php if ($msg !== ''): ?>
        <div class="msg"><?= htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label for="name">Product Name</label>
        <input type="text" name="name" id="name" required>

        <label for="brand">Brand</label>
        <input type="text" name="brand" id="brand" required>

        <label for="price">Price (₹)</label>
        <input type="number" name="price" id="price" step="0.01" required>

        <label for="stock">Stock</label>
        <input type="number" name="stock" id="stock" required>

        <label for="description">Description</label>
        <textarea name="description" id="description" rows="4" required></textarea>

        <label for="image">Product Image</label>
        <input type="file" name="image" id="image" accept="image/*" required>

        <button type="submit" name="add_product">Add Product</button>
    </form>
</div>

</body>
</html>
