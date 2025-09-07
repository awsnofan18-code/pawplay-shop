<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" >
    <meta content="width=device-width, initial-scale=1.0" name="viewport" >
    <title>About Us - PawPlay Toys</title>
    <link href="css/styles.css" rel="stylesheet">
</head>

<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <main>
        <section class="page-header">
            <div class="container">
                <h1><img alt="About Icon" class="header-icon" src="images/info.png" /> About PawPlay Toys</h1>
                <p>Learn more about our mission and commitment to pet happiness</p>
                <nav class="breadcrumb">
                    <a href="index.php">Home</a> &gt; <span>About</span>
                </nav>
            </div>
        </section>
        <section class="about-content">
            <div class="container">
                <div class="about-hero">
                    <div class="about-text">
                        <h2>Our Story</h2>
                        <p>Founded in 2020, PawPlay Toys began as a small family business with a simple mission: to
                            create the highest quality toys that bring joy and enrichment to pets' lives. What started
                            in our garage has grown into a trusted brand that serves pet families across the country.
                        </p>
                        <p>We understand that pets are family members, and they deserve toys that are not only fun but
                            also safe, durable, and designed with their natural instincts in mind.</p>
                    </div>
                    <div class="about-image">
                        <div class="image-placeholder"><img alt="Shop Illustration" class="image-placeholder-img"
                                src="images/mall.png" /></div>
                    </div>
                </div>
                <div class="mission-section">
                    <h2>Our Mission</h2>
                    <div class="mission-grid">
                        <div class="mission-item">
                            <div class="mission-icon"><img alt="Quality Icon" class="mission-icon-img"
                                    src="images/arrow.png" /></div>
                            <h3>Quality First</h3>
                            <p>Every toy is carefully selected and tested to ensure it meets our high standards for
                                safety, durability, and fun.</p>
                        </div>
                        <div class="mission-item">
                            <div class="mission-icon"><img alt="Wellness Icon" class="mission-icon-img"
                                    src="images/green-hurt.png" /></div>
                            <h3>Pet Wellness</h3>
                            <p>We believe play is essential for pet health and happiness. Our toys promote physical
                                activity and mental stimulation.</p>
                        </div>
                        <div class="mission-item">
                            <div class="mission-icon"><img alt="Sustainability Icon" class="mission-icon-img"
                                    src="images/planet.png" /></div>
                            <h3>Sustainability</h3>
                            <p>We're committed to eco-friendly practices and sustainable materials whenever possible.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="values-section">
                    <h2>Why Choose PawPlay Toys?</h2>
                    <div class="values-content">
                        <div class="value-item">
                            <h3>Carefully Curated Selection</h3>
                            <p>We don't just sell toys – we curate them. Each product in our collection is hand-picked
                                by our team of pet experts who understand what makes pets happy and healthy.</p>
                        </div>
                        <div class="value-item">
                            <h3>Safety Guaranteed</h3>
                            <p>All our toys are made from non-toxic, pet-safe materials. We work only with manufacturers
                                who share our commitment to pet safety and quality.</p>
                        </div>
                        <div class="value-item">
                            <h3>Reliable Shipping</h3>
                            <p>We know you're excited to see your pet enjoy their new toy. That's why we offer fast,
                                reliable shipping with free delivery on orders over $50.</p>
                        </div>
                        <div class="value-item">
                            <h3>Happiness Guarantee</h3>
                            <p>If your pet isn't completely satisfied with their new toy, we'll make it right. Our
                                30-day money-back guarantee ensures your peace of mind.</p>
                        </div>
                    </div>
                </div>
                <div class="contact-section">
                    <h2>Get in Touch</h2>
                    <div class="contact-info">
                        <div class="contact-item">
                            <h3>Email Us</h3>
                            <p>info@pawplaytoys.com</p>
                            <p>support@pawplaytoys.com</p>
                        </div>
                        <div class="contact-item">
                            <h3>Call Us</h3>
                            <p>Customer Service: (555) 123-4567</p>
                            <p>Monday - Friday: 9 AM - 6 PM EST</p>
                        </div>
                        <div class="contact-item">
                            <h3>Visit Us</h3>
                            <p>123 Pet Paradise Lane</p>
                            <p>Pet City, PC 12345</p>
                        </div>
                        <div class="contact-item">
                            <h3>Follow Us</h3>
                            <p>@PawPlayToys on social media</p>
                            <p>Share your pet's joy with #PawPlayFun</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="js/main.js"></script>
</body>

</html>