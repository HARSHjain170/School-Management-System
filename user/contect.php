<?php
$servername="localhost";
$username="root";
$password="";
$databasename="lmn";

$con=mysqli_connect("$servername","$username","$password","$databasename");
if(!$con)
{
die("connction failed:".mysqli_connect_error());
}
	$name=$_POST['name'];
	$email=$_POST['email'];
	$message=$_POST['message'];

	$sql="insert into contect (name,email,message) VALUES('$name','$email','$message')";

	if(mysqli_query($con,$sql))
		{
			echo '<script type="text/javascript"> alert(" record created successfully") </script>';
			
		}
		else
			{
				echo '<script type="text/javascript"> alert("Error!") </script>';
			}
mysqli_close($con);
?>
