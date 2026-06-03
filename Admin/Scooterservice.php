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
}
label{
    font-size: 17px;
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
            font-weight: bold;
        }
        td{
            font-weight: bold;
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
<h1 style="color: #fff;"> Add Scooter Service</h1>
</header> 

    
    <!-- Your webpage content goes here -->
   
    <div class="container">
        <h2> Service form</h2>
        <form id="myForm" method="post">
            <div class="hemant">
            <?php
                include "config.php";
                $MotorcycleQuery = mysqli_query($con, "SELECT * FROM entryscooter WHERE id > 0");

                $motorcycle = [];
                while ($moto = mysqli_fetch_assoc($MotorcycleQuery)) {
                    $motorcycle[] = $moto;
                }
                ?>
            <div class="form-group">
            <label for="MotorcycleName">Vehicle Name</label>
                        <select id="MotorcycleName" name="cvname" required style="width: 250px; font-size: 14px;">
                        <option value="">Select the Scooter</option>
                                            <?php
                                            foreach ($motorcycle as $moto) {
                                                echo '<option value="' . $moto['name'] . '">' . $moto['name'] . '</option>';
                                            }
                                            ?>
                        </select>
                    </div>
<div class="comp-container" style="display: flex;"> <!-- Initially hide the specification card -->
    <div id="specificationCard" class="comp-card" style="margin-left: 50px;margin-right: 50px; width: 100%;">
	<table class="table table-bordered">
        <thead style=" background-color: #007bff; color: white;">
            <tr>
                <th>SNo.</th>
                <th>SECTION</th>
                <th>Service</th>
                <th>DESCRIPTION</th>
                <th>CHARGES (RS.)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <td colspan="4" style="text-align: center;">This Form holds services frequency <span style="color: blue; font-weight: bold;"><?php echo isset($name) ? $name : ''; ?></span>. Following details are about the available services and their cost.</td>

            </tr>
            <tr>
                <td>1</td>
                <td>services</td>
                <td>Paid service included jobs</td>
                <td>  <select id="product" name="1s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
                <td>  <input type="text" id="ones" name="1d" value="₹" required style="width: 140px; font-size: 15px;"></td>
            </tr>
            <tr style="margin-top: 50px;">
            <td colspan="2"></td>
                <td>Fuel Injection (FI) Health Check-up</td>
                <td>  <select id="product" name="2s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
                <td><input type="text" id="twos" name="2d" value="₹" required style="width: 140px; font-size: 15px;"></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Periodic Maintenance</td>
                <td>Engine oil & Oil filter replacement </td>
                <td>  <select id="product" name="3s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
               <td><input type="text" id="threes" name="3d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Air filter cleaning / replacement </td>
                <td>  <select id="product" name="4s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
                <td><input type="text" id="fours" name="4d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Spark plug cleaning / replacement  </td>
                <td>  <select id="product" name="5s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
                <td><input type="text" id="fives" name="5d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Coolant replacement </td>
                <td>  <select id="product" name="6s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="sixs" name="6d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Brake fluid replacement / Brake bleeding</td>
                <td>  <select id="product" name="7s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="sevens" name="7d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Carburetor Overhauling & Gasket replacement</td>
                <td>  <select id="product" name="8s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="eights" name="8d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Throttle Body Overhauling & Gasket replacement</td>
                <td>  <select id="product" name="9s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="nines" name="9d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Fuel filter replacement </td>
                <td>  <select id="product" name="10s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="tens" name="10d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
                <td>3</td>
                <td>Engine</td>
                <td>Engine oil & Oil filter replacement </td>
                <td>  <select id="product" name="11s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="elevens" name="11d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Air filter cleaning / replacement </td>
                <td>  <select id="product" name="12s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="twelves" name="12d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Spark plug cleaning / replacement  </td>
                <td>  <select id="product" name="13s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="thirteens" name="13d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Coolant replacement </td>
                <td>  <select id="product" name="14s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="fourteens" name="14d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Brake fluid replacement / Brake bleeding</td>
                <td>  <select id="product" name="15s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="fifthteens" name="15d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Carburetor Overhauling & Gasket replacement</td>
                <td>  <select id="product" name="16s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="sixthteens" name="16d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Throttle Body Overhauling & Gasket replacement</td>
                <td>  <select id="product" name="17s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="seventeens" name="17d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Fuel filter replacement </td>
                <td>  <select id="product" name="18s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="eighteens" name="18d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
                <td>4</td>
                <td>Electrical</td>
                <td>Rectifier cum regulator replacement	 </td>
                <td>  <select id="product" name="19s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="nineteens" name="19d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Magneto Assy replacement	</td>
                <td>  <select id="product" name="20s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="twentys" name="20d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Magneto flywheel rotor (Smart Motor Genrator Rotor)	</td>
                <td>  <select id="product" name="21s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="tweentyones" name="21d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Front Indicator bulb replacement	</td>
                <td>  <select id="product" name="22s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="tweentytwos" name="22d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Rear Indicator bulb replacement	</td>
                <td>  <select id="product" name="23s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="tweentythrees" name="23d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Tail Light Assembly replacement (Other Model / BSVI Model)	</td>
                <td>  <select id="product" name="24s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="tweentyfours" name="24d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Indicator assembly replacement (Other Model / BSVI Model)	</td>
                <td>  <select id="product" name="25s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="tweentyfives" name="25d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Headlight Assembly replacement (Other Model / BSVI Model)	</td>
                <td>  <select id="product" name="26s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="tweentysixs" name="26d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
                <td>5</td>
                <td>Frame</td>
                <td>Disc brake over hauling replacement	 </td>
                <td>  <select id="product" name="27s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="tweentysevens" name="27d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Magneto Assy replacement	</td>
                <td>  <select id="product" name="28s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="tweentyeights" name="28d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Handlebar replacement	</td>
                <td>  <select id="product" name="29s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="tweentynines" name="29d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <tr>
            <td colspan="2"></td>
                <td>Handlebar end grip replacement		</td>
                <td>  <select id="product" name="30s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="thirtys" name="30d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Rear shock absorber (RHS) replacement		</td>
                <td>  <select id="product" name="31s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="thirtyones" name="31d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Front fork oil seal / Inner tube replacement RHS		</td>
                <td>  <select id="product" name="32s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="thirtytwos" name="32d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Front fork oil seal / Inner tube replacement LHS	</td>
                <td>  <select id="product" name="33s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="thirtythrees" name="33d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
            <td colspan="2"></td>
                <td>Front fork boot replacement		</td>
                <td>  <select id="product" name="34s" required style="width: 140px; font-size: 10px;">
                    <option value="">Select</option>
                    <option value="Free">Free</option>
                    <option value="Paid">Paid</option>
                </select>
            </div></td>
            <td><input type="text" id="thirtyfours" name="34d" value="₹" required style="width: 140px; font-size: 15px;"></td>

            </tr>
		</tbody>
	</table>
    </div>
</div>

           
            <div class="btn1">
                <button type="submit" name="submit">Save Data</button>
            </div>
            <div class="btn">
                <button type="submit" name="submit" ><a href="./Scooterservice.php">Display Existing records Record's</button></a>
            </div>
            
          </form>
    </div>
    </div>

</body>
</html>

<?php
include "config.php";

$add = false; // Initialize $add variable

if(isset($_POST['submit'])) {
    $cvname = mysqli_real_escape_string($con, $_POST['cvname']);

    // Retrieve values from $_POST
    $services = array();
    for ($i = 1; $i <= 34; $i++) {
        $services[$i]['s'] = mysqli_real_escape_string($con, $_POST[$i.'s']);
        $services[$i]['d'] = mysqli_real_escape_string($con, $_POST[$i.'d']);
    }

    // Prepare and execute the SQL insert query
    $query = "INSERT INTO service_records(vehicle_name";
    for ($i = 1; $i <= 34; $i++) {
        $query .= ", `$i"."s`, `$i"."d`";
    }
    $query .= ") VALUES ('$cvname'";
    for ($i = 1; $i <= 34; $i++) {
        $query .= ", '{$services[$i]['s']}', '{$services[$i]['d']}'";
    }
    $query .= ")";
    
    $add = mysqli_query($con, $query);

    if ($add) {
        echo "<script>";
        echo "window.alert('Data inserted successfully....!');";
        echo 'window.location.href = "Motorcycleservice.php";';
        echo "</script>";
    } else {
        echo "<script>";
        echo "window.alert('Data error....!');";
        echo "</script>";
    }
}
?>