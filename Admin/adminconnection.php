<?php 
$conn=mysqli_connect("localhost","root","","crms");
if($conn)
{
	echo "dtabase is connected";
}else{
	echo "not connected";
}
?>