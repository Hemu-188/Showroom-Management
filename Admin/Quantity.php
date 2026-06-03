<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>My project</title>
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
            margin-top: 50px;
            margin-left: 340px;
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
            position: relative;
        }

        .btn1 {
            margin-top: 385px;
            margin-right: 300px;
            float: right;
            display: inline-block;
            position: relative;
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
            margin-top: 70%;
            margin-left: 300px;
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
        .btn{
            margin-left: 500px;
        }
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
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color:    #ADD8E6;
        }
        
        header {
            background-color: #2c3e50;
            color: #000000;
            padding: 15px;
            text-align: center;
            width:100%;
        }
        .pray button{
            margin-left: 1600px;
        }

        #container {
            display: flex;
            height: 100%;
        }
        
        #sidebar {
            width: 200px;
            background-color: #2c3e50; 
            color: #fff;
            padding: 20px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            
            
        }

        #menu {
            flex-grow: 1;
        }

        #menu a {
            display: block;
            color: #fff;
            text-decoration: none;
            padding: 10px 0;
            margin-bottom: 5px;
            border-bottom: 1px solid #555;
            text-align: center;
        }
        
        #menu a:hover {
            background-color: #555;
        }
        
        #content {
            flex-grow: 1;
            padding: 20px;
        }
        
        
    .product{
        margin-left: 200px;
        background-image: linear-gradient(to right, white, grey);
      
           padding: 20px 20px ;
           margin-top: 10px;
           border-radius: 8px;
           /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);    */
           
        }
        
        .customer {
            margin-left: 0px;
           
            background-color: #fff;
            padding: 20px 20px;
            margin-top: 10px;
           
        }

      
        .notification {
            background-color: #fff;
            padding: 20px;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        table {
            width:100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #2c3e50;
  color: #fff;
}

/* Additional styles for notification table */
#notification-table {
    margin-top: 20px;
        }

        #notification-table th, #notification-table td {
            text-align: center;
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
            margin-right: 100px;
            float: right;
            display: inline-block;
            position: relative;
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
            margin-left: 300px;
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
 
    </style>
<?php
include "config.php";
//Retrieve all the records of purchase order
$PurchaseQuery = "SELECT * FROM purchase_order WHERE id > 0";
$PurchaseResult = mysqli_query($con, $PurchaseQuery);

// Check for errors in the query
if (!$PurchaseResult) {
    die("Query failed: " . mysqli_error($con));
}
?>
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
         
        <h1 style="color: #fff;">Check Available Quantity of Vehicle</h1>
    </header>
    <div class="container">
        <h2>Select the Product of which you want the quantity</h2>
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
                    window.location.href = 'Quantity.php?product=' + selectedOption;
                } else if (selectedOption === 'Scooter') {
                    window.location.href = 'QuantityScooter.php?product=' + selectedOption;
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
                <?php
                include "config.php";
                $MotorcycleQuery = mysqli_query($con, "SELECT * FROM entrymotorcycle WHERE id > 0");

                $motorcycle = [];
                while ($moto = mysqli_fetch_assoc($MotorcycleQuery)) {
                    $motorcycle[] = $moto;
                }
                ?>
            
    <h2>Quantity Details (Motorcycle)</h2>
    <div class="form-group" style="display: flex; justify-content: space-between;">
        <div style="flex: 1;">
            <label for="motorcycleName">Vehicle Name</label>
            <select id="motorcycleName" name="cvname" required style="width: 200px;">
                <option value="">Select the motorcycle</option>
                <?php
                foreach ($motorcycle as $moto) {
                    echo '<option value="' . $moto['name'] . '">' . $moto['name'] . '</option>';
                }
                ?>
            </select>
        </div>
        <div style="flex: 1;">
            <label for="motorcycleModel">Vehicle Model</label>
            <select id="motorcycleModal" name="cvmodal" required style="width: 200px;">
                <option value="">Select the modal</option>
                <?php
                foreach ($motorcycle as $moto) {
                    echo '<option value="' . $moto['modal'] . '">' . $moto['modal'] . '</option>';
                }
                ?>
            </select>
        </div>
        <div style="flex: 1;">
            <label for="motorcycleColor">Vehicle Color</label>
            <select id="motorcycleColor" name="cvcolor" required style="width: 200px;">
                 <option value="">Select the Color</option>
                                            <?php
                                            foreach ($motorcycle as $moto) {
                                                echo '<option value="' . $moto['color'] . '">' . $moto['color'] . '</option>';
                                            }
                                            ?>
                        </select>
        </div>
    </div>
    
<div style="flex: 1;">
                <label for="email">Available Quantity</label>
                <input type="text" id="quantity" name="quantity" required readonly style="width: 80px;">
            </div> 

</div>


                  <div class="btn">
                  
                <button type="submit" name="submitData" onclick="submitForm()">Check</button>
                
            </div>
            </form>
        </div>
        </div>
        <script>
            function submitForm(){
                        var bankDetailsSection = document.getElementById('bankDetailsSection');
                            bankDetailsSection.style.display = 'block';
            }
        </script>

        <div id="content">
    <div class="product">
    <?php
include "config.php";

if (isset($_POST['submitData'])) {
    $product = $_POST['product'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve the selected values from the form
        $cvname = $_POST['cvname'];
        $cvmodal = $_POST['cvmodal'];
        $cvcolor = $_POST['cvcolor'];
    }

   
        $query = "SELECT * FROM purchase_order WHERE vehicle_name = '$cvname' AND vehicle_modal = '$cvmodal' AND vehicle_color = '$cvcolor'";
   

    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        echo '<table>';
        echo '<thead>';
        echo '<tr>';
        echo '<th>Vehicle_Name</th>';
        echo '<th>Vehicle_Modal</th>';
        echo '<th>Vehicle_Color</th>';
        echo '<th>Chasis_No</th>';
        echo '<th>Engine_No</th>';
        // Add more headers as needed
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        $rowCount = mysqli_num_rows($result);
       
        while ($purchase = mysqli_fetch_assoc($result)) {
            echo '<tr>';
            echo '<td>' . $purchase['vehicle_name'] . '</td>';
            echo '<td>' . $purchase['vehicle_modal'] . '</td>';
            echo '<td>' . $purchase['vehicle_color'] . '</td>';
            echo '<td>' . $purchase['chasis_no'] . '</td>';
            echo '<td>' . $purchase['engine_no'] . '</td>';
            // Add more cells for other data fields
            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table>';
        echo '<script>';
        echo 'document.getElementById("quantity").value = ' . $rowCount . ';';
        echo '</script>';
    } else {
        echo "<p>No records found</p>";
    }
}
?>

</div>
</div>
</div>
 
                
            <div class="btn1">
                <button type="submit"><a href="./vehiclequantity.php">Purchase report Details</a></button>
            </div>
            <div class="pray">
              <button type="button"><a href="./Motorcyclestock.php">Display Vehicle Stock Records </a></button>
            </div>
</body>
</html>
