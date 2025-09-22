<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../config.php';

// All feedback
$result = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");

// Average ratings
$avg = $conn->query("SELECT 
    AVG(performance) as perf, 
    AVG(battery_life) as battery, 
    AVG(packaging) as pack, 
    AVG(value_for_money) as value 
FROM feedback");
$avgData = $avg->fetch_assoc();

// Recommendation count
$recommend = $conn->query("SELECT 
    SUM(CASE WHEN recommend='Yes' THEN 1 ELSE 0 END) as yesCount,
    SUM(CASE WHEN recommend='No' THEN 1 ELSE 0 END) as noCount
FROM feedback");
$recData = $recommend->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <h2>Gadget Feedback Dashboard</h2>

  <!-- Feedback Table -->
  <table border="1">
    <tr>
      <th>Name</th><th>Email</th><th>Product</th>
      <th>Performance</th><th>Battery</th><th>Packaging</th><th>Value</th><th>Recommend</th><th>Comment</th><th>Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['name'] ?></td>
      <td><?= $row['email'] ?></td>
      <td><?= $row['product'] ?></td>
      <td><?= $row['performance'] ?></td>
      <td><?= $row['battery_life'] ?></td>
      <td><?= $row['packaging'] ?></td>
      <td><?= $row['value_for_money'] ?></td>
      <td><?= $row['recommend'] ?></td>
      <td><?= $row['comment'] ?></td>
      <td><?= $row['created_at'] ?></td>
    </tr>
    <?php } ?>
  </table>

  <br><hr>

  <!-- Analytics -->
  <h2>Feedback Analytics</h2>
  <canvas id="ratingChart" width="400" height="200"></canvas>
  <canvas id="recommendChart" width="400" height="200"></canvas>

  <script>
  // Bar Chart for Average Ratings
  var ctx1 = document.getElementById('ratingChart').getContext('2d');
  var ratingChart = new Chart(ctx1, {
      type: 'bar',
      data: {
          labels: ['Performance', 'Battery Life', 'Packaging', 'Value for Money'],
          datasets: [{
              label: 'Average Rating (out of 5)',
              data: [
                  <?= round($avgData['perf'],1) ?>,
                  <?= round($avgData['battery'],1) ?>,
                  <?= round($avgData['pack'],1) ?>,
                  <?= round($avgData['value'],1) ?>
              ],
              backgroundColor: ['#3498db','#2ecc71','#f1c40f','#e74c3c']
          }]
      },
      options: {
          scales: { y: { beginAtZero: true, max: 5 } }
      }
  });

  // Pie Chart for Recommendation
  var ctx2 = document.getElementById('recommendChart').getContext('2d');
  var recommendChart = new Chart(ctx2, {
      type: 'pie',
      data: {
          labels: ['Recommend (Yes)', 'Do Not Recommend (No)'],
          datasets: [{
              data: [<?= $recData['yesCount'] ?>, <?= $recData['noCount'] ?>],
              backgroundColor: ['#2ecc71', '#e74c3c']
          }]
      }
  });
  </script>

  <br>
  <a href="logout.php">Logout</a>
</body>
</html>
