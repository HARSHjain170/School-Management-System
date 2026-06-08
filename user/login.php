<?php
	include('./connection.php');
	session_start();
	if(isset($_REQUEST['login']))
	{
            
		$unm=$_REQUEST['unm'];
		$pass=$_REQUEST['pass'];
		
		$sql="select * from user_login (unm,pass) VALUES('$unm','$pass')";
		
			?>
            <script>
				alert('Welcome <?php echo $unm; ?>');
				window.location="index1.php";
			</script>
            <?php
		}
		else
		{
			?>
                        <script> alert("Please Login with Valid Username And Password"); </script>
                        <?php
		}
	
?>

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
                background-image: url("images/new1.jpg");
                
                
            }
            </style>
     </head>

<body>
<div class="ch-container">
    <div class="row">
        
    <div class="row" fontcolor="white">
        <div class="col-md-12 center login-header white">
            <h2>Welcome to Moon School</h2>
            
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
