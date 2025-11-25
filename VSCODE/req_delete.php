<?php
include 'config.php';
if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];

    $sql="delete from `request` where id=$id";
    $result=mysqli_query($conn,$sql);
    if($result){
        header('location:requests.php');
        
    }
    else{
        die(mysqli_error($conn));
    }
}
?>