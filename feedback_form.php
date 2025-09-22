<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Give Feedback</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Feedback System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="feedback_form.php">Give Feedback</a></li>
        <li class="nav-item"><a class="nav-link" href="feedback_list.php">View Feedback</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Feedback Form -->
<div class="container mt-5 mb-5">
  <div class="card shadow-lg p-4 rounded-4 bg-white">
    <h2 class="text-center text-primary mb-4">Give Your Feedback</h2>
    <form action="submit_feedback.php" method="POST">

      <div class="mb-3">
        <label class="form-label">Your Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="product" class="form-control" placeholder="e.g. Phone, Laptop" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Performance (1-5)</label>
        <input type="number" name="performance" min="1" max="5" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Battery Life (1-5)</label>
        <input type="number" name="battery_life" min="1" max="5" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Packaging (1-5)</label>
        <input type="number" name="packaging" min="1" max="5" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Value for Money (1-5)</label>
        <input type="number" name="value_for_money" min="1" max="5" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Would you recommend this product?</label>
        <select name="recommend" class="form-select" required>
          <option value="Yes">Yes</option>
          <option value="No">No</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Comments / Suggestions</label>
        <textarea name="comment" class="form-control" rows="3" placeholder="Your feedback..." required></textarea>
      </div>

      <button type="submit" class="btn btn-success w-100 mt-3">Submit Feedback</button>
    </form>
  </div>
</div>

<!-- Footer -->
<footer class="bg-primary text-white text-center p-3 shadow-lg">
  <p class="mb-0">© 2025 Customer Feedback System | Designed by Ramya</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
