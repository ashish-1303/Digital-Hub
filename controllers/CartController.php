<?php
// session_start();

include_once __DIR__ . "/../config/config.php";
include_once __DIR__ . "/../models/Cart.php";

class CartController 
{
    private $cartModel;

    public function __construct($conn) {
        $this->cartModel = new Cart($conn);
    }

    // Show cart page
    public function viewCart() {
        $customerId = $_SESSION['customer_id'] ?? null;
        $cartItems = [];

        // If customer logged in, fetch their cart
        if ($customerId) {
            $cartItems = $this->cartModel->getCartItems($customerId);
        }

        // Include the view safely (always use absolute path)
        include __DIR__ . "/../views/customer/cart.php";
    }

    // Checkout page
    public function checkout() 
    {
        include __DIR__ . "/../views/customer/orders.php";
    }
}

// Controller router
$conn = $conn ?? (include __DIR__ . "/../config/config.php");
$cartController = new CartController($conn);

// Route based on action
$action = $_GET['action'] ?? 'view';
if ($action === 'checkout') 
{
    $cartController->checkout();
}
else 
{
    $cartController->viewCart();
}
