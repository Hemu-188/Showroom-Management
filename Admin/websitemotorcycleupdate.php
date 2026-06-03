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
    margin-top: 50px;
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
        <h1 style="color: #fff;">Make a Entry of Motorcycle  </h1>
    </header>
   

    <?php
            include "config.php";

            // Check if 'edit' parameter is set in URL
            if (isset($_GET['edit'])) {
                $editId = $_GET['edit'];
                $editQuery = "SELECT * FROM entrymotorcycle WHERE id=$editId";
                $editResult = mysqli_query($con, $editQuery);
                $editRow = mysqli_fetch_assoc($editResult);
            }
            ?>

    <div class="container">
    <h2>Data Entry Form</h2>
    <div class="hemant">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="product">Product</label>
                <select id="product" name="product" value="<?php echo isset($editRow['product']) ? $editRow['product'] : ''; ?>" required style="width: 140px;">
                    <option value="">Select</option>
                    <option value="Motorcycle">Motorcycle</option>
                    <option value="Scooter">Scooter</option>
                </select>
            </div>

            <h2>Product Details(Motorcycle)</h2>
            <div class="form-group">
                <label for="firstname">Name</label>
                <input type="text" id="name" name="vname" value="<?php echo isset($editRow['name']) ? $editRow['name'] : ''; ?>" required>
            </div>            
           
            <div class="form-group">
                <label for="mobilenumber">Model</label>
                <input type="text" id="cost" name="vmodal" value="<?php echo isset($editRow['modal']) ? $editRow['modal'] : ''; ?>"required>
            </div>
            <div class="form-group">
                <label for="email">Color</label>
                <input type="text" id="vendor" name="vcolor" value="<?php echo isset($editRow['color']) ? $editRow['color'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Engine</label>
                <input type="text" id="vendor" name="vengine" value="<?php echo isset($editRow['engine']) ? $editRow['engine'] : ''; ?>"required>
            </div> 
            <div class="form-group">
                <label for="email">Displacement</label>
                <input type="text" id="vendor" name="vdisplacement" value="<?php echo isset($editRow['displacement']) ? $editRow['displacement'] : ''; ?>"required>
            </div> 
            <div class="form-group">
                <label for="email">Bore & Stroke</label>
                <input type="text" id="vendor" name="vbstroke" value="<?php echo isset($editRow['borestroke']) ? $editRow['borestroke'] : ''; ?>"required>
            </div> 
            <div class="form-group">
                <label for="email">Compression ratio</label>
                <input type="text" id="vendor" name="vcompression" value="<?php echo isset($editRow['compressionratio']) ? $editRow['compressionratio'] : ''; ?>" required>
            </div> 
            <div class="form-group">
                <label for="email">Max Horse power</label>
                <input type="text" id="vendor" name="vhorse" value="<?php echo isset($editRow['horsepower']) ? $editRow['horsepower'] : ''; ?>"required>
            </div> 
            <div class="form-group">
                <label for="email">Max Torque</label>
                <input type="text" id="vendor" name="vtorque" value="<?php echo isset($editRow['torque']) ? $editRow['torque'] : ''; ?>"required>
            </div> 
            <div class="form-group">
                <label for="email">Starting system</label>
                <input type="text" id="vendor" name="vstart" value="<?php echo isset($editRow['startsystem']) ? $editRow['startsystem'] : ''; ?>"required>
            </div> 
            <div class="form-group">
                <label for="email">Transmission type</label>
                <input type="text" id="vendor" name="vtransmission" value="<?php echo isset($editRow['transmissiontype']) ? $editRow['transmissiontype'] : ''; ?>"required>
            </div> 
             <div class="form-group">
                <label for="email">Fuel tank Capacity</label>
                <input type="text" id="vendor" name="vfuel" value="<?php echo isset($editRow['fueltank']) ? $editRow['fueltank'] : ''; ?>"required>
            </div> 
            <div class="form-group">
                <label for="email">Seat size</label>
                <input type="text" id="vendor" name="vseat" value="<?php echo isset($editRow['seatsize']) ? $editRow['seatsize'] : ''; ?>"required>
            </div> 
            <div class="form-group">
                <label for="email">weight</label>
                <input type="text" id="vendor" name="vweight" value="<?php echo isset($editRow['weight']) ? $editRow['weight'] : ''; ?>" required>
            </div> 
            <div class="form-group">
                <label for="email">Cost</label>
                <input type="text" id="vendor" name="vcost" value="<?php echo isset($editRow['cost']) ? $editRow['cost'] : ''; ?>" required>
            </div> 
           <div class="form-group">
              <label for="image">Image</label>
              <input type="file" id="image" name="image" value="<?php echo isset($editRow['image']) ? $editRow['image'] : ''; ?>" required>
            </div>
        </div>
        <!-- <script>
            function redirectToPage() {
                var selectedOption = document.getElementById("product").value;

                // Redirect based on the selected option and include it as a URL parameter
                if (selectedOption === 'Motorcycle') {
                    window.location.href = 'Entrymotorcycle.php?product=' + selectedOption;
                } else if (selectedOption === 'Scooter') {
                    window.location.href = 'EntryScooter.php?product=' + selectedOption;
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
        </script> -->

            <div class="btn1">
                <button type="submit" name="submitData">Save Data</button>
            </div>
            <div class="btn">
                <button type="submit" name="submit"><a href="./entrymotorcycleavailablle.php">Display Entries of Motorcycle Record's</a></button>
            </div>
            <div class="btn">
                <button type="submit" name="submit"><a href="./entryscooteravailable.php">Display Entries of Scooter Record's</a></button>
            </div>
        </form>
    </div>
</div>

<?php
include "config.php";

if (isset($_POST['submitData'])) {
    // Handle form data
    $name = $_POST['vname'];
    $model = $_POST['vmodal'];
    $color = $_POST['vcolor'];
    $engine = $_POST['vengine'];
    $displacement = $_POST['vdisplacement'];
    $bstroke = $_POST['vbstroke'];
    $compression = $_POST['vcompression'];
    $horsepower = $_POST['vhorse'];
    $torque = $_POST['vtorque'];
    $startsystem = $_POST['vstart'];
    $transmission = $_POST['vtransmission'];
    $fuel = $_POST['vfuel'];
    $seat = $_POST['vseat'];
    $weight = $_POST['vweight'];
    $cost = $_POST['vcost'];

   // Check if file is uploaded
if ($_FILES['image']['size'] > 0) {
    $image = $_FILES['image']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");
} else {
    // No file uploaded, set image variable to existing image name
    $image = $_POST['existing_image']; // Assuming you have a hidden input field in your form to store the existing image name
}

// Update existing record if 'edit' parameter is set
if (isset($_GET['edit'])) {
    // If 'edit' parameter is set, update the existing record
    $editId = $_GET['edit'];
    
    $updateQuery = "UPDATE entrymotorcycle SET name='$name', modal='$model', color='$color', engine='$engine', displacement='$displacement', borestroke='$bstroke', compressionratio='$compression', horsepower='$horsepower', torque='$torque', startsystem='$startsystem', transmissiontype='$transmission', fueltank='$fuel', seatsize='$seat', weight='$weight', cost='$cost', image='$image' WHERE id=$editId";
    $updateResult = mysqli_query($con, $updateQuery);
    if ($updateResult) {
        echo "<script>alert('Record updated successfully');</script>";
    } else {
        echo "<script>alert('Failed to update record');</script>";
    }

    } else {
        // If 'edit' parameter is not set, insert a new record
        $image = $_FILES['image']['name'];
        $image_temp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_temp, "upload/$image");
        // Insert data into the database table
        $query = "INSERT INTO entrymotorcycle (name, modal, color, engine, displacement, borestroke, compressionratio, horsepower, torque, startsystem, transmissiontype, fueltank, seatsize, weight, cost, image) 
                  VALUES ('$name', '$model', '$color', '$engine', '$displacement', '$bstroke', '$compression', '$horsepower', '$torque', '$startsystem', '$transmission', '$fuel', '$seat', '$weight', '$cost', '$image')";
    
        $add = mysqli_query($con, $query);
    

    // Check if the insertion was successful and redirect accordingly
    if ($add) {
        echo "<script>";
        echo "alert('Data updated successfully.');";
        echo "window.location.href = 'Entrymotorcycle.php';";
        echo "</script>";
    } else {
        echo "<script>";
        echo "alert('Error occurred while inserting data.');";
        echo "</script>";
    }}
}
?>
