<?php
//session_start();
include './conn.php';
?>
<html>
    <body>
     <!-- topbar starts -->
    <div class="navbar navbar-default" role="navigation">

        <div class="navbar-inner">
            <button type="button" class="navbar-toggle pull-left animated flip">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.php"> <img alt="LCCA logo" src="php-version/img/logo_anand.png" class="hidden-xs"/>
                <span>Moon School</span></a>

            <!-- user dropdown starts -->
            <div class="btn-group pull-right">
                <button class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                    <i class="glyphicon glyphicon-user"></i><span class="hidden-sm hidden-xs">  <?php echo $_SESSION['user'];?></span>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                    <li><a href="fac_manageprofile.php">Profile</a></li>
                    <li class="divider"></li>
                    <li><a href="login.php">Logout</a></li>
                </ul>
            </div>
            <!-- user dropdown ends -->

            <!-- theme selector starts -->
            <div class="btn-group pull-right theme-container animated tada">
                <button class="btn btn-default">
                    <i class="glyphicon glyphicon-envelope"></i><span
                        class="hidden-sm hidden-xs"></span>
                    <span class="caret"></span>
                   
                </button>
                
                
            </div>
            
            
             
        </div>
    </div>
    <!-- topbar ends -->
    </body>
</html> 
    
   
