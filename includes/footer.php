<html>
    <head>
        <style>
/* Footer Base */
.footer {
    width: 100%;
    background: #4da6ff;
    color: white;
    padding: 40px 20px 20px;
}

/* Container */
.footer-container {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

/* Columns */
.footer-column {
    width: 30%;
    min-width: 250px;
    margin-bottom: 20px;
}

.footer-column h3 {
    margin-bottom: 15px;
}

/* Links */
.footer-column ul {
    list-style: none;
    padding: 0;
}

.footer-column ul li {
    margin-bottom: 8px;
}

.footer-column ul li a {
    color: white;
    text-decoration: none;
}

.footer-column ul li a:hover {
    text-decoration: underline;
}

/* Bottom */
.footer-bottom {
    text-align: center;
    margin-top: 10px;
}

/* Responsive */
@media (max-width: 768px) {
    .footer-container {
        flex-direction: column;
        text-align: center;
    }

    .footer-column {
        width: 100%;
    }
}
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>



<!-- Footer -->
<footer class="footer">

    <div class="footer-container">

        <!-- About -->
        <div class="footer-column">
            <h3>Blog App</h3>
            <p>
                A simple and modern blog platform where users can create,
                share, like, and comment on posts.
            </p>
        </div>

        <!-- Quick Links -->
        <div class="footer-column">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="/blog-app/index.php">Home</a></li>
                <li><a href="/blog-app/pages/create_post.php">Create Post</a></li>
                <li><a href="/blog-app/pages/profile.php">Profile</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="footer-column">
            <h3>Contact</h3>
            <p>📧 support@blogapp.com</p>
            <p>📍 India</p>
        </div>

    </div>

    <hr>

    <div class="footer-bottom">
        <p>© <?php echo date("Y"); ?> Blog App | All Rights Reserved</p>
    </div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>