<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>My project</title>
    <style>
  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-image: linear-gradient(to right, white, grey); /* Adding background gradient */
}
.navbar {
    width: 200px; /* Set the width of the navbar */
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    background-color: #2c3e50; /* Adjust background color */
}

.navbar ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.navbar ul li {
    border-bottom: 1px solid #34495e; /* Add a border between menu items */
}

.navbar ul li:last-child {
    border-bottom: none; /* Remove border from the last menu item */
}

.navbar ul li a {
    display: block;
    padding: 10px 20px;
    text-decoration: none;
    color: #fff; /* Adjust text color */
}

.navbar ul li:hover {
    background-color: #34495e; /* Adjust background color on hover */
}

.logout {
    position: absolute;
    bottom: 20px; /* Adjust distance from the bottom */
    width: 100%;
    text-align: center;
}

.logout button {
    padding: 10px 20px;
    border: none;
    background-color: #007bff; /* Adjust background color */
    color: #fff; /* Adjust text color */
    cursor: pointer;
    margin-left: 1700px;
    border-radius: 5px;
}

.logout button:hover {
    background-color: #0056b3; /* Adjust background color on hover */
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

       
           
       

body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('images/1.jpg');
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed; /* Keep the background image fixed */
            background-size: cover; /* Adjust background size */
            overflow: hidden; /* Hide overflow to prevent scrollbar */
        }
        .man {
            height: 100vh;
            width: 100vw;
            z-index: -1;
            position: relative; /* Change position to relative */
        }

        /* Add animation to the text */
        @keyframes moveText {
            0% { left: 0; }
            50% { left: 50%; }
            100% { left: 100%; }
        }

        .welcome-text {
            position: absolute;
            top: 50%;
            left: 0;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 24px;
            font-weight: bold;
            animation: moveText 10s linear infinite;
            text-shadow: 2px 2px 4px yellow, -2px -2px 4px blue; /* Adding yellow and blue text shadows */
            white-space: nowrap; /* Prevent text from wrapping */
        }

        /* Position the additional text elements */
        .welcome-text:nth-child(2) {
            animation-delay: 5s;
        }

        .welcome-text:nth-child(3) {
            animation-delay: 10s;
        }

        .navbar {
            width: 200px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            background-color: #2c3e50;
            z-index: 1;
        }
</style>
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
            <li> <div class="logout">
        <button><a href="./index.php">logout</a></button>
    </div></li>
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
<div class="man">
<div class="welcome-text" style="font-weight: bold; color: #007bff; font-size: 90px;">WELCOME TO SHIVRAJ MOTORS</div>
</div>

<!-- Remaining HTML content -->

</body>
</html>