<?php
// Include your database configuration file
include "config.php";

// Check if the form is submitted
if(isset($_POST['submitData'])) {
    // Retrieve data from the form
    $product = $_POST['product'];
    $purchase_no = $_POST['srno'];
    $date = $_POST['date'];
    $supplier = $_POST['supplier'];
    $contact_person = $_POST['cperson'];
    $vehicle_name = $_POST['cvname'];
    $vehicle_modal = $_POST['cvmodal'];
    $vehicle_color = $_POST['cvcolor'];
    $quantity = $_POST['quantity'];
    $Amount_per_unit = $_POST['uamount'];
    $Purchase_Amount = $_POST['amount'];
    $tax_percentage = $_POST['taxper'];
    $tax_Amount = $_POST['taxamount'];
    $total_purchase_amount = $_POST['totalpurchase'];
    $Advance_pay = $_POST['advance'];
    $Remaining_pay = $_POST['remaining'];
    $Purchase_type = $_POST['type'];
    $cheque_no = isset($_POST['chequeno']) ? $_POST['chequeno'] : "";
    $cheque_date = isset($_POST['chequedate']) ? $_POST['chequedate'] : "";
    $bank = isset($_POST['bank']) ? $_POST['bank'] : "";
    $status = $_POST['other'];

    // Insert data into purchase_order table
    $insert_order_query = "INSERT INTO purchase_order (product, srno, date, supplier, contact_person, vehicle_name, vehicle_modal, vehicle_color, quantity, Amount_per_unit, Purchase_Amount, tax_percentage, tax_Amount, total_purchase_amount, Advance_pay, Remaining_pay, Purchase_type, cheque_no, cheque_date, bank, status) VALUES ('$product', '$purchase_no', '$date', '$supplier', '$contact_person', '$vehicle_name', '$vehicle_modal', '$vehicle_color', '$quantity', '$Amount_per_unit', '$Purchase_Amount', '$tax_percentage', '$tax_Amount', '$total_purchase_amount', '$Advance_pay', '$Remaining_pay', '$Purchase_type', '$cheque_no', '$cheque_date', '$bank', '$status')";

    // Execute the query
    if(mysqli_query($con, $insert_order_query)) {
        // Get the last inserted ID
        $last_insert_id = mysqli_insert_id($con);

        // Insert data into purchasequantity table
        for($i = 0; $i < count($_POST['qsrno']); $i++) {
            $srno = $_POST['qsrno'][$i];
            $chasisno = $_POST['qchasisno'][$i];
            $engineno = $_POST['qengineno'][$i];

            // Insert data into purchasequantity table
            $insert_quantity_query = "INSERT INTO purchasequantity (srno, chasisno, engineno) VALUES ('$srno', '$chasisno', '$engineno')";
            
            // Execute the query
            mysqli_query($con, $insert_quantity_query);
        }

        // Redirect to a success page or display a success message
        echo "Data inserted successfully!";
    } else {
        // Handle the case where the insertion fails
        echo "Error: " . mysqli_error($con);
    }

    // Close the database connection
    mysqli_close($con);
}
?>
