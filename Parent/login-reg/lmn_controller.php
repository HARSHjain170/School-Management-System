<?php
include 'lmn_model.php';
$obj= new lmn_model;


//--Selection Area 

        //select for faculty table ||
        $fac_sel=$obj->select($con,'fac_reg');

        //select for student table ||
        $stu_sel=$obj->select($con,'stu_reg');
		
        //select for student table ||
        $stu_sel=$obj->select($con,'par_reg');

        //select for notice table ||
        $not_sel=$obj->select($con,'notice');
        
        //select for material table ||
     //   $mat_sel=$obj->select($con,'material');
        
        $mat_sel_sem1=$obj->select_where($con,'material','1');
        
        $mat_sel_sem2=$obj->select_where($con,'material','2');
        
        $mat_sel_sem3=$obj->select_where($con,'material','3');
        
        $mat_sel_sem4=$obj->select_where($con,'material','4');
        
        $mat_sel_sem5=$obj->select_where($con,'material','5');
        
        $mat_sel_sem6=$obj->select_where($con,'material','6');
        
        
        //select for event table ||
        $eve_sel=$obj->select($con,'event');

        //select for feedback table ||
        $fb_sel=$obj->select($con,'feedback');

        //select for question table ||
        $que_sel=$obj->select($con,'question');
        
        //join two table question and answer
        $join=$obj->join_two($con,'question','ans_que','question.qid=ans_que.qid');
        
        
        
        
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
   $date=  date('Y/m/d');
    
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


?>
