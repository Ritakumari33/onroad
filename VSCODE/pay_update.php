
<?php
include 'config.php';
$id=$_GET['Updateid'];
$sql="select * from `payment` where id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$username=$row['username'];
$email=$row['email'];
$address=$row['address'];
$city=$row['city'];
$state=$row['state'];
$zipcode=$row['zipcode'];
$name=$row['name'];
$cardnumber=$row['cardnumber'];
$expmonth=$row['expmonth'];
$expyear=$row['expyear'];
$cvv=$row['cvv'];  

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

   $sql="update `payment` set  id=$id,username='$username',email='$email',address='$address',city='$city',state='$state',zipcode='$zipcode',name='$name',cardnumber='$cardnumber',expmonth='$expmonth',expyear='$expyear',cvv='$cvv' where id=$id";
   $result=mysqli_query($conn,$sql);
   if($result){
    //echo "Data Updated Sucessfully";
    header('location:pay_display.php');
   }else{
    die(mysqli_error($conn));
   }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.rtl.min.css">
    <title>document</title>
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
            <input type="text" placeholder="Your Name" name="username" autocomplete="off" value=<?php echo $username ;?> >
          </div>
          <div class="input-box">
            <span>Email </span>
            <input type="email" placeholder="Your Email" name="email" autocomplete="off" value=<?php echo $email ;?>  >
          </div>
          <div class="input-box">
            <span>Address </span>
            <input type="text" placeholder="Your Address" name="address" autocomplete="off" value=<?php echo $address ;?> >
          </div>
          <div class="input-box">
            <span>city </span>
            <input type="text" placeholder="Your city" name="city" autocomplete="off" value=<?php echo $city ;?> >
          </div>
           <div class="flex">
            <div class="input-box">
            <span>State</span>
            <input type="text" placeholder="Your state" name="state" autocomplete="off" value=<?php echo $state;?> >
            </div>
            <div class="input-box">
            <span>Zip code </span>
            <input type="number" placeholder="Your zip code" name="zipcode" autocomplete="off" value=<?php echo $zipcode;?>>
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
            <input type="text" placeholder="Your name" name="name" autocomplete="off" value=<?php echo $name;?> >
          </div>
          <div class="input-box">
            <span>Credit card number:</span>
            <input type="number" placeholder="Your card no." name="cardnumber" autocomplete="off" value=<?php echo $cardnumber ;?> >
          </div>
          <div class="input-box">
            <span>Exp month</span>
            <input type="text" placeholder="Your expiry month" name="expmonth" autocomplete="off" value=<?php echo $expmonth ;?> >
          </div>
           <div class="flex">
            <div class="input-box">
            <span>Exp year</span>
            <input type="number" placeholder="Your expiry year"  name="expyear" autocomplete="off" value=<?php echo $expyear ;?> >
            </div>
            <div class="input-box">
            <span>CVV</span>
            <input type="number" placeholder="Your cvv no."  name="cvv" autocomplete="off" value=<?php echo $cvv;?> >
           </div>

          </div>
        </div>

      </div>
      <button type="submit" class="btn" name="submit">update</button>
    </form>
  </div>
  </body>
</html>