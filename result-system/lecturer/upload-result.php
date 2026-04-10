<?php
session_start();
include '../config/db.php';

if ($_SESSION['role'] != 'lecturer') {
    header("Location: ../auth/login.php");
}

if ($_POST) {
    $student = $_POST['student'];
    $course = $_POST['course'];
    $score = $_POST['score'];

    if ($score >= 70) $grade = "A";
    elseif ($score >= 60) $grade = "B";
    elseif ($score >= 50) $grade = "C";
    elseif ($score >= 45) $grade = "D";
    else $grade = "F";

    $conn->query("
        INSERT INTO results (student_id, course_id, score, grade)
        VALUES ('$student','$course','$score','$grade')
    ");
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
        <h3>Upload Result</h3>

        <form method="post">
            <input type="number" name="student" placeholder="Student ID" required>
            <input type="number" name="course" placeholder="Course ID" required>
            <input type="number" name="score" placeholder="Score" required>

            <button>Submit Result</button>
        </form>
    </div>
</div>
