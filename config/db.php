<?php
$host = "localhost";
$user = "root"; // change if needed
$pass = "";     // add password if set
$dbname = "php_crm";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
  die("Database connection failed: " . $conn->connect_error);
}
?>
