<?php
session_start();
include 'db_connect.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


if (!isset($_SESSION['flash'])) $_SESSION['flash'] = [];
function flash($type, $msg) {
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}
function consume_flash() {
    $f = $_SESSION['flash'] ?? [];
    $_SESSION['flash'] = [];
    return $f;
}


$user_id    = (int)$_SESSION['user_id'];
$user_name  = $_SESSION['user_name'] ?? 'User';
$user_email = $_SESSION['user_email'] ?? '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_name']) && $_POST['form_name'] === 'password_update') {
    try {

        if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
            throw new RuntimeException('Invalid CSRF token.');
        }


        $currentPassword = $_POST['currentPassword'] ?? '';
        $newPassword     = $_POST['newPassword'] ?? '';
        $confirmPassword = $_POST['confirmPassword'] ?? '';


        if ($newPassword !== $confirmPassword) {
            throw new RuntimeException('New passwords do not match.');
        }
        if (strlen($newPassword) < 8) {
            throw new RuntimeException('New password must be at least 8 characters.');
        }


        $sql  = "SELECT password FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        if (!$user) {
            throw new RuntimeException('User not found.');
        }

   
        if (!password_verify($currentPassword, $user['password'])) {
            throw new RuntimeException('Current password is incorrect.');
        }


        if (password_verify($newPassword, $user['password'])) {
            throw new RuntimeException('New password must be different from the current one.');
        }


        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $updateSql  = "UPDATE users SET password = ? WHERE id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param('si', $hashedPassword, $user_id);
        $updateStmt->execute();

        if ($updateStmt->affected_rows >= 0) {
            flash('success', 'Password updated successfully!');
        } else {
            flash('warning', 'No changes were made.');
        }
    } catch (Throwable $e) {
        flash('error', $e->getMessage());
    }


    header('Location: '.$_SERVER['PHP_SELF']);
    exit();
}


$nameParts  = preg_split('/\s+/', trim($user_name));
$firstName  = $nameParts[0] ?? '';
$lastName   = $nameParts[1] ?? '';

$messages = consume_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>My Profile - PawPlay Toys</title>
    <link href="css/styles.css" rel="stylesheet" />

</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main>
        <section class="page-header">
            <div class="container">
                <h1><img alt="Profile Icon" class="header-icon" src="images/profile.png" /> My Profile</h1>
                <p>Manage your account information and preferences</p>
                <nav class="breadcrumb">
                    <a href="index.php">Home</a> &gt; <span>Profile</span>
                </nav>


                <?php foreach ($messages as $m): ?>
                    <div class="alert alert-<?php echo htmlspecialchars($m['type'] === 'error' ? 'error' : ($m['type'] === 'success' ? 'success' : 'warning')); ?>">
                        <?php echo htmlspecialchars($m['msg']); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="profile-section">
            <div class="container">
                <div class="profile-content">
                    <div class="profile-sidebar">
                        <div class="profile-avatar">
                            <div class="avatar-placeholder"><img alt="Avatar" class="avatar-img" src="images/profile.png" /></div>
                            <h3 id="profile-name"><?php echo htmlspecialchars($user_name); ?></h3>
                            <p id="profile-email"><?php echo htmlspecialchars($user_email); ?></p>
                        </div>
                        <nav class="profile-nav">
                            <a class="profile-nav-link active" href="#" id="personal-info-link">Personal Information</a>
                            <a class="profile-nav-link" href="#" id="order-history-link">Order History</a>
                            <a class="profile-nav-link" href="#" id="pet-preferences-link">Pet Preferences</a>
                            <a class="profile-nav-link" href="#" id="settings-link">Settings</a>
                        </nav>
                    </div>

                    <div class="profile-main">

                        <div class="profile-section-content active" id="personal-info">
                            <h2>Personal Information</h2>
 
                            <form class="profile-form" method="POST" action="update_profile.php">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="first-name">First Name</label>
                                        <input id="first-name" name="firstName" type="text" value="<?php echo htmlspecialchars($firstName); ?>" />
                                    </div>
                                    <div class="form-group">
                                        <label for="last-name">Last Name</label>
                                        <input id="last-name" name="lastName" type="text" value="<?php echo htmlspecialchars($lastName); ?>" />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="profile-email-input">Email</label>
                                    <input id="profile-email-input" name="email" type="email" value="<?php echo htmlspecialchars($user_email); ?>" />
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input id="phone" name="phone" type="tel" value="+1 (555) 123-4567" />
                                </div>
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <input id="address" name="address" type="text" value="123 Pet Street" />
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="city">City</label>
                                        <input id="city" name="city" type="text" value="Pet City" />
                                    </div>
                                    <div class="form-group">
                                        <label for="zip">ZIP Code</label>
                                        <input id="zip" name="zip" type="text" value="12345" />
                                    </div>
                                </div>

                            </form>
                        </div>


                        <div class="profile-section-content" id="order-history">
                            <h2>Order History</h2>
                            <div class="order-list">
                                <div class="order-item">
                                    <div class="order-header">
                                        <h3>Order #12345</h3>
                                        <span class="order-date">December 15, 2024</span>
                                        <span class="order-status delivered">Delivered</span>
                                    </div>
                                    <div class="order-details">
                                        <p>Interactive Feather Wand, Catnip Mouse Toy</p>
                                        <p class="order-total">Total: $21.98</p>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="profile-section-content" id="pet-preferences">
                            <h2>Pet Preferences</h2>
                            <form class="profile-form">
                                <div class="form-group">
                                    <label>What pets do you have?</label>
                                    <div class="checkbox-group">
                                        <label class="checkbox-label">
                                            <input checked name="pets" type="checkbox" value="cats" />
                                            <span class="checkmark"></span> Cats
                                        </label>
                                        <label class="checkbox-label">
                                            <input checked name="pets" type="checkbox" value="dogs" />
                                            <span class="checkmark"></span> Dogs
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="pet-names">Pet Names (optional)</label>
                                    <textarea id="pet-names" name="petNames" placeholder="Tell us about your pets...">Whiskers (cat), Buddy (dog)</textarea>
                                </div>
                                <button class="save-btn" type="submit">Save Preferences</button>
                            </form>
                        </div>

                        <!-- Settings (Password) -->
                        <div class="profile-section-content" id="settings">
                            <h2>Account Settings</h2>
                            <form class="profile-form" method="POST" action="">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                <input type="hidden" name="form_name" value="password_update">
                                <div class="form-group">
                                    <label for="current-password">Current Password</label>
                                    <input id="current-password" name="currentPassword" type="password" required />
                                </div>
                                <div class="form-group">
                                    <label for="new-password">New Password</label>
                                    <input id="new-password" name="newPassword" type="password" required />
                                    <small>At least 8 characters.</small>
                                </div>
                                <div class="form-group">
                                    <label for="confirm-password">Confirm New Password</label>
                                    <input id="confirm-password" name="confirmPassword" type="password" required />
                                </div>
                                <button class="save-btn" type="submit">Update Password</button>
                            </form>
                            <p style="margin-top:10px;font-size:0.9rem;color:#666;">
                                Tip: For best security, log out and sign in again after changing your password.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script src="js/main.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sections = document.querySelectorAll('.profile-section-content');
            const links = document.querySelectorAll('.profile-nav-link');

            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    links.forEach(l => l.classList.remove('active'));
                    sections.forEach(s => s.classList.remove('active'));


                    const targetId = e.target.id.replace('-link', '');
                    document.getElementById(targetId).classList.add('active');
                    e.target.classList.add('active');
                });
            });
        });
    </script>
</body>
</html>
