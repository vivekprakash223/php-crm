<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login.php");
  exit;
}

include '../config/db.php';
$user_id = $_SESSION['user']['id'];

// Fetch counts for cards
$total_customers = $conn->query("SELECT COUNT(*) AS total FROM customers WHERE created_by = $user_id")->fetch_assoc()['total'];
$leads = $conn->query("SELECT COUNT(*) AS total FROM customers WHERE created_by = $user_id AND status='lead'")->fetch_assoc()['total'];
$customers = $conn->query("SELECT COUNT(*) AS total FROM customers WHERE created_by = $user_id AND status='customer'")->fetch_assoc()['total'];

// Fetch lead status counts for chart
$status_result = $conn->query("SELECT status, COUNT(*) as total FROM customers WHERE created_by=$user_id GROUP BY status");

$status_labels = [];
$status_counts = [];

while($row = $status_result->fetch_assoc()){
    $status_labels[] = ucfirst($row['status']);
    $status_counts[] = $row['total'];
}

// Convert PHP arrays to JSON for JS
$status_labels_json = json_encode($status_labels);
$status_counts_json = json_encode($status_counts);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - PHP CRM</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="container mt-5">
  <h3>Welcome, <?= $_SESSION['user']['name'] ?> 👋</h3>

  <!-- Dashboard Cards -->
  <div class="row mt-4">
    <div class="col-md-4">
      <div class="card text-center p-4 shadow">
        <h4>Total Customers</h4>
        <h2><?= $total_customers ?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-center p-4 shadow">
        <h4>Leads</h4>
        <h2><?= $leads ?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-center p-4 shadow">
        <h4>Converted</h4>
        <h2><?= $customers ?></h2>
      </div>
    </div>
  </div>

  <!-- Chart Section -->
  <div class="mt-5">
    <h4>Customer Status Overview</h4>
    <canvas id="statusChart" width="400" height="150"></canvas>
  </div>

  <!-- Manage Customers Button -->
  <div class="text-center mt-5">
    <a href="../customers/list.php" class="btn btn-primary">Manage Customers</a>
  </div>
</div>

<!-- Chart.js Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const ctx = document.getElementById('statusChart').getContext('2d');
  const statusChart = new Chart(ctx, {
      type: 'bar',
      data: {
          labels: <?= $status_labels_json ?>,
          datasets: [{
              label: 'Number of Customers',
              data: <?= $status_counts_json ?>,
              backgroundColor: [
                  'rgba(54, 162, 235, 0.7)',
                  'rgba(255, 206, 86, 0.7)',
                  'rgba(75, 192, 192, 0.7)'
              ],
              borderColor: [
                  'rgba(54, 162, 235, 1)',
                  'rgba(255, 206, 86, 1)',
                  'rgba(75, 192, 192, 1)'
              ],
              borderWidth: 1
          }]
      },
      options: {
          scales: {
              y: { beginAtZero: true }
          }
      }
  });
});
</script>

</body>
</html>
