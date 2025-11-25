
<?php
include 'config.php';
$id=$_GET['Updateid'];
$sql="select * from `request` where id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

      $name=$row['username'];
      $email=$row['email'];
      $mobile=$row['mobile'];
      $problem=$row['problem'];
      $city=$row['city'];
      

if(isset($_POST['submit'])){
   $username=$_POST['username'];
   $email=$_POST['email'];
   $mobile=$_POST['mobile'];
   $problem=$_POST['problem'];
   $city=$_POST['city'];
  

   $sql="update `request` set  id=$id,username='$username',email='$email',mobile='$mobile',problem='$problem',city='$city' where id=$id";
   $result=mysqli_query($conn,$sql);
   if($result){
    //echo "Data Updated Sucessfully";
    header('location:requests.php');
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
            <input type="text" class="form-control" placeholder="Enter your name" name="username"  value=<?php echo $name ;?> >
        </div>
        
        <div class="form-group">
            <label>Email</label>
            <input type="email" class="form-control" placeholder="Enter your Email" name="email"  value=<?php echo $email ;?> >
        </div>
        <div class="form-group">
            <label>phone number</label>
            <input type="number" class="form-control" placeholder="Enter your mobile" name=" mobile"  value=<?php echo $mobile ;?>>
        </div>
        <div class="form-group">
            <label>problem</label>
            <input type="text" class="form-control" placeholder="Problem?" name=" problem"  value=<?php echo $problem ;?>>
        </div>
        <div class="form-group">
            <label>City</label>
            <input type="text" class="form-control" placeholder="Enter your city" name="city"  value=<?php echo $city ;?>>
        </div>
        
        <button type="submit" class="btn btn-primary" name="submit">Update</button>
</div>
        </form>
    </div>  
  </body>
</html>