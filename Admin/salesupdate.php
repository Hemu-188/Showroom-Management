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
            var mname = form.elements['mname'].value;
            var maddress = form.elements['maddress'].value;
             var mmobile = form.elements['mmobile'].value;
            var memail = form.elements['memail'].value;
            var mgender = form.elements['mgender'].value;
            var mcity = form.elements['mcity'].value;
            var madharno = form.elements['madharno'].value;

            var isConfirmed = confirm('Customer Name: ' + mname + ' \nCustomer Address:'+ maddress +'\nMobile'+ mmobile +
                '\n Email: ' + memail + 
                '\nGender: ' + mgender + '\nCity: ' + mcity + '\nAdhar No: '+ madharno +'\n\nDo you want to submit the form?');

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
<h1 style="color: #fff;">Sales Order Update form</h1>
</header>
<?php
            include "config.php";

            // Check if 'edit' parameter is set in URL
            if (isset($_GET['edit'])) {
                $editId = $_GET['edit'];
                $editQuery = "SELECT * FROM sales_order WHERE id=$editId";
                $editResult = mysqli_query($con, $editQuery);
                $editRow = mysqli_fetch_assoc($editResult);
            }
            ?>
    <!-- Your webpage content goes here -->
   
    <div class="container">
        <h2> Sales Order Data Entry form</h2>
        <form id="myForm" method="post">
            <div class="hemant">
            <div class="form-group">
                <label for="product">Product</label>
                <select id="product" name="product" value="<?php echo isset($editRow['product']) ? $editRow['product'] : ''; ?>" required style="width: 140px;">
                    <option value="">Select</option>
                    <option value="Motorcycle">Motorcycle </option>
                    <option value="Scooter">Scooter</option>
                   
                </select>
            </div>
            <div class="form-group">
                <label for="firstname">Sr.No</label>
                <input type="text" id="name" name="srno" value="<?php echo isset($editRow['srno']) ? $editRow['srno'] : ''; ?>"  required style="width: 50px;">
            </div>
            <div class="form-group">
                <label for="email">Date</label>
                <input type="text" id="vendor" name="date" value="<?php echo isset($editRow['date']) ? $editRow['date'] : ''; ?>" required style="width: 140px;">
            </div> 
            <h2>Customer's Information</h2>
            <div class="form-group">
                <label for="firstname">Customer Name</label>
                <input type="text" id="name" name="name" value="<?php echo isset($editRow['name']) ? $editRow['name'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="firstname">Customer Mobile</label>
                <input type="text" id="name" name="mobile" value="<?php echo isset($editRow['mobile']) ? $editRow['mobile'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="firstname">Customer Address</label>
                <input type="text" id="name" name="address" value="<?php echo isset($editRow['address']) ? $editRow['address'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="firstname">Customer Adhar No</label>
                <input type="text" id="name" name="adhar" value="<?php echo isset($editRow['adhar']) ? $editRow['adhar'] : ''; ?>" required>
            </div>
            <h2>Product Details</h2>
            <div class="form-group">
                <label for="firstname">Vehicle Name</label>
                <input type="text" id="name" name="vname" value="<?php echo isset($editRow['vehiclename']) ? $editRow['vehiclename'] : ''; ?>" required>
            </div>            
           
            <div class="form-group">
                <label for="mobilenumber">Vehicle Model</label>
                <input type="text" id="cost" name="vmodal"value="<?php echo isset($editRow['vehiclemodal']) ? $editRow['vehiclemodal'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Vehicle Color</label>
                <input type="text" id="vendor" name="vcolor" value="<?php echo isset($editRow['vehiclecolor']) ? $editRow['vehiclecolor'] : ''; ?>" required>
            </div> 
            <div class="form-group">
                <label for="email">Chasis No</label>
                <input type="text" id="vendor" name="chasisno" value="<?php echo isset($editRow['chasisno']) ? $editRow['chasisno'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Engine No</label>
                <input type="text" id="vendor" name="engineno" value="<?php echo isset($editRow['engineno']) ? $editRow['engineno'] : ''; ?>" required>
            </div>    
            <div class="form-group">
                <label for="email">Total Purchase Amount</label>
                <input type="text" id="vendor" name="amount" value="<?php echo isset($editRow['totalpurchaseamount']) ? $editRow['totalpurchaseamount'] : ''; ?>" required>
            </div> 
            <div class="form-group">
                <label for="type">Purchase Type</label>
                <select id="type" name="type" value="<?php echo isset($editRow['purchasetype']) ? $editRow['purchasetype'] : ''; ?>" required>
                    <option value="select">Select</option>
                    <option value="cash">Cash</option>
                    <option value="cheque">Cheque</option>
                    <option value="other">Other's</option>
                  
                </select>
            </div>
            <div class="form-group">
                <label for="type">Loan EMI</label>
                <select id="type" name="loantype" value="<?php echo isset($editRow['Laon']) ? $editRow['Loan'] : ''; ?>" required>
                    <option value="select">Select</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                 </select>
            </div>
                <!--<div class="containered">
                    <div class="card">
            <h2>Loan</h2>
            <div class="form-group">
                <label for="city">Total Payment</label>
                <input type="text" id="city" name="mcity" required>
            </div>
            <div class="form-group">
                <label for="city">Paid Down Payment</label>
                <input type="text" id="city" name="mcity" required>
            </div>
            <h2>Unpaid Balance</h2>
            <div class="form-group">
                <label for="city">EMI</label>
                <input type="text" id="city" name="mcity" required>
            </div>
            <div class="form-group">
                <label for="city">Company</label>
                <select id="gender" name="mgender" required>
                    <option value="">Select</option>
                    <option value="male">Finance PVT ltd</option>
                    <option value="female">Loan paid llp</option>
                    <option value="female">Moneypaid PVT.ltd</option>
                </select>
            </div>
            <div class="form-group">
                <label for="city">Cheque No</label>
                <input type="text" id="city" name="mcity" required style="width: 50px;">
            </div>
            <div class="form-group">
                <label for="city">Cheque Date</label>
                <input type="text" id="city" name="mcity" required style="width: 140px;">
            </div>
           
        </div>
    </div>--->
    
    <h2>TAX and LOAN(Finance)</h2>
    <div class="container1">
        <div class="card">
            <h2>Tax</h2>
            <div class="form-group">
                <label for="city">Basic Amount</label>
                <input type="text" id="city" name="bamount" value="<?php echo isset($editRow['basicamount']) ? $editRow['basicamount'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <div class="tax">
                <label for="city">Tax type</label>
                <select id="gender" name="tax" value="<?php echo isset($editRow['taxtype']) ? $editRow['taxtype'] : ''; ?>" required>
                    <option value="">Select</option>
                    <option value="null">Null</option>
                    <option value="V A T">V A T</option>
                    <option value="G S T">G S T</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <div class="percent">
                <input type="text" id="city" name="percent" value="<?php echo isset($editRow['percentage']) ? $editRow['percentage'] : ''; ?>" required style="width: 50px;">%
            </div>
        </div>
     <h2>Loan</h2>
     <div class="card2">
         
        <div class="form-group">
                <label for="city">Cheque No</label>
                <input type="text" id="city" name="chequeno" value="<?php echo isset($editRow['chequeno']) ? $editRow['chequeno'] : ''; ?>" required style="width: 50px;">
            </div>
            <div class="form-group">
                <label for="adhar">Cheque Date</label>
                <input type="text" id="address" name="chequedate" value="<?php echo isset($editRow['chequedate']) ? $editRow['chequedate'] : ''; ?>" required style="width: 140px;">
            </div>
            <div class="form-group">
                <label for="city">Bank</label>
                <select id="bank" name="bank" value="<?php echo isset($editRow['bank']) ? $editRow['bank'] : ''; ?>" required>
                    <option value="">Select</option>
                    <option value="null">NULL</option>
                    <option value="Baroda Bank">Baroda Bank</option>
                    <option value="Syndicate Bank">Syndicate Bank</option>
                    <option value="Maharastra Bank">Maharastra Bank</option>
                    <option value="Kotak Mahindra Bank">Kotak Mahindra Bank</option>
                </select>
            </div>
            <div class="form-group">
                <label for="city">Total Payment</label>
                <input type="text" id="city" name="tpayment" value="<?php echo isset($editRow['totalpayment']) ? $editRow['totalpayment'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="city">Paid Down Payment</label>
                <input type="text" id="city" name="dpayment" value="<?php echo isset($editRow['downpayment']) ? $editRow['downpayment'] : ''; ?>" required>
            </div>
            <h2>Unpaid Balance</h2>
            <div class="form-group">
                <label for="city">EMI</label>
                <input type="text" id="city" name="emi" value="<?php echo isset($editRow['EMIamount']) ? $editRow['EMIamount'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="city">Company</label>
                <select id="gender" name="finance" value="<?php echo isset($editRow['company']) ? $editRow['company'] : ''; ?>" required>
                    <option value="">Select</option>
                    <option value="null">Null</option>
                    <option value="Finance PVT ltd">Finance PVT ltd</option>
                    <option value="Loan paid llp">Loan paid llp</option>
                    <option value="Moneypaid PVT.ltd">Moneypaid PVT.ltd</option>
                </select>
            </div>
            
        </div>
    </div>
