<?php
session_start();
include_once __DIR__ . "/../../controllers/ProductController.php";
include_once __DIR__ . "/../../config/config.php";

// Check admin login
if (!isset($_SESSION['admin_id'])) 
{
    header("Location: admin_login.php");
    exit;
}

$productController = new ProductController($conn);
$products = $productController->getAllProducts();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Products - Admin</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f6f8; margin:0; padding:0; }
h1 { text-align:center; color:#0077b6; margin:20px 0; }
.top-bar { display:flex; justify-content:center; flex-wrap:wrap; gap:10px; margin-bottom:20px; }
.top-bar a { background:#007bff; color:white; padding:8px 12px; text-decoration:none; border-radius:5px; }
.top-bar a:hover { background:#0056b3; }
.container { width:95%; margin:auto; overflow-x:auto; }
table { width:100%; border-collapse:collapse; min-width:700px; }
th, td { border:1px solid #ccc; padding:10px; text-align:center; }
th { background:#0077b6; color:white; }
tr:nth-child(even){background:#f9f9f9;}
img { width:80px; height:80px; object-fit:cover; border-radius:5px; }
.action-btn { padding:5px 10px; border-radius:4px; text-decoration:none; color:white; display:inline-block; margin:2px; }
.edit { background:#28a745; }
.delete { background:#dc3545; }
.edit:hover { background:#218838; }
.delete:hover { background:#c82333; }
.stock-low { color:orange; font-weight:bold; }
.stock-out { color:red; font-weight:bold; }
@media (max-width:768px){
  table, thead, tbody, th, td, tr { display:block; }
  th, td { text-align:right; padding:8px; position:relative; }
  th::before { content:attr(data-label); position:absolute; left:0; font-weight:bold; text-align:left; }
  tr { margin-bottom:15px; }
}
</style>
</head>
<body>

<h1>All Products</h1>
<div class="top-bar">
  <a href="admin_dashboard.php">Dashboard</a>
  <a href="add_product.php">Add Product</a>
  <a href="view_orders.php">View Orders</a>
  <a href="admin_logout.php">Logout</a>
</div>

<div class="container">
<table>
<thead>
<tr>
  <th>ID</th>
  <th>Image</th>
  <th>Name</th>
  <th>Brand</th>
  <th>Price</th>
  <th>Stock</th>
  <th>Description</th>
  <th>Actions</th>
</tr>
</thead>
<tbody>
<?php if (!empty($products)): ?>
  <?php foreach($products as $product): ?>
  <tr>
    <td><?= htmlspecialchars($product['id']) ?></td>
    <td>
      <?php 
        $imagePath = "../../" . ltrim($product['image'], './'); 
        if (!empty($product['image']) && file_exists(__DIR__ . "/../../" . ltrim($product['image'], './'))): 
      ?>
        <img src="<?= htmlspecialchars($imagePath) ?>" alt="Product Image">
      <?php else: ?>
        <span>No Image</span>
      <?php endif; ?>
    </td>
    <td><?= htmlspecialchars($product['name']) ?></td>
    <td><?= htmlspecialchars($product['brand']) ?></td>
    <td>₹<?= htmlspecialchars($product['price']) ?></td>
    <td>
      <?php if ($product['stock'] == 0): ?>
        <span class="stock-out">Out of Stock</span>
      <?php elseif ($product['stock'] <= 5): ?>
        <span class="stock-low">Low Stock (<?= htmlspecialchars($product['stock']) ?>)</span>
      <?php else: ?>
        <?= htmlspecialchars($product['stock']) ?>
      <?php endif; ?>
    </td>
    <td><?= htmlspecialchars($product['description']) ?></td>
    <td>
      <a href="edit.php?edit=<?= $product['id'] ?>" class="action-btn edit">Edit</a>
      <a href="delete.php?delete=<?= $product['id'] ?>" class="action-btn delete" onclick="return confirm('Delete this product?');">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
<?php else: ?>
<tr><td colspan="8" style="text-align:center;">No products found.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>

</body>
</html>
