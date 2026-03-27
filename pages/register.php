<?php include("../config/db.php"); ?>

<?php
$msg = "";

if(isset($_POST['register'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check existing user
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' OR username='$username'");
    
    if(mysqli_num_rows($check) > 0){
        $msg = "User already exists with same email or username!";
    } else {
        mysqli_query($conn, "INSERT INTO users(username,email,password)
        VALUES('$username','$email','$password')");

        header("Location: login.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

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

            <h3 class="text-center mb-3">Create Account</h3>

            <?php if($msg != "") { ?>
                <div class="alert alert-danger"><?= $msg ?></div>
            <?php } ?>

            <form method="POST">
                <input type="text" name="username" placeholder="Username" class="form-control mb-3" required>

                <input type="email" name="email" placeholder="Email" class="form-control mb-3" required>

                <input type="password" name="password" placeholder="Password" class="form-control mb-3" required>

                <button name="register" class="btn btn-primary w-100">Register</button>
            </form>

            <p class="text-center mt-3">
                Already have account? <a href="login.php">Login</a>
            </p>

        </div>
    </div>

</div>

</body>
</html>