
<?php
include 'config.php';
$id=$_GET['Updateid'];
$sql="select * from `contect` where id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

      $name=$row['username'];
      $location=$row['location'];
      $email=$row['email'];
      $city=$row['city'];
      $mobile=$row['mobile'];

if(isset($_POST['submit'])){
   $username=$_POST['username'];
   $location=$_POST['location'];
   $email=$_POST['email'];
   $city=$_POST['city'];
   $mobile=$_POST['mobile'];

   $sql="update `contect` set  id=$id,username='$username',location='$location',email='$email',city='$city',mobile='$mobile' where id=$id";
   $result=mysqli_query($conn,$sql);
   if($result){
    //echo "Data Updated Sucessfully";
    header('location:display.php');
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
  </head>
  <body>
<div class="container" my-5>
        <form method ="post">
        <div class="form-group">
            <label>Name</label>
            <input type="text" class="form-control" placeholder="Enter your name" name="username" autocomplete="off" value=<?php echo $name ;?> >
        </div>
        <div class="form-group">
            <label>location</label>
            <input type="text" class="form-control" placeholder="Enter your location" name="location" autocomplete="off" value=<?php echo $location ;?>>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" class="form-control" placeholder="Enter your Email" name="email" autocomplete="off" value=<?php echo $email ;?> >
        </div>
        <div class="form-group">
            <label>City</label>
            <input type="text" class="form-control" placeholder="Enter your city" name="city" autocomplete="off" value=<?php echo $city ;?>>
        </div>
        <div class="form-group">
            <label>phone number</label>
            <input type="number" class="form-control" placeholder="Enter your mobile" name=" mobile" autocomplete="off" value=<?php echo $mobile ;?>>
        </div>
        <button type="submit" class="btn btn-primary" name="submit">Update</button>
</div>
        </form>
    </div>  
  </body>
</html>