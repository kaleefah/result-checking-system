<?php
session_start();
include '../config/db.php';

if ($_POST) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $q = $conn->prepare("SELECT * FROM users WHERE email=?");
    $q->bind_param("s", $email);
    $q->execute();
    $res = $q->get_result();

    if ($res->num_rows == 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['role'] = $user['role'];
            $_SESSION['id'] = $user['id'];

            header("Location: ../".$user['role']."/dashboard.php");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <style>
        body{ font-family: Arial; background:#f2f2f2; display:flex; justify-content:center; align-items:center; height:100vh; }
        form{ background:#fff; padding:30px; border-radius:8px; box-shadow:0 0 10px #aaa; width:300px; }
        input{ width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc; }
        input[type=submit]{ background:#333; color:#fff; border:none; cursor:pointer; }
        input[type=submit]:hover{background:#555;}
        .error{ color:red; }
    </style>
</head>
<body>
    
</body>
</html>
<form method="post">
  <h3>Login</h3>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button>Login</button>
</form>
