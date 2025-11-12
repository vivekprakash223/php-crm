<?php
session_start();
include '../config/db.php';

$user_id = $_SESSION['user']['id'];
$customer_id = intval($_GET['id']);

// Delete interactions first
$conn->query("DELETE FROM interactions WHERE customer_id = $customer_id");

// Now delete customer
$conn->query("DELETE FROM customers WHERE id = $customer_id AND created_by = $user_id");

header("Location: list.php");
?>
