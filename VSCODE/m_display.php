<?php
include'config.php';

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

    </button>
    </div> -->
    <h3>Mechanic table</h3>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">S no.</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Department</th>
      <th scope="col">Date of birth</th>
      <th scope="col">Password</th>
    </tr>
  </thead>
  <tbody>
    <?php
$sql="select * from `mechanic`";
$result=mysqli_query($conn,$sql);
if($result){
    while($row=mysqli_fetch_assoc($result)){
      $id=$row['id'];
      $username=$row['username'];
      $email=$row['email'];
     $department=$row['department'];
     $dob=$row['dob'];
     $password=$row['password'];
      echo'<tr>
      <th scope="row">'.$id.'</th>
      <td>'.$username.'</td>
      <td>'.$email.'</td>
      <td>'.$department.'</td>
      <td>'.$dob.'</td>
    <td>'.$password.'</td>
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