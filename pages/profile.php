<?php 
include("../includes/auth.php"); 
include("../config/db.php");
include("../includes/header.php");

$user_id = $_SESSION['user_id'];
$msg = "";

// Fetch user data
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));

// Update profile
if(isset($_POST['update'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if(!empty($password)){
        $password = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET username='$username', email='$email', password='$password' WHERE id='$user_id'");
    } else {
        mysqli_query($conn, "UPDATE users SET username='$username', email='$email' WHERE id='$user_id'");
    }

    $msg = "Profile updated successfully!";
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));
}

// Delete post
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM posts WHERE id='$delete_id' AND user_id='$user_id'");
    
    $msg = "Post deleted successfully!";
}

// Fetch posts
$posts = mysqli_query($conn, "SELECT * FROM posts WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f8fb;
        }

        .card {
            border-radius: 15px;
        }

        .table th {
            background: #4da6ff;
            color: white;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <!-- PROFILE FORM -->
    <div class="card shadow p-4 mb-5 col-md-6 mx-auto">
        <h3 class="text-center mb-3">My Profile</h3>

        <?php if($msg) { ?>
            <div id="successMsg" class="alert alert-success"><?= $msg ?></div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" value="<?= $user['username'] ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" value="<?= $user['email'] ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>New Password (optional)</label>
                <input type="password" name="password" class="form-control">
            </div>

            <button name="update" class="btn btn-primary w-100">Update Profile</button>

        </form>
    </div>

    <!-- USER POSTS -->
    <div class="card shadow p-4">
        <h3 class="mb-3">My Blog Posts</h3>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $i=1; while($row = mysqli_fetch_assoc($posts)) { ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= $row['title'] ?></td>
                        <td><?= date("d M Y", strtotime($row['created_at'])) ?></td>
                        <td>
                            <a href="edit_post.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <a href="profile.php?delete=<?= $row['id'] ?>" 
                              class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure to delete this post?')">
                                 Delete
                                 </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>

    </div>

</div>
<script>
    
setTimeout(function(){
    let msg = document.getElementById("successMsg");
    if(msg){
        msg.style.display = "none";
    }
}, 3000);

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>