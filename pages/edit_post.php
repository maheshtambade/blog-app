<?php 
include("../includes/auth.php"); 
include("../config/db.php");
include("../includes/header.php");

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$msg = "";
$error = "";

// Fetch existing post
$post = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM posts WHERE id='$id' AND user_id='$user_id'"));

if(isset($_POST['update'])){
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);

    // Validation
    if(empty($title) || empty($desc)){
        $error = "All fields are required!";
    } else {
        $title = mysqli_real_escape_string($conn, $title);
        $desc = mysqli_real_escape_string($conn, $desc);

        mysqli_query($conn, "UPDATE posts SET title='$title', description='$desc' WHERE id='$id' AND user_id='$user_id'");
        
        $msg = "Post updated successfully!";
        $post = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM posts WHERE id='$id'"));
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #e3f2fd, #bbdefb);
        }

        .card {
            border-radius: 15px;
        }

        .form-title {
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="col-md-6 col-lg-5">
        <div class="card shadow p-4">

            <h3 class="text-center form-title mb-3">Edit Blog Post</h3>

            <!-- Error Message -->
            <?php if($error) { ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php } ?>

            <!-- Success Message -->
            <?php if($msg) { ?>
                <div class="alert alert-success"><?= $msg ?></div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input 
                        type="text" 
                        name="title" 
                        value="<?= $post['title'] ?>" 
                        class="form-control" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea 
                        name="description" 
                        class="form-control" 
                        rows="4" 
                        required
                    ><?= $post['description'] ?></textarea>
                </div>

                <button name="update" class="btn btn-primary w-100">
                    Update Post
                </button>

            </form>

        </div>
    </div>

</div>
<script>
setTimeout(function(){
    let msg = document.querySelector(".alert-success");
    if(msg){
        msg.style.display = "none";
    }
}, 3000);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>