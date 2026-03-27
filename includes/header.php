<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog App</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/blog-app/assets/css/style.css">

    <style>
        .navbar-custom {
            background-color: #4da6ff;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 22px;
            color: white !important;
        }

        .nav-link {
            color: white !important;
            margin-left: 10px;
        }

        .nav-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom shadow">
    <div class="container">

        <!-- Left: Brand -->
        <a class="navbar-brand" href="/blog-app/index.php">
          <i class="bi bi-journal-text"></i> Blog 
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Right: Menu -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">

                <?php if(isset($_SESSION['user_id'])) { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/blog-app/pages/profile.php">Profile</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/blog-app/pages/create_post.php">Create Blog</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/blog-app/logout.php">Logout</a>
                    </li>

                <?php } else { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/blog-app/pages/login.php"><i class="bi bi-box-arrow-in-right"></i>  Login</a>
                    </li>

                <?php } ?>

            </ul>
        </div>

    </div>
</nav>

<div class="container">