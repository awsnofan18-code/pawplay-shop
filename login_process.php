<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Use prepared statements to prevent SQL injection
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {

            session_regenerate_id(true);


            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_email'] = $user['email'];


            header('Location: index.php');
            exit;
        } else {
 
            $_SESSION['login_error'] = 'Invalid password!';
            header('Location: login.php');
            exit;
        }
    } else {

        $_SESSION['login_error'] = 'User not found!';
        header('Location: login.php');
        exit;
    }
}


$conn->close();
?>
