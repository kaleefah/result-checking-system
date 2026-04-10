<?php session_start();
if ($_SESSION['role'] != 'admin') header("Location: ../auth/login.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="sidebar">
  <h4>Admin</h4>
  <a href="manage-users.php">Manage Users</a>
  <a href="manage-courses.php">Manage Courses</a>
  <a href="../auth/logout.php">Logout</a>
</div>

<div class="main">
  <div class="card p-4">
    <h3>Admin Dashboard</h3>
    <p>System overview</p>
  </div>
</div>
