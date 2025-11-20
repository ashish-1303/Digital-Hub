<?php
class Cart 
{
    private $conn;

    public function __construct($db) 
    {
        $this->conn = $db;
    }

    // Add product to cart
    public function addToCart($customerId, $productId, $quantity = 1) {
        try {
            // Check if the product already exists in the cart
            $stmt = $this->conn->prepare("SELECT id, quantity FROM cart WHERE customer_id = ? AND product_id = ?");
            $stmt->bind_param("ii", $customerId, $productId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                // Product already exists — update its quantity
                $item = $result->fetch_assoc();
                $newQty = $item['quantity'] + $quantity;

                $update = $this->conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                $update->bind_param("ii", $newQty, $item['id']);
                $update->execute();
                $update->close();
            } else {
                // Insert as a new cart item
                $insert = $this->conn->prepare("INSERT INTO cart (customer_id, product_id, quantity) VALUES (?, ?, ?)");
                $insert->bind_param("iii", $customerId, $productId, $quantity);
                $insert->execute();
                $insert->close();
            }

            $stmt->close();
        } catch (Exception $e) {
            error_log("Cart Add Error: " . $e->getMessage());
        }
    }

    // Update cart item quantity (min = 1)
    public function updateCartItem($cartId, $quantity, $customerId) {
        $quantity = max(1, (int)$quantity);
        $stmt = $this->conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND customer_id = ?");
        $stmt->bind_param("iii", $quantity, $cartId, $customerId);
        $stmt->execute();
        $stmt->close();
    }

    // Remove a specific item
    public function removeCartItem($cartId, $customerId) {
        $stmt = $this->conn->prepare("DELETE FROM cart WHERE id = ? AND customer_id = ?");
        $stmt->bind_param("ii", $cartId, $customerId);
        $stmt->execute();
        $stmt->close();
    }

    // Fetch all cart items for a customer
    public function getCartItems($customerId) {
        $stmt = $this->conn->prepare("
            SELECT 
                c.id AS cart_id, 
                c.product_id, 
                c.quantity, 
                p.name AS product_name, 
                p.price, 
                p.image 
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.customer_id = ?
        ");
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        return $result;
    }

    // Clear all items in cart (after successful order)
    public function clearCart($customerId) {
        $stmt = $this->conn->prepare("DELETE FROM cart WHERE customer_id = ?");
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
        $stmt->close();
    }
}
?>
