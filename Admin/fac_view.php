<?php
ob_start();
session_start();
if(!isset($_SESSION['user']))
{
    header('location:login.php');
}
    include './head-part.php';
    include './header.php';
    include './sidebar.php'; 
    include './lmn_controller.php';
?>
<!DOCTYPE html>
<html lang="en">
<body>
   
<div class="ch-container">
    <div class="row">
        
        <!-- left menu starts -->
        
        <!--/span-->
        <!-- left menu ends -->

        <noscript>
            <div class="alert alert-block col-md-12">
                <h4 class="alert-heading">Warning!</h4>

                <p>You need to have <a href="http://en.wikipedia.org/wiki/JavaScript" target="_blank">JavaScript</a>
                    enabled to use this site.</p>
            </div>
        </noscript>

        <div id="content" class="col-lg-10 col-sm-10">
            <!-- content starts -->
            

<div>
    <ul class="breadcrumb">
        <li>
            <a href="index.php">Home</a>
        </li>
        <li>
            <a href="#">Manage Profile</a>
        </li>
        <li>
            <a href="fac_view.php">Faculty</a>
        </li>
    </ul>
</div>

            <div class="row">
    
    <div class="box col-md-12">
    <div class="box-inner">
    <div class="box-header well" data-original-title="">
        <h2><i class="glyphicon glyphicon-user"></i> Faculty Table</h2>

        <div class="box-icon">
            <a href="#" class="btn btn-setting btn-round btn-default"><i class="glyphicon glyphicon-cog"></i></a>
            <a href="#" class="btn btn-minimize btn-round btn-default"><i
                    class="glyphicon glyphicon-chevron-up"></i></a>
            <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
        </div>
    </div>
    <div class="box-content">
            <div class="alert alert-info">For view more data of faculty <a href="fac_view2.php" target="_blank">Click here</a></div>
    <table class="table table-striped table-bordered bootstrap-datatable datatable responsive">
    <thead>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Qualification</th>
       
        <th>Skills</th>
        <th>Profile</th>
      
        <!--<th>Status</th> -->
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    
        <?php
        foreach($fac_sel as $r)
        {
            
            ?>
    <tr>
        <td class="center"><?php echo $r->fid; ?></td>
        <td class="center"><?php echo $r->name; ?></td>
        <td class="center"><?php echo $r->email;  ?></td>
        <td class="center"><?php echo $r->contact;  ?></td>
        <td class="center"><?php echo $r->qual; ?></td>
       
        <td class="center"><?php echo $r->skills; ?></td>
        <td class="center"><img src="image/<?php echo $r->photo; ?>" height="50" width="50"></td>        
        
        
     <!-- <td class="center">
           <span class="label-success label label-default"></span> 
        </td>
     -->
        <td class="center">
            <a class="btn btn-info" href="fac_edit.php?feid=<?php echo $r->fid; ?>" >
                <i class="glyphicon glyphicon-edit icon-white"></i>
                Edit
            </a>
            <a class="btn btn-danger" href="fac_view.php?delid=<?php echo $r->fid;?>">
                <i class="glyphicon glyphicon-trash icon-white"></i>
                Delete
            </a>
            <a class="btn btn-success" href="fac_view.php?fid=<?php echo $r->fid;?>">
                <i class="glyphicon glyphicon-zoom-in icon-white"></i>
                <?php
                echo $r->status;?>
            </a>
        </td>
        </tr>
         <?php
            
        }
        
        
        ?>
    
    </tbody>
    </table>
    </div>
    </div>
    </div>

</div><!--/row-->



    <!-- content ends -->
    </div><!--/#content.col-md-0-->
</div><!--/fluid-row-->
<hr>
<?php

include './footer.php';
?>

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <h3>Settings</h3>
                </div>
                <div class="modal-body">
                    <p>Here settings can be configured...</p>
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-default" data-dismiss="modal">Close</a>
                    <a href="#" class="btn btn-primary" data-dismiss="modal">Save changes</a>
                </div>
            </div>
        </div>
    </div>
</div><!--/.fluid-container-->
<!--Footer Starts Here -->

<!--Footer Ends Here -->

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
