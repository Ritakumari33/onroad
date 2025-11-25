<?php
include 'config.php';
if(isset($_POST['submit'])){
   $username=$_POST['username'];
   $location=$_POST['location'];
   $email=$_POST['email'];
   $city=$_POST['city'];
   $mobile=$_POST['mobile'];

   $sql="insert into `contect` (username,location,email,city,mobile) values('$username','$location','$email','$city','$mobile')";
   $result=mysqli_query($conn,$sql);
   if($result){
    //echo "Data inserted Sucessfully";
   }else{
    die(mysqli_error($conn));
   }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width= , initial-scale=1.0">
    <link rel="stylesheet" href="form.css?v=<?=time();?>">
    
    <title>Document</title>
</head>

<body>
    <header>

        <div class="navbar">

            <div class="icon">

                <img src="depositphotos_446351784-stock-illustration-initial-logo-company-name-colored.jpg" alt="t">
                
            </div>
            <h2 class="logo">Onword <br> Breakdown</h2>

            <div class="menu">
                <ul>
                    <li><a href="index.php">HOME</a></li>
                    <li><a href="about.php">ABOUT</a></li>
                    <li><a href="service.php">SERVICE</a></li>
                    <li><a href="form.php">CONTACT</a></li>
                    <li><a href="plans.php">PLANS</a></li>
                </ul>

            </div>
            <div class="search">
            <button class="btn">Login</button>
             <ul class="login-list">
                <li class="nav-item" ><a href="login.php">Admin</a></li>
                <li class="nav-item"><a href="m_login.php">Mechanic</a></li>
                <li class="nav-item"><a href="c_login.php">user</a></li>
              </ul>
                

            </div>
        </div>
    </header>
                    
    <main>
        <div class="info">
            <h1>Contact us for breakdown and fuel service</h1>
            <p>We are here to provide you a good service ,if you have any question about the <br>
                service we provide,easily use theform given below. We will try and respond to all of your <br>
                quaries within 24 hours.</p>

        </div>
        <div class="Contact">
            <h6><span> <b>Contect Information</b></span></h6>
            <p>Fill up the form and our team will get back to you as soon as possible form <br>
                and our team will get back to you as soon as possible.</p>
              <ul class="pg">
                <li><img src="call.png" height="30px" width="30px"> 9930-4248-680</li>
                <li><img src="mail.png" height="30px" width="30px"><u> mallicksuman@644</u></li>
                <li><img src="location.png" height="30px" width="30px"> onroad breakdown.com</li>
                <li><img src="glob.png" height="30px" width="30px">  kazi nazrul univercity, west bengol</li>
              </ul>      
        </div>
        <div class="Service">
            <h4><u>Service form</u></h4>
            <form  method="post">
                <label class="tx"></label>
                <input type="text" placeholder=" Enter Full name" name="username" autocomplete="off" required><br><br>
                <label class="tx"></label>
                <input type="text" placeholder=" Enter location" name="location" autocomplete="off"  required><br><br>
                <label class="tx"></label>
                <input type="email" placeholder=" Enter Email" name="email" autocomplete="off"  required><br><br>
                <label class="tx"></label>
                <input type="text" placeholder=" Enter City" name="city" autocomplete="off"  required><br><br>
                <label class="tx"></label>
                <input type="number" placeholder=" Enter mobile number" name="mobile" autocomplete="off"  required><br>
                
                <button type="submit" name="submit">Submit</button>
            </form> 
        </div>
</main>
<footer style="background-color: black; color: white;  font-family: sans-serif;">
    <div class="bottom-list">
      
      <!-- Apps -->
      <ul>
        <li><div class="bottom-c"><p>The Agency for good Service</p></li>
     <li> <div class=" bottom-a" style="margin-bottom: 20px;">
        <h3>Apps</h3><br>
        <p>Get it on</p>
        <p>
          <img src="google-play-icon.png" alt="" style="height: 24px;"> <p>google play</p>
          <img src="app-store-icon.png" alt="" style="height: 24px;"><p>app store</p>
        </p>
      </div></li>
  
      <!-- Popular Cities -->
      <li><div  class=" bottom" style="margin-bottom: 20px;">
        <h3>Popular Cities</h3><br>
        <p><strong>Noida:</strong> Tyre Puncture, Fuel Delivery, Towing, Key Lockout, Battery Jump Start, Instant Car Repair</p><br>
        <p><strong>Gurgaon:</strong> Tyre Puncture, Fuel Delivery, Towing, Key Lockout, Battery Jump Start, Instant Car Repair</p><br>
        <p><strong>Delhi:</strong> Tyre Puncture, Fuel Delivery, Towing, Key Lockout, Battery Jump Start, Instant Car Repair</p><br>
        <p><strong>Ghaziabad:</strong> Tyre Puncture, Fuel Delivery, Towing, Key Lockout, Battery Jump Start, Instant Car Repair</p>
      </div></li>
  
      <!-- Popular Services -->
      <li> <div class=" bottom"  style="margin-bottom: 20px;">
        <h3>Popular Services</h3><br>
        <p>Roadside Assistance | Service on Wheels | Car Sell Campaign | Motor Insurance | 2-wheeler | Commercial Car | Electric vehicle (EV) | B2B Deal</p>
      </div></li>
  
      <!-- Press and Links -->
     <li> <div  class=" bottom" style="margin-bottom: 20px;">
        <h3>Press</h3><br>
        <p>Blog | Login | Media | Shop | City Route Map Guide | Contact Us | Privacy & Policy | Terms & Conditions</p>
      </div></li>
  
      <!-- Contact Info -->
      <li> <div class=" bottom-b" >
        <h3>Contact</h3><br>
        <p>About Us</p>
        <p>Helpline (24 Hours): <a href="tel:+917409080706" style="color: white;">+91 7409080706</a></p>
        <p>
              <a href="#" style="margin-right: 10px;"><img src="facebook.png" alt="Facebook" style="height: 24px; color: white;">facebook</a>
              <a href="#" style="margin-right: 10px;"><img src="twitter.png" alt="Twitter" style="height: 24px; color: white;">Twitter</a>
              <a href="#" style="margin-right: 10px;"><img src="insta.png" alt="instagram" style="height: 24px; color: white; ">Instagram</a>
            </p>
      </div>
      </li>
      </ul>
    </div>
  </footer>

</body>

</html>