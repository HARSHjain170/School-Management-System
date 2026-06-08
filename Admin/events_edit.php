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
            <a href="events.php">Events</a>
        </li>
    </ul>
</div>

            <!-- mid content starts here -->
   <div class="row">
    <div class="box col-md-12">
            <div class="box-content">
                <!-- put your content here -->
                <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-edit"></i> Add Events</h2>

                <div class="box-icon">
                    <a href="#" class="btn btn-setting btn-round btn-default"><i
                            class="glyphicon glyphicon-cog"></i></a>
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i
                            class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i
                            class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content">
                <form role="form" enctype="multipart/form-data" method="post">
                    <div  class="form-group">
                       
                        <label for="exampleInputTitle">Title</label>
                        <input type="text" class="form-control" id="exampleInputName1" placeholder="Enter Title" name=title value="<?php echo $e1->title;?>">
                       
                    </div>
                     <div class="form-group">
                        <label for="exampleInputMessage">Message</label>
                        <textarea class="form-control" id="exampleInputMessage" placeholder="Enter Message" name="msg"><?php echo $e1->msg;?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputDate">Enter Date</label>
                        <input type="date" class="form-control" id="exampleInputDate" placeholder="Enter Date" name="date" value="<?php echo $e1->date;?>">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputImage">Upload Image</label>
                        <input type="file" name="photo" >

                       <!-- <p class="help-block">Example block-level help text here.</p> -->
                    </div>
                    <div class="form-group">
                        <label for="exampleInputStatus"> Status</label>
                        <label class="radio-inline">
                            <input type="radio" name="inlineRadioOptions" id="inlineRadio1" value="enable"> Enable
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="inlineRadioOptions" id="inlineRadio2" value="disable"> Disable
                        </label>
                    </div>  
                    <div class="row">
                        <div class=" box col-lg-12">
                            <button type="submit" class="btn btn-default" name="event_add">Add</button>
                            <button type="reset" class="btn btn-default">Reset</button>    
                        </div>
                    </div>
                    
                </form>

            </div>
        
                <!-- Content Ends here -->
            </div>
        </div>
    </div>
</div>
            <!-- mid content ends here -->
</div><!--/row-->



    <!-- content ends -->
    </div><!--/#content.col-md-0-->
</div><!--/fluid-row-->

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
<br><br><hr><!--/.fluid-container-->
<!-- footer Starts here -->
<?php include './footer.php'; ?>
<!-- Footer starts here -->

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
