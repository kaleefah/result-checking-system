<?php
session_start();
if ($_SESSION['role'] != 'student') {
    header("Location: ../auth/login.php");
}
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="sidebar">
    <h4>Student</h4>
    <a href="dashboard.php">Dashboard</a>
    <a href="view-result.php">View Results</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<div class="main">
    <div class="card p-4">
        <h3>Student Dashboard</h3>
        <p>Welcome. You can view your academic results here.</p>
    </div>
</div>
