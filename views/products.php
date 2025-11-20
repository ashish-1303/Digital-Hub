<?php
session_start();
include_once "../config/config.php";
include_once "../models/Product.php";
include_once "../controllers/ProductController.php";
include_once "../models/Cart.php";

$productController = new ProductController($conn);
$products = $productController->getAllProducts();

$cartMessage = "";

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    if (isset($_SESSION['customer_id'])) {
        $cartModel = new Cart($conn);
        $cartModel->addToCart($_SESSION['customer_id'], $_POST['product_id'], 1);
        $cartMessage = "Product added to cart!";
    } else {
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f9fafb;
    margin: 0;
    padding: 0;
}

/* Navbar */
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

/* Cart message */
.message {
    width: 90%;
    margin: 15px auto;
    text-align: center;
    color: green;
    font-weight: bold;
    font-size: 20px;
}

/* Product grid */
.products-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    padding: 20px;
}

/* Individual product card */
.product-card {
    background: #fff;
    width: 250px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* Product image */
.product-card img {
    width: 100%;
    height: 180px;
    object-fit: contain;
    background-color: #f9fafb;
    padding: 10px;
}

/* Product details */
.product-details {
    padding: 10px 15px;
    text-align: center;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.product-details h3 {
    margin: 5px 0;
    font-size: 15px;
    color: #333;
}

.product-details p {
    margin: 3px 0;
    font-size: 14px;
    color: #555;
    word-wrap: break-word; /* wrap long words */
    white-space: normal;   /* allow line breaks */
}

/* Price styling */
.product-details .price {
    margin: 5px 0;
    font-weight: bold;
    color: #007ffa;
}

/* Buttons at bottom */
.button-container {
    display: flex;
    gap: 10px;
    justify-content: center;
    width: 100%;
    margin-top: auto; /* push buttons to bottom */
    padding: 10px 0;
}

button {
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s;
}

.add-btn, .buy-btn {
    background-color: #007ffa;
    color: white;
}

.add-btn:hover, .buy-btn:hover {
    background-color: #0a6ab4ff;
}

/* Responsive */
@media (max-width: 768px) {
    .products-container {
        flex-direction: column;
        align-items: center;
    }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav>
    <a href="./customer/index.php">Home</a>
    <a href="./customer/cart.php">Cart</a>
    <a href="./customer/orders_list.php">Orders</a>
    <?php if(isset($_SESSION['customer_id'])): ?>
        <a href="./customer/logout.php">Logout</a>
    <?php else: ?>
        <a href="./customer/login.php">Login</a>
    <?php endif; ?>
</nav>

<?php if($cartMessage): ?>
    <div class="message"><?= htmlspecialchars($cartMessage); ?></div>
<?php endif; ?>

<!-- Products grid -->
<div class="products-container">
<?php foreach ($products as $product): ?>
    <div class="product-card">
        <img src="../<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>">
        <div class="product-details">
            <h3><?= htmlspecialchars($product['name']); ?></h3>
            <p><?= htmlspecialchars($product['brand']); ?></p>
            <p class="price">₹<?= htmlspecialchars($product['price']); ?></p>
            <p><?= htmlspecialchars($product['description']); ?></p>
        </div>
        <div class="button-container">
            <!-- Add to Cart -->
            <form method="post" style="display:inline;">
                <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                <button type="submit" name="add_to_cart" class="add-btn">Add To Cart</button>
            </form>
            <!-- Buy Now -->
            <?php if(isset($_SESSION['customer_id'])): ?>
                <form method="get" action="orders_list.php" style="display:inline;">
                    <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                    <button type="submit" class="buy-btn">Buy Now</button>
                </form>
            <?php else: ?>
                <form method="get" action="login.php" style="display:inline;">
                    <button type="submit" class="buy-btn">Buy Now</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
