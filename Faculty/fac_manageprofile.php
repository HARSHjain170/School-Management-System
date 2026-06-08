<?php
    session_start();
    include './head-part.php';
    include './header.php';
    include './sidebar.php';
    include 'lmn_controller.php';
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
    
</div>

<div class="row">
    <div class="box col-md-12">
            <div class="box-content">
                <!-- put your content here -->
                <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-edit"></i> Profile</h2>

                
            </div>
            <div class="box-content">
                <form role="form" enctype="multipart/form-data" method="post">
                    <div class="row">  
                    <div class="col-md-8">
                        <div  class="form-group">
                            <div class="col-md-3"><label for="exampleInputName1" align="right">Name</label>   </div>
                            <div class="col-md-9"><label for="exampleInputName1" class="blue">Priyanka Mehta</label>   </div>

                        </div><br><hr>
                        <div  class="form-group">
                            <div class="col-md-3"><label for="exampleInputName1" align="right">DoB</label>   </div>
                            <div class="col-md-9"><label for="exampleInputName1" class="blue">1990-01-01</label>   </div>

                        </div><br><hr>
                        <div  class="form-group">
                            <div class="col-md-3"><label for="exampleInputName1" align="right">Address</label>   </div>
                            <div class="col-md-9"><label for="exampleInputName1" class="blue">Jivraj Park Society, Opp Jivraj Mehta Hospital, Vejalpur. </label>   </div>

                        </div><br><hr>
                        <div  class="form-group">
                            <div class="col-md-3"><label for="exampleInputName1" align="right">Qualification</label>   </div>
                            <div class="col-md-9"><label for="exampleInputName1" class="blue">B.Tech <br> M.Tech <br></label>   </div>

                        </div><br><hr><hr>
                        <div  class="form-group">
                            <div class="col-md-3"><label for="exampleInputName1" align="right">Skills</label>   </div>
                            <div class="col-md-9"><label for="exampleInputName1" class="blue">C <br> C++ <br> HTML <br> JAVASCRIPT <br> JAVA <br> ASP.NET <br></label>   </div>

                        </div><br><hr>
                    </div>
                    <div class="col-md-4">
                        <div class="box-inner well center">
                            <img src="../Admin/image/FB_IMG_14356338813460310.jpg" height="300px" width="330px" />
                        </div><hr>
                        <div class="col-md-6">
                            <button type="submit" class="btn-lg btn-info" name="updt_img">Change Profile</button>
                        </div>
                        <div class="col-md-6">
                            <button type="submit" class="btn-lg btn-info" name="updt_info">Update Info</button>
                        </div>
                        
                    </div>
                    </div> 
                    <div class="row">
                        
                    </div>
                    
                </form>

            </div>
        
                <!-- Content Ends here -->
            </div>
        </div>
    </div>
</div>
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
