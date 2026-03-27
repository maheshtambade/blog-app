<?php session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { overflow-x: hidden; }
.sidebar {
    height: 100vh;
    background: #0d6efd;
    color: white;
    padding: 20px;
}
.sidebar a {
    color: white;
    display: block;
    padding: 10px;
    text-decoration: none;
}
.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}
</style>

</head>

<body>

<div class="row">

<!-- Sidebar -->
<div class="col-md-2 sidebar">

    <h4>Admin</h4>

    <a href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a>
    <a href="users.php"><i class="bi bi-people"></i> Users</a>
    <a href="posts.php"><i class="bi bi-file-post"></i> Posts</a>
    <a href="#"><i class="bi bi-person-circle"></i> <?= $_SESSION['admin_name'] ?></a>
    <a href="Profile.php"><i class="bi bi-person"></i> Profile</a>
    <a href="logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
    <hr>

    <!-- Admin dropdown -->
    <div class="dropdown">
       
        <!--
         <ul>
            <li href="logout.php">Logout</li>

         </ul>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
        </ul>-->
    </div>

</div>

<!-- Content -->
<div class="col-md-10 p-4">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>