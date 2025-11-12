<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';

$user_id = $_SESSION['user']['id'];
$customer_id = $_GET['id'];

// Fetch customer details
$customer_result = $conn->query("SELECT * FROM customers WHERE id=$customer_id AND created_by=$user_id");
if ($customer_result->num_rows == 0) {
    die("Customer not found or access denied.");
}
$customer = $customer_result->fetch_assoc();

// Handle adding a new interaction
if (isset($_POST['add_note'])) {
    $note = $_POST['note'];
    $conn->query("INSERT INTO interactions (customer_id, note) VALUES ($customer_id, '$note')");
    header("Location: view.php?id=$customer_id");
    exit;
}

// Fetch interactions for this customer
$interactions = $conn->query("SELECT * FROM interactions WHERE customer_id=$customer_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Details - PHP CRM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="container mt-4">
    <h3>Customer: <?= $customer['name'] ?></h3>
    <p><strong>Email:</strong> <?= $customer['email'] ?></p>
    <p><strong>Phone:</strong> <?= $customer['phone'] ?></p>
    <p><strong>Company:</strong> <?= $customer['company'] ?></p>
    <p><strong>Status:</strong> <?= ucfirst($customer['status']) ?></p>

    <hr>

    <h4>Interactions / Notes</h4>
    <form method="POST" class="mb-3">
        <textarea name="note" class="form-control mb-2" placeholder="Add a note..." required></textarea>
        <button type="submit" name="add_note" class="btn btn-primary">Add Note</button>
    </form>

    <ul class="list-group">
        <?php if ($interactions->num_rows > 0): ?>
            <?php while($row = $interactions->fetch_assoc()): ?>
                <li class="list-group-item">
                    <strong><?= date('d M Y H:i', strtotime($row['created_at'])) ?>:</strong>
                    <?= htmlspecialchars($row['note']) ?>
                </li>
            <?php endwhile; ?>
        <?php else: ?>
            <li class="list-group-item">No interactions yet.</li>
        <?php endif; ?>
    </ul>

    <div class="mt-3">
        <a href="list.php" class="btn btn-secondary">Back to Customer List</a>
    </div>
</div>
</body>
</html>
