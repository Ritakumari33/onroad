<?php
include 'config.php';
session_start();

if(!isset($_SESSION['username'])){
    header('Location: m_login.php');
    exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.rtl.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

  <div class="flex min-h-screen">

    <!-- Sidebar -->
    <div class="bg-gray-800 text-white w-64 p-5 flex flex-col">
      <h2 class="text-2xl font-bold mb-10">Mechanic Dashboard</h2>
        <nav class="flex flex-col space-y-4">
        <a href="me_dashb.php" class="hover:bg-gray-700 p-2 rounded font-bold">Dashboard</a>
        <a href="" class="hover:bg-gray-700 p-2 rounded font-bold">Payment</a>
        <a href="m_logout.php" class="hover:bg-gray-700 p-2 rounded">Logout</a>
      </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-8">
      <div class="flex justify-end mb-8">
        <a href="index.php"><button class="bg-gray-200 px-4 py-2 rounded">Home</button></a>
      </div>

      <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">My Profile</h3>

        <table class="table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Department</th>
              <th>Date of birth</th>
              <th>Password</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM mechanic WHERE username = '$username'";
            $result = mysqli_query($conn, $sql);
            if($result && mysqli_num_rows($result) > 0){
              $row = mysqli_fetch_assoc($result);
              echo '<tr>
                <td>'.htmlspecialchars($row['username']).'</td>
                <td>'.htmlspecialchars($row['email']).'</td>
                <td>'.htmlspecialchars($row['department']).'</td>
                <td>'.htmlspecialchars($row['dob']).'</td>
                <td>'.htmlspecialchars($row['password']).'</td>
              </tr>';
            } else {
              echo '<tr><td colspan="5" class="text-center text-red-500">No profile data found.</td></tr>';
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

</body>
</html>