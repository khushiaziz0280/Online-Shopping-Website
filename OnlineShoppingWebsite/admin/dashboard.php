<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard - Global Shopping Point</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  body {
    background: linear-gradient(135deg, #FFD6D6, #FFE8D6);
    font-family: 'Poppins', sans-serif;
    animation: fadeIn 1s ease-in-out;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .navbar {
    background: linear-gradient(135deg, #FF9E80, #FFBFA9);
    box-shadow: 0 3px 15px rgba(255, 154, 90, 0.3);
  }

  .navbar-brand {
    font-weight: 700;
    color: white !important;
    letter-spacing: 0.5px;
  }

  .btn-logout {
    background-color: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.4);
    color: #fff;
    font-weight: 500;
    border-radius: 8px;
    transition: 0.3s;
  }

  .btn-logout:hover {
    background-color: #fff;
    color: #FF7043;
    border-color: #fff;
  }

  .dashboard-container {
    background: #fff;
    border-radius: 20px;
    padding: 40px 30px;
    box-shadow: 0 6px 25px rgba(255, 154, 90, 0.25);
    margin-top: 60px;
    transition: all 0.3s ease;
  }

  h2 {
    color: #FF7043;
    font-weight: 700;
  }

  .list-group-item {
    border: none;
    border-radius: 10px;
    margin-bottom: 12px;
    font-weight: 500;
    color: #444;
    transition: all 0.3s ease;
    background: #FFF2ED;
  }

  .list-group-item:hover {
    background: linear-gradient(135deg, #FFBFA9, #FFE2D1);
    color: #fff;
    transform: scale(1.03);
    box-shadow: 0 4px 15px rgba(255, 154, 90, 0.3);
  }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Admin Dashboard</a>
    <div class="ms-auto">
      <a href="logout.php" class="btn btn-logout">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
  <div class="dashboard-container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
    <p class="mt-3">Use the links below to manage your website content:</p>

    <div class="list-group mt-4">
      <a href="categories.php" class="list-group-item list-group-item-action">
        📂 Manage Categories
      </a>
      <a href="products.php" class="list-group-item list-group-item-action">
        🛍️ Manage Products
      </a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
