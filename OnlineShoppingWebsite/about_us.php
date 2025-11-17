<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us - Global Shopping Point</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
  <style>
    body {
      background: linear-gradient(135deg, #ffe5d9, #fff5ec);
      color: #444;
      font-family: 'Poppins', sans-serif;
    }

    .navbar {
      background: linear-gradient(90deg, #ffb88c, #fddbb0);
      border-bottom: 2px solid #fcb67e;
    }

    .navbar-brand {
      color: #5a2d0c !important;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .nav-link {
      color: #5a2d0c !important;
      font-weight: 500;
      margin-right: 10px;
      transition: color 0.3s ease;
    }

    .nav-link:hover,
    .nav-link.active {
      color: #ff6f3c !important;
    }

    h2, h4 {
      color: #ff6f3c;
      font-weight: 600;
    }

    .container {
      background: #fffaf5;
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 4px 20px rgba(255, 160, 100, 0.2);
      animation: fadeIn 1.2s ease;
    }

    ul li {
      margin-bottom: 8px;
    }

    .btn-success {
      background: linear-gradient(90deg, #ff9966, #ff5e62);
      border: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(255, 120, 70, 0.3);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">Global Shopping Point</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="how_to_order.php">How to Order</a></li>
        <li class="nav-item"><a class="nav-link active" href="about_us.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h2 class="mb-4">About Global Shopping Point</h2>

  <p>Welcome to <strong>Global Shopping Point</strong> — your official destination for a seamless and dynamic online shopping experience. Our website is designed to bring a wide variety of quality products to your fingertips, organized neatly by categories to help you easily find what you need.</p>

  <h4>Our Story</h4>
  <p>Founded with the vision to simplify online shopping, Global Shopping Point strives to connect buyers globally with trusted products and sellers. We began our journey recognizing the need for a straightforward platform where customers can browse, select, and place orders effortlessly.</p>

  <h4>What We Offer</h4>
  <p>Our platform features a rich catalog of products divided category-wise for easy navigation. Each product is showcased with detailed information and images, ensuring transparency and clarity. We offer a unique ordering method through WhatsApp, leveraging the most popular messaging app to enhance communication and provide personalized customer service.</p>

  <h4>Our Mission</h4>
  <p>We are committed to delivering a smooth shopping experience, prioritizing convenience, secure transactions, and responsive support. Our mission is to make online shopping accessible and trustworthy for customers worldwide.</p>

  <h4>Why Choose Us?</h4>
  <ul>
    <li>Easy browsing by product categories.</li>
    <li>Simple ordering process via WhatsApp for direct communication.</li>
    <li>Responsive and mobile-friendly website design.</li>
    <li>User-focused support for smooth transactions and delivery.</li>
  </ul>

  <h4>Contact Us</h4>
  <p>If you have any questions or need assistance, connect with us directly on WhatsApp by clicking the button below.</p>
  
  <div class="mt-4 text-center">
    <a href="https://wa.me/919727864551" target="_blank" 
       class="btn btn-success btn-lg shadow-lg px-4 py-2">
      <i class="fa fa-whatsapp" aria-hidden="true" style="margin-right:8px;"></i>
      Connect with Us on WhatsApp
    </a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
