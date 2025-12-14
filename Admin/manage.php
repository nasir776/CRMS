<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Customer Information</title>
	
</head>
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
table{
	width: 70%;

	text-align: center;
	height: 20%;
}




</style>
<body>


<section>
<table>

<tr>
	<th>cid</th>
	<th>Name</th>
	<th>Contact</th>
	<th>Action</th>
</tr>	

<?php 
	
include 'adminconnection.php';

	 
$select="SELECT * FROM register order by id desc";
$query1=mysqli_query($conn,$select);
$rows=mysqli_num_rows($query1);
if($rows > 0)
{
	while($fetch=mysqli_fetch_array($query1))
{
	?>
<tr>
	<td><?php echo $fetch['id']; ?></td>
	<td><?php echo $fetch['username']; ?></td>
	<td><?php echo $fetch['contact']; ?></td>
	<td><a href="view_quotes.php?vid=<?php echo $fetch['id']; ?>"><button>view</button></a></td>
</tr>


	<?php
}


}else{
	?>
<tr>
	<td colspan="6">data is not avaiable </td>
</tr>
	<?php
}


 ?>


</table>

</section>




</body>
</html>

