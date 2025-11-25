<?php
include'config.php';
session_start();
if(!isset($_SESSION['username'])){
    header('Location:m_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.rtl.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

  <div class="flex min-h-screen">

    <!-- Sidebar -->
    <div class="bg-gray-800 text-white w-64 p-5 flex flex-col">
      <h2 class="text-2xl font-bold mb-10">Mechanic Dashboard</h2>
      <nav class="flex flex-col space-y-4">
      <a href="dashboard.php" class="hover:bg-gray-700 p-2 rounded  ">Dashboard</a>
        <a href="c_dashb.php" class="hover:bg-gray-700 p-2 rounded">Users</a>
        <a href="view.php" class="hover:bg-gray-700 p-2 rounded">Orders</a>
        <a href="m_dashb.php" class="hover:bg-gray-700 p-3 rounded font-bold">Mechanic</a>
        <a href="req_dashb.php" class="hover:bg-gray-700 p-2 rounded">Requests</a>
        <a href="pay_dashb.php" class="hover:bg-gray-700 p-2 rounded ">Payment</a>
        <a href="logout.php" class="hover:bg-gray-700 p-2 rounded">Logout</a>
      </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-8">
      <!-- Top Bar -->
      <div class="flex justify-end mb-8">
        <a href=""><button class="bg-gray-200 px-4 py-2 rounded">Profile</button></a>
      </div>

      <!-- Website Overview -->
      <!-- <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow text-center">
          <p class="text-gray-500">Visitors</p>
          <h3 class="text-2xl font-bold">12.4K</h3>
        </div>
        <div class="bg-white p-6 rounded-lg shadow text-center">
          <p class="text-gray-500">Orders</p>
          
          <h3 class="text-2xl font-bold text-green-600">1.2K</h3>
        </div>
        <div class="bg-white p-6 rounded-lg shadow text-center">
          <p class="text-gray-500">Earnings</p>
          <h3 class="text-2xl font-bold text-purple-600">9.5K</h3>
        </div>
        <div class="bg-white p-6 rounded-lg shadow text-center">
          <p class="text-gray-500">Balance</p>
          <h3 class="text-2xl font-bold text-blue-600">1.7K</h3>
        </div>
      </div> -->

      <!-- Graphs and Charts -->
      <!-- <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow">
          <h3 class="text-lg font-semibold mb-4">Visitors & Orders</h3>
          <div class="h-48 bg-gray-100 flex items-center justify-center text-gray-400">
            Chart Placeholder
          </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
          <h3 class="text-lg font-semibold mb-4">Earnings by Category</h3>
          <div class="h-48 bg-gray-100 flex items-center justify-center text-gray-400">
            Donut Chart Placeholder
          </div>
        </div>
      </div> -->

      <!-- Recent Orders -->
      <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">our mechanic</h3>
        
    <table class="table">
  <thead>
    <tr>
      <th scope="col">S no.</th>
      <th scope="col">Name</th>
      <th scope="col">email</th>
      <th scope="col">department</th>
      <th scope="col">dob</th>
      <th scope="col">password</th>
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
      </div>

    </div>

  </div>

</body>
</html>