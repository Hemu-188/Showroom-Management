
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
label{
    font-size: 17px;
    font-weight: bold;
}
    </style>
</head>
<body style="font-family: 'Rubik Glitch Pop', system-ui;">
<nav>
    <li><a href="./adminHome.php"><i class="fas fa-home"></i>Dashboard</a></li>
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
            <li>               
                <a href="#">notes</a>
                <ul>
                    <li><a href="./Deliverynote.php">Delivery Note</a></li>
                    <li><a href="./Receipt.php">Receipt</a></li>
                    <li><a href="./Payment.php">Payment</a></li>
                </ul>

            </li>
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
                    <li><a href="./.php">Motorcycle</a></li>
                    <li><a href="./.php">Scooter</a></li>
                </ul>
            </li>
        
                
            </div>
        </div>
        
    </ul>
</li>
</ul>
</nav>
    <header>         
<h1 style="color: #fff;">Delivery Note for Customer</h1>
</header>  
    <!-- Your webpage content goes here -->
    <div class="container">
        <h2>Delivery Note Data Entry form</h2>
        <form id="myForm" method="post">
            <div class="hemant">
            <div class="form-group">
                <label for="product">Product</label>
                <select id="product" name="product" required style="width: 140px;">
                    <option value="">Select</option>
                    <option value="Motorcycle">Motorcycle </option>
                    <option value="Scooter">Scooter</option>
                   
                </select>
            </div>
            <div class="form-group">
                <label for="firstname">Note no.</label>
                <input type="text" id="name" name="noteno" required style="width: 30px;">
            </div>
            <div class="form-group">
                                        <label for="date">Date</label>
                                        <input type="text" id="date" name="date" required style="width: 140px;">
                                        </div>
                                        <script>
                                        $( function() {
                                            $( "#date,#chequedate" ).datepicker();
                                        } );
                                        </script>
            <h2>Customer's Information</h2>
            <?php
                    include "config.php";
                    $MotorcycleQuery = mysqli_query($con,"SELECT * FROM sales_order WHERE id > 0");

                    $motorcycle = [];
                    while($moto = mysqli_fetch_assoc($MotorcycleQuery)){
                        $motorcycle[] = $moto;
                    }
                    ?>
            <div class="form-group">
                <label for="firstname">Customer Name</label>
                <select id="motorcycleName" name="vname" required>
                                <option value="">Select the name</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['name'] . '">' .$moto['name']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="firstname">Customer Mobile</label>
                <select id="motorcycleName" name="mobile" required>
                                <option value="">Select the mobile</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['mobile'] . '">' .$moto['mobile']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="firstname">Customer Address</label>
                <select id="motorcycleAddress" name="address" required>
                                <option value="">Select the Address</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['address'] . '">' .$moto['address']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="firstname">Customer Adhar No</label>
                <select id="Adhar" name="adhar" required>
                                <option value="">Select the Adhar</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['adhar'] . '">' .$moto['adhar']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <?php
                    include "config.php";
                    $MotorcycleQuery = mysqli_query($con,"SELECT * FROM entrymotorcycle WHERE id > 0");

                    $motorcycle = [];
                    while($moto = mysqli_fetch_assoc($MotorcycleQuery)){
                        $motorcycle[] = $moto;
                    }
                    ?>
            <div id="motorcycleDetails" style="display: none;">
                            <h2>Product Details (Motorcycle)</h2>
                            <div class="form-group">
                                <label for="motorcycleName">Vehicle Name</label>
                                <select id="motorcycleName" name="vname" required>
                                <option value="">Select the motorcycle</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['name'] . '">' .$moto['name']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="motorcycleModel">Vehicle Model</label>
                                <select id="motorcycleName" name="vmodal" required>
                                <option value="">Select the modal</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['model'] . '">' .$moto['model']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="motorcycleColor">Vehicle Color</label>
                                <select id="motorcycleName" name="vcolor" required>
                                <option value="">Select the color</option>
                                <option value="red">red</option>
                                <option value="blue">blue</option>
                                <option value="black">black</option>
                                <option value="white">white</option>
                                <option value="yellow">yellow</option>
                                <option value="golden">golden</option>
                                <option value="motogp">motogp</option>
                                <option value="grey">grey</option>
                                <option value="purple">purple</option>
                                <option value="green">green</option>
                                
                                </select>
                            </div>
                            
                        </div>

                    
                    <?php
                    include "config.php";
                    $MotorcycleQuery = mysqli_query($con,"SELECT * FROM entryscooter WHERE id > 0");

                    $motorcycle = [];
                    while($moto = mysqli_fetch_assoc($MotorcycleQuery)){
                        $motorcycle[] = $moto;
                    }
                    ?>
                        <div id="scooterDetails" style="display: none;">
                            <h2>Product Details (Scooter)</h2>
                            <div class="form-group">
                                <label for="scooterName">Vehicle Name</label>
                                <select id="scooterName" name="vname" required> 
                                <option value="">Select the scooter</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['name'] . '">' .$moto['name']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="scooterModel">Vehicle Model</label>
                                <select id="scooterName" name="vmodal" required>
                                <option value="">Select the modal</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['model'] . '">' .$moto['model']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="motorcycleColor">Vehicle Color</label>
                                <select id="motorcycleName" name="vcolor" required>
                                <option value="">Select the color</option>
                                <option value="red">red</option>
                                <option value="blue">blue</option>
                                <option value="black">black</option>
                                <option value="white">white</option>
                                <option value="yellow">yellow</option>
                                <option value="golden">golden</option>
                                <option value="motogp">motogp</option>
                                <option value="grey">grey</option>
                                <option value="purple">purple</option>
                                <option value="green">green</option>
                                
                                </select>
                            </div>
                        </div>
                    </form>

                    <script>
                        // Function to show/hide motorcycle or scooter details based on the selected product
                        document.getElementById('product').addEventListener('change', function() {
                            var selectedProduct = this.value;
                            if (selectedProduct === 'Motorcycle') {
                                document.getElementById('motorcycleDetails').style.display = 'block';
                                document.getElementById('scooterDetails').style.display = 'none';
                                // Fetch and populate motorcycle options here
                            } else if (selectedProduct === 'Scooter') {
                                document.getElementById('scooterDetails').style.display = 'block';
                                document.getElementById('motorcycleDetails').style.display = 'none';
                                // Fetch and populate scooter options here
                            } else {
                                document.getElementById('motorcycleDetails').style.display = 'none';
                                document.getElementById('scooterDetails').style.display = 'none';
                            }
                        });

                        // You need to implement code to fetch and populate options for motorcycle and scooter dynamically.
                        // This can be done using AJAX to fetch data from the server-side script.
                    </script>
            <?php
                    include "config.php";
                    $chasisQuery = mysqli_query($con,"SELECT * FROM purchase_order WHERE id > 0");

                    $quantity = [];
                    while($moto = mysqli_fetch_assoc($chasisQuery)){
                        $quantity[] = $moto;
                    }
                    ?>
                            <div class="form-group">
                                <label for="email">Chasis No</label>
                                <select id="chasisno" name="chasisno" required> 
                                <option value="">Select the chasisno</option>
                                    <?php
                                    foreach($quantity as $moto){
                                        echo '<option value="'. $moto['chasisno'] . '">' .$moto['chasisno']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="email">Engine No</label>
                <select id="engineno" name="engineno" required> 
                                <option value="">Select the engineno</option>
                                    <?php
                                    foreach($quantity as $moto){
                                        echo '<option value="'. $moto['engineno'] . '">' .$moto['engineno']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="email">Vehicle Reg. No</label>
                <input type="text" id="vendor" name="vreg" required>
            </div> 
            <div class="form-group">
                <label for="dpayment">Down Payment</label>
                <input type="text" id="vendor" name="dpayment" required>
            </div> 
                
            <div class="btn1">
                <button type="submit" name="submit"  onclick="submitForm(event)">Save</button>

            </div>
          
            <div class="pray">
    <button type="submit"><a href="./Deliveryaccount.php">Display Delivery records</a></button>
</div>
            
        </form>
    </div>
    </div>

</body>
</html>
<?php
include "config.php";
if(isset($_POST['submit']))
{
  extract($_POST);
     $add=mysqli_query($con ,"insert into delivery(product,srno,date,name,vname,vmodal,vcolor,chasisno,engineno,vregistration,dpayment,EMI) values('$product','$srno','$date','$name','$vname','$vmodal','$vcolor','$chasisno','$engineno','$vreg','$dpayment','$emi')")or die(mysqli_error($con));
  
  if ($add) {
      echo "<script>;";
      echo "window.alert('Data insert successfully....!');";
      echo 'window.location.href = "Deliverynote.php";';
      echo "</script>";
    
  } else {
      echo "<script>;";
      echo "window.alert('Data error....!');";
      echo "</script>";
  }
}

?>
