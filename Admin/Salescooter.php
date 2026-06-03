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
    width:100%;
    box-shadow: 0 0 10px 5px rgba(255, 255, 0, 0.5); /* Proper yellow box shadow */
}
nav {
    width: 200px; /* Set the width of the navigation bar */
    height: 100%;
    background-color: #2c3e50;
            color: #fff;  position: fixed;
    box-shadow: 0 0 10px 5px rgba(255, 255, 0, 0.5); /* Proper yellow box shadow */
}

nav li{
    list-style:none;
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
    left: 100%; /* Position to the right of the parent li */
    background-color: black;
    border-radius: 15px;
}

ul li:hover > ul {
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
body{
       background-color:      #ADD8E6;  
        }

.container {
 margin-left: 300px; 
 margin-top: 50px;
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
  background-color: #4CAF50;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  width: 100%;
}

button[type="submit"]:hover {
  background-color: #45a049;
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
.section form {
            text-align: center; /* Optional: Center the form */
        }

.section     label {
            display: inline-block;
            margin-right: 15px; /* Optional: Add some spacing between radio buttons */
        }

/*card css*/
.container1 {
            display: flex;
            justify-content: space-around; /* Adjust as needed: space-around, space-between, etc. */
            align-items: center;
           
            padding: 20px;
            flex-direction: row; /* Set flex direction to row for side-by-side */
        }

        .card {
            background-color: #f2f2f2;
  border-radius: 5px;
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
            padding: 20px;
            max-width: 50%;
            width: 100%;
            margin: 0 10px; /* Adjust margin as needed for spacing between cards */
        }

        .card h2 {
            color: #333333;
        }

        .card p {
            color: #666666;
        }
        .card2{
            max-width:80%;
        }
        .btn{
            float: right;
            max-height: 2%;
            max-width: 20%;
            display: inline-block;
            margin-right: 15px; 
            
        }
        .btn1{
            float: center;
            max-height: 4%;
            max-width: 30%;
            display: inline-block;
            margin-right: 15px; 
        }
  
        .hemant{
            margin-left: 5%;
            margin-right:5%;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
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
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        input[type="text"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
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
.hemant{
    margin-left: 5%;
    margin-right: 5%;
}
.btn{
    display: inline-block;
    margin-right: 100px;
}
.btn1{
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
.btn1 button:hover{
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
.bag {
            margin-left: 1500px;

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

    <header>         
<h1 style="color: #fff;">Sales Order form</h1>
</header>
<div class="bag">

<p>
<h3 style="color: #2c3e50;">Note:</h3>
</p>
<p style="color: #2c3e50; font-weight: bold;">Fill the purchase order form with directed details porperly</p>
</div>
    <!-- Your webpage content goes here -->
    <div class="container">
    <h2> Sales Order Data Entry form</h2>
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
                    window.location.href = 'Sales.php?product=' + selectedOption;
                } else if (selectedOption === 'Scooter') {
                    window.location.href = 'Salescooter.php?product=' + selectedOption;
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
                <label for="firstname">Sales.No</label>
                <input type="text" id="name" name="srno" required style="width: 250px;">
            </div>
            <div class="form-group">
                                        <label for="date">Date</label>
                                        <input type="text" id="date" name="date" required style="width: 140px;">
                                        </div>
                                        <script>
$(function() {
    $("#date,#chequedate").datepicker({
        dateFormat: 'yy-mm-dd' // Set the date format
    });
});
</script>
                
            <h2>Customer's Information</h2>
            <div class="form-group">
                <label for="firstname">Customer Name</label>
                <input type="text" id="name" name="cname" required>
            </div>
            <div class="form-group">
                <label for="firstname">Customer Mobile</label>
                <input type="text" id="name" name="mobile" required>
            </div>
            <div class="form-group">
                <label for="firstname">Customer Address</label>
                <input type="text" id="name" name="caddress" required>
            </div>
            <div class="form-group">
                <label for="firstname">Customer Adhar No</label>
                <input type="text" id="name" name="adhar" required>
            </div>
            <?php
                    include "config.php";
                    $MotorcycleQuery = mysqli_query($con,"SELECT * FROM entryscooter WHERE id > 0");

                    $motorcycle = [];
                    while($moto = mysqli_fetch_assoc($MotorcycleQuery)){
                        $motorcycle[] = $moto;
                    }
                    ?>
                            <h2>Product Details (Scooter)</h2>
                            <div class="form-group">
                                <label for="motorcycleName">Vehicle Name</label>
                                <select id="motorcycleName" name="cvname" required>
                                <option value="">Select the Scooter</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['name'] . '">' .$moto['name']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="motorcycleModel">Vehicle Model</label>
                                <select id="motorcycleName" name="cvmodal" required>
                                <option value="">Select the modal</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['modal'] . '">' .$moto['modal']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="motorcycleColor">Vehicle Color</label>
                                <select id="motorcycleName" name="cvcolor" required>
                                <option value="">Select the Color</option>
                                            <?php
                                            foreach ($motorcycle as $moto) {
                                                echo '<option value="' . $moto['color'] . '">' . $moto['color'] . '</option>';
                                            }
                                            ?>
                        </select>
                        </div>                
                        <?php
    include "config.php";

    // Fetch all records from the purchase_order table
    $chasisQuery = mysqli_query($con, "SELECT * FROM purchase_order WHERE product = 'Scooter'");
    $quantity = [];
    while($moto = mysqli_fetch_assoc($chasisQuery)){
        $quantity[] = $moto;
    }
?>

<div class="form-group">
    <label for="chasisno">Chasis No</label>
    <select id="chasisno" name="chasisno" required>
        <option value="">Select the chasisno</option>
        <?php
        foreach($quantity as $moto){
            echo '<option value="'. $moto['chasis_no'] . '">' .$moto['chasis_no']. '</option>';
        }
        ?>
    </select>
</div>

<div class="form-group">
    <label for="engineno">Engine No</label>
    <select id="engineno" name="engineno" required>
        <option value="">Select the engineno</option>
    </select>
</div>
<script>
    // JavaScript to handle the selection change event
    document.getElementById('chasisno').addEventListener('change', function() {
        var selectedChasis = this.value;
        var engineSelect = document.getElementById('engineno');
        engineSelect.innerHTML = ''; // Clear previous options

        // Loop through the quantities to find the matching engine numbers for the selected chassis
        <?php foreach($quantity as $moto): ?>
            if ('<?php echo $moto['chasis_no']; ?>' === selectedChasis) {
                var option = document.createElement('option');
                option.value = '<?php echo $moto['engine_no']; ?>';
                option.textContent = '<?php echo $moto['engine_no']; ?>';
                engineSelect.appendChild(option); // Append the new option
            }
        <?php endforeach; ?>
    });
</script>

<div class="form-group">
    <label for="amount">Vehicle Amount</label>
    <input type="text" id="amountInput" name="amount" required style="width: 170px;">
</div> 

<div class="form-group">
    <label for="taxper">Tax percentage</label>
    <input type="text" id="taxPercentageInput" name="taxper" oninput="calculatetax()" required style="width: 70px;">
</div> 

<div class="form-group">
    <label for="taxamount">Tax Amount</label>
    <input type="text" id="taxAmountOutput" name="taxamount" required readonly>
</div> 

<div class="form-group">
    <label for="totalAmount">Total Purchase Amount</label>
    <input type="text" id="totalAmountOutput" name="totalAmount" required readonly>
</div> 
<script>
    function calculatetax() {
        // Tax calculation
        var amount = parseFloat(document.getElementById('amountInput').value);
        var taxPercentage = parseFloat(document.getElementById('taxPercentageInput').value);
        
        var totalTax = (taxPercentage / 100) * amount;
        document.getElementById('taxAmountOutput').value = totalTax.toFixed(2);

        // Total payment calculation
        var totalPayment = amount + totalTax;
        document.getElementById('totalAmountOutput').value = totalPayment.toFixed(2);
        
        // Update total payment amount
        var totalpaymentamount = parseFloat(document.getElementById('totalAmountOutput').value);
        document.getElementById('tpayment').value = totalpaymentamount.toFixed(2);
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
                                        <label for="date">Cheque Date</label>
                                        <input type="text" id="chequedate" name="chequedate" required style="width: 140px;">
                                        </div>
                                        <script>
    $(document).ready(function() {
        // Initialize datepicker
        $("#chequedate").datepicker({
            onSelect: function(dateText) {
                // Update the value of the chequesdate field when a date is selected
                $("#chequesdate").val(dateText);
            }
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

                            if (purchaseType === 'cash') {
                                bankDetailsSection.style.display = 'none';
                            } else if(purchaseType === 'cheque') {
                                bankDetailsSection.style.display = 'block';
                            }
                        }
                    </script>


<div class="form-group">
                <label for="type">Loan EMI</label>
                <select id="loantype" name="loantype" onchange="showOptions()" required>
                    <option value="select">Select</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                 </select>
            </div>
        <div id="motorcycleOptions" style="display: none;">
        <div class="container1">
        <h2>TAX and LOAN(Finance)</h2>
        
        <div class="card">
         <h2>Loan</h2>
         
        <div class="form-group">
                <label for="city">Cheque No</label>
                <input type="text" id="city" name="chequenos" required style="width: 50px;">
            </div>
            <div class="form-group">
                                        <label for="date">Cheque Date</label>
                                        <input type="text" id="chequesdate" name="chequesdate" required style="width: 140px;">
                                        </div>
                                       

            <div class="form-group">
                <label for="city">Bank</label>
                <select id="bank" name="banks" required>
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
            <div class="form-group">
                <label for="city">Total Payment</label>
                <input type="text" id="tpayment" name="tpayment" required>
            </div>
            <div class="form-group">
                <label for="city">Paid Down Payment</label>
                <input type="text" id="dpayment" name="dpayment" required oninput="calculateEMI()">
            </div>
            <h2>Unpaid Balance</h2>
            <div class="form-group">
                <label for="city">EMI</label>
                <input type="text" id="emi" name="emi" required>
            </div>
            <script>
    function calculateEMI(){
        // Retrieve the values and convert them to floats
        var payment = parseFloat(document.getElementById('tpayment').value);
        var down = parseFloat(document.getElementById('dpayment').value);

        // Check if the values are valid numbers
        if (!isNaN(payment) && !isNaN(down)) {
            // Calculate EMI amount
            var EMIamount = payment - down;
            document.getElementById('emi').value = EMIamount.toFixed(2);
        } else {
            // Handle invalid input
            document.getElementById('emi').value = "Invalid Input";
        }
    }
</script>

            <div class="form-group">
                <label for="city">Company</label>
                <select id="gender" name="finance" required>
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
    </div>
</div>
</div>
<script>
                function showOptions() {
                    var type = document.getElementById("loantype").value;
                    if (type === "Yes") {
                        document.getElementById("motorcycleOptions").style.display = "block";
                    } else if (type === "No") {
                        document.getElementById("motorcycleOptions").style.display = "none";
                    } else {
                        document.getElementById("motorcycleOptions").style.display = "none";
                        document.getElementById("scooterOptions").style.display = "none";
                    }
                }

            </script>
              



                <div class="btn1">
                    <button type="submit" name="submitData">Save Data</button>
                </div>
                <div class="pray">
                    <button type="button"><a href="./saleaccount.php">Display Sales order Record's</a></button>
                </div>
            </div>
        </form>
    </div>

</body>
</html>
<?php
include "config.php";

if (isset($_POST['submitData'])) {
    // Retrieve the submitted product data
    $product = $_POST['product'];
    $srno = $_POST['srno'];
    $date = $_POST['date'];
    $cname = $_POST['cname'];
    $mobile = $_POST['mobile'];
    $address = $_POST['caddress'];
    $adhar = $_POST['adhar'];
    $vehicle_name = $_POST['cvname'];
    $vehicle_modal = $_POST['cvmodal'];
    $vehicle_color = $_POST['cvcolor'];         
    $chasis_no = $_POST['chasisno'];
    $engine_no = $_POST['engineno'];
    $amount = $_POST['amount'];
    $taxper = $_POST['taxper'];
    $taxamount = $_POST['taxamount'];
    $totalAmount = $_POST['totalAmount'];
    $type = $_POST['type'];
    $chequeno = $_POST['chequeno'];
    $chequedate = $_POST['chequedate'];
    $bank = $_POST['bank'];
    $loantype = $_POST['loantype'];
    $chequenos = $_POST['chequenos'];
    $chequesdate = $_POST['chequesdate'];
    $banks = $_POST['banks'];
    $tpayment = $_POST['tpayment'];
    $dpayment = $_POST['dpayment'];
    $emi = $_POST['emi'];
    $finance = $_POST['finance'];
    
    $query = "INSERT INTO sales_order (product, srno, date, name, mobile, address, adhar, vehiclename, vehiclemodal, vehiclecolor, chasisno, engi
    neno, vamount, percentage, taxamount, totalAmount, purchasetype, chequeno, chequedate, bank, Loan, loanchequeno, loanchequedate, loanbank, totalpayment, downpayment, EMIamount, company) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    // Initialize a prepared statement
    $stmt = mysqli_stmt_init($con);

    // Prepare the prepared statement
    if (mysqli_stmt_prepare($stmt, $query)) {
        // Bind parameters to the prepared statement
        mysqli_stmt_bind_param($stmt, "ssssssssssssssssssssssssssss", $product, $srno, $date, $cname, $mobile,$address, $adhar,$vehicle_name ,  $vehicle_modal , $vehicle_color, $chasis_no, $engine_no, $amount, $taxper, $taxamount, $totalAmount, $type, $chequeno , $chequedate, $bank, $loantype, $chequenos, $chequesdate, $banks, $tpayment, $dpayment ,$emi, $finance);

        // Execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            // Perform deletion from the purchase_order table
            $delete_query = "DELETE FROM purchase_order WHERE vehicle_name = ? AND vehicle_modal = ? AND vehicle_color = ? AND chasis_no = ? AND engine_no = ?";
            $delete_stmt = mysqli_stmt_init($con);

            if (mysqli_stmt_prepare($delete_stmt, $delete_query)) {
                mysqli_stmt_bind_param($delete_stmt, "sssss", $vehicle_name, $vehicle_modal, $vehicle_color, $chasis_no, $engine_no);
                if (mysqli_stmt_execute($delete_stmt)) {
                    // Redirect after successful insertion and deletion
                    echo "<script>window.alert('Data inserted successfully....!');
                          window.location.href = 'Sales.php';</script>";
                    exit(); // Exit after redirecting
                } else {
                    // Display an error message if deletion fails
                    echo "<script>window.alert('Error deleting record from purchase_order: " . mysqli_stmt_error($delete_stmt) . "');</script>";
                }
            } else {
                // Display an error message if the deletion preparation fails
                echo "<script>window.alert('Deletion preparation error: " . mysqli_error($con) . "');</script>";
            }
        } else {
            // Display an error message if the execution fails
            echo "<script>window.alert('Data insertion error: " . mysqli_stmt_error($stmt) . "');</script>";
        }
    } else {
        // Display an error message if the preparation fails
        echo "<script>window.alert('Preparation error: " . mysqli_error($con) . "');</script>";
    }

    // Close the prepared statements
    mysqli_stmt_close($stmt);
    mysqli_stmt_close($delete_stmt);
}
?>
