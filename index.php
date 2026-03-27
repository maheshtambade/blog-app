<?php include("includes/header.php"); include("config/db.php"); ?>

<!-- CLOSE HEADER CONTAINER -->
</div>
<style>
.hero-section {
    width: 100%;
    height: 60vh;
    background: linear-gradient(to right, #4da6ff, #6ec6ff);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Content Center */
.hero-content {
    max-width: 700px;
    padding: 20px;
}

/* Title */
.hero-title {
    font-size: 3rem;
    font-weight: bold;
}

/* Subtitle */
.hero-subtitle {
    font-size: 1.2rem;
    margin-top: 10px;
}

/* Button */
.hero-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 25px;
    background: white;
    color: #4da6ff;
    text-decoration: none;
    border-radius: 25px;
    font-weight: bold;
}

/* Card fixed height */
.blog-card {
    border-radius: 15px;
    overflow: hidden;
    transition: 0.3s;
    height: 100%;
    display: flex;
    flex-direction: column;
}

/* Image fixed size */
.blog-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

/* Ensure equal spacing */
.card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* Section */
.feedback-section {
    background: #f4f8fb;
    padding: 50px 0;
}

/* Carousel Container */
.carousel-container {
    overflow: hidden;
    width: 100%;
}

/* Track */
.carousel-track {
    display: flex;
    width: max-content;
    animation: scroll 20s linear infinite;
}

/* Card */
.feedback-card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    margin: 0 15px;
    min-width: 300px;
    max-width: 300px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.feedback-card p {
    font-size: 14px;
    margin-bottom: 10px;
}

.feedback-card h6 {
    text-align: right;
    color: #4da6ff;
}

/* Animation */
@keyframes scroll {
    from {
        transform: translateX(0);
    }
    to {
        transform: translateX(-50%);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .feedback-card {
        min-width: 250px;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }
}
</style>
<!-- 🌟 FULL WIDTH HERO -->
<section class="hero-section">
    <div class="hero-content text-center">
        <h1 class="hero-title">Read. Learn. Grow.</h1>
        <p class="hero-subtitle">
            Discover ideas, insights, and stories that inspire your journey.
        </p>
        <a href="/blog-app/pages/create_post.php" class="hero-btn">Start Writing</a>
    </div>
</section>

<!-- 📝 BLOG POSTS -->
<div class="container mt-5">

    <h2 class="mb-4 text-center">Latest Blogs</h2>

    <div class="row">
        <?php
        $posts = mysqli_query($conn, "
        SELECT posts.*, users.username 
        FROM posts 
        JOIN users ON posts.user_id = users.id
        ORDER BY posts.created_at DESC
        ");

        while($row = mysqli_fetch_assoc($posts)) { ?>
        
        <div class="col-md-4 mb-4">
    <div class="card blog-card shadow h-100">

        <img src="assets/uploads/<?= $row['image'] ?>" class="card-img-top blog-img">

        <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= $row['title'] ?></h5>

            <p class="card-text">
                <?= substr($row['description'], 0, 100) ?>...
            </p>

            <p class="text-muted small mt-auto">
                By <?= $row['username'] ?> | <?= date("d M Y", strtotime($row['created_at'])) ?>
            </p>

            <a href="post.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm mt-2">
                Read More
            </a>
        </div>

    </div>
</div>

        <?php } ?>
    </div>

</div>

<!-- 💬 FEEDBACK SECTION -->
<section class="feedback-section mt-5">

    <h2 class="text-center mb-4">What Our Users Say</h2>

    <div class="carousel-container">
        <div class="carousel-track">

            <!-- Card 1 -->
            <div class="feedback-card">
                <p>
                    "This blog platform helped me improve my writing skills and share my ideas with the world."
                </p>
                <h6>- Rahul Sharma</h6>
            </div>

            <!-- Card 2 -->
            <div class="feedback-card">
                <p>
                    "Clean UI and easy to use. Posting blogs and interacting with others is super smooth."
                </p>
                <h6>- Priya Patel</h6>
            </div>

            <!-- Card 3 -->
            <div class="feedback-card">
                <p>
                    "I love how simple and fast the platform is. Great experience for beginners!"
                </p>
                <h6>- Amit Verma</h6>
            </div>

            <!-- Card 4 -->
            <div class="feedback-card">
                <p>
                    "The admin panel and features are very useful. Perfect for learning full-stack development."
                </p>
                <h6>- Sneha Gupta</h6>
            </div>

            <!-- Duplicate cards for smooth loop -->
            <div class="feedback-card">
                <p>
                    "This blog platform helped me improve my writing skills and share my ideas with the world."
                </p>
                <h6>- Rahul Sharma</h6>
            </div>

            <div class="feedback-card">
                <p>
                    "Clean UI and easy to use. Posting blogs and interacting with others is super smooth."
                </p>
                <h6>- Priya Patel</h6>
            </div>

        </div>
    </div>

</section>

<?php include("includes/footer.php"); ?>