<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Global Shopping Point | Shop with Style</title>

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Soft Pink & Peach Theme -->
  <style>
    :root {
      --primary: #ff7ea5;   /* Soft Pink */
      --accent: #ffb26b;    /* Soft Orange */
      --bg: #fff9f5;        /* Warm Light */
      --text: #333;
      --radius: 0.7rem;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg);
      color: var(--text);
      overflow-x: hidden;
    }

    /* Navbar */
    .navbar {
      background-color: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .navbar-brand {
      font-weight: 700;
      color: var(--primary) !important;
      font-size: 1.8rem;
      letter-spacing: 0.4px;
      display: flex;
      align-items: center;
    }

    .navbar-brand img {
      height: 45px;
      width: auto;
      margin-right: 10px;
      border-radius: 8px;
      box-shadow: 0 0 6px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .navbar-brand:hover img {
      transform: scale(1.08);
      box-shadow: 0 0 10px rgba(255, 126, 165, 0.5);
    }

    .nav-link {
      color: #555 !important;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .nav-link:hover,
    .nav-link.active {
      color: var(--primary) !important;
    }

    /* Hero */
    section.bg-light {
      background: linear-gradient(135deg, #fff1eb, #ffe4e1);
      padding: 5rem 0;
      text-align: center;
      border-bottom: 1px solid rgba(0,0,0,0.05);
      position: relative;
    }

    /* Circular logo on hero section */
    .hero-logo {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      border: 4px solid #fff;
      margin-bottom: 1.5rem;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hero-logo:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(255, 126, 165, 0.4);
    }

    section.bg-light h1 {
      color: var(--primary);
      font-size: 2.8rem;
      font-weight: 700;
    }

    section.bg-light p.lead {
      color: #555;
      max-width: 600px;
      margin: 1rem auto;
    }

    .btn-primary {
      background: var(--accent);
      border: none;
      border-radius: var(--radius);
      padding: 0.75rem 1.8rem;
      font-weight: 600;
      transition: all 0.3s;
    }

    .btn-primary:hover {
      background: #ffa25c;
      transform: translateY(-2px);
    }

    /* Search Bar */
    .search-bar {
      margin: 2rem auto;
      max-width: 500px;
      display: flex;
      gap: 10px;
    }

    .search-bar input {
      border-radius: var(--radius);
      border: 1px solid #ddd;
      padding: 0.7rem 1rem;
      flex: 1;
      background: #fff;
    }

    .search-bar button {
      border: none;
      border-radius: var(--radius);
      background-color: var(--primary);
      color: #fff;
      padding: 0.7rem 1rem;
      transition: background 0.3s;
    }

    .search-bar button:hover {
      background-color: #ff6592;
    }

    /* Product Cards */
    .card {
      border: none;
      border-radius: var(--radius);
      background: #fff;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
      transition: all 0.3s;
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .card-img-top {
      height: 230px;
      object-fit: cover;
      border-top-left-radius: var(--radius);
      border-top-right-radius: var(--radius);
    }

    .card-body {
      padding: 1rem;
    }

    .card-title {
      color: var(--primary);
      font-weight: 600;
      font-size: 1.1rem;
    }

    .card-text {
      color: #666;
      font-size: 0.9rem;
    }

    .btn-outline-primary {
      border-color: var(--primary);
      color: var(--primary);
      font-weight: 500;
    }

    .btn-outline-primary:hover {
      background: var(--primary);
      color: #fff;
    }

    .btn-dark {
      background: var(--accent);
      border: none;
      font-weight: 500;
    }

    .btn-dark:hover {
      background: #ff9d4d;
    }

    /* Price */
    .text-primary {
      color: var(--primary) !important;
      font-weight: 600;
    }

    /* Toasts */
    .toast-container {
      position: fixed;
      top: 1rem;
      right: 1rem;
      z-index: 2000;
    }

    footer {
      background: linear-gradient(90deg, #ffe5d3, #ffd6d1);
      color: #444;
      padding: 1.5rem 0;
      text-align: center;
      font-size: 0.95rem;
    }

    footer small {
      font-weight: 500;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      
      <span>Global Shopping Point</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown"
      aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">Categories</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="index.php">All Categories</a></li>
            <?php
              $cat_q = $conn->query("SELECT * FROM category ORDER BY name");
              while($cat = $cat_q->fetch_assoc()) {
                $active = (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'active' : '';
                echo '<li><a class="dropdown-item '.$active.'" href="index.php?category='.$cat['id'].'">'.htmlspecialchars($cat['name']).'</a></li>';
              }
            ?>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="about_us.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="how_to_order.php">How to Order</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php"><i class="fa fa-shopping-cart"></i> Cart</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="bg-light">
  <div class="container text-center">
    <img src="assets/images/logo.png" alt="Logo" class="hero-logo">
    <h1>Welcome to Global Shopping Point</h1>
    <p class="lead">Your one-stop shop for beautiful products at amazing prices.</p>
    <a href="#products" class="btn btn-primary mt-3">Start Shopping</a>
  </div>
</section>

<!-- Search Bar -->
<div class="container">
  <form method="GET" class="search-bar">
    <input type="text" name="search" placeholder="Search products..."
      value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
    <button type="submit"><i class="fa fa-search"></i></button>
  </form>
</div>

<!-- Products -->
<div class="container my-5" id="products">
  <div class="row g-4">
    <?php
      $sql = "SELECT * FROM product";
      $where = [];

      if (isset($_GET['category']) && is_numeric($_GET['category'])) {
        $where[] = "category_id = " . intval($_GET['category']);
      }
      if (!empty($_GET['search'])) {
        $search = $conn->real_escape_string($_GET['search']);
        $where[] = "(name LIKE '%$search%' OR details LIKE '%$search%')";
      }

      if ($where) $sql .= " WHERE " . implode(" AND ", $where);
      $sql .= " ORDER BY id DESC";

      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
        while($p = $result->fetch_assoc()) {
    ?>
    <div class="col-sm-6 col-md-4 col-lg-3">
      <div class="card h-100">
        <img src="assets/images/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" class="card-img-top">
        <div class="card-body">
          <h5 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h5>
          <p class="card-text"><?php echo htmlspecialchars(mb_strimwidth($p['details'], 0, 60, '...')); ?></p>
        </div>
        <div class="d-flex justify-content-between px-3 mb-3">
          <button class="btn btn-dark btn-sm add-to-cart-btn" data-id="<?php echo $p['id']; ?>"><i class="fa fa-cart-plus"></i> Add</button>
          <a href="product_details.php?id=<?php echo $p['id']; ?>" class="btn btn-outline-primary btn-sm">View</a>
        </div>
        <div class="text-center px-3 pb-3">
          <h5 class="text-primary">₹<?php echo htmlspecialchars($p['price']); ?></h5>
        </div>
      </div>
    </div>
    <?php
        }
      } else {
        echo "<p class='text-center text-muted'>No products found for your search.</p>";
      }
    ?>
  </div>
</div>

<!-- Footer -->
<footer>
  <div class="container">
    <small>&copy; 2025 Global Shopping Point</small>
  </div>
</footer>

<!-- Toasts -->
<div class="toast-container">
  <div id="cartToast" class="toast align-items-center text-bg-success border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body">Product added to cart successfully!</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
  <div id="errorToast" class="toast align-items-center text-bg-danger border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body">Oops! Something went wrong.</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  $(document).ready(function(){
    const cartToast = new bootstrap.Toast($('#cartToast')[0]);
    const errorToast = new bootstrap.Toast($('#errorToast')[0]);

    $('.add-to-cart-btn').click(function(){
      var productId = $(this).data('id');
      $.ajax({
        url: 'add_to_cart_ajax.php',
        type: 'POST',
        data: {id: productId},
        success: function(response) {
          cartToast.show();
        },
        error: function() {
          errorToast.show();
        }
      });
    });
  });
</script>

</body>
</html>
