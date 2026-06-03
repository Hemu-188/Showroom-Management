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
    border-radius:15px;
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
       background-color: #fff;  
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
.btn{
    display: inline-block;
    margin-right: 100px;
}
.btn1{
    margin-right: 10px;
    float: right;
}
.hemant{
    margin-left:5%;
    margin-right:5%;
}
label{
    font-weight: bold;
}
.bag{

    font-weight: bold;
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
<style>
    /* Hide default checkbox */
    input[type="checkbox"] {
        display: none;
    }

    /* Style for custom checkbox */
    input[type="checkbox"] + label {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 5px;
        cursor: pointer;
    }

    /* Rainbow colors for checkbox options */
    #red + label {
        background-color: red;
        color: white;
    }

    #orange + label {
        background-color: orange;
        color: white;
    }

    #yellow + label {
        background-color: yellow;
        color: black;
    }

    #green + label {
        background-color: green;
        color: white;
    }

    #blue + label {
        background-color: blue;
        color: white;
    }

    #indigo + label {
        background-color: indigo;
        color: white;
    }

    #pink + label {
        background-color: pink;
        color: white;
    }
    #black + label{
        background-color: black;
        color: white;
    }
    #golden +label{
        background-color: goldenrod;
        color: white;
    }
</style>
</style>
    <script>
       
            function submitForm(event) {
                var form = document.getElementById('myForm');
                var srno = form.elements['srno'].value;
                var date = form.elements['date'].value;
                var no = form.elements['no'].value;
                var name = form.elements['name'].value;
                var address = form.elements['address'].value;
                var cperson = form.elements['cperson'].value;
                var vname = form.elements['vname'].value;
                var vmodal = form.elements['vmodal'].value;
                var vcolor = form.elements['vcolor'].value;
                var chasisno = form.elements['chasisno'].value;
                var engineno = form.elements['engineno'].value;
                var amount = form.elements['amount'].value;
                var type = form.elements['type'].value;
                var chequeno = form.elements['chequeno'].value;
                var chequedate = form.elements['chequedate'].value;
                var bank = form.elements['bank'].value;
                
                var isConfirmed = confirm('Sr No:'+ srno +' Date:'+ date +' Supplier no:'+ no +'Supplier Name: ' + name + ' \nSupplier Address:'+ address +'
                \nContact Person:'+ cperson +'\nVehicle Name:'+ vname +'\nVehicle Modal:'+ vmodal +'\nVehicle Color:'+ vcolor +'
                \nChasis No:'+ chasisno +'Engine No:'+ engineno +'\nTotal Purchase Amount'+ amount +'Purchase Type:'+ type +              
                '\nCheque No:'+ chequeno +'\nCheque Date:'+ chequedate +'Bank Name:'+ bank +'\n\nDo you want to submit the form?');
                
                if (!isConfirmed) {
                    // Prevent the form from submitting if the user clicks "Cancel"
                    event.preventDefault();
                }
            }
            
          </script>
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
        <h1 style="color: #fff;">Add Motorcycle to Website</h1>
    </header>
   
    <div class="container">
        <h2>Data Entry form</h2>
        <form id="myForm" method="post">
            <div class="hemant">
            <div class="bag">
            <p><h3 style="color: #2c3e50;">Note:</h3></p>
                <p style="color: #2c3e50;">Fill the Display Motorcycle form with directed details porperly and select the appropriate Image</p>
        
            </div>
          

            <?php
                    include "config.php";
                    $MotorcycleQuery = mysqli_query($con,"SELECT * FROM entrymotorcycle WHERE id > 0");

                    $motorcycle = [];
                    while($moto = mysqli_fetch_assoc($MotorcycleQuery)){
                        $motorcycle[] = $moto;
                    }
                    ?>
            <h2>Product Details</h2>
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
                                        echo '<option value="'. $moto['modal'] . '">' .$moto['modal']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="motorcycleColor">Vehicle Color</label>
                                <select id="motorcycleName" name="vcolor" required>
                                <option value="">Select the Color</option>
                                            <?php
                                            foreach ($motorcycle as $moto) {
                                                echo '<option value="' . $moto['color'] . '">' . $moto['color'] . '</option>';
                                            }
                                            ?>
                        </select>
                            </div>
            <div class="form-group">
                <label for="email">Engine</label>
                <select id="motorcycleName" name="vengine" required>
                                <option value="">Select the Engine</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['engine'] . '">' .$moto['engine']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="email">Displacement</label>
                <select id="motorcycleName" name="vdisplacement" required>
                                <option value="">Select the Displacement</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['displacement'] . '">' .$moto['displacement']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="email">Bore & Stroke</label>
                <select id="motorcycleName" name="vbstroke" required>
                                <option value="">Select the bore & stroke</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['borestroke'] . '">' .$moto['borestroke']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="email">Compression ratio</label>
                <select id="motorcycleName" name="vcompression" required>
                                <option value="">Select the compression</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['compressionratio'] . '">' .$moto['compressionratio']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="email">Max Horse power</label>
                <select id="motorcycleName" name="vhorse" required>
                                <option value="">Select the compression</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['horsepower'] . '">' .$moto['horsepower']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="email">Max Torque</label>
                <select id="motorcycleName" name="vtorque" required>
                                <option value="">Select the torque</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['torque'] . '">' .$moto['torque']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="email">Starting system</label>
                <select id="motorcycleName" name="vstart" required>
                                <option value="">Select the start system</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['startsystem'] . '">' .$moto['startsystem']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>     
            <div class="form-group">
                <label for="email">Transmission type</label>
                <select id="motorcycleName" name="vtransmission" required>
                                <option value="">Select the transmission</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['transmissiontype'] . '">' .$moto['transmissiontype']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
             <div class="form-group">
                <label for="email">Fuel tank Capacity</label>
                <select id="motorcycleName" name="vfuel" required>
                                <option value="">Select the Fuel</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['fueltank'] . '">' .$moto['fueltank']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="email">Seat size</label>
                <select id="motorcycleName" name="vseat" required>
                                <option value="">Select the seat size</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['seatsize'] . '">' .$moto['seatsize']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="email">weight</label>
                <select id="motorcycleName" name="vweight" required>
                                <option value="">Select the weight</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['weight'] . '">' .$moto['weight']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
            <div class="form-group">
                <label for="email">Cost</label>
                <select id="motorcycleName" name="vcost" required>
                                <option value="">Select the cost</option>
                                    <?php
                                    foreach($motorcycle as $moto){
                                        echo '<option value="'. $moto['cost'] . '">' .$moto['cost']. '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <!-- <form>
    <input type="checkbox" id="red" name="color" value="red">
    <label for="red">Red</label>

    <input type="checkbox" id="orange" name="color" value="orange">
    <label for="orange">Orange</label>

    <input type="checkbox" id="yellow" name="color" value="yellow">
    <label for="yellow">Yellow</label>

    <input type="checkbox" id="green" name="color" value="green">
    <label for="green">Green</label>

    <input type="checkbox" id="blue" name="color" value="blue">
    <label for="blue">Blue</label>

    <input type="checkbox" id="indigo" name="color" value="indigo">
    <label for="indigo">Indigo</label>

    <input type="checkbox" id="pink" name="color" value="pink">
    <label for="pink">pink</label>

    <input type="checkbox" id="black" name="color" value="black">
    <label for="black">black</label>

    <input type="checkbox" id="golden" name="color" value="golden">
    <label for="golden">golden</label>

     Add more checkboxes for other rainbow colors as needed
</form> -->
<div class="form-group">
              <label for="image">Image</label>
              <input type="file" id="image" name="image" required>
            </div>
    
              
            <div class="btn1">
                <button type="submit" name="submit"  onclick="submitForm(event)">Save Data</button>

            </div>
          
            <div class="pray">
    <button type="submit"><a href="./Websitemotorcycleaccount.php">Display Website Motorcycle Record's</a></button>
</div>
        </form>
    </div>

                
    </div>

</body>
</html>

<?php
include "config.php";

if(isset($_POST['submit'])) {
    // Handle image upload
    $image = $_FILES['image']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");

    // Handle form data
    extract($_POST);

    // Convert the array of selected colors into a comma-separated string
    // $selectedColors = implode(',', $_POST['color']);

    // Insert data into the database
    $add = mysqli_query($con, "INSERT INTO websitemotorcycle (name, modal, color, engine, displacement, borestroke, compressionratio, horsepower, torque, startsystem, transmission, fuel, seatsize, weight, cost, image) 
    VALUES ('$vname', '$vmodal', '$vcolor', '$vengine', '$vdisplacement', '$vbstroke', '$vcompression', '$vhorse', '$vtorque', '$vstart', '$vtransmission', '$vfuel', '$vseat', '$vweight', '$vcost', '$image')")
    or die(mysqli_error($con));

    if ($add) {
        echo "<script>;";
        echo "window.alert('Data insert successfully....!');";
        echo 'window.location.href = "Websitemotorcycledata.php";';
        echo "</script>";
    } else {
        echo "<script>;";
        echo "window.alert('Data error....!');";
        echo "</script>";
    }
}

?>
