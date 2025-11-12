<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login.php");
  exit;
}
include '../config/db.php';

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $company = $_POST['company'];
  $status = $_POST['status'];
  $created_by = $_SESSION['user']['id'];

  $sql = "INSERT INTO customers (name, email, phone, company, status, created_by)
          VALUES ('$name','$email','$phone','$company','$status','$created_by')";
  if ($conn->query($sql)) {
    header("Location: list.php?added=1");
    exit;
  } else {
    echo "Error: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Customer - PHP CRM</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="container mt-4 col-md-6">
  <h3>Add Customer</h3>
  <form method="POST">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control">
    </div>
    <div class="mb-3">
      <label>Phone</label>
      <input type="text" name="phone" class="form-control">
    </div>
    <div class="mb-3">
      <label>Company</label>
      <input type="text" name="company" class="form-control">
    </div>
    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-select">
        <option value="lead">Lead</option>
        <option value="prospect">Prospect</option>
        <option value="customer">Customer</option>
      </select>
    </div>
    <button type="submit" name="submit" class="btn btn-primary w-100">Add Customer</button>
  </form>
</div>
</body>
</html>
