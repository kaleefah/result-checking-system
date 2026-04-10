<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Result Management System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .hero {
            background: linear-gradient(135deg, #111, #2b2b2b);
            color: #fff;
            padding: 100px 20px;
        }

        .hero h1 span {
            color: #bdbdbd;
        }

        .btn-custom {
            background: #111;
            color: #fff;
            border-radius: 30px;
            padding: 10px 25px;
            border: 1px solid #444;
        }

        .btn-custom:hover {
            background: #333;
            color: #fff;
        }

        .feature-box {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: transform .3s;
        }

        .feature-box:hover {
            transform: translateY(-8px);
        }

        footer {
            background: #111;
            color: #aaa;
            padding: 30px 0;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">ResultSys</a>
        <div>
            <a href="auth/login.php" class="btn btn-sm btn-outline-light">Login</a>
            <a href="auth/register.php" class="btn btn-sm btn-light ms-2">Register</a>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero text-center">
    <div class="container">
        <h1 class="display-5 fw-bold">
            Web-Based <span>Result Management System</span>
        </h1>
        <p class="mt-4">
            A secure, fast, and reliable platform for managing academic results
        </p>

        <div class="mt-4">
            <a href="auth/login.php" class="btn btn-custom me-2">Get Started</a>
            <a href="auth/register.php" class="btn btn-outline-light">Create Account</a>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">System Features</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-box text-center">
                    <h5>Secure Access</h5>
                    <p>Role-based login ensures users access only permitted resources.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-box text-center">
                    <h5>Fast Result Processing</h5>
                    <p>Lecturers upload results instantly without manual paperwork.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-box text-center">
                    <h5>Accurate Records</h5>
                    <p>All results are stored securely in a centralized database.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- USER ROLES -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">User Roles</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-box">
                    <h5>Administrator</h5>
                    <p>Manages users, courses, and overall system operations.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-box">
                    <h5>Lecturer</h5>
                    <p>Uploads and manages student academic results.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-box">
                    <h5>Student</h5>
                    <p>Views personal academic results securely.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container text-center">
        <p class="mb-1">&copy; <?php echo date("Y"); ?> Result Management System</p>
        <small>Final Year Project | Computer Science</small>
    </div>
</footer>

</body>
</html>
