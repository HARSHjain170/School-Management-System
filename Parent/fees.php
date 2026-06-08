<!DOCTYPE html>
<html>
<?php include './inc/head-jsfiles.php'; ?>
<body>
	<!--header-->
		<?php include './inc/header.php'; ?>
	<!--header-->
		<div class="banner-w3agile">
			<div class="container">
                            <h3><span>Fees</span></h3>
			</div>
		</div>
		<!--content-->
		<div class="content">
			<!--about-->
			<div class="about-w3">
				<div class="container">
					<h2 class="tittle">Fees Pay</h2>
					 
					<div class="about-grids">
				<div class="col-md-12 about-grid">
					<div class="input-group input-group-lg">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-user red"><lable>Studentname</lable></i></span>
                        <input type="text" class="form-control" placeholder="StudentName" name="name" required>
                    </div>
					<div class="input-group input-group-lg">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-user red"><lable>CardNo</lable></i></span>
                        <input type="text" class="form-control" placeholder="cardNo" name="no" required>
                    </div>					
					<div class="input-group input-group-lg">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-user red"><lable>CVV</lable></i></span>
                        <input type="text" class="form-control" placeholder="CVV" name="no" required>
                    </div>
					<div class="input-group input-group-lg">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-user red"><lable>expiryDate</lable></i></span>
                        <input type="date" class="form-control" placeholder="EXP" name="EXP" required>
                    </div>
					
					
					
                    <div class="row">
                        <p class="left col-md-12">
                            <button type="submit" class="btn btn-primary" name="submit">submit</button>
                        </p>
                       
                    </div>
               
            </form>
						 	<ul class="grid-part">
								<li><i class="glyphicon glyphicon-ok-sign"> </i>Best education in whole university.</li>
								<li><i class="glyphicon glyphicon-ok-sign"> </i>Large Number of Computers and Contains Latest Technology.</li>
								<li><i class="glyphicon glyphicon-ok-sign"> </i>Provide User friendly environment.</li>
							</ul>
						 </div>
						
						<div class="clearfix"></div>
					</div>
				</div>
			</div>
					<!--footer-->
			<?php include './inc/footer.php'; ?>
			<!---copy--->

<footer class="row">
        <p class="col-md-9 col-sm-9 col-xs-12 copyright">&copy; <a href="#" target="_blank">Moon school </a> 2023</p>
        <p class="col-md-3 col-sm-3 col-xs-12 powered-by">Supported by: <a
                href="#">Moon school</a></p>
    </footer>
</body>
</html>