<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>	</title>
	<style type="text/css">
*{
	padding: 0px;
	margin: 0px;
	box-sizing: border-box;
}
body{
	background: #ff5722;
}
main{
	text-align: center;

}
.news-list{
	margin-top: 40px;

}
.news-list-item{
	margin-bottom: 10px;
	
}


.news-list-item a{
	color:white;
	text-transform: capitalize;
	text-decoration: none;
	cursor: pointer;
	font-size: 20px;
}
.news-list-item a:hover{
	text-decoration: underline;
}
.button-1{
	background: red;
	padding: 7px 10px;
	border-radius: 2px;
color: white;

}
img {
	height: 70px;
	width: 70px;
	padding-top: 10px;
	
}


	</style>
</head>
<body>
<?php 	

session_start();
if(!isset($_SESSION['email']))
{
header("location:login.php");
}

 ?>


<main style="color:white;">

<img src="logo.png"> 


<ul class="news-list">
	<li class="news-list-item"><a href="manage.php" target="pages">DASHBOARD</a></li>
	<li class="news-list-item"><a href="manage.php" target="pages">Users</a></li>
	<li class="news-list-item"><a href="manage.php" target="pages">Manage Tickets</a></li>
	<li class="news-list-item"><a href="manage.php" target="pages">Manage Quotes</a></li>

</ul>




</main>










</body>
</html>