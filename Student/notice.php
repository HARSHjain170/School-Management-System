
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
    
    <head>
        <style type="text/css">
            
            #font-me
            {
                font:50px;
            }
            table
            {
                font-size: 22px;
                font-family: cursive;
                font-style:initial;
            }
            
        </style>     
    </head>
<body>
	<!--header-->
		<?php include './inc/header.php'; ?>
	<!--header-->
		<div class="banner-w3agile">
			<div class="container">
                            <h3><span>Notice</span></h3>
			</div>
		</div>
		<!--content-->
		<div class="content">
                    <div class="container">
			<!--typography-page -->
				<div class="typo-w3">
					<div class="bs-docs-example">
                                            <table class="table" id="font-me">
								<thead>
									<tr>
										<th>Title</th>
										<th>Description</th>
										<th>Date</th>
									</tr>
								</thead>
                                                            
                                                                <tbody>
                                                                    <?php
                                                                    foreach($not_sel as $notice)
                                                                    {
                                                                    ?>
									<tr>		
										<td><?php echo $notice->title;?></td>
										<td><?php echo $notice->msg;?></td>
										<td><?php echo $notice->date;?></td>
									</tr>
                                                                    <?php
                                                                    }?>
								</tbody>
							</table>
						</div>
				</div>
			<!-- //typography-page -->
                    </div>        
		</div>
               
		<!--content-->

		<!--footer-->
			<?php include './inc/footer.php'; ?>
			<!---copy--->


				
</body>
</html>
