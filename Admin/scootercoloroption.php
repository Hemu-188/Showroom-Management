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
   /* Red button */
#red {
    background-color: red;
    color: white;
}

/* Blue button */
#blue {
    background-color: blue;
    color: white;
}

/* Green button */
#green {
    background-color: green;
    color: white;
}

/* Yellow button */
#yellow {
    background-color: yellow;
    color: black;
}

/* Orange button */
#orange {
    background-color: orange;
    color: white;
}

/* Purple button */
#purple {
    background-color: purple;
    color: white;
}

/* Pink button */
#pink {
    background-color: pink;
    color: black;
}

#golden{
    background-color: #FFD700;
    color: black;
    margin-top: 10px;
}

#silver{
    background-color: silver;
    color: black;
    margin-top: 10px;
}
#grey{
    background-color: grey;
    color: black;
}
#black{
    background-color: black;
    color: white;
}
button{
    border-radius: 7px;
}
li{
        list-style: none;
    }
    /* Add more styles for other colors as needed */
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
// Check if the 'name' parameter is set in the URL
if(isset($_GET['image'])) {
    // Retrieve and store the value from the URL parameter
    $name = $_GET['image'];
    // Find the index of the first occurrence of the dot (.)
    $dotIndex = strpos($name, '.');
    
    // Extract the name before the dot
    $nameBeforeDot = substr($name, 0, $dotIndex);
    
    // Output the extracted name
   
}
?>
				 
	<!-- gallery -->
	<!-- gallery -->
	<div class="gallery" id="gallery">
    <h3 class="agileits-title w3title2" style="color: blue;"><div class="pray" style="font-size: 20px; margin-right: 20px;">
                <button type="submit" name="submit" ><a href="./Specification.php">Back</button></a>
            </div><span>C</span>olor Option's</h3>
    <div class="gallery-info row">    
        <div class="gallery-grids-top">
            <div class="row" style="margin-left: 580px; margin-top: 100px; width: 100%;">
                <div class="col-sm-4">
                    <div class="col-sm-12 gallery-grids-top">
                        <div class="gallery-grids-top">
                            <a id="color_image_link" class="b-link-stripe b-animate-go" href="images/<?php echo isset($name) ? $name : ''; ?>" data-lightbox="example-set" data-title="">
                                <div class="img-responsive">
                                    <img id="color_image" src="images/<?php echo isset($name) ? $name : ''; ?>" class="img-responsive" alt=""/>
                                    <div class="b-wrapper">
                                        <span class="b-animate b-from-left"> 
                                            <i class="fa fa-arrows-alt" aria-hidden="true"></i>
                                        </span>                    
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <span class="parameter" style="margin-left: 600px;">Colors option Available:</span>
            <!-- Radio buttons for color selection -->
            <form style="margin-left: 600px;" method="post" action="">
                <div class="color-buttons">
                    <button type="submit" id="red" name="color" value="red" class="color-button">Red</button>
                    <button type="submit" id="blue" name="color" value="blue" class="color-button">Blue</button>
                    <button type="submit" id="black" name="color" value="black" class="color-button">Black</button>
                    <button type="submit" id="grey" name="color" value="grey" class="color-button">Grey</button>
                    <button type="submit" id="green"  name="color" value="green" class="color-button">Green</button>
                    <button type="submit" id="yellow"name="color" value="yellow" class="color-button">Yellow</button>
                    <button type="submit" id="orange" name="color" value="orange" class="color-button">Orange</button>
                    <button type="submit" id="purple" name="color" value="purple" class="color-button">Purple</button>
                    <button type="submit" id="pink" name="color" value="pink" class="color-button">Pink</button>
                    <button type="submit" id="golden" name="color" value="golden" class="color-button">Golden</button>
                    <button type="submit" id="silver" name="color" value="silver" class="color-button">Silver</button>
                    </div>
            </form>
        </div>
    </div>
</div>

<?php
include "config.php";   
if (isset($_POST['color'])) {
    $color = $_POST['color'];
    
    // Sanitize input to prevent SQL injection
    $color = mysqli_real_escape_string($con, $color);
    
    // Query to retrieve the image based on the selected color
    $query = "SELECT {$color}image FROM color_option where vehicle_name = '$nameBeforeDot'";
    $result = mysqli_query($con, $query);
    
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }
    
    if ($result->num_rows > 0) {
        // Fetch the row and update the image links using JavaScript
        while ($row = $result->fetch_assoc()) {
            $image = $row["{$color}image"];
            echo "<script>";
            echo "document.getElementById('color_image_link').href = 'images/$image';";
            echo "document.getElementById('color_image').src = 'images/$image';";
            echo "</script>";
        }
    } else {
        echo "No image found for the selected color.";
    }
}
?>
    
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