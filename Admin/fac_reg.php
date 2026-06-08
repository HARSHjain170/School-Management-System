<?php
session_start();
if(!isset($_SESSION['user']))
{
    header('location:login.php');
}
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

        

        <div id="content" class="col-lg-10 col-sm-10">
            <!-- content starts -->
            

<div>
    <ul class="breadcrumb">
        <li>
            <a href="index.php">Home</a>
        </li>
        <li>
            <a href="#">Registration</a>
        </li>
        <li>
            <a href="fac_reg.php">Faculty Registration</a>
        </li>
    </ul>
</div>

<div class="row">
    <div class="box col-md-12">
            <div class="box-content">
                <!-- put your content here -->
                <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-edit"></i>Faculty Registration</h2>

                
            </div>
            <div class="box-content">
                <form role="form" enctype="multipart/form-data" method="post">
                    <div  class="form-group">
                       
                        <label for="exampleInputName1">Name</label>
                        <input type="text" class="form-control" placeholder="Enter Name" name="name" required>
                        
                       
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Email</label>
                        <input type="email" class="form-control" placeholder="Enter email" name="email" required> 
                    </div>
                    <div class="form-group">
                        <label for="exampleInputContact1">Contact</label>
                        <input type="text" class="form-control" placeholder="Enter Contact" name="contact" required>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputDOB1">Date of Birth</label>
                        <input type="date" class="form-control" name="date" placeholder="Enter Date of Birth" required>
                    </div>
                <div class="control-group">
                    <label class="control-label" for="selectQualification1">Qualification</label>
                    <br/>    
                </div>
   <div class="checkbox" required>
                    <label>
                        <input type="checkbox" name="qual[]" value="gredguate">
                        B.Ed
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="b.ed">
                        MCOM
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="b.tech">
                        B.TECH
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="m.ed">
                        BSc
                    </label>
					 <label>
                        <input type="checkbox" name="qual[]" value="m.ed">
                        GRADUATED
                    </label>
					 <label>
                        <input type="checkbox" name="qual[]" value="m.ed">
                        AI
                    </label>
					 <label>
                        <input type="checkbox" name="qual[]" value="m.ed">
                        DATA ANALYSIT
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="under gredguate">
                        M.C.A
                    </label>

                </div>
                    <div class="form-group">
                        <label for="exampleInputAddress1">Address</label>
                        <textarea name="address" class="form-control" placeholder="Enter Address" required></textarea>
                    </div>
                    <div class="form-group">
                       
                        <label for="exampleInputCity1">City</label>
                        <input type="text" class="form-control" placeholder="Enter City" name="city" required>
                       
                    </div>
                    <div class="form-group">
                       
                        <label for="exampleInputState1">State</label>
                        <input type="text" class="form-control" placeholder="Enter State" name="state" required>
                       
                    </div>
                    
                   
                    <div class="control-group">
                        <label class="control-label" for="selectSkills1">Skills</label>     
                </div>
                  <div class="checkbox"required>
                    <label>
                        <input type="checkbox" name="skl[]" value="c">
                        
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="c++">
                        B.Ed
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="html">
                        MCOM
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="javascript">
                       B.TECH
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="java">
                        BSc
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="php">
                         AI
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value=".net">
                        DATA ANALYSIT
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="android">
                        M.C.A
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="python">
                        MATHS
                    </label>
                   </div><br>
                     <div class="form-group">
                        <label for="exampleInputFile">Upload Profile Picture</label>
                        <input type="file" name="photo" required>

                       <!-- <p class="help-block">Example block-level help text here.</p> -->
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1">Password</label>
                        <input type="password" class="form-control" placeholder="Password" name="password" required>
                    </div>
                     <div class="form-group">
                        <label for="exampleInputPassword2">Re-Enter Password</label>
                        <input type="password" class="form-control" id="exampleInputPassword2" placeholder="Re-Enter Password">
                    </div>
                      
                    
                    <div class="row">
                        <div class=" box col-lg-1">
                            <button type="submit" class="btn btn-info" name="fac_submit">Submit</button>
                        </div>
                        <div class=" box col-lg-2">
                            <button type="reset" class="btn btn-info">Reset</button>    
                        </div>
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


    
<!-- footer Starts here -->

<!-- Footer starts here -->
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
