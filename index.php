<?php
session_start();
include("db_connect.php");
?>
<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>PawPlay Toys - Premium Pet Toys for Cats, Dogs &amp; Birds</title>
    <link href="css/styles.css" rel="stylesheet" />
</head>

<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <main>

        <section class="hero">
            <div class="hero-content">
                <h1 class="hero-title">Premium Toys for Your Beloved Pets</h1>
                <p class="hero-subtitle">Discover the best toys for cats, dogs, and birds. Quality guaranteed, happiness
                    delivered!</p>
                <button class="cta-button" onclick="scrollToCategories()">Shop Now</button>
            </div>
            <div class="hero-image">
                <img alt="Pet Illustration" class="pet-illustration-img" src="images/cat.png" />
                <img alt="Pet Illustration" class="pet-illustration-img" src="images/dog.png" />
                <img alt="Pet Illustration" class="pet-illustration-img" src="images/bird.png" />
            </div>
        </section>

        <section class="categories" id="categories">
            <div class="container">
                <h2 class="section-title">Shop by Pet Type</h2>
                <div class="category-grid">
                    <div class="category-card" onclick="location.href='cats.php'">
                        <img alt="Cat Icon" class="category-icon-img" src="images/cat.png" />
                        <h3>Cat Toys</h3>
                        <p>Interactive toys to keep your feline friends entertained</p>
                        <button class="category-btn">Shop Cat Toys</button>
                    </div>
                    <div class="category-card" onclick="location.href='dogs.php'">
                        <img alt="Dog Icon" class="category-icon-img" src="images/dog.png" />
                        <h3>Dog Toys</h3>
                        <p>Durable and fun toys for dogs of all sizes</p>
                        <button class="category-btn">Shop Dog Toys</button>
                    </div>
                    <div class="category-card" onclick="location.href='birds.php'">
                        <img alt="Bird Icon" class="category-icon-img" src="images/bird.png" />
                        <h3>Bird Toys</h3>
                        <p>Colorful and engaging toys for your feathered companions</p>
                        <button class="category-btn">Shop Bird Toys</button>
                    </div>
                </div>
            </div>
        </section>

        <section class="features">
            <div class="container">
                <h2 class="section-title">Why Choose PawPlay Toys?</h2>
                <div class="features-grid">
                    <div class="feature-item">
                        <div class="feature-icon"><img alt="" src="images/stars.png" /></div>
                        <h3>Premium Quality</h3>
                        <p>All toys are made from safe, non-toxic materials</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><img alt="" src="images/truck.png" /></div>
                        <h3>Fast Shipping</h3>
                        <p>Free delivery on orders over $50</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><img alt="" src="images/heart.png" /></div>
                        <h3>Happy Guarantee</h3>
                        <p>30-day money-back guarantee</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="js/main.js"></script>
</body>

</html>


