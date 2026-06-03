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
        <h1 style="color: #fff;">Add Motorcycle to Compare </h1>
    </header>
   
    <div class="container">
        <h2>Data Entry form</h2>
        <form id="myForm" method="post">
            <div class="hemant">
            <div class="form-group">
                <label for="firstname">Brand Name</label>
                <select id="name" name="brand" required onchange="showBankDetails()" style="width: 140px;">
                                    <option value="select">Select</option>
                                    <option value="Honda">Honda</option>
                                    <option value="TVS">TVS</option>
                                    <option value="Bajaj">Bajaj</option>
                                    <option value="Royal Enfield">Royal Enfield</option>
                                    <option value="KTM">KTM</option>
                                </select>
            </div>
          
            <h2>Product Details</h2>
            <div class="form-group">
                <label for="firstname">Name</label>
                <input type="text" id="name" name="vname" required>
            </div>            
            
            <div class="form-group">
                <label for="mobilenumber">Model</label>
                <input type="text" id="cost" name="vmodal" required>
            </div>
            <div class="form-group">
                <label for="email">Color</label>
                <input type="text" id="vendor" name="vcolor" required>
            </div> 
            <div class="form-group">
                <label for="email">Engine</label>
                <input type="text" id="vendor" name="vengine" required>
            </div> 
            <div class="form-group">
                <label for="email">Displacement</label>
                <input type="text" id="vendor" name="vdisplacement" required>
            </div> 
            <div class="form-group">
                <label for="email">Bore & Stroke</label>
                <input type="text" id="vendor" name="vbstroke" required>
            </div> 
            <div class="form-group">
                <label for="email">Compression ratio</label>
                <input type="text" id="vendor" name="vcompression" required>
            </div> 
            <div class="form-group">
                <label for="email">Max Horse power</label>
                <input type="text" id="vendor" name="vhorse" required>
            </div> 
            <div class="form-group">
                <label for="email">Max Torque</label>
                <input type="text" id="vendor" name="vtorque" required>
            </div> 
            <div class="form-group">
                <label for="email">Starting system</label>
                <input type="text" id="vendor" name="vstart" required>
            </div> 
            <div class="form-group">
                <label for="email">Transmission type</label>
                <input type="text" id="vendor" name="vtransmission" required>
            </div> 
             <div class="form-group">
                 <label for="email">Fuel tank Capacity</label>
                 <input type="text" id="vendor" name="vfuel" required>
            </div> 
            <div class="form-group">
                <label for="email">Seat size</label>
                <input type="text" id="vendor" name="vseat" required>
            </div> 
            <div class="form-group">
                <label for="email">weight</label>
                <input type="text" id="vendor" name="vweight" required>
            </div> 
            <div class="form-group">
                <label for="email">Cost</label>
                <input type="text" id="vendor" name="vcost" required>
            </div> 
          
            
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" id="image" name="image" required>
              </div>
            <div class="btn1">
                <button type="submit" name="submit"  onclick="submitForm(event)">Save Data</button>
            </div>
            <div class="btn">
                <button type="submit" name="submit" ><a href="./Comparemotorcycledata.php">Display Compare Motorcycle Record's</button></a>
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
    $add = mysqli_query($con, "INSERT INTO comparemotorcycle (brand_name, vehicle_name, modal, color, engine, displacement, borestroke, compressionratio, horsepower, torque, startsystem, transmissiontype, fuel, seatsize, weight, cost, image) 
    VALUES ('$brand', '$vname', '$vmodal', '$vcolor', '$vengine', '$vdisplacement', '$vbstroke', '$vcompression', '$vhorse', '$vtorque', '$vstart', '$vtransmission', '$vfuel', '$vseat', '$vweight', '$vcost', '$image')")
    or die(mysqli_error($con));

    if ($add) {
        echo "<script>;";
        echo "window.alert('Data insert successfully....!');";
        echo 'window.location.href = "Comparemotorcycle.php";';
        echo "</script>";
    } else {
        echo "<script>;";
        echo "window.alert('Data error....!');";
        echo "</script>";
    }
}

?>



