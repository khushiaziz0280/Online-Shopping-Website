<?php
include 'includes/db.php';
session_start();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$productId = intval($_GET['id']);
$sql = "SELECT * FROM product WHERE id = $productId LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit;
}

$product = $result->fetch_assoc();

// ✅ Fetch extra images from product_images table
$extraImages = [];
$extraResult = $conn->query("SELECT image FROM product_images WHERE product_id = $productId");
while ($row = $extraResult->fetch_assoc()) {
    $extraImages[] = $row['image'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo htmlspecialchars($product['name']); ?> - Global Shopping Point</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body {
      background: linear-gradient(180deg, #fff7f3, #ffe9e0);
      font-family: "Poppins", sans-serif;
      color: #333;
      min-height: 100vh;
    }

    /* Navbar */
    .navbar {
      background: linear-gradient(90deg, #ffb88c, #de6262);
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    /* Product Card */
    .product-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.05);
      padding: 40px;
      transition: all 0.3s ease-in-out;
    }
    .product-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 6px 25px rgba(0,0,0,0.1);
    }

    .product-card img {
      border-radius: 15px;
      object-fit: cover;
      transition: all 0.4s ease;
    }
    .product-card img:hover {
      transform: scale(1.03);
    }

    .price-tag {
      color: #de6262;
      font-weight: 600;
      font-size: 1.6rem;
    }

    /* Button */
    #addToCartBtn {
      background: linear-gradient(90deg, #ffb88c, #de6262);
      border: none;
      font-size: 1.1rem;
      font-weight: 500;
      padding: 12px 28px;
      border-radius: 10px;
      color: #fff;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(222,98,98,0.2);
    }
    #addToCartBtn:hover {
      background: linear-gradient(90deg, #de6262, #ffb88c);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(222,98,98,0.25);
    }

    /* Custom Alert */
    .custom-alert {
      border: none;
      padding: 15px 25px;
      border-radius: 10px;
      animation: fadeInUp 0.4s ease;
      font-weight: 500;
      text-align: center;
    }
    .custom-alert-success {
      background: linear-gradient(90deg, #a8e063, #56ab2f);
      color: #fff;
    }
    .custom-alert-danger {
      background: linear-gradient(90deg, #ff5f6d, #ffc371);
      color: #fff;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Carousel */
    .carousel-item img {
      border-radius: 15px;
      height: 350px;
      width: 100%;
      object-fit: cover;
    }

    .carousel-indicators [data-bs-target] {
      background-color: #de6262;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">Global Shopping Point</a>
  </div>
</nav>

<!-- Product Section -->
<div class="container my-5">
  <div class="product-card">
    <div class="row align-items-center">
      <div class="col-md-6 mb-4 mb-md-0 text-center">

  

        <!-- ✅ Extra Images Slider -->
        <?php if (!empty($extraImages)): ?>
        <div id="extraImagesCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-indicators">
            <?php foreach ($extraImages as $index => $img): ?>
              <button type="button" data-bs-target="#extraImagesCarousel" data-bs-slide-to="<?php echo $index; ?>" class="<?php echo $index === 0 ? 'active' : ''; ?>"></button>
            <?php endforeach; ?>
          </div>

          <div class="carousel-inner">
            <?php foreach ($extraImages as $index => $img): ?>
              <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                <img src="assets/images/<?php echo htmlspecialchars($img); ?>" class="d-block w-100" alt="Extra Image">
              </div>
            <?php endforeach; ?>
          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#extraImagesCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#extraImagesCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
        <?php endif; ?>

      </div>

      <div class="col-md-6">
        <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($product['name']); ?></h2>
        <h4 class="price-tag mb-3">₹<?php echo htmlspecialchars($product['price']); ?></h4>
        <p class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($product['details'])); ?></p>

        <button id="addToCartBtn" data-id="<?php echo $product['id']; ?>">
          <i class="fa fa-shopping-cart me-2"></i> Add to Cart
        </button>

        <div id="msg" class="mt-4"></div>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function(){
  $('#addToCartBtn').click(function(){
    var productId = $(this).data('id');
    $.ajax({
      url: 'add_to_cart_ajax.php',
      type: 'POST',
      data: { id: productId },
      success: function(response) {
        $('#msg').html('<div class="custom-alert custom-alert-success">✅ Product added to your cart successfully!</div>');
        setTimeout(() => { $('#msg .custom-alert').fadeOut(); }, 2500);
      },
      error: function() {
        $('#msg').html('<div class="custom-alert custom-alert-danger">❌ Error adding product to cart. Please try again.</div>');
        setTimeout(() => { $('#msg .custom-alert').fadeOut(); }, 2500);
      }
    });
  });
});
</script>
</body>
</html>
