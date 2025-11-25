

<?php
session_start();
$servername="localhost";
$username="root";
$password="";
$db="fuel_service";

$conn=new mysqli($servername,$username,$password,$db);

if($conn)
{
    //echo"connected sucessfully";
}
else{
    die(mysqli_error($conn));
}


?>