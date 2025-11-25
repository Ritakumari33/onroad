<?php
include'config.php';
session_start();
if(!isset($_SESSION['username'])){
    header('Location:login.php');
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
  
<link rel="stylesheet" href="dsahboard.css?v=<?=time();?>">
</head>
<body class="bg-gray-100 font-sans">

  <div class="flex min-h-screen">

    <!-- Sidebar -->
    <div class="bg-gray-800 text-white w-64 p-5 flex flex-col">
      <h2 class="text-2xl font-bold mb-10">Admin Dashboard</h2>
      <nav class="flex flex-col space-y-4">
        <a href="dashboard.php" class="hover:bg-gray-700 p-2 rounded ">Dashboard</a>
        <a href="c_dashb.php" class="hover:bg-gray-700 p-2 rounded">Users</a>
        <a href="view.php" class="hover:bg-gray-700 p-2 rounded">Orders</a>
        <a href="m_dashb.php" class="hover:bg-gray-700 p-2 rounded">Mechanic</a>
        <a href="req_dashb.php" class="hover:bg-gray-700 p-2 rounded">Requests</a>
        <a href="pay_dashb.php" class="hover:bg-gray-700 p-3 rounded font-bold">Payment</a>
        <a href="logout.php" class="hover:bg-gray-700 p-2 rounded">Logout</a>
      </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-8">
      <!-- Top Bar -->
      <div class="flex justify-end mb-8">
        <a href="index.php"><button class="bg-gray-200 px-4 py-2 rounded">home</button></a>
      </div>

      <!-- Website Overview -->
      <!-- <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow text-center">
          <p class="text-gray-500">Visitors</p>
          
        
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
        <h3 class="text-lg font-semibold mb-4">Payment Data</h3>        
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