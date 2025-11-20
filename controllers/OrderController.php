<?php
include_once __DIR__ . "/../models/Order.php";
include_once __DIR__ . "/../models/Cart.php";

class OrderController 
{
    private $conn;
    private $orderModel;
    private $cartModel;

    public function __construct($conn) 
    {
        $this->conn = $conn;
        $this->orderModel = new Order($conn);
        $this->cartModel = new Cart($conn);
    }

    public function placeOrder($customerId) 
    {
        $cartItems = $this->cartModel->getCartItems($customerId);

        // Check if cartItems is a mysqli_result or array
        if (!$cartItems || (is_object($cartItems) && $cartItems->num_rows == 0)) {
            return "Your cart is empty!";
        }

        $total = 0;
        $items = is_object($cartItems) ? $cartItems->fetch_all(MYSQLI_ASSOC) : $cartItems;

        foreach ($items as $item) {
            $total += $item['price'];
        }

        $orderId = $this->orderModel->createOrder($customerId, $total);

        if ($orderId) {
            foreach ($items as $item) {
                $this->orderModel->addOrderItem($orderId, $item['product_id'], $item['quantity'], $item['price']);
            }
            $this->cartModel->clearCart($customerId);
            return "Order placed successfully!";
        }
        return "Failed to place order!";
    }

    public function getOrdersByCustomer($customerId) 
    {
        $result = $this->orderModel->getOrdersByCustomer($customerId);
        $orders = [];

        if ($result) {
            if (is_object($result)) {
                while ($row = $result->fetch_assoc()) {
                    $orders[] = $row;
                }
            } elseif (is_array($result)) {
                $orders = $result;
            }
        }
        return $orders;
    }

    public function getAllOrders() 
    {
        $result = $this->orderModel->getAllOrders();
        $orders = [];

        if ($result) {
            if (is_object($result)) {
                while ($row = $result->fetch_assoc()) {
                    $orders[] = $row;
                }
            } elseif (is_array($result)) {
                $orders = $result;
            }
        }
        return $orders;
    }

    public function getOrderCount() 
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM orders");
        if ($result && $row = $result->fetch_assoc()) {
            return $row['total'] ?? 0;
        }
        return 0;
    }
}
?>
