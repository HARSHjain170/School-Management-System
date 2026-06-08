
<!--A Design by W3layouts 
Author: W3layout
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<!DOCTYPE html>
<html>
<?php include './inc/head-jsfiles.php'; 
      include './login-reg/lmn_controller.php';
?>
<body>
	<!--header-->
		<?php include './inc/header_before_login.php'; ?>
	<!--header-->
		<div class="banner-w3agile">
			<div class="container">
                            <h3><span>Feedback</span></h3>
			</div>
		</div>
		<!--content-->
		<div class="content">
			<!--typography-page -->
				<div class="typo-w3">
                                    <div class=" container"> 
                                        <div class="col-md-4 contact-left">
						<div class="contct-info">
							<h4> Contact Us</h4>
							<p> B/h HP Petrol pump, Near Shivranjni Satelite,Ahmedabad_15.</p>
                                                        <ul>
								<li>Telephone :+91 079 2692 0259</li>
								<li>Fax :+91 079 2692 0259</li>
								<li>For any Query :- <a href="mailto:meetkhalas9726@gmail.com"> moonschool@gmail.com</a></li>
							</ul>
						</div>
					</div>
                                        <div class="col-md-8 contact-left cont">
						<div class="contct-info">
							<h4>Feedback </h4>
							<form method="post">
								<div class="row">
									<div class="col-md-6 row-grid">
                                                                            <input type="text" name="title" placeholder="Enter Title" required>
									</div>
									<div class="col-md-6 row-grid">
                                                                            <input type="date" name="date" placeholder="Enter Date" hidden>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="row">
									
									<div class="clearfix"></div>
								</div>
                                                                <textarea placeholder="Message" name="msg" required></textarea>
                                                                <input type="submit" value="Submit" name="fb_add" >
								<input type="reset" value="Clear" >
							</form>
						</div>
					</div>
                                    </div>
				</div>
			<!-- //typography-page -->

		</div>
		<!--content-->

		<!--footer-->
			<?php include './inc/footer.php'; ?>
			<!---copy--->


				
</body>
</html>
