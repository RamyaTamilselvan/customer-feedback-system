<?php
session_start();
include '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$user' AND password='$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $user;
        header("Location: dashboard.php");
    } else {
        $error = "Invalid login!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
  <!-- ✅ Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      height: 100vh;
    }
    .login-card {
      width: 400px;
      border-radius: 15px;
    }
  </style>
</head>
<body class="d-flex justify-content-center align-items-center">

<div class="card shadow-lg p-4 login-card bg-white">
  <h3 class="text-center text-primary mb-4">🔐 Admin Login</h3>

  <?php if(isset($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

  <form method="POST">
    <div class="mb-3">
      <input type="text" name="username" placeholder="Username" class="form-control" required>
    </div>
    <div class="mb-3">
      <input type="password" name="password" placeholder="Password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Login</button>
  </form>
</div>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
