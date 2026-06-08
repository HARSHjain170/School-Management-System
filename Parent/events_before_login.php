
<!--A Design by W3layouts 
Author: W3layout
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<!DOCTYPE html>
<html>
    <?php include './inc/head-jsfiles.php'; ?>
    <head>
        <style>
            a
            {
                color:rgb(245, 135, 3);
            }

        </style>
    </head>
<body>
	<!--header-->
		<?php include './inc/header_before_login.php'; ?>
	<!--header-->
		<div class="banner-w3agile">
			<div class="container">
				<h3><span>Events</span></h3>
			</div>
		</div>
		<!--content-->
		<div class="content">
			<div class="services-w3l">
				<div class="container">
					<h2 class="tittle">Our Events</h2>
					<div class="services-grids">
						<div class="col-md-4 ser-grid">
							<div class="icon">
								<i class="glyphicon glyphicon-book" aria-hidden="true"></i>
							</div>
                                                    <h4><a href="quality_lesson-events.php">Quality Lessons</a></h4>
							<p>Provides the higher education about the latest technology.</p>
						</div>
						<div class="col-md-4 ser-grid">
							<div class="icon">
								<i class="glyphicon glyphicon-music" aria-hidden="true"></i>
							</div>						
                                                    <h4><a href="music-events.php">Music Events</a></h4>
							<p>Many musical events are done at school</p>
						</div>
						<div class="col-md-4 ser-grid">
							<div class="icon">
								<i class="glyphicon glyphicon-heart" aria-hidden="true"></i>
							</div>	
                                                    <h4><a href="creative_writing-events.php">Creative Writing</a></h4>
							<p>An event to improve student's creativity.</p>
						</div>
						<div class="clearfix"></div>
					</div>
					<div class="services-grids">
						<div class="col-md-4 ser-grid">
							<div class="icon">
								<i class="glyphicon glyphicon-pencil" aria-hidden="true"></i>
							</div>
                                                    <h4><a href="art_craft-events.php">Arts & Craft</a></h4>
							<p>We also celebrate the Art and Craft event for the art lover.</p>
						</div>
						<div class="col-md-4 ser-grid">
							<div class="icon">
								<i class="glyphicon glyphicon-cog" aria-hidden="true"></i>
							</div>						
                                                    <h4><a href="outdoor_play-events.php">Outdoor Play</a></h4>
							<p>Organize the outdoor games at the Campus.</p>
						</div>
						<div class="col-md-4 ser-grid">
							<div class="icon">
								<i class="glyphicon glyphicon-magnet" aria-hidden="true"></i>
							</div>	
                                                    <h4><a href="playing_science-events.php">Playing Science</a></h4>
							<p>Many Science Activities are done.</p>
						</div>
						<div class="clearfix"></div>
					</div>
				</div>
			</div>
			<div class="our-services-w3">
				<div class="container">
					<h3 class="tittle">Our Services</h3>
					<div class="ourser-grids">
						<div class="col-md-4 ourser-grid">
							<div class="mask">
								<img src="images/w6.jpg" class="img-responsive zoom-img" />
							</div>
							<h4>Better Education</h4>
							<p>Provides better education.</p>
						</div>
						<div class="col-md-4 ourser-grid">
							<div class="mask">
								<img src="images/9.jpg" class="img-responsive zoom-img" />
							</div>
							<h4>Friendly Environment </h4>
							<p>Faculties are friendly to ask a queries.</p>
						</div>
						<div class="col-md-4 ourser-grid">
							<div class="mask">
								<img src="images/8.jpg" class="img-responsive zoom-img" />
							</div>
							<h4>Focus on Study</h4>
							<p>Focuses on study including other activities.</p>
						</div>
						<div class="clearfix"></div>
					</div>
				</div>
			</div>
		</div>
		<!--content-->
		<!--footer-->
			<?php include './inc/footer.php '; ?>
			<!---copy--->
			<!--signin-->
			<div class="modal fade" id="myModal" tabindex="-1" role="dialog">
				<div class="modal-dialog" role="document">
					<div class="modal-content modal-info">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>						
						</div>
						<div class="modal-body real-spa">
							<div class="login-grids">
								<div class="login">
									<div class="login-right">
										<form action="#" method="post">
											<h3>Sign In</h3>
											<input type="text" name="Email" value="Enter your Email" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'Enter your Email';}" required="">	
											<input type="password" name="Password" value="Password" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'Password';}" required="">	
											<h4><a href="#">Forgot password</a> / <a href="#">Create new password</a></h4>
											<div class="single-bottom">
												<input type="checkbox"  id="brand" value="">
												<label for="brand"><span></span>Remember Me.</label>
											</div>
											<input type="submit" value="Sign In" >
										</form>
									</div>
								</div>
								<p>By logging in you agree to our <a href="#">Terms</a> and <a href="#">Conditions</a> and <a href="#">Privacy Policy</a></p>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!--signin-->
			<!--Register-->
			<div class="modal fade" id="myModal1" tabindex="-1" role="dialog">
				<div class="modal-dialog" role="document">
					<div class="modal-content modal-info">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>						
						</div>
						<div class="modal-body real-spa">
							<div class="login-grids">
								<div class="login">
									<div class="login-right">
										<form action="#" method="post">
											<h3>Register </h3>
											<input type="text" name="Name" value="Name" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'Name';}" required="">
											<input type="text" name="Phone" value="Mobile number" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'Mobile number';}" required="">
											<input type="text" name="Email" value="Email id" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'Email id';}" required="">	
											<input type="password" name="Password" value="Password" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'Password';}" required="">	
											
											<input type="submit" value="Register Now" >
										</form>
									</div>
									<div class="clearfix"></div>								
								</div>
								<p>By logging in you agree to our <a href="#">Terms</a> and <a href="#">Conditions</a> and <a href="#">Privacy Policy</a></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		<!--Register-->



				
</body>
</html>
