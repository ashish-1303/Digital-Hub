<?php
include_once __DIR__ . "/../models/Product.php";

class ProductController 
{
    private $conn;
    private $productModel;

    public function __construct($conn) 
    {
        $this->conn = $conn;
        $this->productModel = new Product($conn);
    }

    // Fetch all products
    public function getAllProducts() 
    {
        return $this->productModel->getAllProducts();
    }

    // Fetch single product by ID
    public function getProductById($id) 
    {
        return $this->productModel->getProductById($id);
    }

    // Add a new product
    public function addProduct($postData, $fileData) 
    {
        $name = trim($postData['name']);
        $brand = trim($postData['brand']);
        $price = $postData['price'];
        $stock = $postData['stock'];
        $desc = trim($postData['description']);
        $image = '';

        // Handle uploaded image
        if (isset($fileData['image']) && $fileData['image']['error'] === 0) 
        {
            $image = $this->uploadImage($fileData['image']);
        } elseif (!empty($postData['image'])) {
            // Optional manual image path
            $image = trim($postData['image']);
        }

        // Ensure relative path starts with './'
        if ($image && strpos($image, './') !== 0) {
            $image = './' . $image;
        }

        if ($image !== '') {
            return $this->productModel->addProduct($name, $brand, $price, $stock, $desc, $image);
        }

        return false;
    }

    // Update existing product
    public function updateProducts($postData, $fileData) 
    {
        $id = $postData['pid'];
        $name = trim($postData['name']);
        $brand = trim($postData['brand']);
        $price = $postData['price'];
        $stock = $postData['stock'];
        $desc = trim($postData['description']);
        $image = null;

        // Handle new image upload
        if (isset($fileData['image']) && $fileData['image']['error'] === 0) 
        {
            $image = $this->uploadImage($fileData['image']);

            if ($image && strpos($image, './') !== 0) {
                $image = './' . $image;
            }
        }

        return $this->productModel->updateProduct($id, $name, $brand, $price, $stock, $desc, $image);
    }

    // Delete product
    public function deleteProduct($id) 
    {
        return $this->productModel->deleteProduct($id);
    }

    // Count total products
    public function getProductCount() 
    { 
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM products");
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    // Upload image without timestamp
    private function uploadImage($file) 
    {
        $imagesDir = __DIR__ . "/../../images/";
        if (!is_dir($imagesDir)) {
            mkdir($imagesDir, 0755, true);
        }

        // Use original file name but sanitize spaces
        $fileName = preg_replace('/\s+/', '_', basename($file['name']));
        $targetFile = $imagesDir . $fileName;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return './images/' . $fileName; // consistent with old products
        }

        return null;
    }
}
?>
