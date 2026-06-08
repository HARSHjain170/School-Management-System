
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
		<?php include './inc/header.php'; ?>
	<!--header-->
		<div class="banner-w3agile">
			<div class="container">
                            <h3><span>Add Question</span></h3>
			</div>
		</div>
		<!--content-->
		<div class="content">
			<!--typography-page -->
				<div class="typo-w3">
                                        <div class="row">
                                            <div class="box col-md-12">
                                                    <div class="box-content">
                                                        <!-- put your content here -->
                                                        <div class="box-inner">
                                                    <div class="box-header well" data-original-title="">
                                                        <h3 align="center"><i class="glyphicon"></i><a href="../questions.php">Add Question</a></h3>

                                                        
                                                    </div>
                                                    <div class="box-content">
                                                        <form role="form" method="post">
                                                             <div class="form-group">
                                                                <label for="exampleInputDesc">Question Description</label>
                                                                <textarea class="form-control" id="exampleInputDesc" placeholder="Enter Description" name="des"></textarea>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="exampleInputDate">Enter Date</label>
                                                                <input type="date" class="form-control" id="exampleInputDate" placeholder="Enter Date" name="date">
                                                            </div>

                                                            <div class="row">
                                                                <div class=" box col-lg-12">
                                                                    <button type="submit" class="btn btn-success green" name="que_add">Add</button>
                                                                    <button type="reset" class="btn btn-success green">Reset</button>    
                                                                </div>
                                                            </div>

                                                        </form>

                                                    </div>

                                                        <!-- Content Ends here -->
                                                    </div>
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
