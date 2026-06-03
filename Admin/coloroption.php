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

.color-options {
    display: flex;
    flex-wrap: wrap;
}

.color-options input[type="checkbox"],
.color-options label {
    margin-right: 10px;
    margin-bottom: 10px;
}
input[type="radio"] {
        display: none;
    }

    /* Style for custom radio buttons */
    input[type="radio"] + label {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 5px;
        cursor: pointer;
    }

    /* Red radio button */
    #red + label {
        background-color: red;
        color: white;
    }

    /* Blue radio button */
    #blue + label {
        background-color: blue;
        color: white;
    }

    /* Green radio button */
    #green + label {
        background-color: green;
        color: white;
    }

    /* Yellow radio button */
    #yellow + label {
        background-color: yellow;
        color: black;
    }

    /* Orange radio button */
    #orange + label {
        background-color: orange;
        color: white;
    }

    /* Purple radio button */
    #purple + label {
        background-color: purple;
        color: white;
    }

    /* Pink radio button */
    #pink + label {
        background-color: pink;
        color: black;
    }
    #golden + label {
        background-color: #FFD700;
        color: black;
    }
    #silver + label {
        background-color: silver;
        color: white;
    }
    #black + label {
        background-color: black;
        color: white;
    }
    #grey + label {
        background-color: gray;
        color: white;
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
<h1 style="color: #fff;"> Add Motorcycle Colors</h1>
</header> 

   

    <div class="container">
    <div class="hemant">
        <form method="POST" enctype="multipart/form-data">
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
                    window.location.href = 'coloroption.php?product=' + selectedOption;
                } else if (selectedOption === 'Scooter') {
                    window.location.href = 'coloroptionscoot.php?product=' + selectedOption;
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

            <h2>Color Details(Motorcycle)</h2>
            <p style="margin-left: 600px; font-weight: bold; color: grey;">Note: All color option's are mandatory to fill if no image is available use null image to to locate that color</p>
          
            <?php
                include "config.php";
                $MotorcycleQuery = mysqli_query($con, "SELECT * FROM entrymotorcycle WHERE id > 0");

                $motorcycle = [];
                while ($moto = mysqli_fetch_assoc($MotorcycleQuery)) {
                    $motorcycle[] = $moto;
                }
                ?>
                   
        <div class="form-group">
            <label for="MotorcycleName">Vehicle Name</label>
            <select id="MotorcycleName" name="cvname" required style="width: 240px;">
                <option value="">Select the Motorcycle</option>
                <?php
                $MotorcycleQuery = mysqli_query($con, "SELECT * FROM entrymotorcycle WHERE id > 0");

                while ($moto = mysqli_fetch_assoc($MotorcycleQuery)) {
                    echo '<option value="' . $moto['name'] . '">' . $moto['name'] . '</option>';
                }
                ?>
            </select>
        </div>

        <div class="color-options">
    <label for="color_checkbox">Select Color(s):</label>
    <input type="checkbox" id="red_checkbox" name="color_checkbox" value="red">
    <label for="red_checkbox">Red</label>

    <input type="checkbox" id="blue_checkbox" name="color_checkbox" value="blue">
    <label for="blue_checkbox">Blue</label>

    <input type="checkbox" id="black_checkbox" name="color_checkbox" value="black">
    <label for="black_checkbox">Black</label>

    <input type="checkbox" id="grey_checkbox" name="color_checkbox" value="grey">
    <label for="grey_checkbox">Grey</label>

    <input type="checkbox" id="pink_checkbox" name="color_checkbox" value="pink">
    <label for="pink_checkbox">Pink</label>

    <input type="checkbox" id="green_checkbox" name="color_checkbox" value="green">
    <label for="green_checkbox">Green</label>

    <input type="checkbox" id="yellow_checkbox" name="color_checkbox" value="yellow">
    <label for="yellow_checkbox">Yellow</label>

    <input type="checkbox" id="orange_checkbox" name="color_checkbox" value="orange">
    <label for="orange_checkbox">Orange</label>

    <input type="checkbox" id="purple_checkbox" name="color_checkbox" value="purple">
    <label for="purple_checkbox">Purple</label>

    <input type="checkbox" id="golden_checkbox" name="color_checkbox" value="golden">
    <label for="golden_checkbox">Golden</label>

    <input type="checkbox" id="silver_checkbox" name="color_checkbox" value="silver">
    <label for="silver_checkbox">Silver</label>
</div>
           
            <div style="display: flex; align-items: flex-start;">
                <!-- Card -->
                <div class="card">
                    <div id="red_section" style="display: flex; align-items: center; display: none;">
                            <input type="radio" id="red" name="color" value="red">
                            <label for="red">RED</label> 
                    <div class="form-group" style="margin-left: 20px;">  
                        <label for="image">Image</label>
                        <input type="file" id="image" name="image" required>
                    </div>
                </div>
                <div id="blue_section" style="display: flex; align-items: center; margin-top: 10px; display: none;">
                    <input type="radio" id="blue" name="color[]" value="blue">
                    <label for="blue">BLUE</label>
                    <div class="form-group" style="margin-left: 20px;">
                        <label for="image_blue">Image</label>
                        <input type="file" id="image" name="blueimage" required>
                    </div>
                </div>
                <div id="black_section" style="display: flex; align-items: center; margin-top: 10px; display: none;">
                    <input type="radio" id="black" name="color[]" value="blue">
                    <label for="blue">Black</label>
                    <div class="form-group" style="margin-left: 20px;">
                        <label for="image_black">Image</label>
                        <input type="file" id="image" name="blackimage" required>
                    </div>
                </div>
                <div id="grey_section" style="display: flex; align-items: center; margin-top: 10px; display: none;">
                    <input type="radio" id="grey" name="color[]" value="blue">
                    <label for="grey">Grey</label>
                    <div class="form-group" style="margin-left: 20px;">
                        <label for="image_grey">Image</label>
                        <input type="file" id="image" name="greyimage" required>
                    </div>
                </div>
                <div id="pink_section" style="display: flex; align-items: center; margin-top: 10px; display: none;">
                <input type="radio" id="pink" name="color[]" value="pink">
                <label for="pink">PINK</label>
                <div class="form-group" style="margin-left: 20px;">
                    <label for="image_pink">Image</label>
                    <input type="file" id="image" name="pinkimage" required>
                </div>
            </div>
            <div id="green_section" style="display: flex; align-items: center; margin-top: 10px; display: none;">
                    <input type="radio" id="green" name="color[]" value="green">
                    <label for="green">GREEN</label>
                    <div class="form-group" style="margin-left: 20px;">
                        <label for="image_green">Image</label>
                        <input type="file" id="image_green" name="greenimage" required>
                    </div>
                </div>                           
            </div>
            <div class="subcard">
            <div id="yellow_section" style="display: flex; align-items: center; margin-top: 10px; display: none;">
                <input type="radio" id="yellow" name="color[]" value="yellow">
                <label for="yellow">YELLOW</label>
                <div class="form-group" style="margin-left: 20px;">
                    <label for="image_yellow">Image</label>
                    <input type="file" id="image_yellow" name="yellowimage" required>
                </div>
            </div>
            <div id="orange_section" style="display: flex; align-items: center; margin-top: 10px; display: none;">
                <input type="radio" id="orange" name="color[]" value="orange">
                <label for="orange">ORANGE</label>
                <div class="form-group" style="margin-left: 20px;">
                                <label for="image_orange">Image</label>
                                <input type="file" id="image_orange" name="orangeimage" required>
                            </div>
                        </div>

                        <div id="purple_section" style="display: flex; align-items: center; margin-top: 10px; display: none;">
                <input type="radio" id="purple" name="color[]" value="purple">
                <label for="purple">PURPLE</label>
                <div class="form-group" style="margin-left: 20px;">
                                <label for="image_purple">Image</label>
                                <input type="file" id="image_purple" name="purpleimage" required>
                            </div>
                        </div>    
                        
                        <div id="golden_section" style="display: flex; align-items: center; margin-top: 10px; display: none;">
                        <input type="radio" id="golden" name="color[]" value="golden">
                        <label for="golden">GOLDEN</label>
                        <div class="form-group" style="margin-left: 20px;">
                                <label for="image_golden">Image</label>
                                <input type="file" id="image_golden" name="goldenimage" required>
                            </div>
                        </div>

                        <div id="silver_section" style="display: flex; align-items: center; margin-top: 10px; display: none;">
                        <input type="radio" id="silver" name="color[]" value="silver">
                        <label for="silver">silver</label>
                        <div class="form-group" style="margin-left: 20px;">
                                <label for="image_silver">Image</label>
                                <input type="file" id="image_silver" name="silverimage" required>
                            </div>
                        </div>
                <script>
                document.addEventListener('DOMContentLoaded', function () {
                    // Get checkboxes and corresponding sections
                    const colorCheckboxes = document.querySelectorAll('.color-options input[type="checkbox"]');
                    const colorSections = document.querySelectorAll('.card > form > div');

                    // Function to hide all color sections
                    function hideAll() {
                        colorSections.forEach(section => section.style.display = 'none');
                    }

                    // Show or hide sections based on checkbox selection
                    colorCheckboxes.forEach(checkbox => {
                        checkbox.addEventListener('change', function () {
                            hideAll(); // Hide all color sections
                            if (checkbox.checked) {
                                const color = checkbox.value;
                                const section = document.getElementById(`${color}_section`);
                                if (section) {
                                    section.style.display = 'block'; // Show the selected color section
                                    }
                                }
                            });
                        });
                            });
                 </script>
         
        

            <div class="btn1">
                <button type="submit" name="submitData">Save Data</button>
            </div>
            <div class="btn">
                <button type="submit" name="submit"><a href="./Existingcolor.php">Display Entries of Motorcycle Record's</a></button>
            </div>
          
        </form>
    </div>
</div>

<?php

include "config.php";

if (isset($_POST['submitData'])) {
    // Handle form data
    $product = $_POST['product'];
    $cvname = $_POST['cvname'];
   

    $redimage = $_FILES['image']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");

    $blueimage = $_FILES['blueimage']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");

    $blackimage = $_FILES['blackimage']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");

    $greyimage = $_FILES['greyimage']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");

    $pinkimage = $_FILES['pinkimage']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");


    $greenimage = $_FILES['greenimage']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");

    $yellowimage = $_FILES['yellowimage']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");

    $orangeimage = $_FILES['orangeimage']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");

    $purpleimage = $_FILES['purpleimage']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");

    $goldenimage = $_FILES['goldenimage']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");

    $silverimage = $_FILES['silverimage']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_temp, "upload/$image");


    // Insert data into the database table
    $query = "INSERT INTO color_option (product, vehicle_name, redimage,blueimage,blackimage,greyimage,pinkimage,greenimage,yellowimage,orangeimage,purpleimage,goldenimage,silverimage) 
              VALUES ('$product', '$cvname','$redimage','$blueimage','$blackimage','$greyimage','$pinkimage','$greenimage','$yellowimage','$orangeimage','$purpleimage','$goldenimage','$silverimage')";

    $add = mysqli_query($con, $query);

    // Check if the insertion was successful and redirect accordingly
    if ($add) {
        echo "<script>";
        echo "alert('Data inserted successfully.');";
        echo "window.location.href = 'coloroption.php';";
        echo "</script>";
    } else {
        echo "<script>";
        echo "alert('Error occurred while inserting data.');";
        echo "</script>";
    }
}
?>
