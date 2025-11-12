<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';
require '../includes/fpdf/fpdf.php';

$user_id = $_SESSION['user']['id'];

// Get customer ID from URL
if (!isset($_GET['id'])) {
    die("Customer ID not specified.");
}

$customer_id = intval($_GET['id']);

// Fetch customer
$customer_result = $conn->query("SELECT * FROM customers WHERE id=$customer_id AND created_by=$user_id");

if ($customer_result->num_rows == 0) {
    die("Customer not found or access denied.");
}

$customer = $customer_result->fetch_assoc();

// Fetch interactions/notes
$interactions_result = $conn->query("SELECT * FROM interactions WHERE customer_id=$customer_id ORDER BY created_at DESC");

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Customer Details',0,1,'C');
$pdf->Ln(5);

// Customer info
$pdf->SetFont('Arial','',12);
$pdf->Cell(50,10,'Name:',0,0);
$pdf->Cell(0,10,$customer['name'],0,1);
$pdf->Cell(50,10,'Email:',0,0);
$pdf->Cell(0,10,$customer['email'],0,1);
$pdf->Cell(50,10,'Phone:',0,0);
$pdf->Cell(0,10,$customer['phone'],0,1);
$pdf->Cell(50,10,'Company:',0,0);
$pdf->Cell(0,10,$customer['company'],0,1);
$pdf->Cell(50,10,'Status:',0,0);
$pdf->Cell(0,10,ucfirst($customer['status']),0,1);
$pdf->Ln(5);

// Interactions / Notes
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Interactions / Notes',0,1);
$pdf->SetFont('Arial','',12);

if ($interactions_result->num_rows > 0) {
    while($row = $interactions_result->fetch_assoc()) {
        $pdf->MultiCell(0,8,date('d M Y H:i', strtotime($row['created_at'])).": ".$row['note']);
        $pdf->Ln(2);
    }
} else {
    $pdf->Cell(0,10,'No interactions yet.',0,1);
}

// Output PDF
$pdf->Output('D','customer_'.$customer_id.'.pdf');
?>
