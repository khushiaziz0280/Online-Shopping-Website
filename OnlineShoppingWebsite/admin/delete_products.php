<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

include '../includes/db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Get product image file name
    $result = $conn->query("SELECT image FROM product WHERE id = $id LIMIT 1");
    if ($result->num_rows) {
        $img = $result->fetch_assoc()['image'];
        $img_path = '../assets/images/' . $img;
        if (file_exists($img_path)) {
            unlink($img_path);
        }
    }

    // Delete product record
    $conn->query("DELETE FROM product WHERE id = $id");
}

header('Location: products.php');
exit;
