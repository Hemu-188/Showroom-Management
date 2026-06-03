<?php
include("config.php");
require 'dompdf/autoload.inc.php';
// reference the Dompdf namespace
use Dompdf\Dompdf;

$id = $_GET['print'];
$salesQuery = "SELECT * FROM sales_order WHERE id = $id";
$salesResult = mysqli_query($con,$salesQuery);
$row = mysqli_fetch_assoc($salesResult);
$dompdf = new Dompdf();
ob_start();
require('details_pdf.php');
$html=ob_get_contents();
ob_get_clean();
$dompdf->loadHtml($html);

// (Optional) Setup the paper size and orientation
$dompdf->setPaper('A4', 'portrait');

$dompdf->set_option('isRemoteEnabled',true);
// Render the HTML as PDF
$dompdf->render();

// Output the generated PDF to Browser
$dompdf->stream('print-details.pdf',['Attachment'=>false]);
?>