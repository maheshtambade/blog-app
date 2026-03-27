<?php include("layout.php"); include("../config/db.php"); ?>

<h2>Dashboard</h2>

<?php
$users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$posts = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM posts"));
?>

<div class="row">
    <div class="col-md-4">
        <div class="card p-3 shadow">
            <h4>Total Users</h4>
            <h2><?= $users ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 shadow">
            <h4>Total Posts</h4>
            <h2><?= $posts ?></h2>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>