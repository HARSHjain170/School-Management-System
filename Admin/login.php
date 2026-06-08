    <?php
	include('./connection.php');
	session_start();
	if(isset($_REQUEST['login']))
	{
            
		$unm=$_REQUEST['unm'];
		$pass=$_REQUEST['pass'];
		
		$login="select * from login where unm='$unm' AND pass='$pass'";
		$res_in=$conn->query($login);
                $chk=$res_in->num_rows;
		if($chk==1)
                        {
			$_SESSION['user']=$unm;
			?>
            <script>
				alert('Welcome <?php echo $unm; ?>');
				window.location="index.php";
			</script>
            <?php
		}
		else
		{
			?>
                        <script> alert("Please Login with Valid Username And Password"); </script>
                        <?php
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
<?php

include './head-part.php';
?>
     <head>
        <style>
            body
            {
                background-image: url("image/pexels-photo-348323.jpg");
                
                
            }
            </style>
     </head>

<body>
<div class="ch-container">
    <div class="row">
        
    <div class="row">
        <div class="col-md-12 center login-header blue">
            <h2>Welcome to Moon school</h2>
            
        </div>
        <!--/span-->
    </div><!--/row-->

    <div class="row">
        <br>
        <div class="col-md-5 center login-box">
            <div class="alert alert-info">
                Please login with your Username and Password.
            </div>
            <br>
            <form class="form-horizontal" method="post">
                <fieldset>
                    <div class="input-group input-group-lg">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-user red"></i></span>
                        <input type="text" class="form-control" placeholder="Username" name="unm" required>
                    </div>
                    <div class="clearfix"></div><br>

                    <div class="input-group input-group-lg">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-lock red"></i></span>
                        <input type="password" class="form-control" placeholder="Password"name="pass" required>
                    </div>
                    <div class="clearfix"></div>
                    <div class="clearfix"></div>
                    <div class="row">
                      
                        
                    </div>    
                    <div class="clearfix"></div>
                    <br><br>
                    <div class="row">
                        <p class="left col-md-12">
                            <button type="submit" class="btn btn-primary" name="login">Login</button>
                        </p>
                       
                    </div>
                </fieldset>
            </form>
        </div>
        <!--/span-->
    </div><!--/row-->
</div><!--/fluid-row-->

</div><!--/.fluid-container-->

<!-- external javascript -->

<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

<!-- library for cookie management -->
<script src="js/jquery.cookie.js"></script>
<!-- calender plugin -->
<script src='bower_components/moment/min/moment.min.js'></script>
<script src='bower_components/fullcalendar/dist/fullcalendar.min.js'></script>
<!-- data table plugin -->
<script src='js/jquery.dataTables.min.js'></script>

<!-- select or dropdown enhancer -->
<script src="bower_components/chosen/chosen.jquery.min.js"></script>
<!-- plugin for gallery image view -->
<script src="bower_components/colorbox/jquery.colorbox-min.js"></script>
<!-- notification plugin -->
<script src="js/jquery.noty.js"></script>
<!-- library for making tables responsive -->
<script src="bower_components/responsive-tables/responsive-tables.js"></script>
<!-- tour plugin -->
<script src="bower_components/bootstrap-tour/build/js/bootstrap-tour.min.js"></script>
<!-- star rating plugin -->
<script src="js/jquery.raty.min.js"></script>
<!-- for iOS style toggle switch -->
<script src="js/jquery.iphone.toggle.js"></script>
<!-- autogrowing textarea plugin -->
<script src="js/jquery.autogrow-textarea.js"></script>
<!-- multiple file upload plugin -->
<script src="js/jquery.uploadify-3.1.min.js"></script>
<!-- history.js for cross-browser state change on ajax -->
<script src="js/jquery.history.js"></script>
<!-- application script for Charisma demo -->
<script src="js/charisma.js"></script>


</body>
</html>
