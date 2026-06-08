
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
            .outlist
            {
                margin-left: 50px;
            }
            .innerlist
            {
                margin-left: 300px;
            }
            .sem
            {
                margin-left: 200px;
                font-size: 16px;
            }

        </style>
    </head>
<body>
-	<!--header-->
		<?php include './inc/header.php'; ?>
                <?php include "./login-reg/lmn_controller.php"; ?>
	<!--header-->
		<div class="banner-w3agile">
			<div class="container">
                            <h3><span>List of Materials</span></h3>
			</div>
		</div>
		<!--content-->
		<div class="content">
			<!--typography-page -->
				<div class="typo-w3">
                                    <ul>
                                        <li class="outlist"><h3>List of Materials to Download</h3></li><br>
                                            <ul type="disc">
                                                <li class="sem">Semester 1</li><br>
                                                    <ul>
                                                        <?php
                                                            foreach($mat_sel_sem1 as $mat1)
                                                            {
                                                        ?>
                                                        <li type="circle" class="innerlist"><a href="download/download1.php?mat=<?php echo $mat1->file; ?>"><?php echo $mat1->file;   ?></a></li>

                                                        <?php
                                                            }
                                                        ?>
                                                    </ul><br><br>
                                                <li class="sem">Semester 2</li><br>
                                                    <ul>
                                                        <?php
                                                            foreach($mat_sel_sem2 as $mat2)
                                                            {
                                                        ?>
                                                        <li type="circle" class="innerlist"><a href="download/download1.php?mat=<?php echo $mat2->file; ?>"><?php echo $mat2->file;   ?></a></li>

                                                        <?php
                                                            }
                                                        ?>
                                                    </ul><br><br>
                                                

                                                
                                                    
                                            </ul>   
                                    </ul>    
				</div>
			<!-- //typography-page -->

		</div>
		<!--content-->

		<!--footer-->
			<?php include './inc/footer.php'; ?>
			<!---copy--->


				
</body>
</html>
