<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $pet_name = trim($_POST['pet_name']);

    // Validate inputs
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['signup_error'] = 'Invalid email format.';
        header('Location: signup.php');
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check_email_sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_email_sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['signup_error'] = 'Email already exists!';
        header('Location: signup.php');
        exit;
    }

    // Insert new user
    $insert_sql = "INSERT INTO users (first_name, last_name, email, password, pet_name) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param('sssss', $first_name, $last_name, $email, $hashed_password, $pet_name);

    if ($stmt->execute()) {
        $_SESSION['signup_success'] = 'Registration successful! Please log in.';
        header('Location: login.php');
        exit;
    } else {
        error_log('Database error: ' . $conn->error, 3, __DIR__ . '/logs/db_errors.log');
        $_SESSION['signup_error'] = 'An error occurred. Please try again later.';
        header('Location: signup.php');
        exit;
    }
}

$conn->close();
?>
