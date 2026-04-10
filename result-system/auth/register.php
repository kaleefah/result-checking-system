<?php
include '../config/db.php';

if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)"
    );
    $stmt->bind_param("ssss", $name, $email, $password, $role);
    $stmt->execute();

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="main" style="margin-left:0; max-width:400px; margin:auto;">
    <div class="card p-4">
        <h3>Create Account</h3>

        <form method="post">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>

            <select name="role" required>
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="lecturer">Lecturer</option>
            </select>

            <input type="password" name="password" placeholder="Password" required>

            <button>Register</button>
        </form>

        <p style="margin-top:10px;">
            Already registered? <a href="login.php">Login</a>
        </p>
    </div>
</div>

</body>
</html>
