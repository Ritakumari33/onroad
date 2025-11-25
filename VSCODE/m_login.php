<?php
session_start();
include "config.php";
if($_SERVER["REQUEST_METHOD"]=="POST")
{
$email=mysqli_real_escape_string($conn,$_POST['email']);
$password=$_POST['password'];
$sql="SELECT * FROM mechanic WHERE email='$email'";
$result=mysqli_query($conn,$sql);
if($row=mysqli_fetch_assoc($result)){
    if(password_verify($password,$row['password'])){
        $_SESSION['username']=$row['username'];
        header('Location:me_dashb.php');
        exit();
    }else{
        $_SESSION['error']='Invalid password';
    }
}else{
    $_SESSION['error']='No User Found!';
}
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="\VSCODE\login.css?v=<?=time();?>">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    <div class="wrapper " id="wrapper">
    <?php if(isset($_SESSION['error'])) echo "<p class='error'>{$_SESSION['error']}</p>"; ?>
        <form method="post">
            <h1> Machenic Login</h1>
            <!-- <div class="inputbox">
                <input type="text" placeholder="Username" name="username" required>
                <img src="user.png" height="20px" width="20px">
            </div>  -->
           
            <div class="inputbox">
                <input type="email" placeholder="Email" name="email" required>
                <img src="user.png" height="20px" width="20px">
            </div>
            
            
            <div class="inputbox">
                <input type="password" placeholder="password" name="password" required>
                <img src="lock.png" height="20px" width="20px">
            </div>

            <div class="remember-forgot">
                <label><input type="checkbox">Remember Me</label>
                <a href="pass.php">Forgot Password</a>
            </div>
            <button type="submit" class="btn" onclick="closewrapper">Login</button>
            <div class="register-link">
                <p>Dont have an account?<a href="m_register.php">Register</a></p>
                <p>Back to<a href="index.php">Home</a></p>
            </div>

        </form>
    </div>
</body>

</html>