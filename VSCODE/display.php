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
    <div class="container">
        <button class="btn btn-primary my-5"><a href="form.php" class="text-light">Add user</a>

    </button>
    </div>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">S no.</th>
      <th scope="col">Name</th>
      <th scope="col">Location</th>
      <th scope="col">email</th>
      <th scope="col">City</th>
      <th scope="col">Mobile</th>
    </tr>
  </thead>
  <tbody>
    <?php
$sql="select * from `contect`";
$result=mysqli_query($conn,$sql);
if($result){
    while($row=mysqli_fetch_assoc($result)){
      $id=$row['id'];
      $username=$row['username'];
      $location=$row['location'];
      $email=$row['email'];
      $city=$row['city'];
      $mobile=$row['mobile'];
      echo'<tr>
      <th scope="row">'.$id.'</th>
      <td>'.$username.'</td>
      <td>'.$location.'</td>
      <td>'.$email.'</td>
      <td>'.$city.'</td>
      <td>'.$mobile.'</td>
      <td>
      <button class="btn btn-primary"><a href="update.php? Updateid='.$id.'" class="text-light">Update</a></button>
      <button class="btn btn-danger"><a href="delete.php? deleteid='.$id.'" class="text-light">Delete</a></button>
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