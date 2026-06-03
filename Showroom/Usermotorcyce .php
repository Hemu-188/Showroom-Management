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
    /* Add more styles for other colors as needed */
</style>
</style>
</head> 
<body> 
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
    <h3 class="agileits-title w3title2"><span>M</span>otorcycle</h3>
    <div class="gallery-info row">	
        <!--<div class="col-sm-6 gallery-grids glry-grid1">-->
            <div class="gallery-grids-top">
			<?php
if ($MotorcycleResult->num_rows > 0) {
    while ($row = $MotorcycleResult->fetch_assoc()) {
?>
        <div class="col-sm-3 gallery-grids-top">
            <div class="gallery-grids-top">
					<!-- Color Buttons -->

                <a class="b-link-stripe b-animate-go" href="images/<?php echo $row['image'];?>" data-lightbox="example-set" data-title="">
                    <div class="img-responsive">
                        <img src="images/<?php echo $row['image']; ?>" class="img-responsive" alt=""/>
						
					<ul class="spec-list">
					<li><hemant class="parameter">Parameters</hemant>:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Specification:</li>
     
      <li><hemant class="parameter">Name:</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $row['name']; ?></li>
                    <li><hemant class="parameter">Modal:</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['modal']; ?></li>
                    <li><hemant class="parameter">Color:</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $row['color']; ?></li>
                    <li><hemant class="parameter">Engine</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['engine']; ?></li>
                    <li><hemant class="parameter">Displacement</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['displacement']; ?></li>
                    <li><hemant class="parameter">Bore & Stroke</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['borestroke']; ?></li>
                    <li><hemant class="parameter">Compression Ratio:</hemant> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $row['compression ratio']; ?></li>
                    <li><hemant class="parameter">Horse power:</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['horsepower']; ?></li>
                    <li><hemant class="parameter">Torque:</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['torque']; ?></li>
                    <li><hemant class="parameter">Start System:</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['startsystem']; ?></li>
                    <li><hemant class="parameter">Transmission:</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $row['transmission']; ?></li>
                    <li><hemant class="parameter">Fuel:</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['fuel']; ?></li>
                    <li><hemant class="parameter">Seat Size:</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['seatsize']; ?></li>
                    <li><hemant class="parameter">Weight:</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['weight']; ?></li>
                    <li><hemant class="parameter">Cost:</hemant>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['cost']; ?></li>
                    <li>
    <span class="parameter">Colors option Available:</span>
    <!-- Radio buttons for color selection -->
    <form>
    <input type="radio" id="red" name="color" value="red">
    <label for="red">Red</label>

    <input type="radio" id="blue" name="color" value="blue">
    <label for="blue">Blue</label>

    <input type="radio" id="green" name="color" value="green">
    <label for="green">Green</label>

    <input type="radio" id="yellow" name="color" value="yellow">
    <label for="yellow">Yellow</label>

    <input type="radio" id="orange" name="color" value="orange">
    <label for="orange">Orange</label>

    <input type="radio" id="purple" name="color" value="purple">
    <label for="purple">Purple</label>

    <input type="radio" id="pink" name="color" value="pink">
    <label for="pink">Pink</label>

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
	
<!-- Anchor Tag for Image -->
<a id="imageLink" class="b-link-stripe b-animate-go" href="images/<?php echo $row['image']; ?>" data-lightbox="example-set" data-title=""></a>

<script>
    function changeImage(color) {
        // Get the image link element
        var imageLink = document.getElementById('imageLink');
        
        // Get the image file name
        var imageName = '<?php echo $row['image']; ?>';
        
        // Update the href attribute with the new image file name
        imageLink.href = 'images/' + color + '_' + imageName; // Assuming images are named as 'color_image.jpg'
    }
</script>

<?php
    }
} else {
    echo "0 results";
}

// Close connection
$con->close();
?>


        <!-- Card for bike specifications -->
        <!--<div class="col-sm-6 gallery-grids-top">
    <div class="specifications">
        <h4>Bike Specifications</h4>
        <ul>
           <?php
if ($MotorcycleResult->num_rows > 0) {
    while ($row = $MotorcycleResult->fetch_assoc()) {
?>
        <div class="col-sm-6 gallery-grids-top">
            <div class="specifications">
                <h4>Bike Specifications</h4>
                <ul>
                    <li>Name: <?php echo $row['name']; ?></li>
                    <li>Modal: <?php echo $row['modal']; ?></li>
                    <li>Color: <?php echo $row['color']; ?></li>
                    <li>Engine: <?php echo $row['engine']; ?></li>
                    <li>Displacement: <?php echo $row['displacement']; ?></li>
                    <li>Bore & Stroke: <?php echo $row['borestroke']; ?></li>
                    <li>Compression Ratio: <?php echo $row['compression ratio']; ?></li>
                    <li>Horse power: <?php echo $row['horsepower']; ?></li>
                    <li>Torque: <?php echo $row['torque']; ?></li>
                    <li>Start System: <?php echo $row['startsystem']; ?></li>
                    <li>Transmission: <?php echo $row['transmission']; ?></li>
                    <li>Fuel: <?php echo $row['fuel']; ?></li>
                    <li>Seat Size: <?php echo $row['seatsize']; ?></li>
                    <li>Weight: <?php echo $row['weight']; ?></li>
                    <li>Cost: <?php echo $row['cost']; ?></li>
                </ul>
            </div>
        </div>
<?php
    }
} else {
    echo "0 results";
}

// Close connection
$con->close();
?>--->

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