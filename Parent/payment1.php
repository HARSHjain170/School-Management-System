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
	$StudentName=$_GET['StudentName'];
	$Standered=$_GET['Standered'];
	$CardHolderName=$_GET['CardHolderName'];
	$CreditCardNumber=$_GET['CreditCardNumber'];
	$ExpiryDate=$_GET['ExpiryDate'];
	$CvvNumber=$_GET['CvvNumber'];
	
		$sql="INSERT INTO `payment_1`(StudentName,Standered,CardHolderName,CreditCardNumber,ExpiryDate,CvvNumber) VALUES ('$StudentName','$Standered','$CardHolderName','$CreditCardNumber','$ExpiryDate','$CvvNumber')";
	
		if(mysqli_query($con, $sql))
		{
			echo "payment succesfully done";
			 
		}
		else
			{
				echo "payment are filed";
			}

mysqli_close($con);
?>