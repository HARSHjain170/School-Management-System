
<?php
	include('./connection.php');
	
	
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
                background-image: url("../images/new1.jpg");
            }
            .mar
            {
                
                margin-left:500;
            }
            </style>
            
    </head>

<body>
<div class="ch-container">
    <div class="row">
        
    <div class="row">
        <div class="col-md-12 center login-header" >
            <h2>Enter Your Details</h2>
        </div>
        <!--/span-->
    </div><!--/row-->

    <div class="row">
        <div class="box-content col-md-5 center">
                <form class="form-horizontal blue" role="form" enctype="multipart/form-data" method="post">
                    <div class="box-content">
                    <div  class="form-group">
                       
                        <label for="exampleInputName1">Name</label>
                        <input type="text" class="form-control" id="exampleInputName1" placeholder="Enter Name" name="name">
                       
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1" >Email</label>
                        <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Enter email" name="email">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputContact1">Contact</label>
                        <input type="text" class="form-control" id="exampleInputContact1" placeholder="Enter Contact" name="contact">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputDOB1">Date of Birth</label>
                        <input type="date" class="form-control" placeholder="Enter Date of Birth" name="date">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEnrollment">Enrollment Number</label>
                        <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Enrollment Number" name="en_no">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Address</label>
                        <textarea class="form-control" id="exampleInputAddress1" placeholder="Enter Address" name="address"></textarea>
                    </div>
                    <div class="form-group">
                       
                        <label for="exampleInputCity1">City</label>
                        <input type="text" class="form-control" id="exampleInputCity1" placeholder="Enter City" name="city">
                       
                    </div>
                    <div class="form-group">
                       
                        <label for="exampleInputState1">State</label>
                        <input type="text" class="form-control" id="exampleInputState1" placeholder="Enter State" name="state">
                       
                    </div>
                    <div class="control-group">
                    <label class="control-label" for="selectError">Select Semester</label>

                    
                    <br/>
                </div>
                    
                    <div class="form-group" align="center">
                        <label for="exampleInputFile">Upload Profile Picture</label>
                        <input type="file" name="photo">

                       <!-- <p class="help-block">Example block-level help text here.</p> -->
                    </div>
                     <div class="form-group">
                        <label for="exampleInputAbout">About</label>
                        <textarea class="form-control" id="exampleInputAbout" placeholder="About Yourself" name="about"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="exampleInputPassword1">Password</label>
                        <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Enter Password" name="pass">
                    </div>
                     <div class="form-group">
                        <label for="exampleInputPassword2">Re-Enter Password</label>
                        <input type="password" class="form-control" id="exampleInputPassword2" placeholder="Re-Enter Password">
                    </div>
                    
                   
                    <div class="row">
                        <div class="left col-lg-6">
                            <button type="submit" class="btn btn-info" name="stu_submit">Submit</button>
                        </div>
                        <div class="left col-lg-6">
                            <button type="reset" class="btn btn-info">Reset</button>    
                        </div>   
                    </div>
                    
                </form>

            </div>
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
