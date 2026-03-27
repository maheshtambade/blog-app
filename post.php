<?php include("includes/header.php"); include("config/db.php"); ?>

<?php
$id = $_GET['id'];

$post = mysqli_query($conn, "
SELECT posts.*, users.username 
FROM posts 
JOIN users ON posts.user_id = users.id
WHERE posts.id='$id'
");

$data = mysqli_fetch_assoc($post);
?>

<div class="container mt-5">

    <!-- BLOG CARD -->
    <div class="card shadow blog-post-card">

        <!-- Image -->
        <img src="assets/uploads/<?= $data['image'] ?>" class="blog-post-img">

        <!-- Content -->
        <div class="card-body">

            <h2 class="blog-title"><?= $data['title'] ?></h2>

            <p class="text-muted">
                By <b><?= $data['username'] ?></b> | <?= date("d M Y", strtotime($data['created_at'])) ?>
            </p>

            <p class="blog-desc"><?= nl2br($data['description']) ?></p>

            <!-- LIKE BUTTON -->
            <form method="POST">
                <button name="like" class="btn btn-primary btn-sm">
                    👍 Like
                </button>
            </form>

        </div>
    </div>

    <!-- COMMENT SECTION -->
    <div class="card shadow mt-4 p-4">

        <h4>Add Comment</h4>

        <form method="POST">
            <textarea name="comment" class="form-control" rows="3" placeholder="Write your comment..." required></textarea>
            <button name="add_comment" class="btn btn-primary mt-2">Post Comment</button>
        </form>

        <hr>

        <h5>Comments</h5>

        <?php
        if(isset($_POST['like'])){
            $uid = $_SESSION['user_id'];
            mysqli_query($conn, "INSERT INTO likes(user_id, post_id) VALUES('$uid','$id')");
        }

        if(isset($_POST['add_comment'])){
            $c = mysqli_real_escape_string($conn, $_POST['comment']);
            $uid = $_SESSION['user_id'];

            mysqli_query($conn, "INSERT INTO comments(user_id, post_id, comment)
            VALUES('$uid','$id','$c')");
        }

        $comments = mysqli_query($conn, "
        SELECT comments.*, users.username 
        FROM comments 
        JOIN users ON comments.user_id = users.id
        WHERE post_id='$id'
        ORDER BY comments.created_at DESC
        ");

        while($row = mysqli_fetch_assoc($comments)){ ?>
            
            <div class="comment-box">
                <p class="mb-1">
                    <b><?= $row['username'] ?></b>
                </p>
                <p class="mb-0"><?= $row['comment'] ?></p>
            </div>

        <?php } ?>

    </div>

</div>

<!-- 🎨 STYLES -->
<style>

/* Blog Card */
.blog-post-card {
    border-radius: 15px;
    overflow: hidden;
}

/* Fixed Image */
.blog-post-img {
    width: 100%;
    height: 350px;
    object-fit: cover;
}

/* Title */
.blog-title {
    font-weight: bold;
}

/* Description */
.blog-desc {
    line-height: 1.6;
}

/* Comment Box */
.comment-box {
    background: #f4f8fb;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 10px;
}

</style>

