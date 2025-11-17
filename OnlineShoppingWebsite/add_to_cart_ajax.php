<?php
session_start();
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
  $prod_id = intval($_POST['id']);
  if (isset($_SESSION['cart'][$prod_id])) {
    $_SESSION['cart'][$prod_id]++;
  } else {
    $_SESSION['cart'][$prod_id] = 1;
  }
  echo json_encode(["status" => "success"]);
  exit;
}
echo json_encode(["status" => "error"]);
