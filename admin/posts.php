<?php include("layout.php"); include("../config/db.php"); ?>

<h3>All Posts</h3>

<table class="table table-bordered shadow">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>User</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php
$res = mysqli_query($conn, "
SELECT posts.*, users.username 
FROM posts 
JOIN users ON posts.user_id = users.id
");

while($row = mysqli_fetch_assoc($res)){
?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['title'] ?></td>
    <td><?= $row['username'] ?></td>
    <td><?= $row['created_at'] ?></td>
    <td>
        <a href="delete_post.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php } ?>

</table>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>