</div>

<div class="btn">
    <button type="submit" name="submit"  onclick="submitForm(event)">Save Data</button>
</div>

<div class="btn1">
    <button type="submit" name="submit"><a href="./saleaccount.php">Display Sales order Record's</button>
</div>
        </form>
        
    </div>
                
    </div>

</body>
</html>
<?php
    include "config.php";

    if (isset($_POST['submit'])) {
        // Handle form submission
        // Retrieve form data
        $product = $_POST['product'];
        $srno = $_POST['srno'];
        $date = $_POST['date'];
        $name = $_POST['name'];
        $mobile = $_POST['mobile'];
        $address = $_POST['address'];
        $adhar = $_POST['adhar'];
        $vname = $_POST['vname'];
        $vmodal = $_POST['vmodal'];
        $vcolor = $_POST['vcolor'];
        $chasisno = $_POST['chasisno'];
        $engineno = $_POST['engineno'];
        $amount = $_POST['amount'];
        $type = $_POST['type'];
        $loantype = $_POST['loantype'];
        $bamount = $_POST['bamount'];
        $tax = $_POST['tax'];
        $percent = $_POST['percent'];
        $chequeno = $_POST['chequeno'];
        $chequedate = $_POST['chequedate'];
        $bank = $_POST['bank'];
        $tpayment = $_POST['tpayment'];
        $dpayment = $_POST['dpayment'];
        $emi = $_POST['emi'];
        $finance = $_POST['finance'];
       
        // Add logic to retrieve and process other form fields

        // Perform database operation (insert or update) based on the existence of 'edit' parameter in URL
        if (isset($_GET['edit'])) {
            // If 'edit' parameter is set, update the existing record
            $editId = $_GET['edit'];
            $updateQuery = "UPDATE sales SET product='$product',srno='$srno', date='$date',name='$name', mobile='$mobile', address='$address', adhar='$adhar',vehiclename='$vname',vehiclemodal='$vmodal', vehiclecolor='$vcolor', chasisno='$chasisno', engineno='$engineno',
           totalpurchaseamount='$amount', purchasetype='$type', Loan='$loantype', basicamount='$bamount', taxtype='$tax', percentage='$percent', chequeno='$chequeno', chequedate='$chequedate', bank='$bank', totalpayment='$tpayment', downpayment='$dpayment', EMIamount='$emi' ,company='$finance' WHERE id=$editId";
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

    // Handle form data
    extract($_POST);
    $add=mysqli_query($con ,"insert into sales(product,srno,date,name,mobile,address,adhar,vehiclename,vehiclemodal,vehiclecolor,chasisno,engineno,totalpurchaseamount,purchasetype,Loan,basicamount,taxtype,percentage,chequeno,chequedate,bank,totalpayment,downpayment,EMIamount,company)
    values('$product','$srno','$date','$name','$mobile','$address','$adhar','$vname','$vmodal','$vcolor','$chasisno','$engineno','$amount','$type','$loantype','$bamount','$tax','$percent','$chequeno','$chequedate','$bank','$tpayment','$dpayment','$emi','$finance')")or die(mysqli_error($con));
 

    if ($add) {
        echo "<script>;";
        echo "window.alert('Data insert successfully....!');";
        echo 'window.location.href = "saleaccount.php";';
        echo "</script>";
    } else {
        echo "<script>;";
        echo "window.alert('Data error....!');";
        echo "</script>";
    }
        }
    }
    ?>
    