<?php include("layout.php"); include("../config/db.php"); ?>

<?php
$id = $_SESSION['admin_id'];

$res = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$admin = mysqli_fetch_assoc($res);

if(isset($_POST['update'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "UPDATE users SET username='$username', password='$password' WHERE id='$id'");

    echo "<div class='alert alert-success'>Updated!</div>";
}
?>

<h3>Profile</h3>

<form method="POST" class="col-md-4">
    <input type="text" name="username" value="<?= $admin['username'] ?>" class="form-control mb-2">
    <input type="password" name="password" placeholder="New Password" class="form-control mb-2">
    <button name="update" class="btn btn-primary">Update</button>
</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>