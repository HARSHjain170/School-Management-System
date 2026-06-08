<?php
$servername="localhost";
$username="root";
$password="";
$databasename="bearing";

$con=mysqli_connect("$servername","$username","$password","$databasename");
if(!$con)
{
die("connction failed:".mysqli_connect_error());
}
	
	$Name=$_POST['Name'];
	$Email=$_POST['Email'];
	$Subject=$_POST['Subject'];
	$Message=$_POST['Message'];

	$sql="insert into fac_blog (Name,Email,Subject,Message) VALUES('$Name','$Subject','$Email','$Message')";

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
