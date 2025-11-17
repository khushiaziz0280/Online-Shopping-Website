<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include '../includes/db.php';

$err = '';
$msg = '';

// Fetch categories for dropdown
$cats = $conn->query("SELECT * FROM category ORDER BY name");

// Handle Add Product
if (isset($_POST['add_product'])) {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $category_id = intval($_POST['category_id']);
    $price = floatval($_POST['price']);
    $details = $conn->real_escape_string(trim($_POST['details']));
    $allowed_ext = ['jpg','jpeg','png','gif'];

    // Main image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext)) {
            $err = "Invalid main image format.";
        } else {
            $newFileName = uniqid('main_') . '.' . $ext;
            $dest_path = '../assets/images/' . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                // Insert main product
                $conn->query("INSERT INTO product (category_id, name, price, details, image)
                              VALUES ($category_id, '$name', $price, '$details', '$newFileName')");
                $product_id = $conn->insert_id;

                // ✅ Handle multiple extra images
                if (isset($_FILES['extra_images']) && count($_FILES['extra_images']['name']) > 0) {
                    for ($i = 0; $i < count($_FILES['extra_images']['name']); $i++) {
                        if ($_FILES['extra_images']['error'][$i] === UPLOAD_ERR_OK) {
                            $extraTmp = $_FILES['extra_images']['tmp_name'][$i];
                            $extraName = basename($_FILES['extra_images']['name'][$i]);
                            $extraExt = strtolower(pathinfo($extraName, PATHINFO_EXTENSION));

                            if (in_array($extraExt, $allowed_ext)) {
                                $newExtraName = uniqid('extra_') . '.' . $extraExt;
                                $extraPath = '../assets/images/' . $newExtraName;

                                if (move_uploaded_file($extraTmp, $extraPath)) {
                                    $conn->query("INSERT INTO product_images (product_id, image)
                                                  VALUES ($product_id, '$newExtraName')");
                                }
                            }
                        }
                    }
                }

                $msg = "Product and all extra images added successfully.";
            } else {
                $err = "Error uploading main image.";
            }
        }
    } else {
        $err = "Main image is required.";
    }
}

// Handle Delete Product
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = intval($_GET['delete']);

    // Delete extra images
    $res_extra = $conn->query("SELECT image FROM product_images WHERE product_id = $del_id");
    while ($row_extra = $res_extra->fetch_assoc()) {
        $extra_path = '../assets/images/' . $row_extra['image'];
        if (file_exists($extra_path)) unlink($extra_path);
    }
    $conn->query("DELETE FROM product_images WHERE product_id = $del_id");

    // Delete main image
    $res = $conn->query("SELECT image FROM product WHERE id = $del_id LIMIT 1");
    if ($res->num_rows) {
        $img = $res->fetch_assoc()['image'];
        $img_path = '../assets/images/' . $img;
        if (file_exists($img_path)) unlink($img_path);
    }

    $conn->query("DELETE FROM product WHERE id = $del_id");
    $msg = "Product and related images deleted successfully.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Manage Products - Admin Panel</title>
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
}
.btn-logout {
    background-color: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.4);
    color: #fff;
    border-radius: 8px;
    transition: 0.3s;
}
.btn-logout:hover {
    background-color: #fff;
    color: #FF7043;
}
.container {
    background: #fff;
    border-radius: 20px;
    padding: 40px 30px;
    box-shadow: 0 6px 25px rgba(255, 154, 90, 0.25);
    margin-top: 50px;
}
h2 {
    color: #FF7043;
    font-weight: 700;
    margin-bottom: 20px;
}
.btn-back {
    background: linear-gradient(135deg, #FFBFA9, #FFDAC1);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 10px;
    transition: all 0.3s ease;
}
.btn-back:hover {
    background: linear-gradient(135deg, #FF9E80, #FFBFA9);
    color: #fff;
    transform: scale(1.05);
}
.alert { border-radius: 10px; }
.table img { border-radius: 10px; }
</style>
</head>
<body>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Products</h2>
    <a href="dashboard.php" class="btn btn-back">← Back to Dashboard</a>
  </div>

  <?php if ($err): ?>
    <div class="alert alert-danger"><?php echo $err; ?></div>
  <?php endif; ?>
  <?php if ($msg): ?>
    <div class="alert alert-success"><?php echo $msg; ?></div>
  <?php endif; ?>

  <!-- Add Product Form -->
  <form method="post" enctype="multipart/form-data" class="mb-4">
    <div class="row g-3">
      <div class="col-md-4">
        <input type="text" name="name" class="form-control" placeholder="Product Name" required />
      </div>
      <div class="col-md-3">
        <select name="category_id" class="form-select" required>
          <option value="">Select Category</option>
          <?php 
          $cats2 = $conn->query("SELECT * FROM category ORDER BY name");
          while ($cat = $cats2->fetch_assoc()): ?>
            <option value="<?php echo $cat['id'];?>"><?php echo htmlspecialchars($cat['name']);?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-2">
        <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" min="0" required />
      </div>
      <div class="col-md-3">
        <input type="file" name="image" class="form-control" accept="image/*" required />
      </div>

      <div class="col-md-4">
        <label class="form-label">Extra Images (optional)</label>
        <input type="file" name="extra_images[]" class="form-control" accept="image/*" multiple />
      </div>

      <div class="col-12">
        <textarea name="details" class="form-control" rows="3" placeholder="Product Details"></textarea>
      </div>
      <div class="col-12 text-end">
        <button name="add_product" class="btn btn-primary">Add Product</button>
      </div>
    </div>
  </form>

  <!-- Products Table -->
  <table class="table table-bordered table-striped align-middle">
    <thead>
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price (₹)</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $res = $conn->query("SELECT p.*, c.name AS category_name FROM product p LEFT JOIN category c ON p.category_id = c.id ORDER BY p.id DESC");
      while ($row = $res->fetch_assoc()):
      ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><img src="../assets/images/<?php echo htmlspecialchars($row['image']); ?>" width="80" alt="<?php echo htmlspecialchars($row['name']); ?>" /></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['category_name']); ?></td>
        <td><?php echo number_format($row['price'], 2); ?></td>
        <td>
          <a href="edit_product.php?id=<?php echo $row['id'];?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this product?')" class="btn btn-sm btn-danger">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
