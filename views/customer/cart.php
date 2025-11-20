<?php
include_once __DIR__ . "/../../config/config.php";
include_once __DIR__ . "/../../models/Cart.php";

session_start();

$cartModel = new Cart($conn);
$customerId = $_SESSION['customer_id'] ?? null;

// Fetch cart items (even if not logged in, show empty state)
$cartItems = $customerId ? $cartModel->getCartItems($customerId) : null;

// Handle cart actions (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update']) && $customerId) {
        $cartModel->updateCartItem($_POST['cart_id'], $_POST['quantity'], $customerId);
        header("Location: cart.php");
        exit;
    }
    if (isset($_POST['remove']) && $customerId) {
        $cartModel->removeCartItem($_POST['cart_id'], $customerId);
        header("Location: cart.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Cart</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: "Poppins", sans-serif; }
    body {
        background: linear-gradient(135deg, #007bff, #00bcd4);
        color: #333;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    nav {
        width: 100%;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 20px;
        position: sticky;
        top: 0;
        z-index: 10;
        background: #007bff;
    }
    nav .logo { font-size: 20px; font-weight: 600; }
    nav ul { list-style: none; display: flex; gap: 20px; }
    nav ul li a { color: white; text-decoration: none; font-weight: 500; transition: 0.3s ease; }
    nav ul li a:hover { text-decoration: underline; }
    .menu-icon { display: none; font-size: 24px; cursor: pointer; }
    @media (max-width: 768px) {
        nav ul { display: none; flex-direction: column; background-color: #007bff; width: 100%; text-align: center; position: absolute; top: 60px; left: 0; }
        nav ul.active { display: flex; }
        .menu-icon { display: block; }
    }
    .cart-container {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        margin-top: 30px;
        width: 90%;
        max-width: 900px;
        padding: 25px;
    }
    h2 { text-align: center; margin-bottom: 20px; color: #007bff; }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
        word-wrap: break-word;
    }
    th { background-color: #007bff; color: white; }
    td img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
    }
    input[type="number"] {
        width: 60px;
        text-align: center;
        padding: 6px;
    }
    button {
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        transition: 0.3s ease;
        margin: 2px;
    }
    button[name="update"] { background: #28a745; color: white; }
    button[name="update"]:hover { background: #218838; }
    button[name="remove"] { background: #dc3545; color: white; }
    button[name="remove"]:hover { background: #c82333; }
    .empty { text-align: center; color: black; font-size: 18px; padding: 30px; }
    .checkout-btn {
        display: block;
        text-align: center;
        background: #007bff;
        color: white;
        padding: 10px;
        border-radius: 8px;
        margin: 25px auto 0;
        width: fit-content;
        text-decoration: none;
        transition: background 0.3s;
    }
    .checkout-btn:hover { background: #0056b3; }
    .total { text-align: center; margin-top: 20px; font-size: 20px; font-weight: 600; }
</style>
</head>
<body>

<nav>
    <div class="logo">DigitalHub</div>
    <div class="menu-icon" onclick="toggleMenu()">☰</div>
    <ul id="menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="../products.php">Products</a></li>
        <li><a href="orders_list.php">Orders</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="cart-container">
    <h2>Your Cart</h2>

    <?php if (!$customerId): ?>
        <p class="empty"><a href="login.php">Login</a> &nbsp; to view your cart.</p>

    <?php elseif (!$cartItems || $cartItems->num_rows === 0): ?>
        <p class="empty">Your cart is empty.</p>

    <?php else: ?>
        <form method="post">
            <table>
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Action</th>
                    <th>Total</th>
                </tr>

                <?php 
                $grandTotal = 0;
                while ($item = $cartItems->fetch_assoc()): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $grandTotal += $subtotal;
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']); ?></td>
                    <td><img src="../../<?= htmlspecialchars($item['image']); ?>" alt="Product"></td>
                    <td>₹<?= number_format($item['price']); ?></td>
                    <td>
                        <input type="number" name="quantity" value="<?= $item['quantity']; ?>" min="1">
                        <input type="hidden" name="cart_id" value="<?= $item['cart_id']; ?>">
                    </td>
                    <td>
                        <button type="submit" name="update">Update</button>
                        <button type="submit" name="remove">Remove</button>
                    </td>
                    <td class="total">₹<?= number_format($subtotal); ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </form>

        <!-- <p class="total">Grand Total : ₹<?= number_format($grandTotal); ?></p> -->
        <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
    <?php endif; ?>
</div>

<script>
function toggleMenu() {
    document.getElementById("menu").classList.toggle("active");
}
</script>

</body>
</html>
