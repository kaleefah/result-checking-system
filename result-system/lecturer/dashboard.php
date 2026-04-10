<?php
session_start();
if ($_SESSION['role'] != 'lecturer') {
    header("Location: ../auth/login.php");
}
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="sidebar">
    <h4>Lecturer</h4>
    <a href="dashboard.php">Dashboard</a>
    <a href="upload-result.php">Upload Results</a>
    <a href="../auth/logout.php">Logout</a>
</div>

<div class="main">
    <div class="card p-4">
        <h3>Lecturer Dashboard</h3>
        <p>Upload and manage student results.</p>
    </div>
</div>
