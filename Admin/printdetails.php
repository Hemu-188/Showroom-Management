<?php
include("config.php");
require 'dompdf/autoload.inc.php';

// Reference the Dompdf namespace
use Dompdf\Dompdf;

// Handle errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$id = $_GET['print'];
$salesQuery = "SELECT * FROM purchase WHERE id = ?";
if ($salesStmt = $con->prepare($salesQuery)) {
    $salesStmt->bind_param("i", $id);
    $salesStmt->execute();
    $salesResult = $salesStmt->get_result();
    $purchase = $salesResult->fetch_assoc();
    $salesStmt->close();
} else {
    die("Error in the query: " . $con->error);
}

$srno = $_GET['purchase_no'];
$query = "SELECT * FROM purchase WHERE purchase_no = ?";
if ($stmt = $con->prepare($query)) {
    $stmt->bind_param("i", $srno);
    $stmt->execute();
    $Result = $stmt->get_result();
    $quantity = $Result->fetch_assoc();
    $stmt->close();
    
} else {
    die("Error in the query: " . $con->error);
}

$dompdf = new Dompdf();
ob_start();
require('purchasedetails.php');
$html = ob_get_clean();
$dompdf->loadHtml($html);

// Setup the paper size and orientation
$dompdf->setPaper('A4', 'portrait');

// Render the HTML as PDF
$dompdf->render();

// Output the generated PDF to Browser
$dompdf->stream('print-details.pdf', array("Attachment" => false));
?>
