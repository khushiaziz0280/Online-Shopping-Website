<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include '../includes/db.php';

$err = '';
$msg = '';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: products.php');
    exit;
}
$id = intval($_GET['id']);

// Fetch product
$result = $conn->query("SELECT * FROM product WHERE id = $id LIMIT 1");
if ($result->num_rows == 0) {
    header('Location: products.php');
    exit;
}
$product = $result->fetch_assoc();

// Fetch categories
$cats = $conn->query("SELECT * FROM category ORDER BY name");

// Fetch extra images
$extra_imgs = $conn->query("SELECT * FROM product_images WHERE product_id = $id");

// Handle delete single extra image
if (isset($_GET['del_img']) && is_numeric($_GET['del_img'])) {
    $img_id = intval($_GET['del_img']);
    $res_img = $conn->query("SELECT image FROM product_images WHERE id = $img_id AND product_id = $id");
    if ($res_img->num_rows) {
        $img_name = $res_img->fetch_assoc()['image'];
        $path = '../assets/images/' . $img_name;
        if (file_exists($path)) unlink($path);
        $conn->query("DELETE FROM product_images WHERE id = $img_id");
        $msg = "Extra image deleted successfully.";
    }
    header("Location: edit_product.php?id=$id");
    exit;
}

// Handle update
if (isset($_POST['update_product'])) {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $category_id = intval($_POST['category_id']);
    $price = floatval($_POST['price']);
    $details = $conn->real_escape_string(trim($_POST['details']));
    $imageName = $product['image'];

    // Handle main image replacement
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg','jpeg','png','gif'];
        if (!in_array($ext, $allowed_ext)) {
            $err = "Invalid image format. Allowed: jpg, jpeg, png, gif.";
        } else {
            $newFileName = uniqid('main_') . '.' . $ext;
            $dest_path = '../assets/images/' . $newFileName;
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $oldImg = '../assets/images/' . $imageName;
                if (file_exists($oldImg)) unlink($oldImg);
                $imageName = $newFileName;
            } else {
                $err = "Error uploading new image.";
            }
        }
    }

    // ✅ Handle multiple new extra images
    if (isset($_FILES['extra_images']) && count($_FILES['extra_images']['name']) > 0) {
        $allowed_ext = ['jpg','jpeg','png','gif'];
        for ($i = 0; $i < count($_FILES['extra_images']['name']); $i++) {
            if ($_FILES['extra_images']['error'][$i] === UPLOAD_ERR_OK) {
                $extraTmp = $_FILES['extra_images']['tmp_name'][$i];
                $extraName = basename($_FILES['extra_images']['name'][$i]);
                $extraExt = strtolower(pathinfo($extraName, PATHINFO_EXTENSION));
                if (in_array($extraExt, $allowed_ext)) {
                    $newExtraName = uniqid('extra_') . '.' . $extraExt;
                    $extraPath = '../assets/images/' . $newExtraName;
                    if (move_uploaded_file($extraTmp, $extraPath)) {
                        $conn->query("INSERT INTO product_images (product_id, image) VALUES ($id, '$newExtraName')");
                    }
                }
            }
        }
    }

    if (!$err) {
        $conn->query("UPDATE product SET name='$name', category_id=$category_id, price=$price, details='$details', image='$imageName' WHERE id=$id");
        $msg = "Product updated successfully.";
        $result = $conn->query("SELECT * FROM product WHERE id = $id LIMIT 1");
        $product = $result->fetch_assoc();
        $extra_imgs = $conn->query("SELECT * FROM product_images WHERE product_id = $id");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Edit Product - Admin Panel</title>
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
}
.btn-back {
    background: linear-gradient(135deg, #FFBFA9, #FFDAC1);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 10px;
    transition: 0.3s;
}
.btn-back:hover {
    background: linear-gradient(135deg, #FF9E80, #FFBFA9);
    transform: scale(1.05);
}
.extra-img {
    border-radius: 10px;
    margin: 5px;
    width: 100px;
    height: 100px;
    object-fit: cover;
}
.alert { border-radius: 10px; }
</style>
</head>
<body>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Edit Product</h2>
      <a href="products.php" class="btn btn-back">← Back to Products</a>
  </div>

  <?php if ($err): ?><div class="alert alert-danger"><?php echo $err; ?></div><?php endif; ?>
  <?php if ($msg): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Product Name</label>
      <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($product['name']); ?>" />
    </div>

    <div class="mb-3">
      <label>Category</label>
      <select name="category_id" class="form-select" required>
        <?php while ($cat = $cats->fetch_assoc()): ?>
          <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $product['category_id']) echo 'selected'; ?>>
            <?php echo htmlspecialchars($cat['name']); ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Price</label>
      <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo htmlspecialchars($product['price']); ?>" />
    </div>

    <div class="mb-3">
      <label>Details</label>
      <textarea name="details" rows="4" class="form-control"><?php echo htmlspecialchars($product['details']); ?></textarea>
    </div>

    <div class="mb-3">
      <label>Main Image</label><br>
      <img src="../assets/images/<?php echo htmlspecialchars($product['image']); ?>" width="150" style="border-radius:10px" />
      <input type="file" name="image" class="form-control mt-2" accept="image/*" />
    </div>

    <div class="mb-3">
      <label>Add More Extra Images</label>
      <input type="file" name="extra_images[]" class="form-control" accept="image/*" multiple />
    </div>

    <button name="update_product" class="btn btn-primary">Update Product</button>
  </form>

  <!-- Existing Extra Images -->
  <div class="mt-4">
    <h5>Existing Extra Images</h5>
    <?php if ($extra_imgs->num_rows > 0): ?>
      <div class="d-flex flex-wrap">
        <?php while ($img = $extra_imgs->fetch_assoc()): ?>
          <div class="text-center me-3 mb-3">
            <img src="../assets/images/<?php echo htmlspecialchars($img['image']); ?>" class="extra-img" alt="Extra Image" />
            <div>
              <a href="edit_product.php?id=<?php echo $id; ?>&del_img=<?php echo $img['id']; ?>" 
                 class="btn btn-sm btn-danger mt-1" 
                 onclick="return confirm('Delete this image?')">Delete</a>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p>No extra images found.</p>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
