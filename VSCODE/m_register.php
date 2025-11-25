<?php
session_start();
include "config.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){

$username=$_POST['username'];
$email=$_POST['email'];
 $department=$_POST['department'];
$dob=$_POST['dob'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$sql="INSERT INTO mechanic(username,email,department,dob,password)VALUES('$username','$email','$department','$dob','$password')";
if(mysqli_query($conn,$sql)){
    $_SESSION['message']="Registration Successfull";
    header('Location:m_login.php');
}else{
    $_SESSION['error']="Registration Failed".mysqli_error($conn);
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="m_register.css?v=<?=time();?>">
</head>
<body>
    <div class="wrapper ">
        <form method="post">
            <h1> Machenic Registration</h1>
            <?php if(isset($_SESSION['error'])) echo "<p class='error'>{$_SESSION['error']}</p>"; ?>
            <div class="inputbox">
                <input type="text" placeholder="Username" name="username" autocomplate="off"required>
                </div>
            <div class="inputbox">
                <input type="email" placeholder="Email" name="email"autocomplate="off" required>
                </div>
                <div class="inputbox">
                <input type="text" placeholder="Department" name="department" autocomplate="off"required>
                </div>
                <div class="inputbox">
                <input type="date" placeholder="Date of Birth" name="dob" autocomplate="off"required>
                </div>
                <div class="inputbox">
                    <input type="password" placeholder="Password" name="password"autocomplate="off" required>
                    </div>
                    
            
            <button type="submit" class="btn" >Submit</button>
        

            <div class="register-link">
                <p>Already have an account?<a href="m_login.php">login</a></p>
            </div>
                
    
        </form>
        
    </div>
    
</body>
</html>