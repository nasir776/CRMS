<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>	</title>
</head>
<?php 	

session_start();
if(!isset($_SESSION['email']))
{
header("location:login.php");
}



 ?>


<frameset cols="20%,*" border="1px">
	
<frame src="links.php">
<frameset rows="15%,*">
<frame src="dashboardheader.php">
<frame src="linkshow.php" name="pages">
</frameset>




</frameset>





<body>
	
</body>
</html>