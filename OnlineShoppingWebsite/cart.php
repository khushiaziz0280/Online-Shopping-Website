<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

// Handle quantity update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
  foreach ($_POST['quantities'] as $prod_id => $qty) {
    $prod_id = intval($prod_id);
    $qty = intval($qty);
    if ($qty > 0) {
      $_SESSION['cart'][$prod_id] = $qty;
    } else {
      unset($_SESSION['cart'][$prod_id]);
    }
  }
}

$cart = $_SESSION['cart'];
$products_in_cart = [];
$total_price = 0.0;

if ($cart) {
  $ids = implode(',', array_keys($cart));
  $sql = "SELECT * FROM product WHERE id IN ($ids)";
  $result = $conn->query($sql);
  while ($row = $result->fetch_assoc()) {
    $row['quantity'] = $cart[$row['id']];
    $products_in_cart[] = $row;
    $total_price += $row['price'] * $row['quantity'];
  }
}

$show_form = count($products_in_cart) > 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Shopping Cart - Global Shopping Point</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
  body {
    background: linear-gradient(180deg, #fff7f3, #ffe9e0);
    font-family: "Poppins", sans-serif;
    color: #333;
  }
  .navbar {
    background: linear-gradient(90deg, #ffb88c, #de6262);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  }
  .navbar-brand {
    color: #fff !important;
    font-weight: 600;
  }
  .cart-container {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    padding: 40px;
    margin-top: 40px;
    transition: all 0.3s ease;
  }
  .cart-container:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  }
  h2 {
    font-weight: 600;
    color: #de6262;
  }
  .btn-peach {
    background: linear-gradient(90deg, #ffb88c, #de6262);
    color: #fff;
    border: none;
    border-radius: 10px;
    transition: all 0.3s ease;
    font-weight: 500;
  }
  .btn-peach:hover {
    background: linear-gradient(90deg, #de6262, #ffb88c);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(222,98,98,0.3);
  }
  table {
    border-radius: 15px;
    overflow: hidden;
  }
  thead {
    background: linear-gradient(90deg, #ffb88c, #de6262);
    color: white;
  }
  .form-control, .form-select, textarea {
    border-radius: 10px;
    box-shadow: none !important;
    border: 1px solid #ddd;
  }
  .checkout-box {
    background: #fffaf7;
    padding: 25px;
    border-radius: 15px;
    border: 1px solid #ffe0cc;
    box-shadow: 0 4px 15px rgba(255,184,140,0.2);
  }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">Global Shopping Point</a>
  </div>
</nav>

<div class="container cart-container">
  <h2 class="mb-4"><i class="fa fa-shopping-cart me-2"></i>Your Cart</h2>

  <?php if (!$show_form): ?>
    <p>Your cart is empty. <a href="index.php" class="text-decoration-none text-danger fw-semibold">Continue Shopping</a></p>
  <?php else: ?>

  <form method="post">
    <div class="table-responsive mb-4">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Product</th>
            <th>Price (₹)</th>
            <th>Quantity</th>
            <th>Subtotal (₹)</th>
            <th>Remove</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products_in_cart as $p): ?>
            <tr>
              <td><?php echo htmlspecialchars($p['name']); ?></td>
              <td>₹<?php echo number_format($p['price'], 2); ?></td>
              <td>
                <input type="number" name="quantities[<?php echo $p['id']; ?>]" value="<?php echo $p['quantity']; ?>" min="1" class="form-control text-center" style="width: 80px;" />
              </td>
              <td>₹<?php echo number_format($p['price'] * $p['quantity'], 2); ?></td>
              <td><input type="checkbox" name="quantities[<?php echo $p['id']; ?>]" value="0" /></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr class="fw-semibold">
            <td colspan="3" class="text-end">Total:</td>
            <td>₹<?php echo number_format($total_price, 2); ?></td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>
    <button type="submit" name="update_cart" class="btn btn-peach mb-4"><i class="fa fa-refresh me-2"></i>Update Cart</button>
  </form>

  <div class="checkout-box">
    <h3 class="fw-bold mb-3 text-secondary">Checkout Details</h3>
    <form method="post">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label>Name</label>
          <input type="text" name="user_name" class="form-control" required />
        </div>
        <div class="col-md-6 mb-3">
          <label>Email</label>
          <input type="email" name="user_email" class="form-control" required />
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label>Phone Number</label>
          <input type="tel" name="user_phone" class="form-control" required />
        </div>
        <div class="col-md-6 mb-3">
          <label>Country</label>
          <select name="user_country" class="form-select" required>
            <?php
            $countries = ["India","United States","United Kingdom","Australia","Canada","Japan","Germany","France","China","Brazil","South Africa"];
            foreach ($countries as $country) {
              $selected = ($country === "India") ? "selected" : "";
              echo "<option value=\"$country\" $selected>$country</option>";
            }
            ?>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label>State</label>
          <input type="text" name="user_state" class="form-control" required />
        </div>
        <div class="col-md-6 mb-3">
          <label>City</label>
          <input type="text" name="user_city" class="form-control" required />
        </div>
      </div>

      <div class="mb-3">
        <label>House Address</label>
        <textarea name="user_address" class="form-control" rows="3" required></textarea>
      </div>

      <button type="submit" name="place_order" class="btn btn-peach w-100 py-2 fs-5"><i class="fa fa-whatsapp me-2"></i>Place Order on WhatsApp</button>
    </form>

    <?php
      if (isset($_POST['place_order'])) {
        $name = htmlspecialchars(trim($_POST['user_name']));
        $email = htmlspecialchars(trim($_POST['user_email']));
        $phone = htmlspecialchars(trim($_POST['user_phone']));
        $country = htmlspecialchars(trim($_POST['user_country']));
        $state = htmlspecialchars(trim($_POST['user_state']));
        $city = htmlspecialchars(trim($_POST['user_city']));
        $address = htmlspecialchars(trim($_POST['user_address']));

        $full_address = $address . ", " . $city . ", " . $state . ", " . $country;

        $message = "🛍️ New Order from Global Shopping Point:\n\n";
        foreach ($products_in_cart as $item) {
          $message .= "- ".$item['name']." (₹".$item['price']." x ".$item['quantity'].")\n";
        }
        $message .= "\nTotal: ₹" . number_format($total_price, 2) . "\n\n";
        $message .= "📦 Customer Details:\nName: $name\nEmail: $email\nPhone: $phone\nAddress: $full_address";

        $whatsapp_number = "919727864551";
        $url = "https://wa.me/$whatsapp_number?text=" . urlencode($message);

        unset($_SESSION['cart']);

        echo '<div class="text-center mt-4"><a href="' . $url . '" target="_blank" class="btn btn-success px-4 py-2 fs-6"><i class="fa fa-check-circle me-2"></i>Click here to confirm your order on WhatsApp</a></div>';
      }
    ?>
  </div>

  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
