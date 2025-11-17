<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>How to Order - Global Shopping Point</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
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

    h2 {
      color: #ff6f3c;
      font-weight: 600;
      margin-bottom: 1rem;
    }

    .container {
      background: #fffaf5;
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 4px 20px rgba(255, 160, 100, 0.2);
      animation: fadeIn 1.2s ease;
    }

    ol {
      line-height: 1.8;
    }

    ol li strong {
      color: #ff6f3c;
    }

    a {
      color: #ff6f3c;
      text-decoration: none;
      font-weight: 500;
    }

    a:hover {
      text-decoration: underline;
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
        <li class="nav-item"><a class="nav-link active" href="how_to_order.php">How to Order</a></li>
        <li class="nav-item"><a class="nav-link" href="about_us.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h2 class="mb-4">How to Order</h2>

  <ol class="fs-5">
    <li>
      <strong>Browse Products:</strong><br />
      Explore products by visiting our <a href="index.php">homepage</a> or selecting desired categories from the menu.
    </li>
    <li class="mt-3">
      <strong>Add to Cart:</strong><br />
      Choose products you want by clicking the <em>Add to Cart</em> button on the product cards.
    </li>
    <li class="mt-3">
      <strong>View Cart and Checkout:</strong><br />
      Click on the <em>Cart</em> link in the navigation bar to view selected items. Fill in your details like name, email, phone, and address.
    </li>
    <li class="mt-3">
      <strong>Place Order on WhatsApp:</strong><br />
      Click the <em>Place Order on WhatsApp</em> button to open WhatsApp with your order details pre-filled. Confirm your order by sending the message to us.
    </li>
    <li class="mt-3">
      <strong>Payment and Confirmation:</strong><br />
      After receiving your order, we will confirm the total payment amount via WhatsApp. Complete payment as instructed to process your order.
    </li>
    <li class="mt-3">
      <strong>Order Delivery:</strong><br />
      Once payment is confirmed, your order will be processed and delivered to your address.
    </li>
  </ol>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
