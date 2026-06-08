<?php

include './conn.php';
//session_start();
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
            <a class="navbar-brand" href="index.php"> <img alt="LCCA logo" src="php-version/image/logo1.png" class="hidden-xs"/>
                <span>Moon school</span></a>

            <!-- user dropdown starts -->
            <div class="btn-group pull-right">
                <button class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                    <i class="glyphicon glyphicon-user"></i><span class="hidden-sm hidden-xs">  
                        <!--<?php echo  $_SESSION['user'];?>-->
                    </span>
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                    
                    
                    <li><a href="login.php">Logout</a>
                    </li>
                </ul>
            </div>
            <!-- user dropdown ends -->

            <!-- theme selector starts -->
           
            <!-- theme selector ends -->
            
        </div>
    </div>
    <!-- topbar ends -->
    </body>
</html> 
    
   
