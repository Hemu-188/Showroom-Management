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
body{
       background-color:     #fff;  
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
                            
            </div>
        </div>
        
    </ul>
</li>
</ul>
</nav>
    <!-- Your webpage content goes here -->
    
    <header>         
        <h1 style="color: #fff;">Payment Accounting of Purchase Order</h1>
    </header>
   
    <div class="container">
        <h2> Payment Data Entry form</h2>
        <form id="myForm" method="post">
            <div class="hemant">
        <div class="form-group">
                <label for="city" style="color: black;">Product</label>
                <select id="gender" name="product" required style="width: 140px;">
                    <option value="">Select</option>
                    <option value="motorcycle">Motorcycle</option>
                    <option value="scooter">Scooter</option>
                   
                </select>
            </div>
            <div class="form-group">
                <label for="firstname">Sr.No</label>
                <input type="text" id="name" name="srno" required style="width: 50px;">
            </div>
            <div class="form-group">
                <label for="firstname">Purchase Order.No</label>
                <input type="text" id="name" name="orderno" required style="width: 50px;">
            </div>
            <div class="form-group">
                <label for="email">Date</label>
                <input type="text" id="vendor" name="date" required style="width: 140px;">
            </div> 
            <h2>Customer Details</h2>
            <div class="form-group">
                <label for="firstname">Customer Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="firstname">Customer Address</label>
                <input type="text" id="name" name="address" required>
            </div> 
            <div class="form-group">
                <label for="firstname">Customer Mobile</label>
                <input type="text" id="name" name="mobile" required>
            </div>  
            <div class="form-group">
                <label for="firstname">Customer Adhar</label>
                <input type="text" id="name" name="adhar" required>
            </div>
           
            <h2>Product Details</h2>
            <?php
                    include "config.php";
                    $MotorcycleQuery = mysqli_query($con,"SELECT * FROM purchase_order WHERE id > 0");

                    $motorcycle = [];
                    while($moto = mysqli_fetch_assoc($MotorcycleQuery)){
                        $motorcycle[] = $moto;
                    }
                    ?>
                         
                            <div class="form-group">
                                <label for="motorcycleName">Vehicle Name</label>
                                <select id="motorcycleName" name="cvname" required>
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
                                <select id="motorcycleName" name="cvmodal" required>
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
                                <select id="motorcycleName" name="cvcolor" required>
                                <option value="">Select the Color</option>
                                            <?php
                                            foreach ($motorcycle as $moto) {
                                                echo '<option value="' . $moto['color'] . '">' . $moto['color'] . '</option>';
                                            }
                                            ?>
                        </select>
                        </div>                
                        <?php
    include "config.php";

    // Fetch all records from the purchase_order table
    $chasisQuery = mysqli_query($con, "SELECT * FROM purchase_order WHERE id > 0");
    $quantity = [];
    while($moto = mysqli_fetch_assoc($chasisQuery)){
        $quantity[] = $moto;
    }
?>

<div class="form-group">
    <label for="chasisno">Chasis No</label>
    <select id="chasisno" name="chasisno" required>
        <option value="">Select the chasisno</option>
        <?php
        foreach($quantity as $moto){
            echo '<option value="'. $moto['chasis_no'] . '">' .$moto['chasis_no']. '</option>';
        }
        ?>
    </select>
</div>

<div class="form-group">
    <label for="engineno">Engine No</label>
    <select id="engineno" name="engineno" required>
        <option value="">Select the engineno</option>
    </select>
</div>
<script>
    // JavaScript to handle the selection change event
    document.getElementById('chasisno').addEventListener('change', function() {
        var selectedChasis = this.value;
        var engineSelect = document.getElementById('engineno');
        engineSelect.innerHTML = ''; // Clear previous options

        // Loop through the quantities to find the matching engine numbers for the selected chassis
        <?php foreach($quantity as $moto): ?>
            if ('<?php echo $moto['chasis_no']; ?>' === selectedChasis) {
                var option = document.createElement('option');
                option.value = '<?php echo $moto['engine_no']; ?>';
                option.textContent = '<?php echo $moto['engine_no']; ?>';
                engineSelect.appendChild(option); // Append the new option
            }
        <?php endforeach; ?>
    });
</script>

            <div class="form-group">
                <label for="email">Total Purchase Amount</label>
                <input type="text" id="vendor" name="tpayment" required>
            </div> 
            <div class="form-group">
                <label for="city">Purchase type</label>
                <select id="gender" name="type" required>
                    <option value="">Select</option>
                    <option value="cash">Cash</option>
                    <option value="cheque">Cheque </option>
                    <option value="other">other/option</option>
                </select>
            </div>   
              <h2>Bank Details</h2>
            <div class="form-group">
                <label for="city">Cheque No</label>
                <input type="text" id="city" name="chequeno" required style="width: 50px;">
            </div>
            <div class="form-group">
                <label for="adhar">Cheque Date</label>
                <input type="text" id="address" name="chequedate" required style="width: 140px;">
            </div>
            <div class="form-group">
                <label for="city">Bank</label>
                <select id="gender" name="bank" required>
                    <option value="">Select</option>
                    <option value="Baroda Bank">Baroda Bank</option>
                    <option value="Syndicate Bank">Syndicate Bank</option>
                    <option value="Maharastra Bank">Maharastra Bank</option>
                    <option value="Kotak Mahindra Bank">Kotak Mahindra Bank</option>
                </select>
            </div>
            <div class="form-group">
                <label for="adhar">Other's</label>
                <input type="text" id="address" name="other" required>
            </div>
            <div class="btn1">
                <button type="submit" name="submit"  onclick="submitForm(event)">Save Data</button>
            </div>
            <div class="btn">
                <button type="submit"><a href="./Paymentaccount.php">Display Payment Record's</button>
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
  extract($_POST);
     $add=mysqli_query($con ,"insert into payment(product,srno,purchaseorderno,date,name,address,mobile,adhar,vname,vmodal,vcolor,chasisno,engineno,tpayment,purchasetype,chequeno,chequedate,bank,other)
      values('$product','$srno','$orderno','$date', '$name', '$address', '$mobile', '$adhar','$vname','$vmodal','$vcolor','$chasisno','$engineno','$tpayment','$type','$chequeno','$chequedate','$bank','$other')")or die(mysqli_error($con));
  
  if ($add) {
      echo "<script>;";
      echo "window.alert('Data insert successfully....!');";
      echo 'window.location.href = "Payment.php";';
      echo "</script>";
    
  } else {
      echo "<script>;";
      echo "window.alert('Data error....!');";
      echo "</script>";
  }
}

?>



