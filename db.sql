CREATE DATABASE project;
USE project;

-- Product Table
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  brand varchar(50),
  price DECIMAL(10,2),
  stock INT,
  description TEXT,
  image VARCHAR(255)
);

-- Customer Table
CREATE TABLE customer (
  Customer_ID INT AUTO_INCREMENT PRIMARY KEY,
  Name VARCHAR(100),
  Email VARCHAR(100) UNIQUE,
  Password VARCHAR(255),
  Phone_No VARCHAR(15),
  Address TEXT
);

-- Order Table
CREATE TABLE orders (
  order_ID INT AUTO_INCREMENT PRIMARY KEY,
  customer_ID INT,
  product_ID INT,
  quantity INT,
  total_amount DECIMAL(10,2),
  status VARCHAR(50) DEFAULT 'Pending',
  order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (Customer_ID) REFERENCES customer(Customer_ID),
  FOREIGN KEY (Product_ID) REFERENCES product(Product_ID)
);

--  Admin Table
CREATE TABLE admin (
  Admin_ID INT AUTO_INCREMENT PRIMARY KEY,
  Email VARCHAR(100) UNIQUE,
  Password VARCHAR(255)
);


--  Cart Table 
CREATE TABLE cart(
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT(5),
  product_id INT(5),
  quantity INT(5),
  added_at DATETIME

)
-- Insert default admin
INSERT INTO admin (Email, Password) VALUES ('admin@store.com', MD5('admin123'));