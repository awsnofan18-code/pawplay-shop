<?php
function active($file) { global $current; return $current === $file ? 'active' : ''; }
?>
<nav class="navbar">
    <div class="nav-container">
        <div class="nav-logo">
            <h1><img alt="PawPlay Toys Logo" src="images/logo.png" /> PawPlay Toys</h1>
        </div>
        <ul class="nav-menu">
        <li class="nav-item"><a href="index.php" class="nav-link <?= active('index.php') ?>">Home</a></li>
        <li class="nav-item"><a href="about.php" class="nav-link <?= active('about.php') ?>">About</a></li>
        <li class="nav-item"><a href="profile.php" class="nav-link <?= active('profile.php') ?>">Profile</a></li>
        <li class="nav-item"><a href="cart.php" class="nav-link <?= active('cart.php') ?>">Cart</a></li>
            <li class="nav-item">
                <?php if (isset($_SESSION["user_id"])) { ?>
                    <a class="nav-link" href="logout.php">Logout</a>
                <?php } else { ?>
                    <a class="nav-link" href="login.php">Login</a>
                <?php } ?>
            </li>
        </ul>
        <div class="hamburger">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
    </div>
</nav>
<?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
        <div class="logout-message">You have been logged out successfully.</div>
    <?php endif; ?>