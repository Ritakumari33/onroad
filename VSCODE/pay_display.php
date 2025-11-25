<?php
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.rtl.min.css">
    <title>Document</title>
</head>
<body>
    <!-- <div class="container">
        <button class="btn btn-primary my-5"><a href="form.php" class="text-light">Add user</a>

    </button> -->
    </div>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">S no.</th>
      <th scope="col"> Full name</th>
      <th scope="col">Email</th>
      <th scope="col">Address</th>
      <th scope="col">City</th>
      <th scope="col">State</th>
      <th scope="col">Zip Code</th>
      <th scope="col">Name on card</th>
      <th scope="col">Card Number</th>
      <th scope="col">Expiry month</th>
      <th scope="col">Expiry year</th>
      <th scope="col">CVV</th>
    </tr>
  </thead>
  <tbody>
    <?php
$sql="select * from `payment`";
$result=mysqli_query($conn,$sql);
if($result){
    while($row=mysqli_fetch_assoc($result)){
      $id=$row['id'];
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
      echo'<tr>
      <th scope="row">'.$id.'</th>
      <td>'.$username.'</td>
      <td>'.$email.'</td>
      <td>'.$address.'</td>
      <td>'.$city.'</td>
      <td>'.$state.'</td>
      <td>'.$zipcode.'</td>
      <td>'.$name.'</td>
      <td>'.$cardnumber.'</td>
      <td>'.$expmonth.'</td>
      <td>'.$expyear.'</td>
      <td>'.$cvv.'</td>
      <td>
      <button class="btn btn-primary"><a href="pay_update.php? Updateid='.$id.'" class="text-light">Update</a></button>
      <button class="btn btn-danger"><a href="pay_delete.php? deleteid='.$id.'" class="text-light">Delete</a></button>
</td>
      </tr>
      ';
     }    
}
    ?>
    
  </tbody>
</table>
</body>
</html>