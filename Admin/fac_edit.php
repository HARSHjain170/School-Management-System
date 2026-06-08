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
            <a href="fac_edit.php">Faculty Edit</a>
        </li>
    </ul>
</div>

<div class="row">
    <div class="box col-md-12">
            <div class="box-content">
                <!-- put your content here -->
                <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-edit"></i>Faculty Edit</h2>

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
                        <input type="text" class="form-control" placeholder="Enter Name" name="name" value="<?php echo $res1->name;?>">
                       
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Email</label>
                        <input type="email" class="form-control" placeholder="Enter email" name="email" value="<?php echo $res1->email;?>"> 
                    </div>
                    <div class="form-group">
                        <label for="exampleInputContact1">Contact</label>
                        <input type="text" class="form-control" placeholder="Enter Contact" name="contact" value="<?php echo $res1->contact;?>">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputDOB1">Date of Birth</label>
                        <input type="date" class="form-control" name="date" placeholder="Enter Date of Birth" value="<?php echo $res1->date;?>">
                    </div>
                <div class="control-group">
                    <label class="control-label" for="selectQualification1">Qualification</label>
                    <br/>    
                </div>
                   <div class="checkbox">
					<label>
                        <input type="checkbox" name="qual[]" value="bca" <?php if(in_array("bca",$qual)) echo "checked"; ?>>
                        B.Ed
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="bsc.it" <?php if(in_array("bsc.it",$qual)) echo "checked"; ?>>
                        Gredguate 
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="b.tech" <?php if(in_array("b.tech",$qual1)) echo "checked"; ?>>
                        B.TECH
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="mca" <?php if(in_array("mca",$qual1)) echo "checked"; ?>>
                        M.Tech
                    </label>
                    <label>
                        <input type="checkbox" name="qual[]" value="msc.it" <?php if(in_array("msc.it",$qual1)) echo "checked"; ?>>
                         Under Gredguate 
                    </label>
                </div>
                    <div class="form-group">
                        <label for="exampleInputAddress1">Address</label>
                        <textarea class="form-control" placeholder="Enter Address" name="address"><?php echo $res1->address;?></textarea>
                    </div>
                    <div class="form-group">
                       
                        <label for="exampleInputCity1">City</label>
                        <input type="text" class="form-control" placeholder="Enter City" name="city" value="<?php echo $res1->city;?>">
                       
                    </div>
                    <div class="form-group">
                       
                        <label for="exampleInputState1">State</label>
                        <input type="text" class="form-control" placeholder="Enter State" name="state" value="<?php echo $res1->state;?>">
                       
                    </div>
                    
                   
                    <div class="control-group">
                        <label class="control-label" for="selectSkills1">Skills</label>     
                </div>
                   <div class="checkbox">
                    <label>
                        <input type="checkbox" name="skl[]" value="c" <?php if(in_array("c",$aa)) echo "checked"; ?>>
                        C Language
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="c++" <?php if(in_array("c++",$aa))echo "checked";?>>
                        C++
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="html" <?php if(in_array("html",$aa)) echo "checked";?>>
                        HTML
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="javascript" <?php if(in_array("javascript",$aa)) echo "checked";?> >
                        JAVASCRIPT
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="java"<?php if(in_array("java",$aa)) echo "checked"; ?> >
                        JAVA
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="php"<?php if(in_array("php",$aa)) echo "checked"; ?>>
                        PHP
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value=".net"<?php if(in_array(".net",$aa)) echo "checked"; ?>>
                        MICROSOFT .NET
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="android" <?php if(in_array("android",$aa))echo "checked"; ?>>
                        ANDROID
                    </label>
                    <label>
                        <input type="checkbox" name="skl[]" value="python" <?php if(in_array("python",$aa))echo "checked"; ?>>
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
                        <input type="password" class="form-control" placeholder="Password" name="password" value="<?php echo $res1->password;?>">
                    </div>
                     <div class="form-group">
                        <label for="exampleInputPassword2">Re-Enter Password</label>
                        <input type="password" class="form-control" id="exampleInputPassword2" placeholder="Re-Enter Password" value="<?php echo $res1->password;?>">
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
                            <button type="submit" class="btn btn-default" name="fac_update">Update</button>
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
<!-- footer Starts here -->
<?php include './footer.php'; ?>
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
