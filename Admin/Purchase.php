<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>My project</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>


    <style>
        body {
            background-image: linear-gradient(to right, white, grey);

            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        header {

            background-color: #2c3e50;
            color: #fff;
            padding: 15px;
            text-align: center;
            width: 100%;
            box-shadow: 0 0 10px 5px rgba(255, 255, 0, 0.5);
            /* Proper yellow box shadow */
        }

        nav {
            width: 200px;
            /* Set the width of the navigation bar */
            height: 100%;
            background-color: #2c3e50;
            color: #fff;
            position: fixed;
            box-shadow: 0 0 10px 5px rgba(255, 255, 0, 0.5);
            /* Proper yellow box shadow */
        }

        nav li {
            list-style: none;
        }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        li {
            text-align: center;
            position: relative;
        }

        a {
            display: block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }

        a:hover {
            background-color: #ddd;
            color: white;
            border-radius: 25px;
        }

        /* Submenu styling */
        ul ul {
            display: none;
            position: absolute;
            top: 0;
            left: 100%;
            /* Position to the right of the parent li */
            background-color: black;
            border-radius: 15px;
        }

        ul li:hover>ul {
            width: 200px;
            display: block;
        }

        ul ul li {
            text-align: left;
        }

        ul ul li a {
            padding: 10px 16px;
            color: white;
        }

        ul ul li a:hover {
            background-color: #007bff;
        }


        .container {
            margin-left: 300px;
            max-width: 70%;
            padding: 20px;
            background-color: #f2f2f2;
            border-radius: 5px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .form-group {

            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #666;
        }

        input[type="text"],
        input[type="tel"],
        input[type="password"],
        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #fff;
            color: #333;

        }


        button[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button[type="submit"]:hover {
            background-color: #007bff;
        }

        .error-message {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }

        .success-message {
            color: green;
            font-size: 14px;
            margin-top: 5px;
        }

        .hemant {
            margin-left: 5%;
            margin-right: 5%;
        }

        .btn {
            display: inline-block;
            margin-right: 100px;
        }

        .btn1 {
            margin-right: 10px;
            float: right;
            display: inline-block;
            position: relative;
            margin-left: 30px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .btn1 button:hover {
            background-color: #0056b3;
        }

        .btn1 button a {
            text-decoration: none;
            color: inherit;
        }

        .btn1 button a:hover {
            text-decoration: none;
            color: inherit;
        }

        .pray {
            display: inline-block;
            position: relative;
        }

        .pray button {
            margin-left: 30px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .pray button:hover {
            background-color: #007bff;
        }

        .pray button a {
            text-decoration: none;
            color: inherit;
        }

        .pray button a:hover {
            text-decoration: none;
            color: inherit;
        }

        .hemant {
            margin-left: 5%;
            margin-right: 5%;
        }

        select option {
            background-color: white;
            font-size: 17px;
            color: black;
            /* optional: sets text color to white for better contrast */
        }

        select {
            color: lightslategray;
            font-size: 17px;
        }

        .bag {
            margin-left: 1500px;

        }
        label{
            font-size: 17px;
        }
    </style>
 
</head>

<body style="font-family: 'Rubik Glitch Pop', system-ui;">
<nav>
    <!-- <li><a href="./adminHome.php"><i class="fas fa-home"></i>Dashboard</a></li> -->
        <ul>
        <li><a href="./adminHome.php"><i class="fas fa-home"></i> Home</a></li>
        <h3 style="color: grey; margin-left: 10px;">Showroom handling</h3>
        <li>
                <a href="#">Vehicle Entries</a>
                <ul>
                    <li><a href="./Entrymotorcycle.php">New Entry</a></li>
                    <li>
                        <a href="#">Existing Entries</a> 
                        <ul>
                            <li><a href="./entrymotorcycleavailablle.php">Motorcycle</a></li>
                            <li>
                                <a href="./entryscooteravailable.php">Scooter</a>                
                            </li>
                        </ul>               
                    </li>
                </ul>
                
             
            </li>
            <li>
                <a href="#">Supplier</a>
                <ul>
                    <li><a href="./ExistingSupplier.php">Existing Supplier</a></li>
                    <li><a href="./addSupplier.php">Add supplier</a></li>
                </ul>
            </li>
            <li>
                <a href="#">Purchase Order</a>
                <ul>
                    <li><a href="./Purchase.php">Create Purchase order</a></li>
                    <li>
                        <a href="./Motorcyclestock.php">Vehicle Stock</a>                
                    </li>
                </ul>
               
            </li>
            <li>
                <a href="#">Sales Order</a>
                <ul>
                    <li><a href="./Sales.php">Create Sales order</a></li>
                    <li>
                        <a href="./saleaccount.php">Existing saleaccount</a>             
                    </li>
                </ul>
                
            </li>
            <!-- <li>               
                <a href="#">notes</a>
                <ul>
                    <li><a href="./Deliverynote.php">Delivery Note</a></li>
                    <li><a href="./Receipt.php">Receipt</a></li>
                    <li><a href="./Payment.php">Payment</a></li>
                </ul>

            </li> -->
           <!-- <li>
                <a href="./Motorcyclestock.php">Vehicle Stock</a>
               
             </li>
             
             <li>
                 <a href="./saleaccount.php">Sales Accounting</a>
                 
                </li>
            -->
            <li>
                <a href="./contact.php">Contact Details</a>
                
             </li> 
             <li>
                <a href="./Existingbill.php">Billing Details</a>
               
             </li>   

             <h3 style="color: grey; margin-left: 20px;">Website handling</h3>
             <li>
                <a href="#">Display Vehicle (specs)</a>
                <ul>
                    <li><a href="./Websitemotorcycledata.php">Motorcycle</a></li>
                    <li><a href="./Websitescooterdata.php">Scooter</a></li>
                 </ul>
             </li>
             <li>
                <a href="#">Compare Vehicle</a>
                <ul>
                    <li><a href="./Comparemotorcycle.php">Motorcycle</a></li>
                    <li><a href="./Comparescooter.php">Scooter</a></li>
                 </ul>
             </li>
             <li>
                <a href="#">Display Accessories</a>
                <ul>
                    <li><a href="./Accessoriesmotorcycle.php">Motorcycle</a></li>
                    <li><a href="./Accessoriesscooter.php">Scooter</a></li>
                </ul>
            </li>
            <li>
                <a href="#">Servicing schedule</a>
                <ul>
                    <li><a href="./Motorcycleservice.php">Motorcycle</a></li>
                    <li><a href="./Scooterservice.php">Scooter</a></li>
                </ul>
            </li>
            <li>
                <a href="#">Color Option's</a>
                <ul>
                    <li><a href="./coloroption.php">Add color option</a></li>
                    <li><a href="./.php">Existing color option's</a></li>
                </ul>
            </li>
            <li>
                <a href="#">Updates & News</a>
                <ul>
                    <li><a href="./updatenews.php">Add Updates & News</a></li>
                    <li><a href="./.php">Existing color option's</a></li>
                </ul>
            </li>
          
                
            </div>
        </div>
        
    </ul>
</li>
</ul>
    </nav>

    <!-- Your webpage content goes here -->

    <header>
        <h1 style="color: #fff;">Purchase Order form</h1>
    </header>

    <div class="bag">

        <p>
        <h3 style="color: #2c3e50;">Note:</h3>
        </p>
        <p style="color: #2c3e50; font-weight: bold;">Fill the purchase order form with directed details porperly</p>
    </div>
    

    <div class="container">
        <h2> Purchase Order Data Entry form</h2>
        <form id="myForm" method="post">
            <div class="hemant">
                <div class="form-group">
                    <label for="product">Product</label>
                    <select id="product" name="product" required style="width: 140px;" onchange="redirectToPage()">
                        <option value="">Select</option>
                        <option value="Motorcycle">Motorcycle</option>
                        <option value="Scooter">Scooter</option>
                    </select>
                </div>
                <script>
            function redirectToPage() {
                var selectedOption = document.getElementById("product").value;

                // Redirect based on the selected option and include it as a URL parameter
                if (selectedOption === 'Motorcycle') {
                    window.location.href = 'Purchase.php?product=' + selectedOption;
                } else if (selectedOption === 'Scooter') {
                    window.location.href = 'ScooterPurchase.php?product=' + selectedOption;
                }
            }

            // Function to set the selected option after redirecting
            window.onload = function () {
                // Retrieve the product from the URL parameter
                var urlParams = new URLSearchParams(window.location.search);
                var product = urlParams.get('product');

                // If a product was selected, set it as the selected option
                if (product) {
                    document.getElementById("product").value = product;
                }
            };
        </script>

                <div class="form-group">
                    <label for="firstname">Purchase.No</label>
                    <input type="text" id="name" name="srno" required style="width: 250px;">
                </div>

                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="text" id="date" name="date" required style="width: 140px;">
                </div>
                <script>
    $(function () {
        $("#date").datepicker({
            dateFormat: 'yy-mm-dd' // Set the date format to yyyy-mm-dd
        });
    });
</script>
<?php
                include "config.php";
                $SupplierQuery = mysqli_query($con, "SELECT * FROM supplier WHERE id > 0");

                $supplier = [];
                while ($sup = mysqli_fetch_assoc($SupplierQuery)) {
                    $supplier[] = $sup;
                }
                ?>

                <h2>Supplier's Information</h2>
                <div class="form-group">
                    <label for="name">Supplier Name</label>
                    <select id="supplier" name="supplier" required>
                        <option value="">Select the supplier</option>
                        <?php
                        // Loop through each supplier and generate options dynamically
                        foreach ($supplier as $sup) {
                            echo '<option value="' . $sup['name'] . '">' . $sup['name'] . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="contact_person">Contact Person</label>
                    <select name="cperson" id="contact_person" required>
                        <option value="">Select the contact person</option>
                        <?php
                        // Loop through each supplier and generate options dynamically
                        foreach ($supplier as $sup) {
                            echo '<option value="' . $sup['contactperson'] . '">' . $sup['contactperson'] . '</option>';
                        }
                        ?>
                    </select>
                </div>


                <?php
                include "config.php";
                $MotorcycleQuery = mysqli_query($con, "SELECT * FROM entrymotorcycle WHERE id > 0");

                $motorcycle = [];
                while ($moto = mysqli_fetch_assoc($MotorcycleQuery)) {
                    $motorcycle[] = $moto;
                }
                ?>
                      <h2>Product Details (Motorcycle)</h2>
                    <div class="form-group">
                        <label for="MotorcycleName">Vehicle Name</label>
                        <select id="MotorcycleName" name="cvname" required>
                        <option value="">Select the Motorcycle</option>
                                            <?php
                                            foreach ($motorcycle as $moto) {
                                                echo '<option value="' . $moto['name'] . '">' . $moto['name'] . '</option>';
                                            }
                                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="MotorcycleModel">Vehicle Modal</label>
                        <select id="MotorcycleModel" name="cvmodal" required>
                        <option value="">Select the modal</option>
                                            <?php
                                            foreach ($motorcycle as $moto) {
                                                echo '<option value="' . $moto['modal'] . '">' . $moto['modal'] . '</option>';
                                            }
                                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="MotorcycleColor">Vehicle Color</label>
                        <select id="MotorcycleColor" name="cvcolor" required>
                        <option value="">Select the Color</option>
                                            <?php
                                            foreach ($motorcycle as $moto) {
                                                echo '<option value="' . $moto['color'] . '">' . $moto['color'] . '</option>';
                                            }
                                            ?>
                        </select>
                    </div>
                   


                <div class="form-group">
                    <label for="email">Quantity</label>
                    <input type="text" id="quantity" name="quantity" required style="width: 50px;"
                        oninput="generateTable()">
                </div>

                <div id="tableContainer"></div>
                <script>
                    function generateTable() {
                        var quantity = document.getElementById('quantity').value;
                        var tableHTML = '<table id="dataTable">';
                        tableHTML += '<thead><tr></th><th>Chasis No</th><th>Engine No</th></tr></thead>';
                        tableHTML += '<tbody>';

                        for (var i = 0; i < quantity; i++) {
                            tableHTML += '<tr>';
                         //   tableHTML += '<td><input type="text" name="qsrno[]" required style="width: 50px;"></td>';
                            tableHTML += '<td><input type="text" name="qchasisno[]" required></td>'; // Add input field for chasisno
                            tableHTML += '<td><input type="text" name="qengineno[]" required></td>'; // Add input field for engineno
                            tableHTML += '</tr>';
                        }

                        tableHTML += '</tbody></table>';

                        document.getElementById('tableContainer').innerHTML = tableHTML;
                    }
                </script>



                <div class="form-group">
                    <label for="email">Amount Per Unit</label>
                    <input type="text" id="purchasePerUnit" name="uamount" required oninput="calculateTotalPurchase()">
                </div>

                <div class="form-group">
                    <label for="email">Purchase Amount(of quantity)</label>
                    <input type="text" id="totalPurchaseAmount" name="amount" required readonly>
                </div>
                <div class="form-group">
                    <label for="email">Tax percentage</label>
                    <input type="text" id="taxper" name="taxper" required oninput="calculatetax()" style="width: 50px;">
                </div>
                <div class="form-group">
                    <label for="vamount">Total vehicle Amount (including tax_Amount)</label>
                    <input type="text" id="vamount" name="vamount" required readonly>
                </div>
                <div class="form-group">
                    <label for="email">Total tax amount (including quantity)</label>
                    <input type="text" id="taxamount" name="taxamount" required readonly>
                </div>
                <div class="form-group">
                    <label for="email">Total purchase(vehicle with quantity) amount</label>
                    <input type="text" id="totalpurchase" name="totalpurchase" required readonly>
                </div>

                <script>
                    function calculateTotalPurchase() {
                        var quantity = document.getElementById('quantity').value;
                        var purchasePerUnit = document.getElementById('purchasePerUnit').value;
                        var totalPurchase = quantity * purchasePerUnit;
                        document.getElementById('totalPurchaseAmount').value = totalPurchase;
                        calculatetax(); // Call the tax calculation function after updating purchase amount
                    }

                    function calculatetax() {
                        var percentage = document.getElementById('taxper').value;
                        var perunit = document.getElementById('purchasePerUnit').value;
                        var totaltax = (percentage / 100) * perunit; // Calculate tax amount
                        
                        document.getElementById('taxamount').value = totaltax.toFixed(2); // Display tax amount with two decimal places
                        var tp = parseFloat(document.getElementById('totalPurchaseAmount').value);
                        var tx = parseFloat(document.getElementById('taxamount').value);
                        var totalpayment = tp + tx;
                        document.getElementById('totalpurchase').value = totalpayment;
                        
                        
                        var quantity = parseFloat(document.getElementById('quantity').value);
                        var taxamount = parseFloat(document.getElementById('taxamount').value);
                        var perunit = parseFloat(document.getElementById('purchasePerUnit').value);
                        var vehicle = parseFloat((taxamount / quantity) + perunit);
                        document.getElementById('vamount').value = vehicle ; // Display vehicle amount with two decimal places
                    
                    }
                </script>

                <div class="form-group">
                    <label for="advance">Advanced Payment</label>
                    <input type="text" id="advance" name="advance" oninput="claculateremain()" required>
                </div>
                <div class="form-group">
                    <label for="remaining">Remaining Payment</label>
                    <input type="text" id="remaining" name="remaining" required readonly>
                </div>

                <script>
                    function claculateremain() {
                        var advance = parseFloat(document.getElementById('advance').value);
                        var total = parseFloat(document.getElementById('totalpurchase').value);
                        var remain = Math.abs(advance - total);
                        document.getElementById('remaining').value = remain.toFixed(2); // toFixed to display decimal places
                    }
                </script>

                            <div class="form-group">
                                <label for="type">Purchase Type</label>
                                <select id="type" name="type" required onchange="showBankDetails()">
                                    <option value="select">Select</option>
                                    <option value="cash">Cash</option>
                                    <option value="cheque">Cheque</option>
                                    <option value="other">Other's</option>
                                </select>
                            </div>

                <div id="bankDetailsSection" style="display: none;">
                    <h2>Bank Details</h2>
                    <div class="form-group">
                        <label for="city">Cheque No</label>
                        <input type="text" id="city" name="chequeno" required style="width: 50px;">
                    </div>
                    <div class="form-group">
                        <label for="chequedate">Cheque Date</label>
                        <input type="text" id="chequedate" name="chequedate" required style="width: 140px;">
                    </div>

                    <script>
    $(function () {
        $("#chequedate").datepicker({
            dateFormat: 'yy-mm-dd' // Set the date format to yyyy-mm-dd
        });
    });
</script>

                    <div class="form-group">
                        <label for="bank">Bank</label>
                        <select id="bank" name="bank" required>
                            <option value="">Select</option>
                            <option value="Baroda Bank">Baroda Bank</option>
                            <option value="Syndicate Bank">Syndicate Bank</option>
                            <option value="Maharastra Bank">Maharastra Bank</option>
                            <option value="Kotak Mahindra Bank">Kotak Mahindra Bank</option>
                            <option value="IDFC First Bank">IDFC First Bank</option>
                            <option value="TATA Capital Bank">TATA Capital Bank</option>
                            <option value="HDFC Bank">HDFC Bank</option>
                        </select>
                    </div>
                </div>

                <script>
                    function showBankDetails() {
                        var purchaseType = document.getElementById('type').value;
                        var bankDetailsSection = document.getElementById('bankDetailsSection');

                        if (purchaseType === 'cheque') {
                            bankDetailsSection.style.display = 'block';
                        } else {
                            bankDetailsSection.style.display = 'none';
                        }
                    }
                </script>
                <div class="btn1">
                <button type="submit" name="submitData" onclick="submitForm(event)">Save Data</button>
                </div>
                <div class="pray">
                    <button type="button"><a href="./Motorcyclestock.php">Display Purchase order Record's</a></button>
                </div>

            </div>
        </form>


    </div>

</body>
</html>
<?php
include "config.php"; // Include your database configuration file
if (isset($_POST['submitData'])) {
    // Retrieve form data
    $product = mysqli_real_escape_string($con, $_POST['product']);
    $purchase_no = mysqli_real_escape_string($con, $_POST['srno']);
    $date = mysqli_real_escape_string($con, $_POST['date']);
    $supplier = mysqli_real_escape_string($con, $_POST['supplier']);
    $contact_person = mysqli_real_escape_string($con, $_POST['cperson']);
    $vehicle_name = mysqli_real_escape_string($con, $_POST['cvname']);
    $vehicle_modal = mysqli_real_escape_string($con, $_POST['cvmodal']);
    $vehicle_color = mysqli_real_escape_string($con, $_POST['cvcolor']);
    $quantity = mysqli_real_escape_string($con, $_POST['quantity']); // Get the quantity from the form
    $amount_per_unit = mysqli_real_escape_string($con, $_POST['uamount']);
    $purchase_amount = mysqli_real_escape_string($con, $_POST['amount']);
    $tax_percentage = mysqli_real_escape_string($con, $_POST['taxper']);
    $tax_amount = mysqli_real_escape_string($con, $_POST['taxamount']);
    $vehicle_amount = mysqli_real_escape_string($con, $_POST['vamount']);
    $total_purchase_amount = mysqli_real_escape_string($con, $_POST['totalpurchase']);
    $advance_payment = mysqli_real_escape_string($con, $_POST['advance']);
    $remaining_payment = mysqli_real_escape_string($con, $_POST['remaining']);
    $purchase_type = mysqli_real_escape_string($con, $_POST['type']); // Purchase type
    $cheque_no = isset($_POST['chequeno']) ? mysqli_real_escape_string($con, $_POST['chequeno']) : ''; // Cheque number
    $cheque_date = isset($_POST['chequedate']) ? mysqli_real_escape_string($con, $_POST['chequedate']) : ''; // Cheque date
    $bank = isset($_POST['bank']) ? mysqli_real_escape_string($con, $_POST['bank']) : ''; // Bank name


    // Initialize variables for vehicle details
    $vehicle_details = [];

    // Insert data into the purchase_order table
    for ($i = 0; $i < $quantity; $i++) {
        // Fetch the chassis number and engine number for each iteration
        $chasisno = $_POST['qchasisno'][$i];
        $engineno = $_POST['qengineno'][$i];

        // Insert vehicle details into purchase_order table
        $query = "INSERT INTO purchase_order (product, purchase_no, date, supplier, contact_person, vehicle_name, vehicle_modal, vehicle_color, chasis_no, engine_no, Amount_per_unit, tax_percentage, tax_Amount, vehicle_amount, total_purchase_amount, Advance_pay, Remaining_pay, Purchase_Type, cheque_no, cheque_date, bank) 
        VALUES ('$product', '$purchase_no', '$date', '$supplier', '$contact_person', '$vehicle_name', '$vehicle_modal', '$vehicle_color', '$chasisno', '$engineno', '$amount_per_unit', '$tax_percentage', '$tax_amount', '$vehicle_amount','$total_purchase_amount', '$advance_payment', '$remaining_payment', '$purchase_type', '$cheque_no', '$cheque_date', '$bank')";  
        $add = mysqli_query($con, $query);

        // Check if insertion fails
        if (!$add) {
            echo "<script>";
            echo "window.alert('Data insertion error: " . mysqli_error($con) . "');";
            echo "</script>";
            break; // Exit the loop if insertion fails
        }
    }
    $chasisnos = $_POST['qchasisno'];
    $enginenos = $_POST['qengineno'];

    // Combine chassis and engine numbers into comma-separated strings
    $chasisno = implode(",", $chasisnos);
    $engineno = implode(",", $enginenos);

    // Insert data into the purchase table
    $sql = "INSERT INTO purchase (product, purchase_no, date, supplier, contact_person, vehicle_name, vehicle_modal, vehicle_color, quantity, chasis_no, engine_no, Amount_per_unit, tax_percentage, tax_Amount, vehicle_amount, total_purchase_amount, Advance_pay, Remaining_pay, Purchase_Type, cheque_no, cheque_date, bank) 
    VALUES ('$product', '$purchase_no', '$date', '$supplier', '$contact_person', '$vehicle_name', '$vehicle_modal', '$vehicle_color', '$quantity', '$chasisno', '$engineno', '$amount_per_unit', '$tax_percentage', '$tax_amount', '$vehicle_amount', '$total_purchase_amount', '$advance_payment', '$remaining_payment', '$purchase_type', '$cheque_no', '$cheque_date', '$bank')";  

    // Execute the query
    $add = mysqli_query($con, $sql);
    // Redirect after completing the insertions
    if ($add) {
        echo "<script>";
        echo "window.alert('Purchase done successfully....!');";
        echo 'window.location.href = "Purchase.php";';
        echo "</script>";
    }
}
?>
