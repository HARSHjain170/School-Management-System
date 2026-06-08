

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
                            <h3><span>Questions</span></h3>
			</div>
		</div>
		<!--content-->
		<div class="content">
			<!--typography-page -->
                        
                         
                        
                    <div class="container">    
                        <div class="typo-w3">
                            <div class="box-header" data-original-title="">
                                
                                <h2 align="right"><a href="add_question.php" class="btn btn-info btn-setting">Click Here to Add New Question</a></h2>
                               
                            </div>
                            <br>
                            <h2 align="center"><u>List of Questions</u></h2>
                       
                    
                        
                            <table class="table">
                                <?php
                                                    foreach($join as $join_que)
                                                    {
                                                    ?>
                                
                                
                                <tr>
                                    
                                    <td><h2 id="h2.-bootstrap-heading"><?php echo $join_que->des;?><a class="anchorjs-link" href="#h2.-bootstrap-heading"><span class="anchorjs-icon"></span></a></h2></td>
                                    
				</tr>
                                                    
                                <tr>
                                    <td class="well">
					<?php echo $join_que->ans_des; ?>
                                    </td>
                                    
                                </tr>
                                <br/>
                                <?php 
                                
                                                    }
                                                    ?>
                            </table>
                       
                        </div>
                        </div>
		<!--content-->

		<!--footer-->
			<?php include './inc/footer.php'; ?>
			<!---copy--->


				
</body>
</html>
