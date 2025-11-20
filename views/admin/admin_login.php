<?php
include_once "../../config/config.php";
include_once "../../controllers/AdminController.php";

$adminController = new AdminController($conn);
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
  $email = $_POST['email'];
  $password = $_POST['password'];
  $msg = $adminController->login($email, $password);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <style>
    * {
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
      justify-content: center;
      align-items: center;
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
      border-color: #007bff;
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
      color: red;
      font-weight: 500;
    }

    /* Mobile adjustments */
    @media (max-width: 480px) {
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
  <div class="login-container">
    <h2>Admin Login</h2>
    <form method="post">
      <label for="email">Email:</label>
      <input type="email" name="email" id="email" required>

      <label for="password">Password:</label>
      <input type="password" name="password" id="password" required>

      <button type="submit">Login</button>
    </form>
    <p><?= htmlspecialchars($msg); ?></p>
  </div>
</body>
</html>
