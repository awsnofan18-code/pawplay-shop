<?php
session_start();
include 'db_connect.php';


$total = 0;


if (isset($conn) && $conn instanceof mysqli) {
    // get logged-in user id from session (adjust if you store it under a different key)
    $user_id = $_SESSION['user_id'] ?? null;

    if ($user_id) {
        $sql = "SELECT c.product_id, c.quantity, p.name, p.description, p.price, p.image_url
                FROM cart c
                JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {

        $result = new class {
            public $num_rows = 0;
            public function fetch_assoc(){ return null; }
        };
    }
} else {

    $result = new class {
        public $num_rows = 0;
        public function fetch_assoc(){ return null; }
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Shopping Cart - PawPlay Toys</title>
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    
    <main>
        <section class="cart-section">
            <div class="container">
                <h1>Shopping Cart</h1>
                
                <?php if ($result->num_rows > 0): ?>
                    <div class="cart-items">
                        <?php while($item = $result->fetch_assoc()): ?>
                            <?php 
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            ?>
                            <div class="cart-item" id="cart-item-<?php echo (int)$item['product_id']; ?>">
                                <div>
                                    <img alt="<?php echo htmlspecialchars($item['name']); ?>" src="<?php echo htmlspecialchars($item['image_url']); ?>" />
                                </div>
                                <div class="cart-item-info">
                                    <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                                    <div class="cart-item-price">$<?php echo number_format((float)$item['price'], 2); ?></div>
                                </div>
                                <div class="quantity-controls">
                                    <button class="quantity-btn" onclick="updateQuantity(<?php echo (int)$item['product_id']; ?>, 'decrease')">-</button>
                                    <span class="quantity-display" id="quantity-<?php echo (int)$item['product_id']; ?>"><?php echo (int)$item['quantity']; ?></span>
                                    <button class="quantity-btn" onclick="updateQuantity(<?php echo (int)$item['product_id']; ?>, 'increase')">+</button>
                                </div>
                                <div class="cart-item-price">
                                    $<span id="subtotal-<?php echo (int)$item['product_id']; ?>"><?php echo number_format($subtotal, 2); ?></span>
                                </div>
                                <div class="cart-item-remove">
                                    <button class="remove-btn" onclick="removeItem(<?php echo (int)$item['product_id']; ?>)">Remove</button>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div class="cart-summary">
                        <div class="cart-total">
                            <h3>Total: $<span id="cart-total"><?php echo number_format($total, 2); ?></span></h3>
                        </div>
                        <button class="checkout-btn">Proceed to Checkout</button>
                    </div>
                <?php else: ?>
                    <div class="empty-cart">
                        <p>Your cart is empty.</p>
                        <a href="index.php" class="continue-shopping-btn">Continue Shopping</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
<script src="js/main.js"></script>
    <script>
        function updateQuantity(productId, action) {
            const quantityElement = document.getElementById(`quantity-${productId}`);
            const subtotalElement = document.getElementById(`subtotal-${productId}`);
            const cartTotalElement = document.getElementById('cart-total');

            fetch('update_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${productId}&action=${action}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {

                    if (data.new_quantity === 0 && action !== 'increase') {
                        const row = document.getElementById(`cart-item-${productId}`);
                        if (row) row.remove();
                    } else {
                        quantityElement.textContent = data.new_quantity;
                        subtotalElement.textContent = data.new_subtotal.toFixed(2);
                    }
                    cartTotalElement.textContent = data.new_total.toFixed(2);


                    if (data.new_total === 0) {
                        const container = document.querySelector('.cart-items');
                        if (container) container.innerHTML = '<p>Your cart is empty.</p>';
                    }
                } else {
                    alert('Error updating cart: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(() => alert('An unexpected error occurred. Please try again.'));
        }

        function removeItem(productId) {
            if (!confirm('Are you sure you want to remove this item from your cart?')) return;

            fetch('update_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${productId}&action=remove`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const row = document.getElementById(`cart-item-${productId}`);
                    if (row) row.remove();
                    const cartTotalElement = document.getElementById('cart-total');
                    cartTotalElement.textContent = data.new_total.toFixed(2);

                    if (data.new_total === 0) {
                        const container = document.querySelector('.cart-items');
                        if (container) container.innerHTML = '<p>Your cart is empty.</p>';
                    }
                } else {
                    alert('Error removing item: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(() => alert('An unexpected error occurred. Please try again.'));
        }
    </script>
</body>
</html>
<?php
// only close if $conn exists and is a mysqli object
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
