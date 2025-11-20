<?php
class Product {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Fetch all products
    public function getAllProducts() {
        $sql = "SELECT * FROM products ORDER BY id DESC";
        return $this->conn->query($sql);
    }

    // Fetch a single product by ID
    public function getProductById($id) 
    {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Add new product
    public function addProduct($name, $brand, $price, $stock, $description, $image) 
    {
        $stmt = $this->conn->prepare("INSERT INTO products (name, brand, price, stock, description, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdiss", $name, $brand, $price, $stock, $description, $image);
        return $stmt->execute();
    }

    // Update product
    public function updateProduct($id, $name, $brand, $price, $stock, $description, $image = null) {
        if ($image) {
            $stmt = $this->conn->prepare("UPDATE products SET name=?, brand=?, price=?, stock=?, description=?, image=? WHERE id=?");
            $stmt->bind_param("ssdissi", $name, $brand, $price, $stock, $description, $image, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE products SET name=?, brand=?, price=?, stock=?, description=? WHERE id=?");
            $stmt->bind_param("ssdisi", $name, $brand, $price, $stock, $description, $id);
        }
        return $stmt->execute();
    }

    // Delete product
    public function deleteProduct($id) 
    {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Count total products
    public function countProducts() 
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM products");
        $row = $result->fetch_assoc();
        return $row['total'];
    }
}
?>
