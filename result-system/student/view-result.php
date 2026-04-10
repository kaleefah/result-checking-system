<?php
session_start();
include '../config/db.php';

if ($_SESSION['role'] != 'student') {
    header("Location: ../auth/login.php");
}

$student_id = $_SESSION['id'];

$query = $conn->query("
    SELECT courses.course_code, courses.course_title, results.score, results.grade
    FROM results
    JOIN courses ON results.course_id = courses.id
    WHERE results.student_id = $student_id
");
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
        <h3>My Results</h3>

        <table width="100%" cellpadding="10">
            <tr>
                <th>Course Code</th>
                <th>Course Title</th>
                <th>Score</th>
                <th>Grade</th>
            </tr>

            <?php while ($row = $query->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['course_code'] ?></td>
                <td><?= $row['course_title'] ?></td>
                <td><?= $row['score'] ?></td>
                <td><?= $row['grade'] ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
