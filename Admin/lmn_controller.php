<?php

include './lmn_model.php';
$obj= new lmn_model;


//--Selection Area 

        //select for faculty table ||
        $fac_sel=$obj->select($con,'fac_reg');

        //select for student table ||
        $stu_sel=$obj->select($con,'stu_reg');
	
		//select for parent table ||
        $par_sel=$obj->select($con,'par_reg');
		
	
       
	   //select for notice table ||
        $not_sel=$obj->select($con,'notice');
        
        //select for material table ||
        $mat_sel=$obj->select($con,'material');

        //select for event table ||
        $eve_sel=$obj->select($con,'event');

        //select for feedback table ||
        $fb_sel=$obj->select($con,'feedback');

        //select for question table ||
        $que_sel=$obj->select($con,'question');
        
        //select for gallery table ||
        $gal_sel=$obj->select($con,'gallery');
        
        

       
        
       

//--Insert for Faculty
if(isset($_REQUEST['fac_submit']))
{
    $name=$_REQUEST['name'];
    $email=$_REQUEST['email'];
    $contact=$_REQUEST['contact'];
    $date=$_REQUEST['date'];
    $qual1=$_REQUEST['qual'];
    $address=$_REQUEST['address'];
    $city=$_REQUEST['city'];
    $state=$_REQUEST['state'];
    $skl1=$_REQUEST['skl'];
    $password=$_REQUEST['password'];
    $qual=  implode(',', $qual1);
    $skl=  implode(',', $skl1);
    
    $photo=$_FILES['photo']['name'];
    $size=$_FILES['photo']['size'];
    $type=$_FILES['photo']['type'];
    $error=$_FILES['photo']['error'];
    $tmp=$_FILES['photo']['tmp_name'];
	 
	if((($_FILES['photo']['type'] == "image/gif") || ($_FILES['photo']['type'] == "image/png") || ($_FILES['photo']['type'] == "image/jpg") || ($_FILES['photo']['type'] == "image/jpeg") || ($_FILES['photo']['type'] == "image/pjpeg")) && ($_FILES['photo']['size'] < 2000000))
        {
            if($_FILES['photo']['error'] > 0)
            {
                ?> <script> alert( "<?php  echo "Return Code:" . $_FILES['photo']['error'] . "<br/>";?>)</script>
                <?php
            }
            else
            {
               
                if(file_exists("image/" . $_FILES['photo']['name']))
                {
                    ?> <script> alert( "<?php  echo $_FILES['photo']['name'];?> Already Exists..." );</script>
                    <?php
                }
                else
                {
                    move_uploaded_file($_FILES['photo']['tmp_name'], "image/" . $_FILES['photo']['name']);
                    $i = "image/" . $_FILES['photo']['name'];					
                    $data=array("name"=>$name,"email"=>$email,"contact"=>$contact,"date"=>$date,"qual"=>$qual,"address"=>$address,"city"=>$city,"state"=>$state,"skills"=>$skl,"photo"=>$photo,"password"=>$password); 
                    $ins=$obj->insert($con,'fac_reg',$data);
                    if($ins)
                    {
                        move_uploaded_file($tmp,"image/".$photo);
                        ?>
                        <script> alert("Insert Successful..!!"); </script>
                        <?php
                    }
                    else
                    {
                        ?>
                        <script> alert("Insert Not Successful..!!"); </script>
                        <?php
                    }	
                }
                
            }
        }
        else
        {
            ?>
                        <script> alert('Invalid File...');</script>
            <?php
        }
    
   // $data=array("name"=>$name,"email"=>$email,"contact"=>$contact,"qual"=>$qual,"address"=>$address,"city"=>$city,"state"=>$state,"skills"=>$skl,"photo"=>$photo,"password"=>$password); 
   // $ins=$obj->insert($con,'fac_reg',$data);
    
    
    
        
}

//--Insert for Student
if(isset($_REQUEST['stu_submit']))
{
    $name=$_REQUEST['name'];
    $email=$_REQUEST['email'];
    $contact=$_REQUEST['contact'];
    $date=$_REQUEST['date'];
    $en_no=$_REQUEST['en_no'];
    $address=$_REQUEST['address'];
    $city=$_REQUEST['city'];
    $state=$_REQUEST['state'];
    $sem=$_REQUEST['sem'];
    $about=$_REQUEST['about'];
    $password=$_REQUEST['pass'];
    
    
   // $data=array("name"=>$name,"email"=>$email,"contact"=>$contact,"en_no"=>$en_no,"address"=>$address,"city"=>$city,"state"=>$state,"about"=>$about,"pass"=>$password); 
    //$ins=$obj->insert($con,'stu_reg',$data);
    
    
    
    
    $photo=$_FILES['photo']['name'];
    $size=$_FILES['photo']['size'];
    $type=$_FILES['photo']['type'];
    $error=$_FILES['photo']['error'];
    $tmp=$_FILES['photo']['tmp_name'];
	 
if((($_FILES['photo']['type'] == "image/gif") || ($_FILES['photo']['type'] == "image/png") || ($_FILES['photo']['type'] == "image/jpg") || ($_FILES['photo']['type'] == "image/jpeg") || ($_FILES['photo']['type'] == "image/pjpeg")) && ($_FILES['photo']['size'] < 2000000))
        {
            if($_FILES['photo']['error'] > 0)
            {
                ?> <script> alert( "<?php  echo "Return Code:".$_FILES['photo']['error'] . "<br/>";?>);</script>
                <?php
            }
            else
            {
               
               if(file_exists("image/" . $_FILES['photo']['name']))
                {
                    ?> <script> alert( "<?php  echo $_FILES['photo']['name'];?> Already Exists..." );</script>
                    <?php
                }
                else
                {
                    move_uploaded_file($_FILES['photo']['tmp_name'], "image/" . $_FILES['photo']['name']);
                    $i = "image/" . $_FILES['photo']['name'];					
                    $data=array("name"=>$name,"email"=>$email,"contact"=>$contact,"date"=>$date,"en_no"=>$en_no,"address"=>$address,"city"=>$city,"state"=>$state,"sem"=>$sem,"photo"=>$photo,"about"=>$about,"pass"=>$password); 
                    $ins=$obj->insert($con,'stu_reg',$data);
                    if($ins)
                    {
                        move_uploaded_file($tmp,"image/".$photo);
                        ?>
                        <script> alert("Insert Successful..!!"); </script>
                        <?php
                    }
                    else
                    {
                        ?>
                        <script> alert("Insert Not Successful..!!"); </script>
                        <?php
                    }	
                }
                
            }
        }
        else
        {
            ?>
                        <script> alert('Invalid File...');</script>
            <?php
        }
}    

//--Insert for Parent
if(isset($_REQUEST['par_submit']))
{
    $name=$_REQUEST['name'];
    $email=$_REQUEST['email'];
    $contact=$_REQUEST['contact'];
    $date=$_REQUEST['date'];
    //$en_no=$_REQUEST['en_no'];
    $address=$_REQUEST['address'];
    $city=$_REQUEST['city'];
    $state=$_REQUEST['state'];
  //  $sem=$_REQUEST['sem'];
    //$about=$_REQUEST['about'];
    $password=$_REQUEST['pass'];
    
    
   // $data=array("name"=>$name,"email"=>$email,"contact"=>$contact,"en_no"=>$en_no,"address"=>$address,"city"=>$city,"state"=>$state,"about"=>$about,"pass"=>$password); 
    //$ins=$obj->insert($con,'stu_reg',$data);
    
    
    
    
    $photo=$_FILES['photo']['name'];
    $size=$_FILES['photo']['size'];
    $type=$_FILES['photo']['type'];
    $error=$_FILES['photo']['error'];
    $tmp=$_FILES['photo']['tmp_name'];
	 
if((($_FILES['photo']['type'] == "image/gif") || ($_FILES['photo']['type'] == "image/png") || ($_FILES['photo']['type'] == "image/jpg") || ($_FILES['photo']['type'] == "image/jpeg") || ($_FILES['photo']['type'] == "image/pjpeg")) && ($_FILES['photo']['size'] < 2000000))
        {
            if($_FILES['photo']['error'] > 0)
            {
                ?> <script> alert( "<?php  echo "Return Code:".$_FILES['photo']['error'] . "<br/>";?>);</script>
                <?php
            }
            else
            {
               
               if(file_exists("image/" . $_FILES['photo']['name']))
                {
                    ?> <script> alert( "<?php  echo $_FILES['photo']['name'];?> Already Exists..." );</script>
                    <?php
                }
                else
                {
                    move_uploaded_file($_FILES['photo']['tmp_name'], "image/" . $_FILES['photo']['name']);
                    $i = "image/" . $_FILES['photo']['name'];					
                    $data=array("name"=>$name,"email"=>$email,"contact"=>$contact,"date"=>$date,"address"=>$address,"city"=>$city,"state"=>$state,"photo"=>$photo,"pass"=>$password); 
                    $ins=$obj->insert($con,'par_reg',$data);
                    if($ins)
                    {
                        move_uploaded_file($tmp,"image/".$photo);
                        ?>
                        <script> alert("Insert Successful..!!"); </script>
                        <?php
                    }
                    else
                    {
                        ?>
                        <script> alert("Insert Not Successful..!!"); </script>
                        <?php
                    }	
                }
                
            }
        }
        else
        {
            ?>
                        <script> alert('Invalid File...');</script>
            <?php
        }
}    



//--Insert for Notice
/*if(isset($_REQUEST['notice_add']))
{
    $title=$_REQUEST['title'];
    $msg=$_REQUEST['msg'];
    $date=$_REQUEST['date'];
    
    $data=array("title"=>$title,"msg"=>$msg,"date"=>$date);
    
    $ins=$obj->insert($con,'notice',$data);
    if ($ins) 
    {
        ?>
                        <script> alert("Insert Successful"); </script>
        <?php
        
    }
    else
    {
        ?>
                        <script> alert("Insert Not Successful"); </script>
        <?php
        
    }
}*/

//--Insert for Event
/*if(isset($_REQUEST['event_add']))
{
 $title=$_REQUEST['title'];
 $msg=$_REQUEST['msg'];
 $date=$_REQUEST['date'];
 
    $photo=$_FILES['photo']['name'];
    $size=$_FILES['photo']['size'];
    $type=$_FILES['photo']['type'];
    $error=$_FILES['photo']['error'];
    $tmp=$_FILES['photo']['tmp_name'];
 
        if((($_FILES['photo']['type'] == "image/gif") || ($_FILES['photo']['type'] == "image/jpeg") || ($_FILES['photo']['type'] == "image/pjpeg")) && ($_FILES['photo']['size'] < 2000000))
        {
            if($_FILES['photo']['error'] > 0)
            {
                ?> <script> alert( "<?php  echo "Return Code:".$_FILES['photo']['error'] . "<br/>";?>);</script>
                <?php
            }
            else
            {
               
               if(file_exists("image/" . $_FILES['photo']['name']))
                {
                    ?> <script> alert( "<?php  echo $_FILES['photo']['name'];?> Already Exists..." );</script>
                    <?php
                }
                else
                {
                    move_uploaded_file($_FILES['photo']['tmp_name'], "image/" . $_FILES['photo']['name']);
                    $i = "image/" . $_FILES['photo']['name'];					
                    $data=array("title"=>$title,"msg"=>$msg,"photo"=>$photo,"date"=>$date);
                    $ins=$obj->insert($con,'event',$data);
                    if($ins)
                    {
                        move_uploaded_file($tmp,"image/".$photo);
                        ?>
                        <script> alert("Insert Successful..!!"); </script>
                        <?php
                    }
                    else
                    {
                        ?>
                        <script> alert("Insert Not Successful..!!"); </script>
                        <?php
                    }	
                }
                
            }
        }
        else
        {
            ?>
                        <script> alert('Invalid File...');</script>
            <?php
        }
}*/

//--Insert for Material
/*if(isset($_REQUEST['material_add'])) 
{
     $title=$_REQUEST['title'];
     $des=$_REQUEST['des'];
  
    $file=$_FILES['file']['name'];
    $size=$_FILES['file']['size'];
    $type=$_FILES['file']['type'];
    $error=$_FILES['file']['error'];
    $tmp=$_FILES['file']['tmp_name'];
	 
	if((($_FILES['file']['type'] == "application/pdf") || ($_FILES['file']['type'] == "text/txt") && ($_FILES['file']['size'] < 2000000)))
        {
            if($_FILES['file']['error'] > 0)
            {
                ?> <script> alert( "<?php  echo "Return Code:" . $_FILES['file']['error'] . "<br/>";?>)</script>
                <?php
            }
            else
            {
               
                if(file_exists("upload/" . $_FILES['file']['name']))
                {
                    ?> <script> alert( "<?php  echo $_FILES['file']['name'];?> Already Exists..." );</script>
                    <?php
                }
                else
                {
                    move_uploaded_file($_FILES['file']['tmp_name'], "upload/" . $_FILES['file']['name']);
                    $i = "upload/" . $_FILES['file']['name'];					
                   $data=array("title"=>$title,"des"=>$des,"file"=>$file);
    
                   $ins=$obj->insert($con,'material',$data);
                   
                   
                    if($ins)
                    {
                        move_uploaded_file($tmp,"upload/".$file);
                        ?>
                        <script> alert("Insert Successful..!!"); </script>
                        <?php
                    }
                    else
                    {
                        ?>
                        <script> alert("Insert Not Successful..!!"); </script>
                        <?php
                    }	
                }
                
            }
        }

        else
        {
            ?>
                        <script> alert('Invalid File...');</script>
            <?php
        }
}*/

//--Insert for Question
if(isset($_REQUEST['que_add']))
{
    $des=$_REQUEST['des'];
    $date= $_REQUEST['date'];
    
    
    $data=array("des"=>$des,"date"=>$date);
    
    $ins=$obj->insert($con,'question',$data);
    if ($ins) 
    {
        ?>
                        <script> alert("Insert Successful"); </script>
        <?php
        
    }
    else
    {
        ?>
                        <script> alert("Insert Not Successful"); </script>
        <?php
        
    }
    
}

//--Insert for Feedback
/*if(isset($_REQUEST['fb_add']))
{
    $title=$_REQUEST['title'];
    $msg=$_REQUEST['msg'];
    $date=$_REQUEST['date'];
    
    $data=array("title"=>$title,"msg"=>$msg,"date"=>$date);
    
   $ins=$obj->insert($con,'feedback',$data);
    if ($ins) 
    {
        ?>
                        <script> alert("Insert Successful"); </script>
        <?php
        
    }
    else
    {
        ?>
                        <script> alert("Insert Not Successful"); </script>
        <?php
        
    }
}*/

if(isset($_REQUEST['gal_add']))
{
 
 $des=$_REQUEST['des'];

 
    $photo=$_FILES['photo']['name'];
    $size=$_FILES['photo']['size'];
    $type=$_FILES['photo']['type'];
    $error=$_FILES['photo']['error'];
    $tmp=$_FILES['photo']['tmp_name'];
 
        if((($_FILES['photo']['type'] == "image/gif") || ($_FILES['photo']['type'] == "image/jpeg") || ($_FILES['photo']['type'] == "image/pjpeg")) && ($_FILES['photo']['size'] < 2000000))
        {
            if($_FILES['photo']['error'] > 0)
            {
                ?> <script> alert( "<?php  echo "Return Code:".$_FILES['photo']['error'] . "<br/>";?>);</script>
                <?php
            }
            else
            {
               
               if(file_exists("image/" . $_FILES['photo']['name']))
                {
                    ?> <script> alert( "<?php  echo $_FILES['photo']['name'];?> Already Exists..." );</script>
                    <?php
                }
                else
                {
                    move_uploaded_file($_FILES['photo']['tmp_name'], "image/" . $_FILES['photo']['name']);
                    $i = "image/" . $_FILES['photo']['name'];					
                    $data=array("des"=>$des,"photo"=>$photo);
                    $ins=$obj->insert($con,'gallery',$data);
                    if($ins)
                    {
                        move_uploaded_file($tmp,"image/".$photo);
                        ?>
                        <script> alert("Insert Successful..!!"); </script>
                        <?php
                    }
                    else
                    {
                        ?>
                        <script> alert("Insert Not Successful..!!"); </script>
                        <?php
                    }	
                }
                
            }
        }
        else
        {
            ?>
                        <script> alert('Invalid File...');</script>
            <?php
        }
        
        
}

if(isset($_REQUEST["feid"]))
{
    //faculty edit
    $eid=$_REQUEST["feid"];
    $id=array("fid"=>$eid);
    $res=$obj->select_where($con,"fac_reg",$id);
    $res1=$res->fetch_object(); 
    
    //$qual=$res1->qual;
    //$qual1= explode(",", $qual);
    
    //$skill=$res1->skills;
   
    //$aa= explode(",",$skill);  
}

if(isset($_REQUEST['fac_update']))
{
    $eid=$_REQUEST["feid"];
    $name=$_REQUEST['name'];
    $email=$_REQUEST['email'];
    $contact=$_REQUEST['contact'];
    $date=$_REQUEST['date'];
    $qual1=$_REQUEST['qual'];
    $address=$_REQUEST['address'];
    $city=$_REQUEST['city'];
    $state=$_REQUEST['state'];
    $skl1=$_REQUEST['skl'];
    $password=$_REQUEST['password'];
    $qual=  implode(',', $qual1);
    $skl=  implode(',', $skl1);
    
    $photo=$_FILES['photo']['name'];
    $size=$_FILES['photo']['size'];
    $type=$_FILES['photo']['type'];
    $error=$_FILES['photo']['error'];
    $tmp=$_FILES['photo']['tmp_name'];
	 
	if((($_FILES['photo']['type'] == "image/gif") || ($_FILES['photo']['type'] == "image/jpeg") || ($_FILES['photo']['type'] == "image/pjpeg")) && ($_FILES['photo']['size'] < 2000000))
        {
            if($_FILES['photo']['error'] > 0)
            {
                ?> <script> alert( "<?php  echo "Return Code:" . $_FILES['photo']['error'] . "<br/>";?>)</script>
                <?php
            }
            else
            {
               
                if(file_exists("image/" . $_FILES['photo']['name']))
                {
                    ?> <script> alert( "<?php  echo $_FILES['photo']['name'];?> Already Exists..." );</script>
                    <?php
                }
                else
                {
                    move_uploaded_file($_FILES['photo']['tmp_name'], "image/" . $_FILES['photo']['name']);
                    $i = "image/" . $_FILES['photo']['name'];					
                    $data=array("name"=>$name,"email"=>$email,"contact"=>$contact,"date"=>$date,"qual"=>$qual,"address"=>$address,"city"=>$city,"state"=>$state,"skills"=>$skl,"photo"=>$photo,"password"=>$password); 
                    $where=array("fid"=>$eid);
                    $ins=$obj->update_data($con,'fac_reg',$data,$where);
                    if($ins)
                    {
                        move_uploaded_file($tmp,"image/".$photo);
                        ?>
                        <script> alert("Your Data updated successfully!!"); </script>
                        <?php
                    }
                    else
                    {
                        ?>
                        <script> alert("Something went wrong"); </script>
                        <?php
                    }	
                }
                
            }
        }
        else
        {
            ?>
                        <script> alert('Invalid File...');</script>
            <?php
        }   

}  
  

if(isset($_REQUEST["delid"]))
{
    //faculty delete
       $id= $_REQUEST["delid"];
       
       $where= array(
                        "fid" =>$id
                     );
       $del1=$obj->delete_row($con, "fac_reg", $where);
      
      if($del1)
       {
          
            header("location:fac_view.php");
       }
}
if(isset($_REQUEST["stid"]))
{
    //student edit
    $sid=$_REQUEST["stid"];
    $id=array("sid"=>$sid);
    $re=$obj->select_where($con,"stu_reg",$id);
    $re1=$re->fetch_object(); 
}
if(isset($_REQUEST['stu_update']))
{
    $sid=$_REQUEST["stid"];
    $name=$_REQUEST['name'];
    $email=$_REQUEST['email'];
    $contact=$_REQUEST['contact'];
    $date=$_REQUEST['date'];
    $en_no=$_REQUEST['en_no'];
    $address=$_REQUEST['address'];
    $city=$_REQUEST['city'];
    $state=$_REQUEST['state'];
    $sem=$_REQUEST['sem'];
    $about=$_REQUEST['about'];
    $password=$_REQUEST['pass'];
    
    
   // $data=array("name"=>$name,"email"=>$email,"contact"=>$contact,"en_no"=>$en_no,"address"=>$address,"city"=>$city,"state"=>$state,"about"=>$about,"pass"=>$password); 
    //$ins=$obj->insert($con,'stu_reg',$data);
    
    
    
    
    $photo=$_FILES['photo']['name'];
    $size=$_FILES['photo']['size'];
    $type=$_FILES['photo']['type'];
    $error=$_FILES['photo']['error'];
    $tmp=$_FILES['photo']['tmp_name'];
	 
	if((($_FILES['photo']['type'] == "image/gif") || ($_FILES['photo']['type'] == "image/jpeg") || ($_FILES['photo']['type'] == "image/pjpeg")) && ($_FILES['photo']['size'] < 2000000))
        {
            if($_FILES['photo']['error'] > 0)
            {
                ?> <script> alert( "<?php  echo "Return Code:".$_FILES['photo']['error'] . "<br/>";?>);</script>
                <?php
            }
            else
            {
               
               if(file_exists("image/" . $_FILES['photo']['name']))
                {
                    ?> <script> alert( "<?php  echo $_FILES['photo']['name'];?> Already Exists..." );</script>
                    <?php
                }
                else
                {
                    move_uploaded_file($_FILES['photo']['tmp_name'], "image/" . $_FILES['photo']['name']);
                    $i = "image/" . $_FILES['photo']['name'];					
                    $data=array("name"=>$name,"email"=>$email,"contact"=>$contact,"date"=>$date,"en_no"=>$en_no,"address"=>$address,"city"=>$city,"state"=>$state,"sem"=>$sem,"photo"=>$photo,"about"=>$about,"pass"=>$password); 
                    $where=array("sid"=>$sid);
                    $update=$obj->update_data($con,'stu_reg',$data,$where);
                    if($update)
                    {
                        move_uploaded_file($tmp,"image/".$photo);
                        ?>
                        <script> alert("Your data updated successfully"); </script>
                        <?php
                    }
                    else
                    {
                        ?>
                        <script> alert("Something went Wrong!!!"); </script>
                        <?php
                    }	
                }
                
            }
        }
        else
        {
            ?>
                        <script> alert('Invalid File...');</script>
            <?php
        }
}



if(isset($_REQUEST["st_delid"]))
{
    //student delete
       $id= $_REQUEST["st_delid"];
       
       $where= array(
                        "sid" =>$id
                     );
       $sdel1=$obj->delete_row($con, "stu_reg", $where);
      
      if($sdel1)
       {
          
            header("location:stu_view.php");
       }
}
if(isset($_REQUEST["parid"]))
{
    //parent edit
    $pid=$_REQUEST["parid"];
    $id=array("pid"=>$pid);
    $re=$obj->select_where($con,"par_reg",$id);
    $re1=$re->fetch_object(); 
}
if(isset($_REQUEST['par_update']))
{
    $pid=$_REQUEST["parid"];
    $name=$_REQUEST['name'];
    $email=$_REQUEST['email'];
    $contact=$_REQUEST['contact'];
    $date=$_REQUEST['date'];
    //$en_no=$_REQUEST['en_no'];
    $address=$_REQUEST['address'];
    $city=$_REQUEST['city'];
    $state=$_REQUEST['state'];
    //$sem=$_REQUEST['sem'];
    //$about=$_REQUEST['about'];
    $password=$_REQUEST['pass'];
    
    
   // $data=array("name"=>$name,"email"=>$email,"contact"=>$contact,"en_no"=>$en_no,"address"=>$address,"city"=>$city,"state"=>$state,"about"=>$about,"pass"=>$password); 
    //$ins=$obj->insert($con,'stu_reg',$data);
    
    
    
    
    $photo=$_FILES['photo']['name'];
    $size=$_FILES['photo']['size'];
    $type=$_FILES['photo']['type'];
    $error=$_FILES['photo']['error'];
    $tmp=$_FILES['photo']['tmp_name'];
	 
	if((($_FILES['photo']['type'] == "image/gif") || ($_FILES['photo']['type'] == "image/jpeg") || ($_FILES['photo']['type'] == "image/pjpeg")) && ($_FILES['photo']['size'] < 2000000))
        {
            if($_FILES['photo']['error'] > 0)
            {
                ?> <script> alert( "<?php  echo "Return Code:".$_FILES['photo']['error'] . "<br/>";?>);</script>
                <?php
            }
            else
            {
               
               if(file_exists("image/" . $_FILES['photo']['name']))
                {
                    ?> <script> alert( "<?php  echo $_FILES['photo']['name'];?> Already Exists..." );</script>
                    <?php
                }
                else
                {
                    move_uploaded_file($_FILES['photo']['tmp_name'], "image/" . $_FILES['photo']['name']);
                    $i = "image/" . $_FILES['photo']['name'];					
                    $data=array("name"=>$name,"email"=>$email,"contact"=>$contact,"date"=>$date,"address"=>$address,"city"=>$city,"state"=>$state,"photo"=>$photo,"pass"=>$password); 
                    $where=array("pid"=>$pid);
                    $update=$obj->update_data($con,'par_reg',$data,$where);
                    if($update)
                    {
                        move_uploaded_file($tmp,"image/".$photo);
                        ?>
                        <script> alert("Your data updated successfully"); </script>
                        <?php
                    }
                    else
                    {
                        ?>
                        <script> alert("Something went Wrong!!!"); </script>
                        <?php
                    }	
                }
                
            }
        }
        else
        {
            ?>
                        <script> alert('Invalid File...');</script>
            <?php
        }
}



if(isset($_REQUEST["par_delid"]))
{
    //parent delete
       $id= $_REQUEST["par_delid"];
       
       $where= array(
                        "pid" =>$id
                     );
       $sdel1=$obj->delete_row($con, "par_reg", $where);
      
      if($sdel1)
       {
          
            header("location:par_view.php");
       }
}

if(isset($_REQUEST["nid"]))
{
    //notice edit
    $nid=$_REQUEST["nid"];
    $id=array("nid"=>$nid);
    $ne=$obj->select_where($con,"notice",$id);
    $ne1=$ne->fetch_object();
}
if(isset($_REQUEST["update_notice"]))
{
    //update for notice
    $id= $_REQUEST["nid"];
    $title= $_REQUEST["title"];
    $message= $_REQUEST["msg"];
    $Date= $_REQUEST["date"];
    
   
    $data=array(
                   "title" => $title,
                   "msg"=>$message,
                   "date"=>$Date
                );
   $where= array(
                        "nid" =>$id
                  );
    
    $obj->update_data($con,"notice",$data,$where);
    if($obj)
    {
     header('location:notice_view.php');
    }
    
}
if(isset($_REQUEST["ntid"]))
{
    //notice delete
       $id= $_REQUEST["ntid"];
       
       $where= array(
                        "nid" =>$id
                     );
       $n=$obj->delete_row($con, "notice", $where);
      
      if($n)
       {
          
            header("location:notice_view.php");
       }
}
if(isset($_REQUEST["ev_id"]))
{
    //edit event
    $ev_id=$_REQUEST["ev_id"];
    $id=array("eid"=>$ev_id);
    $ev=$obj->select_where($con,"event",$id);
   $e1=$ev->fetch_object();
    
}
if(isset($_REQUEST["event_add"]))
{
    //update for event
    $id= $_REQUEST["ev_id"];
    $title= $_REQUEST["title"];
    $message= $_REQUEST["msg"];
    $Date= $_REQUEST["date"];
    
   
    $data=array(
                   "title" => $title,
                   "msg"=>$message,
                   "date"=>$Date
                );
   $where= array(
                        "eid" =>$id
                  );
    
    $obj->update_data($con,"event",$data,$where);
    if($obj)
    {
     header('location:event_view.php');
    }
}
if(isset($_REQUEST["eid"]))
{
    //event delete
       $id= $_REQUEST["eid"];
       
       $where= array(
                        "eid" =>$id
                     );
       $e=$obj->delete_row($con, "event", $where);
      
      if($e)
       {
          
            header("location:event_view.php");
       }
}
if(isset($_REQUEST["mtid"]))
{
    //material edit
    $m=$_REQUEST["mtid"];
    $id=array("mid"=>$m);
    $me=$obj->select_where($con,"material",$id);
    $me1=$me->fetch_object();
    
    
}
if(isset($_REQUEST["material_add"]))
{
    //update material
    $id=$_REQUEST["mtid"];
    $Title=$_REQUEST["title"];
    $describe=$_REQUEST["des"];
 $data=array(
         "title"=>$Title,
         "des"=>$describe
         );
 $where=array(
     "mid"=>$id
 );
 $obj->update_data($con,"material",$data,$where);
  if($obj)
    {
     header('location:material_view.php');
    }
}
            if(isset($_REQUEST["m_del"]))
            {
                //material delete
                $id=$_REQUEST["m_del"];
                $where=array(
                    "mid"=>$id
                );
                $m=$obj->delete_row($con,"material",$where);
                if($m)
                {
                    header("location:material_view.php");
                }
            }
            if(isset($_REQUEST["qt_edit"]))
            {
                //question edit
                $qu=$_REQUEST["qt_edit"];
                $id=array("qid"=>$qu);
                
                $q=$obj->select_where($con,"question",$id);
              $q1=$q->fetch_object();
            }
           if(isset($_REQUEST["que_add"]))
            {
                //update question
                $id=$_REQUEST["qt_edit"];
                $Describe=$_REQUEST["des"];
                $Date=$_REQUEST["date"];
                
                $data=array(
                    "des"=>$Describe,
                    "date"=>$Date
                        );
                $where=array(
                    "qid"=>$id
                );
                $qe=$obj->update_data($con,"question",$data,$where);
                if($qe)
                {
                    header('location:question_view.php');
                }
                
            }
            if(isset($_REQUEST["q_del"]))
            {
                //delete question
                $id=$_REQUEST["q_del"];
                $where=array(
                    "qid"=>$id
                );
                $q=$obj->delete_row($con,"question",$where);
                if($q)
                {
                    header("location:question_view.php");
                }
                
            }
            if(isset($_REQUEST["fedit"]))
            {
                //feedback edit
                $fb=$_REQUEST["fedit"];
                $id=array("fb_id"=>$fb);
                $fe=$obj->select_where($con,"feedback",$id);
                $fe1=$fe->fetch_object();
              }
            if(isset($_REQUEST["fb_add"]))
            {
                //update feedabck
                $id=$_REQUEST["fedit"];
                $Msg=$_REQUEST["msg"];
                $Date=$_REQUEST["date"];
                
                $data=array(
                    "msg"=>$Msg,
                    "date"=>$Date
                        );
                $where=array(
                    "fb_id"=>$id
                );
                $f=$obj->update_data($con,"feedback",$data,$where);
                if(f)
                {
                    header('location:feedback_view.php');
                }
                
            }
            if(isset($_REQUEST["fid"]))
            {
                $fid = $_REQUEST['fid'];
                $where = array("fid"=>$fid);
                $fac_query = $obj->select_where($con,"fac_reg",$where);
                $fac_data = $fac_query->fetch_object();
                
                   if($fac_data->status=="block")
                   {
                       $data = array("status"=>"unblock");
                       $where = array("fid"=>$fid);
                       $st_upd = $obj->update_data($con,"fac_reg",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:fac_view.php");
                       }
                   }
                   else
                   {
                       $data = array("status"=>"block");
                       $where = array("fid"=>$fid);
                       $st_upd = $obj->update_data($con,"fac_reg",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:fac_view.php");
                       }
                   }
                }
                
            if(isset($_REQUEST["st_status"]))
            {
                $sid = $_REQUEST['st_status'];
                $where = array("sid"=>$sid);
                $st_query = $obj->select_where($con,"stu_reg",$where);
                $st_data = $st_query->fetch_object();
                
                   if($st_data->status=="block")
                   {
                       $data = array("status"=>"unblock");
                       $where = array("sid"=>$sid);
                       $st_upd = $obj->update_data($con,"stu_reg",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:fac_view.php");
                       }
                   }
                   else
                   {
                       $data = array("status"=>"block");
                       $where = array("sid"=>$sid);
                       $st_upd = $obj->update_data($con,"stu_reg",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:fac_view.php");
                       }
                   }
            }
            
            if(isset($_REQUEST["not_status"]))
            {
                $nid = $_REQUEST['not_status'];
                $where = array("nid"=>$nid);
                $not_query = $obj->select_where($con,"notice",$where);
                $not_data = $not_query->fetch_object();
                
                   if($not_data->status=="approve")
                   {
                       $data = array("status"=>"disapprove");
                       $where = array("nid"=>$nid);
                       $st_upd = $obj->update_data($con,"notice",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:notice_view.php");
                       }
                   }
                   else
                   {
                       $data = array("status"=>"approve");
                       $where = array("nid"=>$nid);
                       $st_upd = $obj->update_data($con,"notice",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:notice_view.php");
                       }
                   }
            }
            
            if(isset($_REQUEST["ev_status"]))
            {
                $eid = $_REQUEST['ev_status'];
                $where = array("eid"=>$eid);
                $ev_query = $obj->select_where($con,"event",$where);
                $ev_data = $ev_query->fetch_object();
                
                   if($ev_data->status=="approve")
                   {
                       $data = array("status"=>"disapprove");
                       $where = array("eid"=>$eid);
                       $st_upd = $obj->update_data($con,"event",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:event_view.php");
                       }
                   }
                   else
                   {
                       $data = array("status"=>"approve");
                       $where = array("eid"=>$eid);
                       $st_upd = $obj->update_data($con,"event",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:event_view.php");
                       }
                   }
            }
            
            if(isset($_REQUEST["mat_status"]))
            {
                $mid = $_REQUEST['mat_status'];
                $where = array("mid"=>$mid);
                $mat_query = $obj->select_where($con,"material",$where);
                $mat_data = $mat_query->fetch_object();
                
                   if($mat_data->status=="approve")
                   {
                       $data = array("status"=>"disapprove");
                       $where = array("mid"=>$mid);
                       $st_upd = $obj->update_data($con,"material",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:material_view.php");
                       }
                   }
                   else
                   {
                       $data = array("status"=>"approve");
                       $where = array("mid"=>$mid);
                       $st_upd = $obj->update_data($con,"material",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:material_view.php");
                       }
                   }
            }
            
            if(isset($_REQUEST["q_status"]))
            {
                $qid = $_REQUEST['q_status'];
                $where = array("qid"=>$qid);
                $q_query = $obj->select_where($con,"question",$where);
                $q_data = $q_query->fetch_object();
                
                   if($q_data->status=="approve")
                   {
                       $data = array("status"=>"disapprove");
                       $where = array("qid"=>$qid);
                       $st_upd = $obj->update_data($con,"question",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:question_view.php");
                       }
                   }
                   else
                   {
                       $data = array("status"=>"approve");
                       $where = array("qid"=>$qid);
                       $st_upd = $obj->update_data($con,"question",$data,$where);
                       if($st_upd==true)
                       {
                           header("location:question_view.php");
                       }
                   }
            }
    ?>
