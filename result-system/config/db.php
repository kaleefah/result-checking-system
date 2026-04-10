<?php
$conn = new mysqli("localhost", "root", "", "result_system");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
