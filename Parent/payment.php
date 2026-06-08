<!DOCTYPE HTML>
<html>
<head>
<title>Payment Widget Responsive Widget Template | Home :: Anand Niketan</title>
<link href="css/style1.css" rel="stylesheet" type="text/css" media="all"/>
<!-- Custom Theme files -->
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Payment Widget Responsive, Login form web template, Sign up Web Templates, Flat Web Templates, Login signup Responsive web template, Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyErricsson, Motorola web design" />
<!--google fonts-->
<link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,300,700' rel='stylesheet' type='text/css'>
</head>
<body>
	<h1>Payment Widget</h1>
<div class="check">
    <div class="check-head">
       <h2>Payment Method: <span class="header-text">Credit Card</span></h2>
	   <small class="strip"> </small>
	</div>
	<div class="check-bottom">
	     <form action="payment1.php" method="GET">
		    <p>StudentName</p>
			 <input type="text" placeholder="s_name" value="">
			<p>Standered</p>
				<input type="text" placeholder="std" value="">
			<p>CardHolderName</p>
		     <input type="text" placeholder="name" value="">
			<p>CreditCardNumber</p>
			 <input type="text" placeholder="number" value="">
			<p>ExpiryDate</p>
			<div class="expir-picker1">
						<ul>
						<li>
						<select class="drop-date">
							<option>Janary</option>
							<option>Febary</option>
							<option>March</option>
							<option>April</option>
							<option>May</option>
							<option>Jun</option>
							<option>Julay</option>
							<option>August</option>
							<option>September</option>
							<option>Octomber</option>
							<option>November</option>
							<option>December</option>
						</select></li>
                         <li>
							<select class="drop-date">
							<option>2015</option>
							<option>2016</option>
							<option>2017</option>
							<option>2018</option>
							<option>2019</option>
							<option>2020</option>
							<option>2021</option>
							<option>2022</option>
							<option>2023</option>
							<option>2024</option>
							<option>2025</option>
                            <option>2026</option>
						</select></li>
					<li><a href="#"><i class="fa fa-calendar-o"></i></a></li>
				</ul>
			</div>
			<div class="cvv-numb">
			  <div class="cvv-text">
			    <p>Cvv Number</p>
			    <input type="text" placeholder="c-num" class="c-num" value="">
			  </div>
			  <div class="cvv-para">
			    <p>Please Check This Field</p>
			  </div>
			   <div class="clear"> </div>
			</div>
			<input type="submit" value="submit">
		 </form>
	</div>
</div>
<div class="copy-right">
			<p>© 2020 Payment Widget. All rights reserved | Template by  <a href="http://AnandNiketan" target="_blank">  Anand Niketan </a></p>
</div>

</body>
</html>
<!--<script>
$(document).ready(function(){
	$('#submit').click(function()
	{
		
		
		var CardHolderName = $('#CardHolderName').val();
		var CreditCardNumber = $('#CreditCardNumber').val();
		var ExpiryDate = $('#ExpiryDate').val();
		var CvvNumber = $('#CvvNumber').val();
		
		if(CardHolderName == ' ' | | CreditCardNumber == ' ' | | ExpiryDate == ' ' | | CvvNumber == ' ')
		{
			$('#error_message').html("all filed are required");
		}
		else
		{
			$('#error_message').html(' ');
			$ajax({
				url:"insert.php",
				method:"POST",
				data:{CardHolderName:CardHolderName,  CreditCardNumber:CreditCardNumber,  ExpiryDate:ExpiryDate,  CvvNumber:CvvNumber),
				success:function(data){
					$("form").trigger("reset");
					$('#success_message').fadIn().html(data);
					setTimeOut(function({
						$('#success_message').fadeOut('slow');
					},2000);
				}
				});
			}
		}
	}	
-->