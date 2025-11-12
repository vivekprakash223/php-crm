<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login.php");
  exit;
}
include '../config/db.php';

$user_id = $_SESSION['user']['id'];
$result = $conn->query("SELECT * FROM customers WHERE created_by = $user_id ORDER BY id DESC");


$user_id = $_SESSION['user']['id'];
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT * FROM customers WHERE created_by = $user_id";

if($search != '') {
    $sql .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR company LIKE '%$search%')";
}

if($status != '') {
    $sql .= " AND status='$status'";
}

$sql .= " ORDER BY id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
  <title>Customers - PHP CRM</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>




<div class="container mt-4">

<form method="GET" class="mb-3 d-flex">
    <input type="text" name="search" class="form-control me-2" placeholder="Search by name, email or company" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
    <select name="status" class="form-select me-2">
        <option value="">All Status</option>
        <option value="lead" <?= (isset($_GET['status']) && $_GET['status']=='lead')?'selected':'' ?>>Lead</option>
        <option value="prospect" <?= (isset($_GET['status']) && $_GET['status']=='prospect')?'selected':'' ?>>Prospect</option>
        <option value="customer" <?= (isset($_GET['status']) && $_GET['status']=='customer')?'selected':'' ?>>Customer</option>
    </select>
    <button type="submit" class="btn btn-primary">Filter</button>
</form>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Customer List</h3>
    <a href="add.php" class="btn btn-success">+ Add Customer</a>
  </div>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Company</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td><?= $row['company'] ?></td>
        <td><span class="badge bg-info"><?= ucfirst($row['status']) ?></span></td>
      <td>
         <a href="export_pdf_single.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Download PDF</a>
          <a href="view.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">View</a>
          <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
          <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this customer?')">Delete</a>
      </td>

      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
