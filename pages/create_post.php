<?php include("../includes/auth.php"); include("../config/db.php"); ?>

<?php
$msg = "";

if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $user_id = $_SESSION['user_id'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if($image){
        move_uploaded_file($tmp, "../assets/uploads/".$image);

        mysqli_query($conn, "INSERT INTO posts(user_id,title,description,image)
        VALUES('$user_id','$title','$desc','$image')");

        header("Location: ../index.php");
    } else {
        $msg = "Image is required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Blog</title>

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

            <h3 class="text-center form-title mb-3">Create Blog Post</h3>

            <?php if($msg != "") { ?>
                <div class="alert alert-danger"><?= $msg ?></div>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter blog title" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Write your blog..." required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Image</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <button name="submit" class="btn btn-primary w-100">Publish Post</button>

            </form>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>