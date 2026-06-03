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
<h1 style="color: #fff;"> Add Upcoming Vehicle Details(News)</h1>
</header> 

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>



    <div class="container">
    <div class="hemant">
        <form method="POST" enctype="multipart/form-data">
        <div class="hemant">
                
            <h2>Updates & News Details</h2>
            <p style="margin-left: 600px; font-weight: bold; color: grey;">Note: All details are mandatory to fill</p>
        
            <div class="form-group">
                    <label for="date">Date</label>
                    <p style="font-weight: bold;">Note: Date should in future tense</p>
                    <input type="text" id="date" name="date" required style="width: 140px;">
                </div>
                <script>
    $(function () {
        $("#date").datepicker({
            dateFormat: 'yy-mm-dd' // Set the date format to yyyy-mm-dd
        });
    });
</script>
            <div class="form-group">
                    <label for="name">Vehicle Name</label>
                    <input type="text" id="name" name="name" required style="width: 240px;">
                </div>
                <div class="form-group">
    <label for="description">Description</label>
    <textarea id="description" name="description" required style="width: 500px; height: 100px;"></textarea>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var textarea = document.getElementById('description');

        textarea.addEventListener('keydown', function(event) {
            if (event.key === 'Enter' || event.keyCode === 13) {
                event.preventDefault(); // Prevent default behavior of Enter key
                var cursorPos = this.selectionStart;
                var lines = this.value.split('\n');
                var lineBeforeCursor = lines.slice(0, cursorPos).join('\n');
                var lineAfterCursor = lines.slice(cursorPos).join('\n');

                // Add bullet point to the line before the cursor
                lineBeforeCursor = lineBeforeCursor + (lineBeforeCursor.trim() !== '' ? '\n• ' : '• ');

                // Recombine lines
                this.value = lineBeforeCursor + lineAfterCursor;

                // Move cursor position
                this.selectionStart = cursorPos + 2; // 2 because of the added bullet point
                this.selectionEnd = cursorPos + 2;
            }
        });
    });
</script>
<div class="form-group">
              <label for="image">Image</label>
              <input type="file" id="image" name="image" required>
            </div>
            <div class="btn1">
                <button type="submit" name="submitData">Save Data</button>
            </div>
            <div class="btn">
                <button type="submit" name="submit"><a href="./uexistingrecord.php">Display Entries of Motorcycle Record's</a></button>
            </div>
          
        </form>
    </div>
</div>

<?php

include "config.php";

if (isset($_POST['submitData'])) {
    // Handle form data
  $date = $_POST['date'];
  $name = $_POST['name'];
  $description = $_POST['description'];

  
  $image = $_FILES['image']['name'];
  $image_temp = $_FILES['image']['tmp_name'];
  move_uploaded_file($image_temp, "upload/$image");

    // Insert data into the database table
    $query = "INSERT INTO update_news (date,vehicle_name,description,image) 
              VALUES ('$date','$name','$description','$image')";

    $add = mysqli_query($con, $query);

    // Check if the insertion was successful and redirect accordingly
    if ($add) {
        echo "<script>";
        echo "alert('Data inserted successfully.');";
        echo "window.location.href = 'updatenews.php';";
        echo "</script>";
    } else {
        echo "<script>";
        echo "alert('Error occurred while inserting data.');";
        echo "</script>";
    }
}
?>
