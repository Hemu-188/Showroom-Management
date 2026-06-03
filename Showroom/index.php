<?php
	session_start();
?>
<!--
Author: W3layouts
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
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
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<style>
	ul{
		list-style: none;	}
</style>
</head> 
<body> 
	<!-- banner -->
	<div id="home" class="banner" style="background: url(https://wallpapercosmos.com/w/full/e/4/7/1712710-3840x2160-desktop-4k-yamaha-mt-10-background.jpg) center center no-repeat; background-size: cover;">
		<div class="banner-agileinfo">
			<!-- header -->
			<div class="header">
				<div class="container">		
					<div class="logo">
						<h1><a href="index.html" style="color: yellow;">SHIVRAJ MOTOR'S</a></h1>
					</div> 
					<div class="menu">
						<a href="" id="menuToggle"> <span class="navClosed"></span> </a>
						<nav>  
							<a href="#home" class="active scroll" style="color: rgb(166, 184, 245);">Home</a> 
							<a href="#about" class="scroll" style="color: rgb(166, 184, 245);">About</a>  
							<a href="#services" class="scroll" style="color: rgb(166, 184, 245);">Services</a>  
							<a href="#contact" class="scroll"style="color: rgb(166, 184, 245);">Contact</a> 
							<div class="nk-sidebar">           
								<div class="nk-nav-scroll">
									<ul class="metismenu" id="menu">
										<li class="mega-menu mega-menu-sm">
											<ul aria-expanded="false">
												<li><a href="./Comparison copy.php" style="color: rgb(166, 184, 245);">Comparison</a></li>
												<li><a href="./Accessories.php" style="color: rgb(166, 184, 245);">Accessories</a></li>			
												<li><a href="./Usermotorcyce.php" style="color: rgb(166, 184, 245);">Motorcycle</a></li>
												<li><a href="./UserScooter.php" style="color: rgb(166, 184, 245);">Scooter</a></li>
											</ul>
										</li>
									</ul>
							 </div>
					   </div>
					   <div class="nk-sidebar">           
						<div class="nk-nav-scroll">
							<ul class="metismenu" id="menu">
								<li class="mega-menu mega-menu-sm">
									<ul aria-expanded="false">
										<li><a href="./Insurance/MInsurance.html" style="color: rgb(166, 184, 245);">Insurance Details</a></li>
										<li><a href="./Loan/finance.html" style="color: rgb(166, 184, 245);">Finance Details</a></li>
									</ul>
								</li>
							</ul>
					 </div>
			   </div>
						</nav>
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
					<div class="clearfix"> </div>
				</div>
			</div>
			<!-- //header -->
			<div class="banner-text">
				<div class="container">		
					<h2>WE OFFER <span style="color: yellow;">THE BEST </span><span>MOTORBIKES and Scooter</span></h2>
					<a href="#about" class="buy btn-wayra scroll"> More About</a>
				</div> 
			</div>
	
		</div>
	</div>
	<!-- //banner -->
	<!-- welcome -->	
	<div id="about" class="welcome">
		<div class="container"> 
			<div class="welcome-agileinfo">
				<div class="col-md-6 w3ls_welcome_left"> 
					<div class="w3ls_welcome_right1">
						<h3 class="agileits-title"><span>A</span>bout Us</h3>
						<h4 style="font-weight: 1000;">Shivraj Motor's <span> Yamaha </span> Showroom </h4>
						<p><span style="font-weight: bold;">Plot No. 03, Survey No. 119, Biladi Road, Dhule Vidya Nagari, <br>Dhule - 424005 (  Near SSVPS College, Deopur  ) </span></p>
						<p>Shivraj Motor is the one of the best Showroom which is known for it's Services, that are 
							provided with keeping things in mind related to customer satisfaction.
						</p>
					</div> 
				</div>
				<div class="col-md-6 w3ls_welcome_right">  	
					<div class="agileits_w3layouts_welcome_grid">
						<img src="images/shivaraj.jpg" alt=" " class="img-responsive" />
					</div> 
				</div> 
				<div class="clearfix"> </div>
			</div>
		</div>
	</div>
	<!-- //welcome -->	
	<!-- slid -->
	<div class="slid jarallax">
		<div class="slid-text">
			<h4 style="color: white;">24/7 Customer Service Support</h4>
			<p style="color: white;">At our customer care service, we are dedicated to providing exceptional support tailored to your needs. Our knowledgeable and friendly team is committed to resolving your inquiries promptly and ensuring a positive and seamless experience with our products or services. Your satisfaction is our priority, and we are here to assist you every step of the way.</p>
		</div>
		<div class="clearfix"> </div>
	</div>
	<!-- //slid -->
	<!-- services -->
	<div id="services" class="services">
		<div class="container"> 
			<h3 class="agileits-title w3title2"><span>S</span>ervices</h3>
			<div class="services-row-agileinfo">
				<div class="col-sm-4 col-xs-6 services-w3grid">
					<a href="./Insurance/MInsurance.html"><span class="fa fa-heart hi-icon" aria-hidden="true"></span></a>
					<h5>Insurance Details</h5>
					<p>Proper guidance to get the best of Insurance</p>
				</div>		
				<!--<div class="col-sm-4 col-xs-6 services-w3grid">
					<span class="fa fa-motorcycle hi-icon" aria-hidden="true"></span>
					<h5>Ordering</h5>
					<p>Bike or Scooter can be order even if not available in Stock</p>
				</div>-->
				<div class="col-sm-4 col-xs-6 services-w3grid">
					<a href="./Loan/finance.html"><span class="fa fa-check-square-o hi-icon" aria-hidden="true"></span></a>
					<h5>Finance Details </h5>
					<p>Proper guidance to get the best Finance for bike </p>
				</div>
				<div class="col-sm-4 col-xs-6 services-w3grid">
				<a href="./Accessories.php"><span class="fa fa-gears hi-icon" aria-hidden="true"></span>
					<h5>Accessories</h5>
					<p>Accessories will be available for the bike's and Scooter </p>
				</div> 
				<div class="col-sm-4 col-xs-6 services-w3grid">
					<span class="fa fa-wrench hi-icon" aria-hidden="true"></span>
					<h5>Servicing</h5>
					<p>Providing the Schedule frequency for servicing</p>
				</div>
				<div class="clearfix"> </div>
			</div> 
		 </div>
	</div>
	<!-- //services -->
	<!-- news -->
	<div id="news" class="news">   
		<div class="container"> 
			<h3 class="agileits-title w3title2"><span>N</span>ews </h3>
			<div class="news-agileinfo">
				<div class="col-md-4 news-w3grid">
					<img src="images/News dt 50 supermotard.jpg" alt="">
					<div class="news-w3grid-info">
						<h5><span>10</span> April </h5>
						<h4>dt 50 supermotard</h4>
						<p>Engine: single cylinder 2 stroke - Minarelli AM6.
							Starter : kick.
							Ignition: Ducati.
							Cooling : liquid.
							Supply : carburettor.
							Front brake: disc Ø 230 mm.
							Rear brake : disc Ø 110 mm.
							Front tire: 90 / 90 x 19 </p>
					</div>
				</div>
				<div class="col-md-4 news-w3grid">
					<img src="images/50R.jpg" alt="">
					<div class="news-w3grid-info">
						<h5><span>15</span> April </h5>
						<h4>Autox</h4>
						<p>Engine: single cylinder 2 stroke - Minarelli AM6.
							Starter : kick.
							Ignition: Ducati.
							Cooling : liquid.
							Supply : carburettor.
							Front brake: disc Ø 230 mm.
							Rear brake : disc Ø 110 mm.
							Front tire: 90 / 90 x 19</p>
					</div>
				</div>
				<div class="col-md-4 news-w3grid">
					<img src="images/xsr155-right-side-view_360x240.webp" alt="">
					<div class="news-w3grid-info">
						<h5><span>18</span> April </h5>
						<h4>CD 125</h4>
						<p>Engine: single cylinder 2 stroke - Minarelli AM6.
							Starter : kick.
							Ignition: Ducati.
							Cooling : liquid.
							Supply : carburettor.
							Front brake: disc Ø 230 mm.
							Rear brake : disc Ø 110 mm.
							Front tire: 90 / 90 x 19</p>
						<div class="article-links">
							<ul>
								<li><a href="#"><i class="glyphicon glyphicon-heart-empty"></i><span>1,052</span></a></li>
								<li><a href="#"><i class="glyphicon glyphicon-comment"></i><span>10K</span></a></li>
							</ul>
						</div>
					</div>
				</div>
				<div class="clearfix"> </div>
			</div> 
		</div> 
	</div>
	<!-- //news --> 
	<!-- contact -->
	<div class="contact" id="contact">
		<div class="container"> 
			<h3 class="agileits-title w3title2"><span>C</span>ontact Us</h3>
			<div class="contact-grids">
				<div class="col-md-5 address">
					<h4>Get in touch with us</h4>
					<p class="cnt-p"><h4>Shivraj Motor's <span> Yamaha </span> Showroom </h4>
						<p>Plot No. 03, Survey No. 119, Biladi Road, Dhule Vidya Nagari, Dhule - 424005 (Near SSVPS College, Deopur)</p>
					<div class="agile_social_icons">
						<ul class="agileits_social_list">
							<li><a href="#" class="w3_agile_facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
							<li><a href="#" class="agile_twitter"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
							<li><a href="#" class="w3_agile_dribble"><i class="fa fa-dribbble" aria-hidden="true"></i></a></li>
							<li><a href="#" class="w3_agile_vimeo"><i class="fa fa-vimeo" aria-hidden="true"></i></a></li>
						</ul>
					</div>  
					<p>Deopur, plot 119, Dhule </p>
					<p>Telephone : +01 111 222 3333</p>
					<p>FAX : +1 888 4444</p>
					<p>Email : <a href="mailto:example@mail.com">hp740688@gmail.com</a></p>
				</div>
				<div class="col-md-7 contact-form">
					<form action="#" method="post">
						<input type="text" name="Name" placeholder="Name" required="">
						<input type="email" class="email" name="Email" placeholder="Email" required="">
						<textarea placeholder="Message" name="Message" required=""></textarea>
						<input type="submit"  name="submit" value="SUBMIT">
					</form>
				</div>
				<div class="clearfix"> </div>	
			</div>
		
		</div>
	</div>
	<!-- //contact --> 
	<!-- footer -->
	<div class="footer">
		<div class="container"> 
			<div class="footer-w3lsrow">
				<div class="col-md-4 footer-grids footer-address">
					<h3>Contact Us :</h3>
					<ul>
						<li><i class="glyphicon glyphicon-send"></i> 123 Deopur<span> Dhule </span></li>
						<li><i class="glyphicon glyphicon-phone"></i> +11 222 3333 <span> +00 1111 222 </span></li>
						<li><i class="glyphicon glyphicon-envelope"></i> <a href="mailto:example@mail.com"> hp7406488@gmail.com</a></li>
					</ul>
				</div>
				<div class="col-md-4 footer-grids subscribe">
					<h3>Newsletter :</h3> 
					<form action="#" method="post">
						<input type="email" name="Email" placeholder="Your Email" required="">
						<input type="submit" value="Subscribe">
						<div class="clearfix"> </div> 
					</form>
					
				</div>
				<div class="col-md-4 footer-grids footer-icons">
					<h3>Follow Us :</h3>
					<div class="agile_social_icons">
						<ul class="agileits_social_list">
							<li><a href="#" class="w3_agile_facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
							<li><a href="#" class="agile_twitter"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
							<li><a href="#" class="w3_agile_dribble"><i class="fa fa-dribbble" aria-hidden="true"></i></a></li>
							<li><a href="#" class="w3_agile_vimeo"><i class="fa fa-vimeo" aria-hidden="true"></i></a></li>
						</ul>
					</div>  
					<div class="clearfix"> </div>
				</div>
				<div class="clearfix"> </div>
			</div>
			<div class="footer-bottom">
				<p>© Shivraj Motor's  Dhule</a></p>
			</div>
		</div>
	</div>
	<!-- //footer -->	  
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
<?php

  include "config.php";
  if(isset($_POST['submit']))
  {
    extract($_POST);
       $add=mysqli_query($con ,"insert into contact(name,email,message) values('$Name','$Email','$Message')")or die(mysqli_error($con));
	
	if ($add) {
		echo "<script>;";
		echo "window.alert('Message send Successfully');";
		echo 'window.location.href = "index.php";';
		echo "</script>";
	} else {
		echo "<script>;";
		echo "window.alert('Data error....!');";
		echo "</script>";
	}
  }
?>
<!------------<input type="text" name="Name" placeholder="Name" required="">
						<input type="email" class="email" name="Email" placeholder="Email" required="">
						<textarea placeholder="Message" name="Message" required=""></textarea>
						<input type="submit" value="SUBMIT">--->