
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
		<?php include './inc/header.php'; 
                      include './login-reg/lmn_controller.php';
                ?>
	<!--header-->
	<!-- banner -->
	<div class="banner">
		<div id="kb" class="carousel kb_elastic animate_text kb_wrapper" data-ride="carousel" data-interval="6000" data-pause="hover">

            <!-- Wrapper-for-Slides -->
            <div class="carousel-inner" role="listbox">

                <!-- First-Slide -->
                <div class="item active"> <!--photo are continously zoom in -->
                    <img src="images/p1.jpeg" alt="" class="img-responsive" />
                    <div class="carousel-caption kb_caption">
                        <h3 data-animation="animated flipInX">Get Everything Right</h3>
                        <h4 data-animation="animated flipInX"></h4>
                    </div>
                </div>

                <!-- Second-Slide -->
                <div class="item">
                    <img src="images/p2.jpeg" alt="" class="img-responsive" />
                    <div class="carousel-caption kb_caption kb_caption_right">
                        <h3 data-animation="animated flipInX">Get Everything Right</</h3>
                        <h4 data-animation="animated flipInX"></h4>
                    </div>
                </div>

                <!-- Third-Slide -->
                <div class="item">
                    <img src="images/p3.jpeg" alt="" class="img-responsive" />
                    <div class="carousel-caption kb_caption kb_caption_center">
                        <h3 data-animation="animated flipInX">Get Everything Right</</h3>
                        <h4 data-animation="animated flipInX"> </h4>
                    </div>
                </div>

            </div>
			
            <!-- Left-Button -->
            <a class="left carousel-control kb_control_left" href="#kb" role="button" data-slide="prev">
				<span class="glyphicon glyphicon-menu-left" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>

            <!-- Right-Button -->
            <a class="right carousel-control kb_control_right" href="#kb" role="button" data-slide="next">
                <span class="glyphicon glyphicon-menu-right" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
			
        </div>
		<script src="js/custom.js"></script>
	</div>
