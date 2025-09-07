<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Sign Up - PawPlay Toys</title>
    <link href="css/styles.css" rel="stylesheet" />
</head>

<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <main>
        <section class="auth-section">
            <div class="container">
                <div class="auth-container">
                    <div class="auth-card">
                        <div class="auth-header">
                            <h1>Join PawPlay Toys!</h1>
                            <p>Create your account and start shopping for your pets</p>
                        </div>
                        <form class="auth-form" id="signup-form" action="signup_process.php" method="POST">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first-name">First Name</label>
                                    <input id="first-name" name="first_name" placeholder="Enter your first name"
                                        required="" type="text" />
                                </div>
                                <div class="form-group">
                                    <label for="last-name">Last Name</label>
                                    <input id="last-name" name="last_name" placeholder="Enter your last name" required=""
                                        type="text" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input id="email" name="email" placeholder="Enter your email" required=""
                                    type="email" />
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input id="password" name="password" placeholder="Create a password" required=""
                                    type="password" />
                                <small class="form-hint">Password must be at least 8 characters long</small>
                            </div>
                            <div class="form-group">
                                <label for="confirm-password">Confirm Password</label>
                                <input id="confirm-password" name="confirmPassword" placeholder="Confirm your password"
                                    required="" type="password" />
                            </div>
                            <div class="form-group">
                                <label for="pet-name">Pet Name (Optional)</label>
                                <input id="pet-name" name="pet_name" placeholder="Enter your pet's name" type="text" />
                            </div>
                            <div class="form-group">
                                <label>What pets do you have?</label>
                                <div class="checkbox-group">
                                    <label class="checkbox-label">
                                        <div class="fix">
                                            <div>
                                                <input name="pets" type="checkbox" value="cats" />
                                                <span class="checkmark"></span>
                                                Cats
                                            </div>
                                            <div>
                                                <img alt="Cat Icon" class="checkbox-icon" src="images/cat.png" />
                                            </div>
                                        </div>
                                    </label>
                                    <label class="checkbox-label">
                                        <div class="fix">
                                            <div>
                                                <input name="pets" type="checkbox" value="dogs" />
                                                <span class="checkmark"></span>
                                                Dogs
                                            </div>
                                            <div>
                                                <img alt="Dog Icon" class="checkbox-icon" src="images/dog.png" />
                                            </div>
                                        </div>
                                    </label>
                                    <label class="checkbox-label">
                                        <div class="fix">
                                            <div>
                                                <input name="pets" type="checkbox" value="birds" />
                                                <span class="checkmark"></span>
                                                Birds
                                            </div>
                                            <div>
                                                <img alt="Bird Icon" class="checkbox-icon" src="images/bird.png" />
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input checked="" name="newsletter" type="checkbox" />
                                    <span class="checkmark"></span>
                                    Subscribe to our newsletter for pet care tips and special offers
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input name="terms" required="" type="checkbox" />
                                    <span class="checkmark"></span>
                                    I agree to the <a class="terms-link" href="#">Terms of Service</a> and <a
                                        class="terms-link" href="#">Privacy Policy</a>
                                </label>
                            </div>
                            <button class="auth-btn" type="submit">Create Account</button>
                        </form>
                        <div class="auth-divider">
                            <span>or</span>
                        </div>
                        <div class="social-login">
                            <button class="social-btn google-btn">
                                <img alt="Google Icon" class="social-icon" src="images/google.png" />
                                Sign up with Google
                            </button>
                            <button class="social-btn facebook-btn">
                                <img alt="Facebook Icon" class="social-icon" src="images/facebook.png" />
                                Sign up with Facebook
                            </button>
                        </div>
                        <div class="auth-footer">
                            <p>Already have an account? <a href="login.php">Sign in here</a></p>
                        </div>
                    </div>
                    <div class="auth-benefits">
                        <h3>Join thousands of happy pet parents!</h3>
                        <div class="testimonials">
                            <div class="testimonial">
                                <p>"My cat absolutely loves the feather wand! Great quality and fast shipping."</p>
                                <span>- Sarah M.</span>
                            </div>
                            <div class="testimonial">
                                <p>"Best dog toys we've ever bought. Our golden retriever can't get enough!"</p>
                                <span>- Mike R.</span>
                            </div>
                            <div class="testimonial">
                                <p>"The bird toys are colorful and engaging. My parakeet loves them!"</p>
                                <span>- Emma L.</span>
                            </div>
                        </div>
                        <div class="signup-stats">
                            <div class="stat">
                                <h4>50,000+</h4>
                                <p>Happy Customers</p>
                            </div>
                            <div class="stat">
                                <h4>4.9/5</h4>
                                <p>Customer Rating</p>
                            </div>
                            <div class="stat">
                                <h4>100%</h4>
                                <p>Satisfaction Guarantee</p>
                            </div>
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