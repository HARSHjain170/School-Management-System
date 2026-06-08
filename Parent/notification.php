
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
                            <h3><span>Notification</span></h3>
			</div>
		</div>
		<!--content-->
		<div class="content">
			<!--typography-page -->
				<div class="typo-w3">
					<div class="bs-docs-example">
                                            <div class="container">
                                                
                                                <table class="table">
                                                    <caption><h3 class="tittle1">Notification of Notices</h3></caption>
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
                                        <div class="bs-docs-example">
                                            <div class="container">
                                                <table class="table">
                                                    <caption><h3 class="tittle1">Notification of Events</h3></caption>
                                                        <thead>
                                                                <tr>
                                                                        <th>Title</th>
                                                                        <th>Description</th>
                                                                        <th>Photo</th>
                                                                        <th>Date</th>
                                                                </tr>
                                                        </thead>

                                                        <tbody>
                                                            <?php
                                                            foreach($eve_sel as $event)
                                                            {
                                                            ?>
                                                                <tr>		
                                                                        <td><?php echo $event->title;?></td>
                                                                        <td><?php echo $event->msg;?></td>
                                                                        <td><img height="100" width="100" src="../Faculty/image/<?php echo $event->photo; ?>"</td>
                                                                        <td><?php echo $event->date;?></td>
                                                                </tr>
                                                            <?php
                                                            }?>
                                                        </tbody>
                                                </table>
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
