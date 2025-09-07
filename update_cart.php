<?php
session_start();
header('Content-Type: application/json');
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$user_id   = (int)$_SESSION['user_id'];
$product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$action     = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_SPECIAL_CHARS);

if (!$product_id || !in_array($action, ['increase', 'decrease', 'remove'], true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid product or action']);
    exit;
}

/** Helper: compute cart total */
function compute_cart_total(mysqli $conn, int $user_id): float {
    $sql = "SELECT SUM(c.quantity * p.price) AS total
            FROM cart c
            JOIN products p ON p.id = c.product_id
            WHERE c.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
    return (float)($row['total'] ?? 0);
}

/** Helper: get current line (cart row + price) */
function get_line(mysqli $conn, int $user_id, int $product_id): ?array {
    $sql = "SELECT c.id AS cart_id, c.quantity, p.price
            FROM cart c
            JOIN products p ON p.id = c.product_id
            WHERE c.user_id = ? AND c.product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $user_id, $product_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

$ok = false;
$new_quantity = 0;
$new_subtotal = 0.0;

try {
    switch ($action) {
        case 'increase': {
            $row = get_line($conn, $user_id, $product_id);
            if ($row) {
                $upd = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ?");
                $upd->bind_param('i', $row['cart_id']);
                $ok = $upd->execute();
                $upd->close();
            } else {
                $ins = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
                $ins->bind_param('ii', $user_id, $product_id);
                $ok = $ins->execute();
                $ins->close();
            }
            $row = get_line($conn, $user_id, $product_id);
            if ($row) {
                $new_quantity = (int)$row['quantity'];
                $new_subtotal = (float)$row['quantity'] * (float)$row['price'];
            }
            break;
        }

        case 'decrease': {
            $row = get_line($conn, $user_id, $product_id);
            if ($row) {
                if ((int)$row['quantity'] > 1) {
                    $upd = $conn->prepare("UPDATE cart SET quantity = quantity - 1 WHERE id = ?");
                    $upd->bind_param('i', $row['cart_id']);
                    $ok = $upd->execute();
                    $upd->close();

                    $row = get_line($conn, $user_id, $product_id);
                    if ($row) {
                        $new_quantity = (int)$row['quantity'];
                        $new_subtotal = (float)$row['quantity'] * (float)$row['price'];
                    }
                } else {
                    $del = $conn->prepare("DELETE FROM cart WHERE id = ?");
                    $del->bind_param('i', $row['cart_id']);
                    $ok = $del->execute();
                    $del->close();

                    $new_quantity = 0;
                    $new_subtotal = 0.0;
                }
            }
            break;
        }

        case 'remove': {
            $del = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
            $del->bind_param('ii', $user_id, $product_id);
            $ok = $del->execute();
            $del->close();

            $new_quantity = 0;
            $new_subtotal = 0.0;
            break;
        }
    }

    $new_total = compute_cart_total($conn, $user_id);

    echo json_encode([
        'success'      => (bool)$ok,
        'new_quantity' => $new_quantity,
        'new_subtotal' => round($new_subtotal, 2),
        'new_total'    => round($new_total, 2),
        'message'      => $ok ? null : 'Update failed'
    ]);
} catch (Throwable $e) {
    error_log('[update_cart] ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error']);
}

if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
