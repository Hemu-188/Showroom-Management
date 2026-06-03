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
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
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
<link href="//fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i" rel="stylesheet">
<link href="//fonts.googleapis.com/css?family=Arsenal:400,400i,700,700i" rel="stylesheet"> 
<!-- //web-fonts --> 

<style>
	ul.spec-list li {
    margin-bottom: 10px; /* Adjust the margin as needed */
	font-weight: bold;
	margin-left:20px;
	list-style: none;
}
.parameter{
	color: black;
}
.img-container {
    position: relative;
    display: inline-block;
}

.details {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(255, 255, 255, 0.8); /* Adjust background color and opacity as needed */
    display: none;
    padding: 20px;
}

.img-container:hover .details {
    display: block;
}

.details ul {
    list-style-type: none;
    padding: 0;
    margin: 0;
}

.details ul li {
    margin-bottom: 10px;
}
  /* Hide default radio buttons */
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
    li{
        list-style: none;
    }
    /* Add more styles for other colors as needed */

</style>
</head> 
<body> 
<?php
include "config.php";

// Fetch motorcycle data
$MotorcycleQuery = mysqli_query($con,"SELECT * FROM entrymotorcycle WHERE id > 0");
$motorcycle = [];
while($moto = mysqli_fetch_assoc($MotorcycleQuery)){
    $motorcycle[] = $moto;
}

// Fetch scooter data
$ScooterQuery = mysqli_query($con,"SELECT * FROM entryscooter WHERE id > 0");
$scooter = [];
while($scoot = mysqli_fetch_assoc($ScooterQuery)){
    $scooter[] = $scoot;
}

// Check if the 'name' parameter is set in the URL
if(isset($_GET['image'])) {
    // Retrieve and store the value from the URL parameter
    $name = $_GET['image'];
    // You can now use $name variable in this page

    // Check if the category is motorcycle or scooter
    if(in_array($name, array_column($motorcycle, 'image'))) {
        // If the category is motorcycle, query the entrymotorcycle table
        $sql = "SELECT * FROM entrymotorcycle WHERE name = '$name'";
    } elseif(in_array($name, array_column($scooter, 'image'))) {
        // If the category is scooter, query the entryscooter table
        $sql = "SELECT * FROM entryscooter WHERE name = '$name'";
    }else {
        // Handle the case where the category is neither motorcycle nor scooter
        echo "Invalid category.";
        exit; // Exit the script
    }

    // Execute the SQL query
    $result = mysqli_query($con, $sql);
    
    // Handle the query result as needed
} else {
    // Handle the case where 'name' parameter is not set
    echo "No name parameter found in the URL.";
}
?>




	<!-- banner -->
	<div id="home" class="banner">
		<div class="banner-agileinfo">
			<!-- header -->
	
						<script>
						(function($){
							// Menu Functions
							$(document).ready(function(){
							$('#menuToggle').click(function(e){
								var $parent = $(this).parent('.menu');
							  $parent.toggleClass("open");
							  var navState = $parent.hasClass('open') ? "hide" : "show";
							  $(this).attr("title", navState + " navigation");
									// Set the timeout to the animation length in the CSS.
									setTimeout(function(){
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
    <h3 class="agileits-title w3title2" style="color: blue;"><span>C</span>olor Option's</h3>
    <div class="gallery-info row">	
    <?php
// Loop through each row in the result set
while ($row = $result->fetch_assoc()) {
?>
        <div class="col-sm-3 gallery-grids-top" style="margin-left: 500px;">
            <div class="gallery-grids-top">
					<!-- Color Buttons -->

                <a class="b-link-stripe b-animate-go" href="images/<?php echo $row['image'];?>" data-lightbox="example-set" data-title="">
                    <div class="img-responsive">
                        <img src="images/<?php echo $row['image']; ?>" class="img-responsive" alt=""/>
						
				
    <span class="parameter">Colors option Available:</span>
    <!-- Radio buttons for color selection -->
    <form>
    <input type="radio" id="red" name="color" value="red">
    <label for="red"></label>

    <input type="radio" id="blue" name="color" value="blue">
    <label for="blue"></label>

    <input type="radio" id="green" name="color" value="green">
    <label for="green"></label>

    <input type="radio" id="yellow" name="color" value="yellow">
    <label for="yellow"></label>

    <input type="radio" id="orange" name="color" value="orange">
    <label for="orange"></label>

    <input type="radio" id="purple" name="color" value="purple">
    <label for="purple"></label>

    <input type="radio" id="pink" name="color" value="pink">
    <label for="pink"></label>

    <!-- Add more radio buttons for other colors as needed -->
</form>
</li>
          
                </ul>
                    </div>

                    <div class="b-wrapper">
                        <span class="b-animate b-from-left"> 
                            <i class="fa fa-arrows-alt" aria-hidden="true"></i>
                        </span>					
                    </div>
                </a>
            </div>
            </div>
<?php
}
// Close the loop

// If no results were found
if ($result->num_rows === 0) {
    echo "0 results";
}

// Close the connection
$con->close();
?>

        </ul>
    </div>
</div>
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
			jQuery(document).ready(function($) {
				$(".scroll").click(function(event){		
					event.preventDefault();
			
			$('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
				});
			});
	</script>
	<!-- //end-smooth-scrolling -->	
	<!-- smooth-scrolling-of-move-up -->
	<script type="text/javascript">
		$(document).ready(function() {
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