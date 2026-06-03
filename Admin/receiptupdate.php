<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>My project</title>
    <style>
        body {
            background-image: url("https://images.unsplash.com/photo-1509624776920-0fac24a9dfda?q=80&w=1000&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxjb2xsZWN0aW9uLXBhZ2V8MXwyMjI4OTkyfHxlbnwwfHx8fHw%3D");

 font-family: Arial, sans-serif;
 margin: 0;
 padding: 0;
}

header {
    
    background-image: url("https://t4.ftcdn.net/jpg/05/16/03/47/360_F_516034760_kWdE15pKthwDLjXBZwYUjBZpydCihUjO.jpg");
    color: #000000;
    padding: 15px;
    text-align: center;
    width:100%;
    box-shadow: 0 0 10px 5px rgba(255, 255, 0, 0.5); /* Proper yellow box shadow */
}
nav {
    width: 200px; /* Set the width of the navigation bar */
    height: 100%;
    background-image: url("https://t4.ftcdn.net/jpg/05/16/03/47/360_F_516034760_kWdE15pKthwDLjXBZwYUjBZpydCihUjO.jpg");
    position: fixed;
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
body{
       background-color:    #fff;  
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
.section form {
            text-align: center; /* Optional: Center the form */
        }

.section     label {
    color: black;
    font-weight: bold;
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
.btn2{
    margin-right:15px;
    float: right;
    max-width: 400px;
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
            
            <div class="pray">

                <li>
                    <button type = "submit"  style="color: blue;"><a href="./index.php">logout</button>
                </li>
            </div>
                
            </div>
        </div>
        
    </ul>
</li>
</ul>
</nav>
    
    <!-- Your webpage content goes here -->
   
<header>         
<h1 style="color: #fff;">Receipt for Customer</h1>
</header>
<?php
            include "config.php";

            // Check if 'edit' parameter is set in URL
            if (isset($_GET['edit'])) {
                $editId = $_GET['edit'];
                $editQuery = "SELECT * FROM receipt WHERE id=$editId";
                $editResult = mysqli_query($con, $editQuery);
                $editRow = mysqli_fetch_assoc($editResult);
            }
            ?>
    <div class="container">
        <h2> Receipt/Bill form</h2>
        
        <form id="myForm" method="post">
            <div class="hemant">
        <div class="form-group">
                <label for="product" style="color: black;">Product</label>
                <select id="product" name="product" value="<?php echo isset($editRow['product']) ? $editRow['product'] : ''; ?>" required style="width: 140px;">
                    <option value="">Select</option>
                    <option value="motorcycle">Motorcycle</option>
                    <option value="scooter">Scooter</option>
                   
                </select>
            </div>
            <div class="form-group">
                <label for="firstname">Sr.No</label>
                <input type="text" id="name" name="srno" value="<?php echo isset($editRow['srno']) ? $editRow['srno'] : ''; ?>" required style="width: 50px;">
            </div>
            <div class="form-group">
                <label for="email">Date</label>
                <input type="text" id="vendor" name="date" value="<?php echo isset($editRow['date']) ? $editRow['date'] : ''; ?>" required style="width: 140px;">
            </div> 
            <div class="form-group">
                <label for="city" style="color: black;">Select Type of Receipt</label>
                <select id="gender" name="receipt"  value="<?php echo isset($editRow['receiptype']) ? $editRow['receiptype'] : ''; ?>" required style="width: 140px;">
                    <option value="">Select</option>
                    <option value="Receipt for Sales">Receipt for Sales</option>
                    <option value="Receipt for Purchase">Receipt for Purchase</option>
                    <option value="other">Other/option>
                   
                </select>
            </div>
            <h2> Customer's Information</h2>
                <div class="form-group">
                <label for="firstname">Customer Name</label>
                <input type="text" id="name" name="name" value="<?php echo isset($editRow['name']) ? $editRow['name'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="firstname">Customer Mobile</label>
                <input type="text" id="name" name="mobile" value="<?php echo isset($editRow['mobile']) ? $editRow['mobile'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="firstname">Customer Adhar No</label>
                <input type="text" id="name" name="adhar" value="<?php echo isset($editRow['adhar']) ? $editRow['adhar'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="firstname">Customer Address</label>
                <input type="text" id="name" name="address" value="<?php echo isset($editRow['address']) ? $editRow['address'] : ''; ?>" required>
            </div>
            <h2>Product Details</h2>
            <div class="form-group">
                <label for="firstname">Sales Order .No</label>
                <input type="text" id="name" name="sale" value="<?php echo isset($editRow['salesorderno']) ? $editRow['salesorderno'] : ''; ?>" required style="width: 50px;">
            </div>
            <div class="form-group">
                <label for="firstname">Vehicle Name</label>
                <input type="text" id="name" name="vname" value="<?php echo isset($editRow['vname']) ? $editRow['vname'] : ''; ?>" required>
            </div>            
           
            <div class="form-group">
                <label for="mobilenumber">Vehicle Model</label>
                <input type="text" id="cost" name="vmodal" value="<?php echo isset($editRow['vmodal']) ? $editRow['vmodal'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Vehicle Color</label>
                <input type="text" id="vendor" name="vcolor" value="<?php echo isset($editRow['vcolor']) ? $editRow['vcolor'] : ''; ?>" required>
            </div> 
            <div class="form-group">
                <label for="email">Chasis No</label>
                <input type="text" id="vendor" name="chasisno" value="<?php echo isset($editRow['chasisno']) ? $editRow['chasisno'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Engine No.</label>
                <input type="text" id="vendor" name="engineno" value="<?php echo isset($editRow['engineno']) ? $editRow['engineno'] : ''; ?>" required>
            </div>  
            <div class="form-group">
                <label for="email">Delivery Note No.</label>
                <input type="text" id="vendor" name="deliverynote" value="<?php echo isset($editRow['deliverynoteno']) ? $editRow['deliverynoteno'] : ''; ?>" required>
            </div>  
            <div class="form-group">
                <label for="email">Delivery Date</label>
                <input type="text" id="vendor" name="deliverydate" value="<?php echo isset($editRow['deliverydate']) ? $editRow['deliverydate'] : ''; ?>" required>
            </div>    
            <div class="form-group">
                <label for="email">Total Payment.</label>
                <input type="text" id="vendor" name="tpayment" value="<?php echo isset($editRow['tpayment']) ? $editRow['tpayment'] : ''; ?>" required>
            </div> 
            <div class="form-group">
                <label for="email">Advance</label>
                <input type="text" id="vendor" name="advance" value="<?php echo isset($editRow['advance']) ? $editRow['advance'] : ''; ?>" required>
            </div>   
            <div class="form-group">
                <label for="city" style="color: black;">Purchase Type</label>
                <select id="gender" name="type" value="<?php echo isset($editRow['purchasetype']) ? $editRow['purchasetype'] : ''; ?>" required style="width: 140px;">
                    <option value="">Select</option>
                    <option value="cash">cash</option>
                    <option value="cheque">cheque</option>
                    <option value="other">Other/option>
                   
                </select>
            </div>    
              <h2>Bank Details</h2>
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
                    <option value="Baroda Bank">Baroda Bank</option>
                    <option value="Syndicate Bank">Syndicate Bank</option>
                    <option value="Maharastra Bank">Maharastra Bank</option>
                    <option value="Kotak Mahindra Bank">Kotak Mahindra Bank</option>
                </select>
            </div>
            <div class="form-group">
                <label for="adhar">Other's</label>
                <input type="text" id="other" name="other" value="<?php echo isset($editRow['other']) ? $editRow['other'] : ''; ?>" required>
            </div>
            <div class="btn1">
                <button type="submit" name="submit"  onclick="submitForm(event)">Save Data</button>
            </div>
            <div class="btn">
                <button type="submit"><a href="./Existingbill.php">Display Receipt order Record's</button>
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
        $receipt = $_POST['receipt'];
        $name = $_POST['name'];
        $mobile = $_POST['mobile'];
        $adhar = $_POST['adhar'];
        $address = $_POST['address'];
        $sale = $_POST['sale'];
        $vname = $_POST['vname'];
        $vmodal = $_POST['vmodal'];
        $vcolor = $_POST['vcolor'];
        $chasisno = $_POST['chasisno'];
        $engineno = $_POST['engineno'];
        $deliverynote = $_POST['deliverynote'];
        $deliverydate = $_POST['deliverydate'];
        $tpayment = $_POST['tpayment'];
        $advance = $_POST['advance'];
        $type = $_POST['type'];
        $chequeno = $_POST['chequeno'];
        $chequedate = $_POST['chequedate'];
        $bank = $_POST['bank'];
        $other = $_POST['other'];
       
        // Add logic to retrieve and process other form fields

        // Perform database operation (insert or update) based on the existence of 'edit' parameter in URL
        if (isset($_GET['edit'])) {
            // If 'edit' parameter is set, update the existing record
            $editId = $_GET['edit'];
            $updateQuery = "UPDATE receipt SET product='$product',srno='$srno', date='$date', receiptype='$receipt',name='$name', mobile='$mobile', adhar='$adhar', address='$address', salesorderno='$sale',vname='$vname',vmodal='$vmodal', vcolor='$vcolor', chasisno='$chasisno', engineno='$engineno',
           deliverynoteno='$deliverynote', deliverydate='$deliverydate', tpayment='$tpayment', advance='$advance', purchasetype='$type', chequeno='$chequeno', chequedate='$chequedate', bank='$bank', other='$other' WHERE id=$editId";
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
    $add=mysqli_query($con ,"insert into receipt(product,srno, date, receiptype, name, mobile, adhar, address, salesorderno, vname, vmodal, vcolor, chasisno, engineno, deliverynoteno, deliverydate, tpayment, advance, purchasetype, chequeno, chequedate, bank, other) 
    VALUES ('$product','$srno', '$date', '$receipt', '$name', '$mobile', '$adhar', '$address', '$salesorderno', '$vname', '$vmodal', '$vcolor', '$chasisno', '$engineno', '$deliverynote', '$deliverydate', '$tpayment', '$advance', '$type', '$chequeno', '$chequedate', '$bank', '$other')") or die(mysqli_error($con));
 

    if ($add) {
        echo "<script>;";
        echo "window.alert('Data insert successfully....!');";
        echo 'window.location.href = "Existingbill.php";';
        echo "</script>";
    } else {
        echo "<script>;";
        echo "window.alert('Data error....!');";
        echo "</script>";
    }
        }
    }
    ?>
    
</body>
</html>


