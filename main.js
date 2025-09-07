// Smooth scrolling function for "Shop Now" button
function scrollToCategories() {
    const categoriesSection = document.getElementById('categories');
    if (categoriesSection) {
        categoriesSection.scrollIntoView({ 
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// Mobile menu toggle
function toggleMobileMenu() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    }
}

// Initialize functions when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {

    // Initialize mobile menu
    toggleMobileMenu();
    
    // Add smooth scrolling to all anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

});

// Function to add product to cart (used in product pages)
function addToCart(productId, productName, productPrice) {
    // Check if user is logged in by making a request
    fetch('get_cart_count.php')
        .then(response => response.json())
        .then(data => {
            // If we get a valid response, user is logged in
            return fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId + '&quantity=1'
            });
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Product added to cart!');
            } else {
                if (data.message === 'User not logged in') {
                    alert('Please log in first to add items to your cart.');
                    window.location.href = 'login.html';
                } else {
                    alert('Error adding product to cart: ' + data.message);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Please log in first to add items to your cart.');
            window.location.href = 'login.html';
        });
}
