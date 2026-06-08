<?php

session_start();
?>
<head>
    <style type="text/css">
.dropdw
{
    float:right;
    background-color:#009933;
    border:#009933;
    font-size: 16px;
    color:white;
    letter-spacing: 1px;
    text-align:center;
}
</style>
</head>

<div class="header">
			<div class="header-top">
				<div class="container">
					<div class="detail">
						<ul>
							<li><i class="glyphicon glyphicon-earphone" aria-hidden="true"></i>+91 079 2692 0259</li>
							<li><i class="glyphicon glyphicon-time" aria-hidden="true"></i> Mon-Sat 9:00 Am to 6:00 Pm </li>
						</ul>
					</div>
					<div class="indicate">
						<p><i class="glyphicon glyphicon-map-marker" aria-hidden="true"></i> HP Petrol pump, Near rambaug maninagar,Ahmedabad-15.</p>
					</div>
					<div class="clearfix"></div>
				</div>
			</div>
			<div class="container">
				<nav class="navbar navbar-default">
					<div class="container-fluid">
				<!---Brand and toggle get grouped for better mobile display--->
						<div class="navbar-header">
							<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
								<span class="sr-only">Toggle navigation</span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>				  
							<div class="navbar-brand">
                                                            <h1><a href="index.php"><span>Moon school</span></a></h1>
							</div>
						</div>

				<!-- Collect the nav links, forms, and other content for toggling -->
						<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
							<nav class="link-effect-2" id="link-effect-2">
								<ul class="nav navbar-nav">
									<li class="active"><a href="index_after_login.php"><span data-hover="Home">Home</span></a></li>
									<li><a href="about.php"><span data-hover="About">About</span></a></li>
                                                                        <li><a href="events.php"><span data-hover="Events">Events</span></a></li>
                                                                        <li><a href="gallery.php"><span data-hover="Gallery">Gallery</span></a></li>
								<!--	<li><a href="codes.php"><span data-hover="Questions">Questions</span></a></li> -->
                                                                        <li><a href="notice.php"><span data-hover="Notice">Notice</span></a></li>
                                                                        <li><a href="notification.php"><span data-hover="Notification">Notification</span></a></li>
                                                                        <LI><a href="profile.php"><span data-hover="<?php echo $_SESSION['user'];?>"><?php echo $_SESSION['user'];?></span></a></li>
                                                                        <li><a href="payment/index.php"><span data-hover="fees">Fees</span></a></li>
																		<li><a href="logout.php"><span data-hover="Logout">Logout</span></a></li>
																		
								</ul>
							</nav>
						</div>
					</div>
				</nav>
			</div>
		</div>
