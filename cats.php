<?php
session_start();
include 'db_connect.php';


$sql = "SELECT * FROM products WHERE name LIKE '%cat%' OR description LIKE '%cat%'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Cat Toys - PawPlay Toys</title>
    <link rel="stylesheet" href="/pawplay_pet_store_complete/css/styles.css">
    </head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <main>
        <section class="page-header">
            <div class="container">
                <div class="page-toys-title">
                    <div>
                        <h1>Cat Toys</h1>
                        <p>Interactive toys to keep your feline friends entertained</p>
                    </div>
                    <img alt="Cat Icon" class="page-icon" src="/pawplay_pet_store_complete/images/cat.png">
                </div>
            </div>
        </section>
        
        <section class="products-section">
            <div class="container">
                <div class="products-grid">
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($product = $result->fetch_assoc()): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <img alt="<?php echo htmlspecialchars($product['name']); ?>" src="<?php echo htmlspecialchars($product['image_url']); ?>" />
                                </div>
                                <div class="product-info">
                                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                                    <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                    <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>)">Add to Cart</button>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No cat toys available at the moment.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </main>
        
        <?php include __DIR__ . '/includes/footer.php'; ?>
        <script src="js/main.js"></script>

    <script>
        function addToCart(productId, productName, productPrice) {
            <?php if (isset($_SESSION['user_id'])): ?>
 
            const addToCartButton = document.querySelector(`button.add-to-cart-btn[data-product-id="${productId}"]`) ||
                                    document.querySelector(`button[onclick*="addToCart(${productId}"]`);
            if (addToCartButton) {
                addToCartButton.disabled = true;
                addToCartButton.textContent = 'Adding...';
            }

            fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${encodeURIComponent(productId)}&quantity=1`
            })
            .then(async response => {
                const text = await response.text();
                if (!response.ok) {
                    console.error('Server returned non-OK status', response.status, text);
                    throw new Error('Server error: ' + response.status);
                }
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('Invalid JSON from server:', text);
                    throw new Error('Invalid server response');
                }
            })
            .then(data => {
                if (data.success) {
                    alert('Product added to cart!');

                } else {
                    alert('Error adding product to cart: ' + (data.message || 'unknown'));
                }
            })
            .catch(error => {
                console.error('Fetch/Add to cart error:', error);
                alert('An unexpected error occurred. Please try again.');
            })
            .finally(() => {
                if (addToCartButton) {
                    addToCartButton.disabled = false;
                    addToCartButton.textContent = 'Add to Cart';
                }
            });
            <?php else: ?>
            alert('Please log in first to add items to your cart.');
            window.location.href = 'login.php';
            <?php endif; ?>
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
