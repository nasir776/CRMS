<?php 
include 'adminconnection.php';


$delete=$_GET['cids'];
$del="DELETE FROM register where id='$delete'";
$query=mysqli_query($conn,$del);
if($query)
{
header("location:customer.php");
}


 ?>