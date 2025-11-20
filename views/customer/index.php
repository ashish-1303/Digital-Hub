<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DigitalHub - Smart Shopping for Smart People</title>

  <style>
    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:"Poppins",Arial,sans-serif
    }
    body
    {
      background:linear-gradient(to bottom right,#e8f2ff,#ffffff);
      color:#333;overflow-x:hidden;
    }

    header
    {
      background:linear-gradient(90deg,#004aad,#007bff);
      color:#fff;
      padding:18px 40px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      box-shadow:0 2px 10px rgba(0,0,0,0.25);
      flex-wrap:wrap;
    }
    header h1
    {
      font-size:26px;
      font-weight:700;
      display:flex;
      align-items:center;
      gap:10px;
      white-space:nowrap;
    }
    .tagline
    {
      font-size:14px;
      font-style:italic;
      color:#dbe7ff;
    }

    .menu
    {
      position:relative;
      display:inline-block;
    }
    .menu button
    {
      background:#fff;
      color:#0056b3;
      padding:9px 14px;
      font-size:15px;
      border:none;
      border-radius:6px;
      font-weight:bold;
      cursor:pointer;
      transition:0.3s;
    }
    .menu button:hover
    {
      background:#004aad;
      color:#fff;
      box-shadow:0 0 12px rgba(255,255,255,0.6);
    }
    .menu-content
    {
      display:none;
      position:absolute;
      right:0;
      background:#fff;
      min-width:180px;
      border-radius:6px;
      box-shadow:0 4px 8px rgba(0,0,0,0.2);z-index:1;
    }
    .menu-content a
    {
      color:#007bff;text-decoration:none;
      padding:10px 15px;display:block;
    }
    .menu-content a:hover
    {
      background:#f4f7fb;
    }
    .menu:hover .menu-content
    {
      display:block;
    }

    .main
    {
      display:flex;justify-content:space-between;
      align-items:center;gap:40px;flex-wrap:wrap;
      padding:50px 70px;
    }

    .left
    {
      flex:1;display:flex;flex-direction:column;gap:25px;
    }
    .box
    {
      padding:30px;border-radius:12px;text-align:center;
      transition:.4s;box-shadow:0 4px 12px rgba(0,0,0,0.1);
      cursor:pointer;
    }
    .box:hover
    {
      transform:translateY(-8px)scale(1.02);
      box-shadow:0 10px 25px rgba(0,80,255,0.3);
    }
    .blue
    {
      background:linear-gradient(135deg,#007bff,#004aad);
      color:#fff;
    }
    .white
    {
      background:#fff;
      color:#333;
      border:2px solid #007bff;
    }

    .box h2
    {
      font-size:22px;
      margin-bottom:10px;
    }
    .box p
    {
      font-size:16px;
      margin-bottom:10px;
    }

    .btn
    {
      background:#007bff;color:#fff;border:none;
      padding:12px 24px;border-radius:8px;font-weight:bold;
      cursor:pointer;transition:.3s;
      box-shadow:0 0 10px rgba(0,123,255,0.4);
      animation:pulse 2.5s infinite;
    }
    .btn:hover
    {
      background:#0056b3;transform:scale(1.07);
      box-shadow:0 0 20px rgba(0,86,179,0.6);
    }
    @keyframes pulse
    {
      0%{box-shadow:0 0 10px rgba(0,123,255,0.4);}
      50%{box-shadow:0 0 25px rgba(0,123,255,0.7);}
      100%{box-shadow:0 0 10px rgba(0,123,255,0.4);}
    }

    .right
    {
      flex:1.2;
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
      gap:25px;justify-items:center;
    }
    .right img
    {
      width:200px;height:170px;border-radius:10px;
      object-fit:cover;
      box-shadow:0 4px 12px rgba(0,0,0,0.1);
      transition:.4s;
    }
    .right img:hover
    {
      transform:scale(1.08);
      box-shadow:0 8px 20px rgba(0,80,255,0.3);
    }

    .fade
    {
      opacity:0;
      transform:translateY(30px);
      transition:opacity .6s ease,transform .6s ease;
    }
    .fade.show
    {
      opacity:1;
      transform:translateY(0);
    }

    footer
    {
      text-align:center;
      background:#0056b3;
      color:#fff;
      padding:12px;
      font-size:14px;
      margin-top:50px;
      box-shadow:0 -3px 10px rgba(0,0,0,0.15);
    }

    @media(max-width:900px)
    {
      .main
      {
        flex-direction:column;
        text-align:center;
      }
      .right
      {
        grid-template-columns:repeat(auto-fit,minmax(140px,1fr));
      }
    }
  </style>
</head>
<body>

  <header>

    <h1>🛒 DigitalHub 
      <span class="tagline">| “Smart Shopping. Smart Living.”</span>
    </h1>

    <div class="menu">

      <button>Home ▾</button>
      <div class="menu-content">
        <a href="../admin/admin_login.php">Admin Login</a>
        <a href="./login.php">Customer Login</a>
        <a href="../products.php">Products</a>
      </div>

    </div>
  </header>

  <section class="main">

    <div class="left">
      <div class="box blue fade">
        <h2>💥 Mega Sale!</h2>
        <p>Up to <strong>60% OFF</strong> on top electronics.</p>
        <p>Grab your deal before it ends!</p>
      </div>

      <div class="box white fade">
        <h2>🎁 Limited Offer!</h2>
        <p>Buy 1 Get 1 Free on selected brands.</p>
        <button class="btn" onclick="location.href='../products.php'">Shop Now</button>
      </div>
    </div>

    <div class="right fade">
      <img src="../../images/oven.jpg" alt="Oven">
      <img src="../../images/headphones.jpg" alt="Headphones">
      <img src="../../images/earbuds.jpg" alt="Earbuds">
      <img src="../../images/samsung_tv.jpg" alt="TV">
      <img src="../../images/iphone15.webp" alt="Iphone">
      <img src="../../images/hp_laptop.jpg" alt="Laptop">
    </div>

  </section>

  <footer>
    © 2025 DigitalHub | Made by Dev, Het and Ashish
  </footer>

  <!-- JS: Scroll Fade Animation -->

  <script>

    const els=document.querySelectorAll('.fade');
    const obs=new IntersectionObserver(e => {
      e.forEach(x => 
      {
        if(x.isIntersecting)x.target.classList.add('show');
      });
    }, {threshold:0.2});
    els.forEach(el => obs.observe(el));
    
  </script>

</body>
</html>