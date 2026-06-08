<?php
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
                       
                        <label for="exampleInputName1">Name</label>
                        <input type="text" class="form-control" placeholder="Enter Name" name="name">
                       
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Email</label>
                        <input type="email" class="form-control" placeholder="Enter email" name="email"> 
                    </div>
                    <div class="form-group">
                        <label for="exampleInputContact1">Contact</label>
                        <input type="text" class="form-control" placeholder="Enter Contact" name="contact">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputDOB1">Date of Birth</label>
                        <input type="date" class="form-control" name="date" placeholder="Enter Date of Birth">
                    </div>
                <div class="control-group">
                    <label class="control-label" for="selectQualification1">Qualification</label>
                    <br/>    
                </div>
                   <div class="checkbox">
                    <label>
                        <input type="checkbox" name="qual[]" value="bca">
                        B.Ed
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="bsc.it">
                        MCOM
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="b.tech">
                        B.TECH
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="mca">
                        BSc
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="msc.it">
                        Graduated
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="m.tech">
                        AI
                    </label>
					 <label>
                        <input type="checkbox" name="qual[]" value="m.tech">
                        DATA ANALYST
                    </label>
					 <label>
                        <input type="checkbox" name="qual[]" value="m.tech">
                        M.C.A
                    </label>
                </div>
                    <div class="form-group">
                        <label for="exampleInputAddress1">Address</label>
                        <textarea class="form-control" placeholder="Enter Address" name="address"></textarea>
                    </div>
                    <div class="form-group">
                       
                        <label for="exampleInputCity1">City</label>
                        <input type="text" class="form-control" placeholder="Enter City" name="city">
                       
                    </div>
                    <div class="form-group">
                       
                        <label for="exampleInputState1">State</label>
                        <input type="text" class="form-control" placeholder="Enter State" name="state">
                       
                    </div>
                    
                   
                    <div class="control-group">
                        <label class="control-label" for="selectSkills1">Skills</label>     
                </div>
                   <div class="checkbox">
                    <label>
                        <input type="checkbox" name="skl[]" value="c">
                        C Language
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="c++">
                        C++
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="html">
                        HTML
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="javascript">
                        JAVASCRIPT
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="java">
                        JAVA
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="php">
                        PHP
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value=".net">
                        MICROSOFT .NET
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="android">
                        ANDROID
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="python">
                        PYTHON
                    </label>
                   </div><br>
                     <div class="form-group">
                        <label for="exampleInputFile">Upload Profile Picture</label>
                        <input type="file" name="photo">

                       <!-- <p class="help-block">Example block-level help text here.</p> -->
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1">Password</label>
                        <input type="password" class="form-control" placeholder="Password" name="password">
                    </div>
                     <div class="form-group">
                        <label for="exampleInputPassword2">Re-Enter Password</label>
                        <input type="password" class="form-control" id="exampleInputPassword2" placeholder="Re-Enter Password">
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
                    <div class="checkbox">
                        <label>
                            <input type="checkbox"> Check me out
                        </label>
                    </div>
                    <div class="row">
                        <div class=" box col-lg-1">
                            <button type="submit" class="btn btn-default" name="fac_submit">Submit</button>
                        </div>
                        <div class=" box col-lg-2">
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
</div><!--/row-->


    <!-- content ends -->
    </div><!--/#content.col-md-0-->
</div><!--/fluid-row-->

<hr>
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
