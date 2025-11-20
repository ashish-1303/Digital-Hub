<?php
include_once "../../config/config.php";
include_once "../../controllers/CustomerController.php";

$customerController = new CustomerController($conn);
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
  $email = $_POST['email'];
  $password = $_POST['password'];
  $msg = $customerController->login($email, $password);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Login</title>
  <style>
    * 
    {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: "Poppins", sans-serif;
    }

    body 
    {
      background: linear-gradient(135deg, #007bff, #00bcd4);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    nav 
    {
      width: 100%;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 20px;
      position: sticky;
      top: 0;
      z-index: 10;
    }

    nav .logo 
    {
      font-size: 20px;
      font-weight: 600;
      letter-spacing: 1px;
    }

    nav ul 
    {
      list-style: none;
      display: flex;
      gap: 20px;
    }

    nav ul li a 
    {
      color: white;
      text-decoration: none;
      font-weight: 500;
      position: relative;
      transition: color 0.3s ease;
      padding-bottom: 2px;
    }

    /* Modern underline hover animation */
    nav ul li a::after 
    {
      content: "";
      position: absolute;
      left: 0;
      bottom: 0;
      width: 0%;
      height: 2px;
      background-color: white;
      transition: width 0.3s ease;
    }

    nav ul li a:hover::after 
    {
      width: 100%;
    }

    .menu-icon 
    {
      display: none;
      font-size: 24px;
      cursor: pointer;
    }

    @media (max-width: 768px) 
    {
      nav ul {
        display: none;
        flex-direction: column;
        background-color: #007bff;
        position: absolute;
        top: 60px;
        right: 0;
        width: 100%;
        text-align: center;
      }

      nav ul.active {
        display: flex;
      }

      .menu-icon {
        display: block;
      }

      nav ul li a::after {
        display: none; 
      }

      nav ul li a:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
      }
    }

    .login-container 
    {
      background: #fff;
      padding: 30px 25px;
      border-radius: 12px;
      width: 90%;
      max-width: 380px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      text-align: center;
      margin-top: 40px;
    }

    h2 
    {
      margin-bottom: 25px;
      color: #333;
    }

    form 
    {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    label 
    {
      align-self: flex-start;
      margin-bottom: 6px;
      font-weight: 500;
      color: #333;
    }

    input[type="email"],
    input[type="password"] 
    {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
      transition: border-color 0.3s ease;
    }

    input:focus 
    {
      border: 2px solid #007bff;
      outline: none;
    }

    button 
    {
      width: 100%;
      background: #007bff;
      color: white;
      border: none;
      padding: 10px 0;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover 
    {
      background: #0056b3;
    }

    p 
    {
      margin-top: 15px;
      color: black;
      font-weight: 500;
    }
    p a 
    {
      color: #007bff;
    }

    @media (max-width: 480px) 
    {
      .login-container {
        padding: 25px 20px;
      }
      h2 {
        font-size: 22px;
      }
      input,
      button {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

  <nav>
    <div class="logo">DigitalHub</div>
    <div class="menu-icon" onclick="toggleMenu()">☰</div>
    <ul id="menu">
      <li><a href="index.php">Home</a></li>
      <li><a href="cart.php">Cart</a></li>
      <li><a href="orders_list.php">Orders</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

  <div class="login-container">
    <h2>Customer Login</h2>
    <form method="post" autocomplete="off">
      <label for="email">Email:</label>
      <input type="email" name="email" id="email" required>

      <label for="password">Password:</label>
      <input type="password" name="password" id="password" required>

      <button type="submit">Login</button>

      <p>Don't have an account? <a href="register.php">Register</a></p>
    </form>
    <p><?= htmlspecialchars($msg); ?></p>
  </div>

  <script>
    function toggleMenu() 
    {
      document.getElementById("menu").classList.toggle("active");
    }
  </script>

</body>
</html>
