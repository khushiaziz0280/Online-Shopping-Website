<?php
session_start();
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
  $prod_id = intval($_GET['id']);
  if (!in_array($prod_id, $_SESSION['cart'])) {
    $_SESSION['cart'][] = $prod_id;
  }
}
header('Location: cart.php');
exit;
?>
