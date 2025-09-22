<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Feedbacks</title>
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
        <li class="nav-item"><a class="nav-link" href="feedback_form.php">Give Feedback</a></li>
        <li class="nav-item"><a class="nav-link active" href="feedback_list.php">View Feedback</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5 mb-5">
  <h2 class="text-center text-primary mb-4">All Feedbacks</h2>
  <div class="row">

    <?php
    $result = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo '<div class="col-md-6 mb-4">
                    <div class="card shadow-sm p-3 rounded-4">
                        <h5 class="text-success">'.$row['product'].'</h5>
                        <p><strong>Name:</strong> '.$row['name'].'</p>
                        <p><strong>Email:</strong> '.$row['email'].'</p>
                        <p><strong>Performance:</strong> '.$row['performance'].' | 
                           <strong>Battery:</strong> '.$row['battery_life'].' | 
                           <strong>Packaging:</strong> '.$row['packaging'].' | 
                           <strong>Value:</strong> '.$row['value_for_money'].'</p>
                        <p><strong>Recommend:</strong> '.$row['recommend'].'</p>
                        <p><strong>Comments:</strong> '.$row['comment'].'</p>
                        <p class="text-muted small">Submitted on: '.$row['created_at'].'</p>
                    </div>
                  </div>';
        }
    } else {
        echo '<p class="text-center">No feedback submitted yet.</p>';
    }
    ?>
    
  </div>
</div>

<!-- Footer -->
<footer class="bg-primary text-white text-center p-3 shadow-lg">
  <p class="mb-0">© 2025 Customer Feedback System | Designed by Ramya</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
