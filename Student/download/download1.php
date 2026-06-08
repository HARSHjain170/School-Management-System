<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Download Pdf</title>
</head>

<body>
	<?php
            if(isset($_REQUEST['mat']))
            {    
                $mat=$_REQUEST['mat'];
            }
            
		echo '<br>'.'<br>'.'<br>';
		header('Content-type:application/octect-stream');
		header('Content-Disposition:attachment;filename='.$mat);
		readfile($mat);
	?>
    
</body>
</html>