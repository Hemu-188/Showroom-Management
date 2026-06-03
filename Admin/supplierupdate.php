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
    </style>
    <script>
        
        function submitForm(event) {
            var form = document.getElementById('myForm');
            var srno = form.elements['srno'].value;
            var date = form.elements['date'].value;
            var sname = form.elements['sname'].value;
            var saddress = form.elements['saddress'].value;
             var smobile = form.elements['smobile'].value;
            var semail = form.elements['semail'].value;
            var cperson = form.elements['cperson'].value;
            var scity = form.elements['scity'].value;
            var other = form.elements['other'].value;

            var isConfirmed = confirm('Sr No: '+ srno +'\nDate:'+ date +'\nSupplier Name: ' + sname + ' \nSupplier Address:'+ saddress +'\nMobile'+ smobile +
                '\n Email: ' + semail + 
                '\nContact Person: ' + cperson + '\nCity: ' + scity + '\nOther: '+ other +'\n\nDo you want to submit the form?');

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
    <header>         
<h1 style="color: #fff;"> Add Supplier</h1>
</header> 

<?php
            include "config.php";

            // Check if 'edit' parameter is set in URL
            if (isset($_GET['edit'])) {
                $editId = $_GET['edit'];
                $editQuery = "SELECT * FROM supplier WHERE id=$editId";
                $editResult = mysqli_query($con, $editQuery);
                $editRow = mysqli_fetch_assoc($editResult);
            }
            ?>

    <!-- Your webpage content goes here -->
   
    <div class="container">
        <h2> Supplier form</h2>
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
                <label for="firstname">Sr.No</label>
                <input type="text" id="name" name="srno" value="<?php echo isset($editRow['srno']) ? $editRow['srno'] : ''; ?>"required style="width: 30px;">
            </div>
            <div class="form-group">
                    <label for="date">Date</label>
                    <input type="text" id="date" name="date" value="<?php echo isset($editRow['date']) ? $editRow['date'] : ''; ?>"required style="width: 140px;">
                </div>
                <script>
    $(function () {
        $("#date").datepicker({
            dateFormat: 'yy-mm-dd' // Set the date format to yyyy-mm-dd
        });
    });
</script>
            <div class="form-group">
                <label for="firstname">Supplier Name</label>
                <input type="text" id="name" name="sname" value="<?php echo isset($editRow['name']) ? $editRow['name'] : ''; ?>"required>
            </div>
            <div class="form-group">
                <label for="firstname">Supplier Address</label>
                <input type="text" id="name" name="saddress"value="<?php echo isset($editRow['address']) ? $editRow['address'] : ''; ?>" required>
            </div>            
           
            <div class="form-group">
                <label for="mobilenumber">Supplier Mobile</label>
                <input type="text" id="cost" name="smobile" value="<?php echo isset($editRow['mobile']) ? $editRow['mobile'] : ''; ?>"required>
            </div>
            <div class="form-group">
                <label for="email">Supplier Email</label>
                <input type="text" id="vendor" name="semail" value="<?php echo isset($editRow['email']) ? $editRow['email'] : ''; ?>" required>
            </div> 
            <div class="form-group">
                <label for="email">Contact person</label>
                <input type="text" id="vendor" name="cperson" value="<?php echo isset($editRow['contactperson']) ? $editRow['contactperson'] : ''; ?>"required>
            </div>     
              
            <div class="form-group">
                <label for="city"> Supplier City</label>
                <input type="text" id="city" name="scity" value="<?php echo isset($editRow['city']) ? $editRow['city'] : ''; ?>"required>
            </div>
           
            <div class="btn1">
                <button type="submit" name="submit"  onclick="submitForm(event)">Save Data</button>
            </div>
            <div class="btn">
                <button type="submit" name="submit" ><a href="./ExistingSupplier.php">Display Existing Supplier Record's</button></a>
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


    if (isset($_GET['edit'])) {
        // If 'edit' parameter is set, update the existing record
        $editId = $_GET['edit'];
        
        // Get values from $_POST array or initialize to empty string if not set
        $product = isset($_POST['product']) ? $_POST['product'] : '';
        $srno = isset($_POST['srno']) ? $_POST['srno'] : '';
        $date = isset($_POST['date']) ? $_POST['date'] : '';
        $sname = isset($_POST['sname']) ? $_POST['sname'] : '';
        $saddress = isset($_POST['saddress']) ? $_POST['saddress'] : '';
        $smobile = isset($_POST['smobile']) ? $_POST['smobile'] : '';
        $semail = isset($_POST['semail']) ? $_POST['semail'] : '';
        $cperson = isset($_POST['cperson']) ? $_POST['cperson'] : '';
        $city = isset($_POST['scity']) ? $_POST['scity'] : '';
        
        // Update query with proper string value handling
        $updateQuery = "UPDATE supplier SET product='$product', srno='$srno', date='$date', name='$sname', address='$saddress', mobile='$smobile', email='$semail', contactperson='$cperson', city='$city' WHERE id=$editId";
        $updateResult = mysqli_query($con, $updateQuery);
        if ($updateResult) {
            echo "<script>alert('Record updated successfully');</script>";
        } else {
            echo "<script>alert('Failed to update record');</script>";
        }
    } else {
        // Insert new record
        extract($_POST);
        $query = "INSERT INTO supplier(product, srno, date, name, address, mobile, email, contactperson, city) 
                  VALUES('$product', '$srno', '$date', '$sname', '$saddress', '$smobile', '$semail', '$cperson', '$scity')";
        $add = mysqli_query($con, $query) or die(mysqli_error($con));
    
        // Check if the insertion was successful and redirect accordingly
        if ($add) {
            echo "<script>";
            echo "window.alert('Data insert successfully....!');";
            echo 'window.location.href = "ExistingSupplier.php";';
            echo "</script>";
        } else {
            echo "<script>";
            echo "window.alert('Data error....!');";
            echo "</script>";
        }
    
}}

?>
