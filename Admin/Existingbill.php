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
            
            background-color: #fff;
            padding: 20px 20px ;
            margin-top: 10px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);   
            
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
    <?php
include "config.php";
//Retrieve all data of supplier
$MotorcycleQuery = "SELECT * FROM sales_order WHERE id > 0";
$MotorcycleResult = mysqli_query($con, $MotorcycleQuery);

// Check for errors in the query
if (!$MotorcycleResult) {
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
         
        <h1 style="color: #fff;"> Bill's from Sales order</h1>
        
      
    </header>
        <div id="content">
            

            <div class="product">
            <!--
            <form method="POST">
                <label style="font-size:100%">Search Product in list -</label><br><br>
                <div class="form-group">
                    <label for="product">Product</label>
                <select id="product" name="product" required style="border-radius:5px;width:10%;height:10%;">
                    <option value="">Select</option>
                    <option value="Motorcycle">Motorcycle </option>
                    <option value="Scooter">Scooter</option>
                    
                </select>
            </div>
            <div id="customer-management" class="customer">
            <label for="motorcyclename" style="font-size:80%;">Enter Product Name</label>
            <input type="text" name="motorcyclename" required="" style="border-radius:5px;width:10%;height:10%;">
            <label for="motorcyclename" style="font-size:80%;">Enter Product color</label>
            <input type="text" name="motorcyclename" required="" style="border-radius:5px;width:10%;height:10%;">
            <button class="btn btn-primary" type="submit" name="search" style="font-size:90%">Search</button>-->
        </form>
  <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Date</th>
                            <th>Cutomer Name</th>
                            <th>Customer Mobile</th>
                            <th>Customer Adhar No.</th>
                            <th>Customer Address</th>
                            <th>Sales Order No</th>
                            <th>Vehicle Name</th>
                            <th>Vehicle Modal</th>
                            <th>Vehicle color</th>
                            <th>Chasis No</th>
                            <th>Engine No</th>
                            <th>Vehicle Amount</th>
                            <th>Percentage</th>
                            <th>Tax Amount</th>
                            <th>Total Amount</th>
                            <th>Purchase Type</th>
                            <th>Loan</th>
                            <th>Cheque No</th>
                            <th>Cheque Date</th>
                            <th>Bank</th>
                            <th>Total Payment</th>
                            <th>Down Payment</th>
                            <th>EMI Amount</th>
                            <th>Company</th>
                           
                            <th>Print</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <?php while ($motorcycle = mysqli_fetch_assoc($MotorcycleResult)) { ?>
                            
                           <td><?php echo $motorcycle['product'];?></td>
                           <td><?php echo $motorcycle['date'];?></td>
                           <td><?php echo $motorcycle['name'];?></td>
                           <td><?php echo $motorcycle['mobile'];?></td>
                           <td><?php echo $motorcycle['adhar'];?></td>
                           <td><?php echo $motorcycle['address'];?></td>
                           <td><?php echo $motorcycle['srno'];?></td>
                           <td><?php echo $motorcycle['vehiclename'];?></td>
                           <td><?php echo $motorcycle['vehiclemodal'];?></td>
                           <td><?php echo $motorcycle['vehiclecolor'];?></td>
                           <td><?php echo $motorcycle['chasisno'];?></td>
                           <td><?php echo $motorcycle['engineno'];?></td>
                           <td><?php echo $motorcycle['vamount'];?></td>
                           <td><?php echo $motorcycle['percentage'];?></td>
                           <td><?php echo $motorcycle['taxamount'];?></td>
                           <td><?php echo $motorcycle['totalAmount'];?></td>
                           <td><?php echo $motorcycle['purchasetype'];?></td>
                           <td><?php echo $motorcycle['Loan'];?></td>
                           <td><?php echo $motorcycle['chequeno'];?></td>
                           <td><?php echo $motorcycle['chequedate'];?></td>
                           <td><?php echo $motorcycle['bank'];?></td>
                           <td><?php echo $motorcycle['totalpayment'];?></td>
                           <td><?php echo $motorcycle['downpayment'];?></td>
                           <td><?php echo $motorcycle['EMIamount'];?></td>
                           <td><?php echo $motorcycle['company'];?></td>
                           
                        <td> <a href="printsaledetails.php?print=<?php echo $motorcycle['id']; ?>"style="color:blue;">Print</a></td>
                           
                               
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>   
</body>
</html>
<?php
include "config.php";

if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    // Sanitize the ID parameter to prevent SQL injection
    $id = mysqli_real_escape_string($con, $_GET['delete']);
    
    // Perform the deletion query using prepared statements
    $deleteQuery = "DELETE FROM receipt WHERE id = ?";
    $stmt = mysqli_prepare($con, $deleteQuery);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($result) {
        // Redirect back to the page after successful deletion
        echo '<script>window.location.href = "Existingbill.php";</script>';

        exit();
    } else {
        // Display an error message if deletion fails
        echo "Error deleting record: " . mysqli_error($con);
    }

    } 
?>