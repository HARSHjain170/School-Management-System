<?php
include './lmn_model.php';
$obj= new lmn_model;


//--SelectSelection Area 

        //select for faculty table ||
        $fac_sel=$obj->select($con,'fac_reg');

        //select for student table ||
        $stu_sel=$obj->select($con,'stu_reg');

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
        
        //select for answer table ||
        $ans_sel=$obj->select($con,'ans_que');

       
        
       

/*//--Insert for Faculty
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
    
    
    
        
}*/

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

//--Insert for Notice
if(isset($_REQUEST['notice_add']))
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
}

//--Insert for Event
if(isset($_REQUEST['event_add']))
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
}

//--Insert for Material
if(isset($_REQUEST['material_add'])) 
{
     $title=$_REQUEST['title'];
     $des=$_REQUEST['des'];
     $sem=$_REQUEST['sem'];
  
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
                   $data=array("title"=>$title,"des"=>$des,"file"=>$file,"Standered"=>$sem);
    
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
}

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
if(isset($_REQUEST['fb_add']))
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
}

//insert for gallery
if(isset($_REQUEST['gal_add']))
{
 
 $des=$_REQUEST['des'];

 
    $photo=$_FILES['photo']['name'];
    $size=$_FILES['photo']['size'];
    $type=$_FILES['photo']['type'];
    $error=$_FILES['photo']['error'];
    $tmp=$_FILES['photo']['tmp_name'];
 
        if((($_FILES['photo']['type'] == "image/gif") || ($_FILES['photo']['type'] == "image/jpeg") || ($_FILES['photo']['type'] == "image/pjpeg") || ($_FILES['photo']['type'] == "image/jpg")))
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
if(isset($_REQUEST["n_edit"]))
{
    //edit notice
    $not_edit=$_REQUEST["n_edit"]; 
    $id=array("nid"=>$not_edit);
    $nt=$obj->select_where($con,"notice",$id);
    $ntt=$nt->fetch_object();
    
}
if(isset($_REQUEST["notice_update"]))
{
    //echo "hello"; exit;
    //update notice
     $ni=$_REQUEST["n_edit"];  
    $Title=$_REQUEST["title"];
    $Message=$_REQUEST["msg"];
    $Date=$_REQUEST["date"];
     $data=array( 
         "title"=>$Title,
         "msg"=>$Message,
         "date"=>$Date
     );
     
    // print_r($data);
     $where=array(
        "nid"=>$ni
     );
     
     
    // print_r($where);exit();
     $n=$obj->update_data($con,"notice",$data,$where); 
     if($n)
     {
         header('location:notice_view.php');
     }
}
   if(isset($_REQUEST["ndel"]))
{
       //delete notice
    $id=$_REQUEST["ndel"];
    $where=array(
                     "nid"=>$id
               );
    //print_r($where); exit();
                  $obj->delete_row($con,"notice",$where);
                
                 
                 if($obj)
                 {
                     header('location:notice_view.php');
                 }
    
    
}
if(isset($_REQUEST["ev_edit"]))
{
    //edit event
    $ev=$_REQUEST["ev_edit"];
    $id=array("eid"=>$ev);
    
    $event=$obj->select_where($con,"event",$id);
    $event1=$event->fetch_object();
}
if(isset($_REQUEST["event_update"]))
{
    // update event
    $id=$_REQUEST["ev_edit"];
    $ti=$_REQUEST["title"];
    $ms=$_REQUEST["msg"];
    $dt=$_REQUEST["date"];
    
    $data=array(
        "title"=>$ti,
        "msg"=>$ms,
        "date"=>$dt
    );
    $where=array(
        "eid"=>$id
    );
    $evn=$obj->update_data($con,"event",$data,$where);
    if($evn)
    {
        header('location:event_view.php');
    }
}
if(isset($_REQUEST["ev_del"]))
{
    //delete event
    $id=$_REQUEST["ev_del"];
    $where=array(
                  "eid"=>$id
                );
    $e=$obj->delete_row($con,"event",$where);
    if($e)
    {
        header('location:event_view.php');
    }
}
if(isset($_REQUEST["mt_ed"]))
{
    //edit material
    $mat=$_REQUEST["mt_ed"];
    $id=array(
        "mid"=>$mat
    );
    $m=$obj->select_where($con,"material",$id);
    $m1=$m->fetch_object();
}
if(isset($_REQUEST["material_update"]))
{
    //update material
    $id=$_REQUEST["mt_ed"];
    $tit=$_REQUEST["title"];
    $desec=$_REQUEST["des"];
    $fle=$_REQUEST["file"];
    $sem=$_REQUEST["sem"];
    
    $data=array(
        "title"=>$tit,
        "des"=>$desec,
        "file"=>$fle,
        "Standered"=>$sem
    );
    $where=array(
        "mid"=>$id
    );
    
    $mt_up=$obj->update_data($con,"material",$data,$where);
    if($mt_up)
    {
        header('location:material_view.php');
    }
}
if(isset($_REQUEST["mt_del"]))
{
    //delete material
    $id=$_REQUEST["mt_del"];
    
    $where=array(
        "mid"=>$id
    );
    $md=$obj->delete_row($con,"material",$where);
            if($md)
            {
                header('location:material_view.php');
            }
}
if(isset($_REQUEST["quedit"]))
{
    //edit question
    $ques=$_REQUEST["quedit"];
    $id=array(
        "qid"=>$ques
    );
    $q=$obj->select_where($con,"question",$id);
    $q1=$q->fetch_object();
}
if(isset($_REQUEST["que_update"]))
{
    //update question
    $id=$_REQUEST["quedit"];
    $desci=$_REQUEST["des"];
    $dt=$_REQUEST["date"];
   
    $data=array(
        "des"=>$desci,
        "date"=>$dt
        );
    $where=array(
        "qid"=>$id
    );
    $qu_up=$obj->update_data($con,"question",$data,$where);
    if($qu_up)
    {
        header('location:question_view.php');
    }
}
if(isset($_REQUEST["qudel"]))
{
    //delete question
    $id=$_REQUEST["qudel"];
    
    $where=array(
        "qid"=>$id
    );
    
    $qt=$obj->delete_row($con,"question",$where);
    if($qt)
    {
        header('location:question_view.php');
    }
}
if(isset($_REQUEST["ans_edit"]))
{
    //edit answer
    $an=$_REQUEST["ans_edit"];
    $id=array(
        "ans_id"=>$an
    );
    $ans=$obj->select_where($con,"ans_que",$id);
    $ans1=$ans->fetch_object();
    
}
if(isset($_REQUEST["ans_update"]))
{
    //update answer
    $id=$_REQUEST["ans_edit"];
    $desc=$_REQUEST["des"];
    $dat=$_REQUEST["date"];
    
    $data=array(
                 "ans_des"=>$desc,
                 "date"=>$dat
          );
 
            $where=array(
                "ans_id"=>$id
                    );
        $a=$obj->update_data($con,"ans_que",$data,$where);
        if($a)
        {
            header('location:answer_view.php');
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
            
            if(isset($_REQUEST['aid']))
            {
                $aid=$_REQUEST['aid'];
                
                $where=array("qid"=>$aid);
                $ans=$obj->select_where($con,'question',$where);
                $answer=$ans->fetch_object();
            
            
            if(isset($_REQUEST['ans_add']))
            {
                    
                    $des=$_REQUEST['des'];
                    $date=$_REQUEST['date'];
                    
                    $data=array("ans_des"=>$des,"date"=>$date,"qid"=>$aid);
                    $obj->insert($con,'ans_que',$data);
                    
                    
            }
            }
             
?>
