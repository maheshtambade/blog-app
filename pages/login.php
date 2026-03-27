<?php include("../config/db.php"); session_start(); ?>

<?php
$msg = "";

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($res);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../index.php");
    } else {
        $msg = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #e3f2fd, #bbdefb);
        }

        .card {
            border-radius: 15px;
            padding: 25px;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    
    <div class="col-md-4">
        <div class="card shadow">

            <h3 class="text-center mb-3">Login</h3>

            <?php if($msg != "") { ?>
                <div class="alert alert-danger"><?= $msg ?></div>
            <?php } ?>

            <form method="POST">
                <input type="email" name="email" placeholder="Email" class="form-control mb-3" required>

                <input type="password" name="password" placeholder="Password" class="form-control mb-3" required>

                <button name="login" class="btn btn-primary w-100">Login</button>
            </form>

            <p class="text-center mt-3">
                Don't have account? <a href="register.php">Register</a>
            </p>

        </div>
    </div>

</div>

</body>
</html>