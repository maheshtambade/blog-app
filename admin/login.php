<?php include("../config/db.php"); session_start(); ?>

<?php
$msg = "";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND role='admin'");
    $admin = mysqli_fetch_assoc($res);

    if($admin && password_verify($password, $admin['password'])){
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['username'];

        header("Location: dashboard.php");
    } else {
        $msg = "Invalid Admin Credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow col-md-4">
        <h3 class="text-center">Admin Login</h3>

        <?php if($msg) echo "<div class='alert alert-danger'>$msg</div>"; ?>

        <form method="POST">
            <input type="text" name="username" class="form-control mb-3" placeholder="Username">
            <input type="password" name="password" class="form-control mb-3" placeholder="Password">
            <button name="login" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>

</body>
</html>