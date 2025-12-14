<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
	
*{
	padding: 0px;
	margin: 0px;
	box-sizing: border-box;
}

section{
	display: flex;
	justify-content: space-around;
	margin: 50px 20px;
}
form{
	background: darkblue;
	padding: 120px 60px;
	border:2px solid black;
	border-radius: 5px;
}

input{
	width: 100%;
	padding: 10px;
}
label{
	color: white;
}

input[type='submit']
{
	background: black;
	color:white;
	text-transform: uppercase;

	margin-top: 20px;
}

</style>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<?php
include 'adminconnection.php';
$uid=$_GET['uids'];
$select="SELECT * FROM register where id='$uid'";
$query=mysqli_query($conn,$select);
while($fetch=mysqli_fetch_array($query))
{
	?>
	<section>

<form method="post">
<div class="">
	<label for="cname">Customer name</label>
<br>
	<input type="text" id="cname" name="c_name" value="<?php echo $fetch['username']; ?>">
</div>
	<label for="cemail">Email</label>
<br>
	<input type="email" id="cemail" name="c_email" value="<?php echo $fetch['email']; ?>">
</div>
<div class="">
	<label for="ccontact">Contact</label>
<br>
	<input type="text" id="ccontact" name="c_contact" value="<?php echo $fetch['contact']; ?>">
</div>
<div class="">
		<label for="password">password</label>
<br>
	<input type="password" id="password" name="password" value="<?php echo $fetch['password']; ?>">
</div>

<div>
	<input type="submit" name="submit" value="Add Customer" >
</div>
</form>
</section>
	<?php
}
?>
</body>
</html>
<?php
if(isset($_POST['submit']))
{
	$name=$_POST['c_name'];
	$email=$_POST['c_email'];
	$contact=$_POST['c_contact'];
	$password=$_POST['password'];
	$update="update register set username='$name',email='$email',contact=$contact,password=$password WHERE id='$uid'";
	$query1=mysqli_query($conn,$update);
	if($query1){
		header("location:customer.php");
	}
}
?>