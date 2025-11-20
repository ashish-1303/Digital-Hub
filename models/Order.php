<?php
class Order 
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Create a new order
    public function createOrder($customerId, $productId, $quantity, $totalAmount)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO orders (customer_ID, product_ID, quantity, total_amount, status, order_date)
            VALUES (?, ?, ?, ?, 'Pending', NOW())
        ");
        $stmt->bind_param("iiid", $customerId, $productId, $quantity, $totalAmount);
        return $stmt->execute();
    }

    // Get all orders (for admin view)
    public function getAllOrders()
    {
        $sql = "
            SELECT 
                o.order_ID,
                c.name AS customer_name,
                p.name AS product_name,
                o.quantity,
                o.total_amount,
                o.status,
                o.order_date
            FROM orders o
            JOIN customer c ON o.customer_ID = c.Customer_ID
            JOIN products p ON o.product_ID = p.id
            ORDER BY o.order_ID DESC
        ";
        $result = $this->conn->query($sql);
        return $result ?: [];
    }

    // Get all orders of a specific customer
    public function getOrdersByCustomer($customerId)
    {
        $stmt = $this->conn->prepare("
            SELECT 
                o.order_ID,
                p.name AS product_name,
                o.quantity,
                o.total_amount,
                o.status,
                o.order_date
            FROM orders o
            JOIN products p ON o.product_ID = p.id
            WHERE o.customer_ID = ?
            ORDER BY o.order_ID DESC
        ");
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Update order status
    public function updateOrderStatus($orderId, $status)
    {
        $stmt = $this->conn->prepare("UPDATE orders SET status = ? WHERE order_ID = ?");
        $stmt->bind_param("si", $status, $orderId);
        return $stmt->execute();
    }

    // Count total orders (for admin dashboard)
    public function countOrders()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM orders");
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
}
?>