<!--banner-->
	<!--content-->
		<div class="content">
			<!--banner-bottom-->
			<div class="banner-bottom">
				<div class="col-md-4 ban-grid">
					<div class="ban-left">
                                            <h4><a href="questions.php">Ask Questions</a></h4>
						<p>The facility to ask difficult questions</p>
					</div>
					<div class="ban-right">
						<i class="glyphicon glyphicon-facetime-video"> </i>
					</div>
					<div class="clearfix"></div>
				</div>
				<div class="col-md-4 ban-grid">
					<div class="ban-left">
                                            <h4><a href="#">Library</h4></a>
						<p>A library contains large amount of books</p>
					</div>
					<div class="ban-right">
						<i class="glyphicon glyphicon-book"> </i>
					</div>
					<div class="clearfix"></div>
				</div>
				
				<div class="clearfix"></div>
			</div>
			<!--banner-bottom-->
			<!--welcome-->
			<div class="welcome-w3">
				<div class="container">
					<h2 class="tittle">Welcome To Moon school </h2>
					<div class="wel-grids">
						<div class="col-md-4 wel-grid">
							<div class="port-7 effect-2">
								<div class="image-box">
									<img src="images/studies.jpg" class="img-responsive" alt="Image-2">
								</div>
								<div class="text-desc">
									<h4>Studies</h4>
								</div>
							</div>
							<div class="port-7 effect-2">
								<div class="image-box">
									<img src="images/campus.jpg" class="img-responsive" alt="Image-2">
								</div>
								<div class="text-desc">
									<h4>Campus</h4>
								</div>
							</div>
						</div>
						<div class="col-md-4 wel-grid">
							<img src="images/ART1.jpg"  class="img-responsive" alt="Image-2">
							<div class="text-grid">
								<h4>Our Student</h4>
							</div>
						</div>
						<div class="col-md-4 wel-grid">
							<div class="port-7 effect-2">
								<div class="image-box">
									<img src="images/education.jpg" class="img-responsive" alt="Image-2">
								</div>
								<div class="text-desc">
									<h4>Education</h4>
								</div>
							</div>
							<div class="port-7 effect-2">
								<div class="image-box">
									<img src="images/lab.jpg" class="img-responsive" alt="Image-2">
								</div>
								<div class="text-desc">
									<h4>Computer Lab</h4>
								</div>
							</div>
						</div>
						<div class="clearfix"></div>
					</div>
				</div>
			</div>
			<!--welcome-->
			<!--student-->
			<div class="student-w3ls">
				<div class="container">
					<h3 class="tittle"> Our Students</h3>
					<div class="student-grids">
						<div class="col-md-6 student-grid">
                                                            <h4>This is something you should know about our Student</h4>
                                                                <p>The students who have studied here are right now all have achieved something great in their career.</p>
								<p>All the faculties are always being there for student to motivate student in order to achieve their goal.</p>
								<ul class="grid-part">
									<li><i class="glyphicon glyphicon-ok-sign"> </i>Senior students are helpful for junior student.</li>
									<li><i class="glyphicon glyphicon-ok-sign"> </i>They shares their ideas and suggestion.</li>
									<li><i class="glyphicon glyphicon-ok-sign"> </i>No partiality between students at all.</li>
								</ul>

						</div>
						<div class="col-md-6 student-grid">
							<img src="images/about.jpg" class="img-responsive" alt="Image-2">
						</div>
						<div class="clearfix"></div>
					</div>
				</div>
			</div>
			<!--student-->
			<!--testimonials-->
				<div class="testimonials-w3">
					<div class="container">
					<h3 class="tittle2">Testimonials</h3>
						<div class="test-grid">
							<img src="images/quote.png" alt=/>
						<h5>Arise,Awake and stop not till the goal is reachead..</h5>
						<p><i>~Swami vivekananda</i></p>
						</div>
					</div>
				</div>
			<!--testimonials-->
			<!--news-->
				<div class="new-w3agile">
					<div class="container">
						<div class="new-grids">
							<div class="col-md-4 new-left">
								<h3 class="tittle1"> Notice</h3>
								<?php foreach($not_sel as $not)
                                                                {
                                                                    ?>
                                                                <div class="new-top">
                                                                    <h5>Date: <?php echo $not->date;?></h5>
									<p><?php echo $not->title;?></p>
                                                                        <?php echo $not->msg;?>
								</div>
                                                                <br>
                                                                <?php } ?>
							</div>
							<div class="col-md-8 new-left">
								<h3 class="tittle1">Fees</h3>
								<?php foreach($not_sel as $not)
                                                                {
                                                                    ?>
                                                                <div class="new-top">
                                                                    <h5>Date: <?php echo $not->date;?></h5>
									<p><?php echo $not->title;?></p>
                                                                        <?php echo $not->msg;?>
								</div>
                                                                <br>
                                                                <?php } ?>
							</div>
							<div class="col-md-12 new-right">
								<h3 class="tittle1"> Events</h3>
                                                                <hr>
                                                                    <?php foreach($eve_sel as $eve)
                                                                    {
                                                                        
                                                                    
                                                                    ?>
                                                                
                                                                             
                                                                            <div class="new-bottom-left">
                                                                                <img src="../Faculty/image/<?php echo $eve->photo; ?>" class="img-responsive" alt="">
                                                                            </div>
										<div class="new-bottom-right">
										<h5><?php echo $eve->title; ?></h5>
										<p><?php echo $eve->msg; ?></p>
										</div>
										<div class="clearfix"></div>
                                                                                
                                                                         <hr>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                        </div>
								
						</div>
					</div>
				</div>
			<!--news-->
		</div>
		<!--content-->
		<!--footer-->
			<?php include './inc/footer.php'; ?>
			<!---copy--->


				
</body>
</html>
