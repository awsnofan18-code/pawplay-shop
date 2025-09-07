<?php
include 'db_connect.php';

$category = isset($_GET['category']) ? trim($_GET['category']) : '';

if ($category) {
    // Use prepared statements to prevent SQL injection
    $sql = "SELECT * FROM products WHERE name LIKE ? OR description LIKE ?";
    $stmt = $conn->prepare($sql);
    $likeCategory = '%' . $category . '%';
    $stmt->bind_param('ss', $likeCategory, $likeCategory);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
}

if (!$result) {
    error_log("Database error: " . $conn->error, 3, __DIR__ . '/logs/db_errors.log');
}

$products = array();
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Set the content type to JSON and return the products
header('Content-Type: application/json');
echo json_encode($products);

if (isset($stmt)) {
    $stmt->close();
}
$conn->close();
?>
