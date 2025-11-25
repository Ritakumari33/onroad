<?php
include 'config.php';
if(isset($_POST['submit'])){
   $username=$_POST['username'];
   $email=$_POST['email'];
   $address=$_POST['address'];
   $city=$_POST['city'];
   $state=$_POST['state'];
   $zipcode=$_POST['zipcode'];
   $name=$_POST['name'];
   $cardnumber=$_POST['cardnumber'];
   $expmonth=$_POST['expmonth'];
   $expyear=$_POST['expyear'];
   $cvv=$_POST['cvv'];
   $sql="insert into `payment` (username,email,address,city,state,zipcode,name,cardnumber,expmonth,expyear,cvv) values('$username','$email','$address','$city','$state','$zipcode','$name','$cardnumber','$expmonth','$expyear','$cvv')";
   $result=mysqli_query($conn,$sql);
   if($result){
    "Data inserted Sucessfully";
   }else{
    die(mysqli_error($conn));
   }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PAYMENT</title>
  <link rel="stylesheet" href="style.css?v=<?=time();?>">
</head>
<body>
  <div class="container">
    <form method="post">
      <div class="row">
        <div class="column">
          <h3 class="title"> Billing Address</h3>
          <div class="input-box">
            <span>Full Name </span>
            <input type="text" placeholder="Your Name" name="username" required>
          </div>
          <div class="input-box">
            <span>Email </span>
            <input type="email" placeholder="Your Email" name="email" required>
          </div>
          <div class="input-box">
            <span>Address </span>
            <input type="text" placeholder="Your Address" name="address" required>
          </div>
          <div class="input-box">
            <span>city </span>
            <input type="text" placeholder="Your city" name="city" required>
          </div>
           <div class="flex">
            <div class="input-box">
            <span>State</span>
            <input type="text" placeholder="Your state" name="state" required>
            </div>
            <div class="input-box">
            <span>Zip code </span>
            <input type="number" placeholder="Your zip code" name="zipcode" required>
           </div>

          </div>
        </div>
        <div class="column">
          <h3 class="title">Payment</h3>
          <div class="input-box">
            <span>card Accepted</span>
            <img src="" alt="">
          </div>
          <div class="input-box">
            <span>Name on card</span>
            <input type="text" placeholder="Your name" name="name" required>
          </div>
          <div class="input-box">
            <span>Credit card number:</span>
            <input type="number" placeholder="Your card no." name="cardnumber" required>
          </div>
          <div class="input-box">
            <span>Exp month</span>
            <input type="text" placeholder="Your expiry month" name="expmonth" required>
          </div>
           <div class="flex">
            <div class="input-box">
            <span>Exp year</span>
            <input type="number" placeholder="Your expiry year"  name="expyear" required>
            </div>
            <div class="input-box">
            <span>CVV</span>
            <input type="number" placeholder="Your cvv no."  name="cvv" required>
           </div>

          </div>
        </div>

      </div>
      <button type="submit" class="btn" name="submit">submit</button>
      <!-- <div class="popup" id=popup>
        <img src="tik.png" alt="">
        <h2>Payment Sucessfully!</h2>
        <p>payment done you can makke bjhuyi hiuui hiui</p>
        <button type="button" onclick="closePopup()">OK</button>
      </div> -->
    </form>
  </div>
  <!-- <script>
    let popup = document.getElementById("popup");
    function openPopup(){
      popup.classlist.add("open-popup");
    }
    function classPopup(){
      popup.classlist.add("open-popup");
    }
  </script> -->
</body>
</html>