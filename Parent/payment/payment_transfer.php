<?php
$servername="localhost";
$username="root";
$password="";
$databasename="lmn";

$con=mysqli_connect("$servername","$username","$password","$databasename");

mysqli_select_db($con,$databasename) or die ("opps some thing went wrong");

if(isset($_POST['submit']))
{
        $e_add=$_POST['e_add'];
		$f_name=$_POST['f_name'];
		$std=$_POST['std'];
		$noc=$_POST['noc'];
		$cn=$_POST['cn'];
		$ex=$_POST['ex'];
		$cvn=$_POST['cvn'];
	
		$sql="insert into `payment` (e_add,f_name,std,noc,cn,ex,cvn) VALUES ('$e_add','$f_name','$std','$noc','$cn','$ex','$cvn')";		
		  //$sql="INSERT INTO `payment` (`e_add`, `f_name`, `std`, `noc`, `cn`, `ex`, `cvn`) VALUES ('$e_add','$f_name','$std','$noc','$cn','$ex','$cvn')";
		
		if(mysqli_query($con,$sql))
		{
			echo '<script type="text/javascript"> alert(" record created successfully") </script>';
			
		}
		else
			{
				echo '<script type="text/javascript"> alert("Error!") </script>';
			}
mysqli_close($con);
}
?>