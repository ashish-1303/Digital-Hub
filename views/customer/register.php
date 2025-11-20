<?php
include_once __DIR__ . "/../../config/config.php";
include_once __DIR__ . "/../../models/Customer.php";
include_once __DIR__ . "/../../controllers/CustomerController.php";

$customerController = new CustomerController($conn);
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];

  $msg = $customerController->register($_POST);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Registration</title>
  <style>
    * 
    { box-sizing: border-box;
        margin: 0; 
        padding: 0; 
        font-family: "Poppins", sans-serif; 
    }
    body 
    {
      background: linear-gradient(135deg, #007bff, #00bcd4);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .register-container 
    {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      width: 90%;
      max-width: 400px;
      padding: 30px 25px;
      text-align: center;
    }

    h2 
    {
      margin-bottom: 25px;
      color: #333;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input 
    {
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
      width: 100%;
    }

    input:focus 
    {
      border: 2px solid #007bff;
      outline: none;
    }

    button 
    {
      background: #007bff;
      color: white;
      border: none;
      padding: 10px 0;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover 
    {
      background: #0056b3;
    }

    p 
    {
      margin-top: 15px;
      font-weight: 500;
    }

    p a 
    {
      color: #007bff;
      text-decoration: none;
    }

    p a:hover 
    {
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      .register-container { padding: 25px 20px; }
      h2 { font-size: 22px; }
      input, button { font-size: 14px; }
    }
  </style>
</head>
<body>

  <div class="register-container">

    <h2>Customer Registration</h2>

    <form method="post" autocomplete="off">

      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="text" name="phone" placeholder="Phone Number" required>
      <input type="text" name="address" placeholder="Address" required>
      <button type="submit">Register</button>

    </form>

    <p style="color:green; font-weight:bold;"><?= htmlspecialchars($msg); ?></p>

    <p>Already have an account? <a href="login.php">Login</a></p>

  </div>

</body>
</html>
