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



<ul class="news-list">
	<li class="news-list-item"><a href="linkshow.php" target="pages">DASHBOARD</a></li>
	<li class="news-list-item"><a href="change_password.php" target="pages">Change Password</a></li>
	<li class="news-list-item"><a href="employee.php" target="pages">Profile</a></li>
	<li class="news-list-item"><a href="request_quote.php" target="pages">Request Quote</a></li>
	<li class="news-list-item"><a href="create_ticket.php" target="pages">Create Ticket</a></li>
	<li class="news-list-item"><a href="#">View Tickets</a></li>
</ul>




</main>










</body>
</html>