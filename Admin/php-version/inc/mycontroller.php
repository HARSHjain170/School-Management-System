<?php
session_start();
include './inc/mymodel.php';

$object= new model();


    
//$row= $object->select_all($conn,"user");
 $fields= array('country.cname,user.id,user.name,user.email,user.contact'); 
 $col=   implode(",",$fields);
 $row= $object->join_two($conn,$col,"user","country","user.cid=country.cid");

 $country= $object->select_all($conn,"country");
 


if(isset($_REQUEST["submit"]))
{
    $name= $_REQUEST["n"];
    $email= $_REQUEST["email"];
    $contact= $_REQUEST["contact"];
    $country= $_REQUEST["country"];
    
    $data=array(
                   "name" => $name,
                   "email"=>$email,
                   "contact"=>$contact,
                   "cid"=>$country
                );
    $exe= $object->insert($conn,"user",$data);
    
}

if(isset($_REQUEST["delid"]))
{
       $id= $_REQUEST["delid"];
       
       $where= array(
                        "id" =>$id
                     );
       $object->delete_row($conn, "user", $where);
       
       header('location:display.php');
}
if(isset($_REQUEST["editid"]))
{
    $id=$_REQUEST["editid"];
    $where= array(
                        "id" =>$id
                  );
    $row1= $object->edit_row($conn, "user", $where);
}

if(isset($_REQUEST["update"]))
{
    $name= $_REQUEST["n"];
    $email= $_REQUEST["email"];
    $contact= $_REQUEST["contact"];
    $id= $_REQUEST["hid"];
   
    $data=array(
                   "name" => $name,
                   "email"=>$email,
                   "contact"=>$contact
                );
   $where= array(
                        "id" =>$id
                  );
    
    $object->update_data($conn,"user",$data,$where);
     header('location:display.php');
    
}

if(isset($_REQUEST["login"]))
{
        $u= 		$_REQUEST["username"];
	    $p= 		$_REQUEST["password"];
		
		$where = array(
										"username"=>$u,
										"password"=>$p
								);
								
	$res=	$object->chk_login($conn,"login",$where);
	
	if($res)
	{
		//print_r($res);
		
		if(isset($_REQUEST["chk"]))
		{
				setcookie("username",$u,time()+3600*24*1);
				setcookie("password",$p,time()+3600*24*1);
		}
		$_SESSION["id"]= $res->id;
		header('location:Home.php');
	}
	else
	{
		echo "<script>alert('invalid username or password');</script>";
	}
		
		
}

if(isset($_SESSION["id"]))
{
	
	$id= $_SESSION["id"];
	
	$where= array("id"=>$id);
	
	 $user_data= $object->edit_row($conn, "login", $where);
	 
	
	
}



if(isset($_REQUEST["user"]))
{
	session_destroy();
	header('location:login.php');
}




?>