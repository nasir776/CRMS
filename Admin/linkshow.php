<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>link show </title>
	<style type="text/css">
		
*{
	margin: 0px;
	padding: 0px;
	box-sizing: border-box;

}
main{
display: grid;
grid-template-rows:repeat(2, 200px);
grid-template-columns: repeat(2, 1fr);
grid-gap: 30px;
margin:50px 20px;
}

.page {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 10px; /* Adds space between icon and text */
			color: white;
			border-radius: 5px;
			text-transform: capitalize;
		}
.page1{
	background: #327fa8;
}
.page2{
	background: #473333;
}

.page3{
	background: #c4a5a5;
}
i{
	font-size: 50px;
}
a{
	color: white;
	text-decoration: none;
	cursor: pointer;
	padding: 20px;
}

	</style>
</head>
<body>


<main>
	
	<div class="page page1"><a href="manage.php"><i class="fa-solid fa-users"></i></i>Overall visitors</a></div>
	<div class="page page2"><a href="manage.php" target="pages">Register users</a></div>
	<div class="page page3"><a href="manage.php" target="pages">Quote Request</a></div>
	<div class="page page3"><a href="manage.php" target="pages">Overall Ticket</a></div>



</main>



</body>
</html>