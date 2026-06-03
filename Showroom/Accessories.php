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
					
					<?php
include "config.php";
//Retrieve all data of supplier
$MotorcycleQuery = "SELECT * FROM entrymotorcycle WHERE id > 0";
$MotorcycleResult = mysqli_query($con, $MotorcycleQuery);

// Check for errors in the query
if (!$MotorcycleResult) {
    die("Query failed: " . mysqli_error($con));
}
?>	 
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
                <a class="b-link-stripe b-animate-go" href="./FZ-S FI accessories.php?name=<?php echo urlencode($row['name']); ?>"data-lightbox="example-set" data-title="">
                    <div class="img-responsive">
					<img src="images/<?php echo $row['image']; ?>" class="img-responsive" alt=""/>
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
} else {
    echo "0 results";
}

// Close connection
$con->close();
?>
    </div>
</div>
<?php
include "config.php";
//Retrieve all data of supplier
$ScooterQuery = "SELECT * FROM entryscooter WHERE id > 0";
$ScooterResult = mysqli_query($con, $ScooterQuery);

// Check for errors in the query
if (!$ScooterResult) {
    die("Query failed: " . mysqli_error($con));
}
?>	 
<div class="gallery" id="gallery">	 
    <h3 class="agileits-title w3title2"><span>S</span>cooter</h3>
    <div class="gallery-info row">	
        <!--<div class="col-sm-6 gallery-grids glry-grid1">-->
            <div class="gallery-grids-top">
			<?php
if ($ScooterResult->num_rows > 0) {
    while ($rows = $ScooterResult->fetch_assoc()) {
?>
        <div class="col-sm-3 gallery-grids-top">
            <div class="gallery-grids-top">
			<a class="b-link-stripe b-animate-go" href="./Fascinoaccessories.php?name=<?php echo urlencode($rows['name']); ?>"data-lightbox="example-set" data-title="">
                   <div class="img-responsive">
					<img src="images/<?php echo $rows['image']; ?>" class="img-responsive" alt=""/>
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
} else {
    echo "0 results";
}

// Close connection
$con->close();
?>
    </div>
</div>



        <!-- Card for bike specifications -->
        <!--<div class="col-sm-6 gallery-grids-top">
    <div class="specifications">
        <h4>Bike Specifications</h4>
        <ul>
         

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