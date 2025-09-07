<?php
session_start();
include 'db_connect.php';

// Generate a CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_POST) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Check user credentials
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_email'] = $user['email'];
            
            echo "<script>alert('Login successful!'); window.location.href='index.php';</script>";
        } else {
            $_SESSION['login_error'] = 'Invalid password!';
            echo "<script>window.location.href='login.php';</script>";
        }
    } else {
        $_SESSION['login_error'] = 'User not found!';
        echo "<script>window.location.href='login.php';</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Login - PawPlay Toys</title>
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
                            <h1>Welcome Back!</h1>
                            <p>Sign in to your PawPlay Toys account</p>
                        </div>
                        <?php if (isset($_SESSION['login_error'])): ?>
                            <div class="error-message">
                                <?php echo htmlspecialchars($_SESSION['login_error']); ?>
                            </div>
                            <?php unset($_SESSION['login_error']); ?>
                        <?php endif; ?>
                        <form class="auth-form" id="login-form" action="login_process.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input id="email" name="email" placeholder="Enter your email" required type="email" />
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input id="password" name="password" placeholder="Enter your password" required type="password" />
                            </div>
                            <div class="form-options">
                                <label class="checkbox-label">
                                    <input name="remember" type="checkbox" />
                                    <span class="checkmark"></span>
                                    Remember me
                                </label>
                                <a class="forgot-password" href="#">Forgot password?</a>
                            </div>
                            <button class="auth-btn" type="submit">Sign In</button>
                        </form>
                        <div class="auth-divider">
                            <span>or</span>
                        </div>
                        <div class="social-login">
                            <button class="social-btn google-btn">
                                <img alt="Google Icon" class="social-icon" src="images/google.png" />
                                Continue with Google
                            </button>
                            <button class="social-btn facebook-btn">
                                <img alt="Facebook Icon" class="social-icon" src="images/facebook.png" />
                                Continue with Facebook
                            </button>
                        </div>
                        <div class="auth-footer">
                            <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
                        </div>
                    </div>
                    <div class="auth-benefits">
                        <h3>Why create an account?</h3>
                        <ul class="benefits-list">
                            <li>
                                <img alt="Benefit Icon" class="benefit-icon" src="images/cart.png" />
                                <div>
                                    <h4>Faster Checkout</h4>
                                    <p>Save your information for quicker purchases</p>
                                </div>
                            </li>
                            <li>
                                <img alt="Benefit Icon" class="benefit-icon" src="images/box.png" />
                                <div>
                                    <h4>Order Tracking</h4>
                                    <p>Track your orders and view purchase history</p>
                                </div>
                            </li>
                            <li>
                                <img alt="Benefit Icon" class="benefit-icon" src="images/gift.png" />
                                <div>
                                    <h4>Exclusive Offers</h4>
                                    <p>Get special discounts and early access to new products</p>
                                </div>
                            </li>
                            <li>
                                <img alt="Benefit Icon" class="benefit-icon" src="images/heart.png" />
                                <div>
                                    <h4>Wishlist</h4>
                                    <p>Save your favorite toys for later</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="js/main.js"></script>
</body>

</html>