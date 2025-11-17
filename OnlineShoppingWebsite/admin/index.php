<?php
session_start();
include '../includes/db.php';

if (isset($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php');
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM admin WHERE username='$username' LIMIT 1");
    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if ($password === $admin['password']) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $err = "Invalid username or password!";
        }
    } else {
        $err = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Login - Global Shopping Point</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  body {
    background: linear-gradient(135deg, #FFD6D6, #FFE8D6);
    font-family: 'Poppins', sans-serif;
    animation: fadeIn 1.2s ease;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .login-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(255, 154, 90, 0.2);
    padding: 40px 30px;
    width: 350px;
    transition: all 0.3s ease;
  }

  .login-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(255, 154, 90, 0.3);
  }

  .btn-theme {
    background: linear-gradient(135deg, #FF9E80, #FFBFA9);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 10px;
    transition: all 0.3s ease;
  }

  .btn-theme:hover {
    background: linear-gradient(135deg, #FF8A65, #FFC3A0);
    transform: scale(1.03);
  }

  h4 {
    color: #FF7043;
    font-weight: 700;
  }

  label {
    color: #555;
    font-weight: 500;
  }

  .alert {
    border-radius: 10px;
  }
</style>
</head>
<body>
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <form method="post" class="login-card">
      <h4 class="mb-4 text-center">Admin Login</h4>

      <?php if($err): ?>
        <div class="alert alert-danger text-center py-2"><?php echo $err; ?></div>
      <?php endif; ?>

      <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required autofocus />
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required />
      </div>
      <button type="submit" class="btn btn-theme w-100 mt-3">Login</button>
    </form>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
