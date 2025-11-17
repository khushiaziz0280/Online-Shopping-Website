<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include '../includes/db.php';

$err = '';
$msg = '';

// Add Category
if (isset($_POST['add_category'])) {
    $name = $conn->real_escape_string(trim($_POST['name']));
    if ($name == '') {
        $err = "Category name cannot be empty.";
    } else {
        $conn->query("INSERT INTO category (name) VALUES ('$name')");
        $msg = "Category added successfully.";
    }
}

// Delete Category
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $conn->query("DELETE FROM category WHERE id = $del_id");
    $msg = "Category deleted successfully.";
}

// Edit Category
if (isset($_POST['edit_category'])) {
    $edit_id = intval($_POST['edit_id']);
    $edit_name = $conn->real_escape_string(trim($_POST['edit_name']));
    if ($edit_name == '') {
        $err = "Category name cannot be empty.";
    } else {
        $conn->query("UPDATE category SET name='$edit_name' WHERE id=$edit_id");
        $msg = "Category updated successfully.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Manage Categories - Admin Panel</title>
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
    margin-bottom: 30px;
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

  .input-group input {
    border-radius: 10px 0 0 10px;
    border: 1px solid #FFBFA9;
  }

  .btn-theme {
    background: linear-gradient(135deg, #FF9E80, #FFBFA9);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 0 10px 10px 0;
    transition: all 0.3s ease;
  }

  .btn-theme:hover {
    background: linear-gradient(135deg, #FF8A65, #FFC3A0);
  }

  table {
    border-radius: 10px;
    overflow: hidden;
  }

  thead {
    background: linear-gradient(135deg, #FFBFA9, #FFE2D1);
    color: #fff;
  }

  tbody tr:hover {
    background-color: #FFF3EF;
    transition: 0.2s;
  }

  .btn-success {
    background-color: #FF9E80;
    border: none;
  }

  .btn-success:hover {
    background-color: #FF8A65;
  }

  .btn-danger {
    background-color: #FF6F61;
    border: none;
  }

  .btn-danger:hover {
    background-color: #E94E3A;
  }

  .alert {
    border-radius: 10px;
  }
</style>
</head>
<body>


<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Product Categories</h2>
    <a href="dashboard.php" class="btn btn-back">← Back to Dashboard</a>
  </div>

  <?php if($err): ?>
    <div class="alert alert-danger"><?php echo $err; ?></div>
  <?php endif; ?>
  <?php if($msg): ?>
    <div class="alert alert-success"><?php echo $msg; ?></div>
  <?php endif; ?>

  <!-- Add Category -->
  <form method="post" class="mb-4">
    <div class="input-group">
      <input type="text" name="name" class="form-control" placeholder="New Category Name" required />
      <button class="btn btn-theme" type="submit" name="add_category">Add Category</button>
    </div>
  </form>

  <!-- Category Table -->
  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <th width="10%">ID</th>
          <th width="60%">Category Name</th>
          <th width="30%">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("SELECT * FROM category ORDER BY id DESC");
        while ($row = $result->fetch_assoc()) {
        ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td>
            <form method="post" class="d-flex">
              <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>" />
              <input type="text" name="edit_name" value="<?php echo htmlspecialchars($row['name']); ?>" class="form-control" required />
              <button name="edit_category" class="btn btn-sm btn-success ms-2">Update</button>
            </form>
          </td>
          <td>
            <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this category?')" class="btn btn-sm btn-danger">Delete</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
