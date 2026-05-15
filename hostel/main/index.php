
	<!DOCTYPE html>
	<html lang="en">
	<head>
		<title>MCE Welcome</title>
		<!-- for-mobile-apps -->
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="Resort Inn Responsive , Smartphone Compatible web template , Samsung, LG, Sony Ericsson, Motorola web design" />
		<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
	function hideURLbar(){ window.scrollTo(0,1); } </script>
	<!-- //for-mobile-apps -->
	<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
	<link href="css/font-awesome.css" rel="stylesheet"> 
	<link rel="stylesheet" href=".css/chocolat.css" type="text/css" media="screen">
	<link href="css/easy-responsive-tabs.css" rel='stylesheet' type='text/css'/>
	<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" property="" />
	<link rel="stylesheet" href="css/jquery-ui.css" />
	<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
	<script type="text/javascript" src="js/modernizr-2.6.2.min.js"></script>
	<!--fonts-->
	<link href="//fonts.googleapis.com/css?family=Oswald:300,400,700" rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Federo" rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
	<!--//fonts-->
</head>
<body>
	<?php 

	session_start();

	if(!isset($_SESSION['adm_ses']))
	{
		header("location:../login.php");
	}
	else
	{
		$adm_ses=$_SESSION['adm_ses'];
	}
	
	include_once("dbconfig.php");

	?>


	<!-- header -->
	 <div class="banner-top">
		<div class="social-bnr-agileits">
			<ul class="social-icons3">
				<li><a href="https://www.facebook.com/" class="fa fa-facebook icon-border facebook"> </a></li>
				<li><a href="https://twitter.com/" class="fa fa-twitter icon-border twitter"> </a></li>
				<li><a href="https://plus.google.com/u/0/" class="fa fa-google-plus icon-border googleplus"> </a></li> 
			</ul>
		</div>
		<div class="contact-bnr-w3-agile">
			<ul>
				<li><i class="fa fa-envelope" aria-hidden="true"></i><a href="mailto:mce@gmail.com">mce@gmail.com</a></li>
				<li><i class="fa fa-phone" aria-hidden="true"></i>+91 9844438331</li>	
				<li class="s-bar">
					<div class="search">
						<input class="search_box" type="checkbox" id="search_box">
	<label class="icon-search" for="search_box"><span class="glyphicon glyphicon-search" aria-hidden="true"></span></label>
						<div class="search_form">
							<form action="search.php" method="post">
								<input type="search" name="ser" placeholder=" " required=" " />
								<input type="submit" value="Search" name="Search">
							</form>
						</div>
					</div>
				</li>
			</ul>
		</div>
		<div class="clearfix"></div>
	</div>
	<div class="w3_navigation">
		<div class="container">
			<nav class="navbar navbar-default">
				<div class="navbar-header navbar-left">
					<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
						<span class="sr-only">Toggle navigation</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
					<h1><a class="navbar-brand" href="index.php">MALNAD COLLEGE OF <span>ENGINEERING</span><p class="logo_w3l_agile_caption">Your Dreamy Education</p></a></h1>
				</div>


				<!-- Collect the nav links, forms, and other content for toggling -->
				<div class="collapse navbar-collapse navbar-right" id="bs-example-navbar-collapse-1">
					<nav class="menu menu--iris">
						<ul class="nav navbar-nav menu__list">
							<li class="menu__item menu__item--current"><a href="index.php" class="menu__link">Home</a></li>
							<li class="menu__item"><a href="logout.php"  class="menu__link">Logout</a></li>
		
						</ul>
					</nav>
				</div>
			</nav>

		</div>
	</div>

	<!-- //header -->
	<!-- banner -->
	<div id="home" class="w3ls-banner">
		
		<!-- banner-text -->
		<div class="slider">
			<div class="callbacks_container">
				<ul class="rslides callbacks callbacks1" id="slider4">
					<li>
						<div class="w3layouts-banner-top">

							<div class="container">
								<div class="agileits-banner-info">
									<h4>CSE Department</h4>
									<h3>Computer Science Department</h3>
									<p>Well Come to CS Dept.</p>
									<div class="agileits_w3layouts_more menu__item">
										<a href="#" class="menu__link" data-toggle="modal" data-target="#myModal">Learn More</a>
									</div>
								</div>	
							</div>
						</div>
					</li>

					<li>
						<div class="w3layouts-banner-top w3layouts-banner-top1">
							<div class="container">
								<div class="agileits-banner-info">
								<h4>CSE Department</h4>
									<h3>Computer Science Department</h3>
									<p>WelCome to CS Dept.</p>
									<div class="agileits_w3layouts_more menu__item">
										<a href="#" class="menu__link" data-toggle="modal" data-target="#myModal">Learn More</a>
									</div>
								</div>	
							</div>
						</div>
					</li>
					<li>
						<div class="w3layouts-banner-top w3layouts-banner-top2">
							<div class="container">
								<div class="agileits-banner-info">
									<h4>CSE Department</h4>
									<h3>Computer Science Department</h3>
									<p>WelCome to CS Dept.</p>
									<div class="agileits_w3layouts_more menu__item">
										<a href="#" class="menu__link" data-toggle="modal" data-target="#myModal">Learn More</a>
									</div>
								</div>
							</div>
						</div>
					</li>
				</ul>
			</div>
			<div class="clearfix"> </div>
			<!--banner Slider starts Here-->
		</div>
		<div class="thim-click-to-bottom">
			<a href="#about" class="scroll">
				<i class="fa fa-long-arrow-down" aria-hidden="true"></i>
			</a>
		</div>
	</div>	
	<!-- //banner --> 
	<!--//Header-->
	<!-- //Modal1 -->
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog">
		<!-- Modal1 -->
		<div class="modal-dialog">
			<!-- Modal content-->
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4>MCE  <span>Institute</span></h4>
					<img src="images/1.jpg" alt=" " class="img-responsive">
					<h5>We know what you love</h5>
					<p>Malnad College of Engineering established in the year 1960, during the second 5 year plan, as a joint venture of Government of India, Government of Karnataka and the Malnad Technical Education Society, Hassan. The Malnad College of Engineering is now a reputed Engineering college in the country. The college has earned “ISTE Award” as one of the Best Engineering Colleges in the Country, in the year 2007. </p>
				</div>
			</div>
		</div>
	</div>
	
	
	<!--sevices-->
	<div class="advantages">
		<div class="container">
			<div class="advantages-main">
				<h3 class="title-w3-agileits">Registration details</h3>
				<div class="advantage-bottom">
					<div class="col-md-6 advantage-grid left-w3ls wow bounceInLeft" data-wow-delay="0.3s">
						<div class="advantage-block ">
							<i class="fa fa-credit-card" aria-hidden="true"></i>
							<h4>Add AND Manage STAFF</h4>
							<p>The Late Honorable Shree Chandappa Patil, Indian administrative Service (IAS). was the brain behind the evolution of Malnad Engineering College, Hassan. He was the Hassan District Commissioner then. </p>
							<p><i class="fa fa-check" aria-hidden="true"></i><a href="faculty.php">faculty</a></p>
							<p><i class="fa fa-check" aria-hidden="true"></i><a href="publisher.php">publisher</a></p>
							<p><i class="fa fa-check" aria-hidden="true"></i><a href="topic.php">Event</a></p>
                                                                                                                                        


						</div>
					</div>
					<div class="col-md-6 advantage-grid right-w3ls wow zoomIn" data-wow-delay="0.3s">
						<div class="advantage-block">
							<i class="fa fa-clock-o" aria-hidden="true"></i>
							<h4>View Faculty Details</h4>
							<p>The Late Honorable Shree Chandappa Patil, Indian administrative Service (IAS). was the brain behind the evolution of Malnad Engineering College, Hassan. He was the Hassan District Commissioner then.</p>
							<p><i class="fa fa-check" aria-hidden="true"></i><a href="freport.php">faculty</a></p>
							<p><i class="fa fa-check" aria-hidden="true"></i><a href="preport.php">publisher</a></p>
							<p><i class="fa fa-check" aria-hidden="true"></i><a href="ereport.php">Event</a></p>
                                                                                                                                              <p><i class="fa fa-check" aria-hidden="true"></i><a href="Report.php">Report</a></p>

						</div>
					</div>
					<div class="clearfix"> </div>
				</div>
			</div>
		</div>
	</div>
	<!--//sevices-->
	<!-- team -->
	<div class="team" id="team">
		<div class="container">
			<h3 class="title-w3-agileits title-black-wthree">Some of the Faculty Details</h3>
			<div id="horizontalTab">
				<ul class="resp-tabs-list">
					<li>
						<img src="images/teams1.jpg" alt=" " class="img-responsive" />
					</li>
					<li>
						<img src="images/teams2.jpg" alt=" " class="img-responsive" />
					</li>
					<li>
						<img src="images/teams3.jpg" alt=" " class="img-responsive" />
					</li>
					<li>
						<img src="images/teams4.jpg" alt=" " class="img-responsive" />
					</li>
				</ul>
				<div class="resp-tabs-container">
					<div class="tab1">
						<div class="col-md-6 team-img-w3-agile">
						</div>
						<div class="col-md-6 team-Info-agileits">
							<h4>Sri Ashok Haranahalli</h4>
							<span>Chairman</span>
							<p>Faculty : Doctorates. Masters in mechanical engineering all profeesors. Well experienced laboratory technicians for all practicals. The lab had extensive experience in their area. The profeesors also had industry exposure and were running a consultation for several industries around.</p>
							<div class="social-bnr-agileits footer-icons-agileinfo">
								<ul class="social-icons3">
									<li><a href="#" class="fa fa-facebook icon-border facebook"> </a></li>
									<li><a href="#" class="fa fa-twitter icon-border twitter"> </a></li>
									<li><a href="#" class="fa fa-google-plus icon-border googleplus"> </a></li> 
									<li><a href="#" class="fa fa-rss icon-border rss"> </a></li>
								</ul>
							</div>							
						</div>
						<div class="clearfix"> </div>
					</div>
					<div class="tab2">
						<div class="col-md-6 team-img-w3-agile">
						</div>
						<div class="col-md-6 team-Info-agileits">
							<h4>Mrs.Sangeetha S</h4>
							<span>Assistant Professor BE.,MTech.,</span>
							<p>Faculty : Doctorates. Masters in mechanical engineering all profeesors. Well experienced laboratory technicians for all practicals. The lab had extensive experience in their area. The profeesors also had industry exposure and were running a consultation for several industries around.</p>
							<div class="social-bnr-agileits footer-icons-agileinfo">
								<ul class="social-icons3">
									<li><a href="#" class="fa fa-facebook icon-border facebook"> </a></li>
									<li><a href="#" class="fa fa-twitter icon-border twitter"> </a></li>
									<li><a href="#" class="fa fa-google-plus icon-border googleplus"> </a></li> 
									<li><a href="#" class="fa fa-rss icon-border rss"> </a></li>
								</ul>
							</div>							
						</div>
						<div class="clearfix"> </div>
					</div>
					<div class="tab3">
						<div class="col-md-6 team-img-w3-agile">
						</div>
						<div class="col-md-6 team-Info-agileits">
							<h4>Mr S B Devaraj</h4>
							<span>Associate Professor</span>
							<p>Faculty : Doctorates. Masters in mechanical engineering all profeesors. Well experienced laboratory technicians for all practicals. The lab had extensive experience in their area. The profeesors also had industry exposure and were running a consultation for several industries around.</p>
							<div class="social-bnr-agileits footer-icons-agileinfo">
								<ul class="social-icons3">
									<li><a href="#" class="fa fa-facebook icon-border facebook"> </a></li>
									<li><a href="#" class="fa fa-twitter icon-border twitter"> </a></li>
									<li><a href="#" class="fa fa-google-plus icon-border googleplus"> </a></li> 
									<li><a href="#" class="fa fa-rss icon-border rss"> </a></li>
								</ul>
							</div>							
						</div>
						<div class="clearfix"> </div>
					</div>
					<div class="tab4">
						<div class="col-md-6 team-img-w3-agile">
						</div>
						<div class="col-md-6 team-Info-agileits">
							<h4>Dr A J Krishnaiah</h4>
							<span>Professor</span>
							<p>Faculty : Doctorates. Masters in mechanical engineering all profeesors. Well experienced laboratory technicians for all practicals. The lab had extensive experience in their area. The profeesors also had industry exposure and were running a consultation for several industries around.</p>
							<div class="social-bnr-agileits footer-icons-agileinfo">
								<ul class="social-icons3">
									<li><a href="#" class="fa fa-facebook icon-border facebook"> </a></li>
									<li><a href="#" class="fa fa-twitter icon-border twitter"> </a></li>
									<li><a href="#" class="fa fa-google-plus icon-border googleplus"> </a></li> 
									<li><a href="#" class="fa fa-rss icon-border rss"> </a></li>
								</ul>
							</div>							
						</div>
						<div class="clearfix"> </div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- //team -->

	
	<!-- rooms & rates -->
	
	<!--// rooms & rates -->
	<!-- visitors -->
	<div class="w3l-visitors-agile" >
		<div class="container">
			<h3 class="title-w3-agileits title-black-wthree">OUR Engineering Courses visitors experienced</h3> 
		</div>
		<div class="w3layouts_work_grids">
			<section class="slider">
				<div class="flexslider">
					<ul class="slides">
						<li>
							<div class="w3layouts_work_grid_left">
								<img src="images/s1.jpg" alt=" " class="img-responsive" />
								<div class="w3layouts_work_grid_left_pos">
									<img src="images/e3.png" alt=" " class="img-responsive" />
								</div>
							</div>
							<div class="w3layouts_work_grid_right">
								<h4>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									Electronic and Communication
								</h4>
								<p>The B.E degree course in Electronics & Communication Engineering was instituted in this college in the year 1967 and a separate department of E&C Engineering was started in the year 1981. The B.E course ( 4 years with 8 Semesters) has an intake of 90 students. It is an autonomous Programme, affiliated to Visvesvaraya Technological University (VTU), Belgaum.  </p>
								<h5>Dr A J Krishnaiah</h5>
								<p>Professor</p>
							</div>
							<div class="clearfix"> </div>
						</li>

						<li>
							<div class="w3layouts_work_grid_left">
								<img src="images/s1.jpg" alt=" " class="img-responsive" />
								<div class="w3layouts_work_grid_left_pos">
									<img src="images/E5.png" alt=" " class="img-responsive" />
								</div>
							</div>
							<div class="w3layouts_work_grid_right">
								<h4>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star-o" aria-hidden="true"></i>
									Computer Science and Engineering
								</h4>
								<p>The V.T.U has recognized the department as a research center for carrying out research work leading to M.Sc.(Engg) by Research and  Ph.D degrees. The department has highly qualified faculty. The department has developed a good rapport with the IT industry. </p>
								<h5>Ms Sumana Jayaprakash</h5>
								<p>Assistant Professor</p>
							</div>
							<div class="clearfix"> </div>
						</li>
						<li>
							<div class="w3layouts_work_grid_left">
								<img src="images/s1.jpg" alt=" " class="img-responsive" />
								<div class="w3layouts_work_grid_left_pos">
									<img src="images/e9.png" alt=" " class="img-responsive" />
								</div>
							</div>
							<div class="w3layouts_work_grid_right">
								<h4>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star-o" aria-hidden="true"></i>
									Information Science and Engineering
								</h4>
								<p>The department was started in the year 2000 and offers B.E. Degree program with an annual intake of 40 students. From 2018 annual intake enhanced to 60 and from 2021 annual intake enhanced to 120. The department has experienced faculty who regularly attend Workshops and Training Programme to keep themselves updated with emerging technologies. </p>
								<h5>Dr K.C Manu</h5>
								<p>Associate Professor</p>
							</div>
							<div class="clearfix"> </div>
						</li>
						<li>
							<div class="w3layouts_work_grid_left">
								<img src="images/s1.jpg" alt=" " class="img-responsive" />
								<div class="w3layouts_work_grid_left_pos">
									<img src="images/e4.png" alt=" " class="img-responsive" />
								</div>
							</div>
							<div class="w3layouts_work_grid_right">
								<h4>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star" aria-hidden="true"></i>
									<i class="fa fa-star-o" aria-hidden="true"></i>
									<i class="fa fa-star-o" aria-hidden="true"></i>
									Mechanical Engineering
								</h4>
								<p>The department of Mechanical Engineering (NBA Accredited) made its beginning with the establishment of the college in 1960. It offers a 4 years (8 semesters) B.E. course in Mechanical Engineering (Autonomous) with an intake of 180 students and Masters Degree programme in Industrial Automation and Robotics (started in the year 2004) with an intake of 18 students.</p>
								<h5>Dr H S Narashimhan</h5>
								<p>Civil Engineering...</p>
							</div>
							<div class="clearfix"> </div>
						</li>
					</ul>
				</div>
			</section>
		</div>	
	</div>
	<!-- visitors -->
	<!-- contact -->
	<section class="contact-w3ls" id="contact">
		<div class="container">
			<div class="col-lg-6 col-md-6 col-sm-6 contact-w3-agile2" data-aos="flip-left">
				<div class="contact-agileits">
					<h4>Contact Us</h4>
					<p class="contact-agile2">Sign Up For Our News Letters</p>
					<form  method="post" name="sentMessage" id="contactForm" >
						<div class="control-group form-group">

							<label class="contact-p1">Full Name:</label>
							<input type="text" class="form-control" name="name" id="iname" required >
							<p class="help-block"></p>

						</div>	
						<div class="control-group form-group">

							<label class="contact-p1">Phone Number:</label>
							<input type="tel" class="form-control" name="phone" id="iphone" required >
							<p class="help-block"></p>

						</div>
						<div class="control-group form-group">

							<label class="contact-p1">Email Address:</label>
							<input type="email" class="form-control" name="email" id="iemail" required >
							<p class="help-block"></p>

						</div>


						<input type="submit" name="sub" value="Send Now" class="btn btn-primary">	
					</form>
					<?php
					if(isset($_POST['sub']))
					{
						$name =$_POST['name'];
						$phone = $_POST['phone'];
						$email = $_POST['email'];
						$curdate=date("y/m/d");
						$approval = "Not Allowed";
						$sql = "INSERT INTO `contact`(`fullname`, `phoneno`, `email`,`cdate`,`approval`) VALUES ('$name','$phone','$email','$curdate','$approval')" ;


						if(mysqli_query($con,$sql))
							echo"OK";

					}
					?>
				</div>
			</div>
			<div class="col-lg-6 col-md-6 col-sm-6 contact-w3-agile1" data-aos="flip-right">
				<h4>Connect With Us</h4>
				<p class="contact-agile1"><strong>Phone :</strong>081722 45020</p>
			<p class="contact-agile1"><strong>Email :</strong> <a href="mailto:mce@gmail.com">mce@gmail.com</a></p>
				<p class="contact-agile1"><strong>Address :</strong>  Salgame Road, Hassan, India</p>

				<div class="social-bnr-agileits footer-icons-agileinfo">
					<ul class="social-icons3">
						<li><a href="#" class="fa fa-facebook icon-border facebook"> </a></li>
						<li><a href="#" class="fa fa-twitter icon-border twitter"> </a></li>
						<li><a href="#" class="fa fa-google-plus icon-border googleplus"> </a></li> 

					</ul>
				</div>
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.4740937817674!2d76.09759274984344!3d13.005453317609748!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba5483d08c568b1%3A0x76b96c81ca02fae6!2sHassan+Bus+Stand!5e0!3m2!1sen!2sin!4v1540727685492" width="600" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
			
				</div>
			<div class="clearfix"></div>
		</div>
	</section>


	<!-- /contact -->
	<div class="copy">
		<p>© 2007 Malanad . All Rights Reserved | Design by <a href="index.php">Malanad Engg</a> </p>
	</div>
	<!--/footer -->
	<!-- js -->
	<script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>
	<!-- contact form -->
	<script src="js/jqBootstrapValidation.js"></script>

	<!-- /contact form -->	
	<!-- Calendar -->
	<script src="js/jquery-ui.js"></script>
	<script>
		$(function() {
			$( "#datepicker,#datepicker1,#datepicker2,#datepicker3" ).datepicker();
		});
	</script>
	<!-- //Calendar -->
	<!-- gallery popup -->
	<link rel="stylesheet" href="css/swipebox.css">
	<script src="js/jquery.swipebox.min.js"></script> 
	<script type="text/javascript">
		jQuery(function($) {
			$(".swipebox").swipebox();
		});
	</script>

	<!-- start-smoth-scrolling -->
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
	<!-- start-smoth-scrolling -->
	<!-- flexSlider -->
	<script defer src="js/jquery.flexslider.js"></script>
	<script type="text/javascript">
		$(window).load(function(){
			$('.flexslider').flexslider({
				animation: "slide",
				start: function(slider){
					$('body').removeClass('loading');
				}
			});
		});
	</script>
	<!-- //flexSlider -->
	<script src="js/responsiveslides.min.js"></script>
	<script>
						// You can also use "$(window).load(function() {"
						$(function () {
						  // Slideshow 4
						  $("#slider4").responsiveSlides({
						  	auto: true,
						  	pager:true,
						  	nav:false,
						  	speed: 500,
						  	namespace: "callbacks",
						  	before: function () {
						  		$('.events').append("<li>before event fired.</li>");
						  	},
						  	after: function () {
						  		$('.events').append("<li>after event fired.</li>");
						  	}
						  });

						});
					</script>
					<!--search-bar-->
					<script src="js/main.js"></script>	
					<!--//search-bar-->
					<!--tabs-->
					<script src="js/easy-responsive-tabs.js"></script>
					<script>
						$(document).ready(function () {
							$('#horizontalTab').easyResponsiveTabs({
								type: 'default', //Types: default, vertical, accordion           
								width: 'auto', //auto or any width like 600px
								fit: true,   // 100% fit in a container
								closed: 'accordion', // Start closed if in accordion view
								activate: function(event) { // Callback function if tab is switched
									var $tab = $(this);
									var $info = $('#tabInfo');
									var $name = $('span', $info);
									$name.text($tab.text());
									$info.show();
								}
							});
							$('#verticalTab').easyResponsiveTabs({
								type: 'vertical',
								width: 'auto',
								fit: true
							});
						});
					</script>
					<!--//tabs-->
					<!-- smooth scrolling -->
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
	
	<div class="arr-w3ls">
		<a href="#home" id="toTop" style="display: block;"> <span id="toTopHover" style="opacity: 1;"> </span></a>
	</div>
	<!-- //smooth scrolling -->
	<script type="text/javascript" src="js/bootstrap-3.1.1.min.js"></script>
</body>
</html>