<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login.php");
  exit;
}
include '../config/db.php';

$id = $_GET['id'];
$user_id = $_SESSION['user']['id'];

$result = $conn->query("SELECT * FROM customers WHERE id=$id AND created_by=$user_id");
if ($result->num_rows == 0) {
  die("Customer not found.");
}
$customer = $result->fetch_assoc();

if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $company = $_POST['company'];
  $status = $_POST['status'];

  $sql = "UPDATE customers SET name='$name', email='$email', phone='$phone', company='$company', status='$status' WHERE id=$id AND created_by=$user_id";
  if ($conn->query($sql)) {
    header("Location: list.php?updated=1");
    exit;
  } else {
    echo "Error: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Customer - PHP CRM</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="container mt-4 col-md-6">
  <h3>Edit Customer</h3>
  <form method="POST">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" value="<?= $customer['name'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="<?= $customer['email'] ?>">
    </div>
    <div class="mb-3">
      <label>Phone</label>
      <input type="text" name="phone" class="form-control" value="<?= $customer['phone'] ?>">
    </div>
    <div class="mb-3">
      <label>Company</label>
      <input type="text" name="company" class="form-control" value="<?= $customer['company'] ?>">
    </div>
    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-select">
        <option <?= $customer['status']=='lead'?'selected':'' ?> value="lead">Lead</option>
        <option <?= $customer['status']=='prospect'?'selected':'' ?> value="prospect">Prospect</option>
        <option <?= $customer['status']=='customer'?'selected':'' ?> value="customer">Customer</option>
      </select>
    </div>
    <button type="submit" name="update" class="btn btn-success w-100">Update Customer</button>
  </form>
</div>
</body>
</html>
