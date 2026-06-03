<!--
Author: W3layouts
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Motorbike Website</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="keywords" content="Motorbike Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
    SmartPhone Compatible web template, free WebDesigns for Nokia, Samsung, LG, Sony Ericsson, Motorola web design" />
    <script
        type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
    <!-- Custom Theme files -->
    <link href="css/bootstrap.css" type="text/css" rel="stylesheet" media="all">
    <link href="css/style.css" type="text/css" rel="stylesheet" media="all">
    <link href="css/font-awesome.css" rel="stylesheet"> <!-- font-awesome icons -->
    <link rel="stylesheet" href="css/lightbox.css">
    <!--//Custom Theme files-->
    <!-- js -->
    <script src="js/jquery-2.2.3.min.js"></script>
    <!-- //js -->
    <!-- web-fonts -->
    <link href="//fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i"
        rel="stylesheet">
    <link href="//fonts.googleapis.com/css?family=Arsenal:400,400i,700,700i" rel="stylesheet">
    <!-- //web-fonts -->

    <style>
        ul.spec-list li {
            margin-bottom: 10px;
            /* Adjust the margin as needed */
            font-weight: bold;
            margin-left: 20px;
            list-style: none;
        }

        .comparison-container {
            display: flex;
            justify-content: space-around;
        }

        .comparison-card {
            width: 45%;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            /* Add box shadow */
        }


        .comparison-card h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .comparison-card ul {
            list-style: none;
            padding: 0;
        }

        .comparison-card li {
            margin-bottom: 5px;
        }

        .comparison-card .btn {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 40%;
        }

        .comparison-card .btn:hover {
            background-color: #0056b3;
        }

        .animated-label {
            display: block;
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
            transition: all 0.3s ease-in-out;
            /* Add transition for smooth animation */
        }

        .animated-select {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: all 0.3s ease-in-out;
            /* Add transition for smooth animation */
        }

        /* Add styles for when the select box is focused */
        .animated-select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        /* Add styles for when the select box is not empty */
        .animated-select:not(:placeholder-shown)+.animated-label {
            font-size: 12px;
            transform: translateY(-20px);
            color: #007bff;
        }

        .comp-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .comp-card {
            width: 45%;
            /* Adjust width for two cards with spacing */
            /* 20px subtracted for margin and padding */
            margin-bottom: 20px;
            /* Add margin between cards */
            margin-top: 20px;
            padding: 20px;
            box-sizing: border-box;
            /* Include padding and border in the width */
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }


        ul {
            list-style: none;
        }

        .bike-image {
            margin-left: 10%;
        }

        .bike-image img {
            width: 70%;

        }

        .bike-specs {
            margin-left: 10%;
        }

        td {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <!-- banner -->
    <div id="home" class="banner">
        <div class="banner-agileinfo">
            <!-- header -->

            <script>
                (function ($) {
                    // Menu Functions
                    $(document).ready(function () {
                        $('#menuToggle').click(function (e) {
                            var $parent = $(this).parent('.menu');
                            $parent.toggleClass("open");
                            var navState = $parent.hasClass('open') ? "hide" : "show";
                            $(this).attr("title", navState + " navigation");
                            // Set the timeout to the animation length in the CSS.
                            setTimeout(function () {
                                console.log("timeout set");
                                $('#menuToggle > span').toggleClass("navClosed").toggleClass("navOpen");
                            }, 200);
                            e.preventDefault();
                        });
                    });
                })(jQuery);
            </script>

        </div>
        <!-- gallery -->
        <!-- gallery -->
        <div class="gallery" id="gallery">
            <h3 class="agileits-title w3title2"><span>C</span>omparison</h3>
            <div class="gallery-info row">
                <!--<div class="col-sm-6 gallery-grids glry-grid1">-->
                <div class="gallery-grids-top">

                    <div class="b-wrapper">
                        <span class="b-animate b-from-left">
                            <i class="fa fa-arrows-alt" aria-hidden="true"></i>
                        </span>

                    </div>

                    </a>
                </div>
            </div>
            </ul>
        </div>
    </div>
    <div class="comparison-container">
        <div class="comparison-card">
            <div class="form-group">
                <label for="type" class="animated-label">Product</label>
                <select id="type" name="type" required class="animated-select" onchange="showOptions()">
                    <option value="select">Select</option>
                    <option value="cash">Motorcycle</option>
                    <option value="cheque">Scooter</option>
                </select>
            </div>

<?php

?>
            <div id="motorcycleOptions" style="display: none;">
    <form method="POST" action="handle_motorcycle.php">
        <div class="form-group">
            <label for="typeMotorcycle" class="animated-label">Select Motorcycle</label>
            <select id="typeMotorcycle" name="typeMotorcycle" required class="animated-select">
            <option value="select">Select</option>
             <option value="FZ-X">Yamaha FZ-X</option>
                <!-- Motorcycle options here -->
            </select>
        </div>
        <button type="submit" class="btn">Submit</button>
    </form>
</div>

<div id="scooterOptions" style="display: none;">
    <!-- List of scooter options -->
    <form method="POST" action="handle_scooter.php">
        <div class="form-group">
            <label for="typeScooter" class="animated-label">Select Scooter</label>
            <select id="typeScooter" name="typeScooter" required class="animated-select">
            <option value="select">Select</option>
                        <option value="Aerox-Mettalic">Yamaha Aerox 155</option>
                        <option value="Yamaha Fascino">Yamaha Fascino</option>
                <!-- Scooter options here -->
            </select>
        </div>
        <button type="submit" class="btn">Submit</button>
    </form>
</div>


            <script>
                function showOptions() {
                    var type = document.getElementById("type").value;
                    if (type === "cash") {
                        document.getElementById("motorcycleOptions").style.display = "block";
                        document.getElementById("scooterOptions").style.display = "none";
                    } else if (type === "cheque") {
                        document.getElementById("scooterOptions").style.display = "block";
                        document.getElementById("motorcycleOptions").style.display = "none";
                    } else {
                        document.getElementById("motorcycleOptions").style.display = "none";
                        document.getElementById("scooterOptions").style.display = "none";
                    }
                }

            </script>
            <!---<button class="btn">Submit</button>---->
        </div>

        <div class="comparison-card">
            <div class="form-group">
                <label for="product" class="animated-label">Product</label>
                <select id="product" name="product" required class="animated-select" onchange="submitOptions()">
                    <option value="select">Select</option>
                    <option value="motorcycle">Motorcycle</option>
                    <option value="scooter">Scooter</option>
                </select>
            </div>
            <div id="motoOptions" style="display: none;">
                <!-- List of motorcycle options -->
                <div class="form-group">
                    <label for="typemoto" class="animated-label">Select Motorcycle</label>
                    <select id="typemoto" name="typemoto" required class="animated-select">
                        <option value="select">Select</option>
                        <option value="FZ-X">Yamaha FZ-X</option>
                        <option value="Yamaha MT-03">Yamaha MT-03</option>
                        <option value="Yamaha MT-10">Yamaha MT-10</option>
                        <option value="Yamaha  MT-09">Yamaha MT-09</option>
                        <option value="Yamaha YZF-R1">Yamaha MT-07</option>
                        <option value="Yamaha  MT-07">Yamaha FZ1</option>
                        <option value="Yamaha FZ6R">Yamaha FZ6R</option>
                        <option value="Yamaha FZ-07">Yamaha FZ-07</option>
                        <option value="Yamaha FZ-10">Yamaha FZ-10</option>
                        <option value="Yamaha  XSR900">Yamaha XSR900</option>
                        <option value="Yamaha XSR700">Yamaha XSR700</option>
                        <option value="Yamaha WR250R">Yamaha WR250R</option>
                        <option value="Yamaha WR250F">Yamaha WR250F</option>
                        <option value="Yamaha YZF-R6">Yamaha YZF-R6</option>
                        <!-- Add other motorcycle options here -->
                    </select>
                </div>
            </div>
            <div id="scootOptions" style="display: none;">
                <div class="form-group">
                    <label for="typescoot" class="animated-label">Select Scooter</label>
                    <select id="typescoot" name="typescoot" required class="animated-select">
                        <option value="select">Select</option>
                        <option value="Aerox-Mettalic">Yamaha Aerox 155</option>
                        <option value="fascino">Yamaha Fascino</option>
                        <option value="Yamaha MT-03">Yamaha Aerox 155</option>
                        <option value="Yamaha Rayzxr 125">Yamaha Rayzxr 125</option>
                        <option value="Yamaha 50R">Yamaha 50R</option>
                        <option value="Yamaha 50R">Yamaha Aerox 155</option>
                        <!-- Add other scooter options here -->
                    </select>
                </div>
            </div>
            <button class="btn">Submit</button>
        </div>

        <script>
            function submitOptions() {
                var type = document.getElementById("product").value;
                if (type === "motorcycle") {
                    document.getElementById("motoOptions").style.display = "block";
                    document.getElementById("scootOptions").style.display = "none";
                } else if (type === "scooter") {
                    document.getElementById("scootOptions").style.display = "block";
                    document.getElementById("motoOptions").style.display = "none";
                } else {
                    document.getElementById("motoOptions").style.display = "none";
                    document.getElementById("scootOptions").style.display = "none";
                }
            }
        </script>

    </div>
    </div>
    <?php
include "config.php";
//Retrieve all data of supplier
$MotorcycleQuery = "SELECT * FROM websitemotorcycle WHERE id > 0";
$MotorcycleResult = mysqli_query($con, $MotorcycleQuery);

// Check for errors in the query
if (!$MotorcycleResult) {
    die("Query failed: " . mysqli_error($con));
}
?>
    <div class="comp-container" style="display: flex;">
        <div id="specificationCard" class="comp-card" style="display: none; margin-left: 35px;">

      
              
        </div>
        <script>
            // Function to handle the selection change event
            function handleTypeSelection() {
                var motorcycleOptions = document.getElementById("typeMotorcycle");
                var scooterOptions = document.getElementById("typeScooter");
                var specificationCard = document.getElementById("specificationCard");

                // Check if either motorcycle or scooter option is selected
                if (motorcycleOptions.selectedIndex !== 0 || scooterOptions.selectedIndex !== 0) {
                    // If either option is selected, display the specification card
                    specificationCard.style.display = "block";
                } else {
                    // If neither option is selected, hide the specification card
                    specificationCard.style.display = "none";
                }
            }

            // Add event listeners to the select elements
            document.getElementById("typeMotorcycle").addEventListener("change", handleTypeSelection);
            document.getElementById("typeScooter").addEventListener("change", handleTypeSelection);
        </script>
        <!-- Specs Card -->
        <div id="specsCard" class="comp-card" style="display: none; margin-right: 35px;">
            <!-- Adjust width as needed -->
            
        
        
        </div> 
        <script>
            function handleType() {
                /*    Card 2 specification */
                var motoOptions = document.getElementById("motoOptions");
                var scootOptions = document.getElementById("scootOptions");
                var specsCard = document.getElementById("specsCard");

                // Check if either motorcycle or scooter option is selected
                if (motoOptions.style.display === "block" || scootOptions.style.display === "block") {
                    // If either option is selected, display the specification card
                    specsCard.style.display = "block";
                } else {
                    // If neither option is selected, hide the specification card
                    specsCard.style.display = "none";
                }
            }
            // Add event listeners to the select elements
            document.getElementById("typemoto").addEventListener("change", handleType);
            document.getElementById("typescoot").addEventListener("change", handleType);
        </script>
        



        <!-- End of specifications card -->

        <!-- //gallery -->
        <!-- jarallax -->
        <script src="js/SmoothScroll.min.js"></script>
        <script src="js/jarallax.js"></script>
        <script type="text/javascript">
            /* init Jarallax */
            $('.jarallax').jarallax({
                speed: 0.5,
                imgWidth: 1366,
                imgHeight: 768
            })
        </script>
        <!-- //jarallax -->
        <!-- start-smooth-scrolling -->
        <script type="text/javascript" src="js/move-top.js"></script>
        <script type="text/javascript" src="js/easing.js"></script>
        <script type="text/javascript">
            jQuery(document).ready(function ($) {
                $(".scroll").click(function (event) {
                    event.preventDefault();

                    $('html,body').animate({ scrollTop: $(this.hash).offset().top }, 1000);
                });
            });
        </script>
        <!-- //end-smooth-scrolling -->
        <!-- smooth-scrolling-of-move-up -->
        <script type="text/javascript">
            $(document).ready(function () {
                /*
                var defaults = {
                    containerID: 'toTop', // fading element id
                    containerHoverID: 'toTopHover', // fading element hover id
                    scrollSpeed: 1200,
                    easingType: 'linear' 
                };
                */

                $().UItoTop({ easingType: 'easeOutQuart' });

            });
        </script>

        <!-- //smooth-scrolling-of-move-up -->
        <!-- Bootstrap core JavaScript
    ================================================== -->
        <!-- Placed at the end of the document so the pages load faster -->
        <script src="js/bootstrap.js"></script>
</body>

</html>