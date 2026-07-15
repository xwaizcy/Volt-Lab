// Main JavaScript untuk VoltLab

// Navigation active link & Modal handling
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';
    const navLinks = document.querySelectorAll('nav a');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });

    // Close modal when clicking outside
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });
    });

    // Setup search
    setupSearch();
});

// Product card click handler (fallback)
function addToCart(productName) {
    alert(`${productName} ditambahkan ke keranjang!`);
}

// Cart actions (connected buttons)
document.addEventListener('DOMContentLoaded', function () {
    // Add to cart buttons
    document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const productId = btn.getAttribute('data-product-id') || btn.getAttribute('data-id') || productNameFromButton(btn);
            const productName = btn.getAttribute('data-product-name') || btn.getAttribute('data-name') || 'Produk';
            const priceStr = btn.getAttribute('data-product-price') || '0';
            const price = Number(String(priceStr).replace(/[^0-9]/g, '')) || 0;
            addItemToCart(productId, productName, price);
        });
    });

    // View details buttons
    document.querySelectorAll('.btn-view-details').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            // If there is no dedicated product-detail page, fallback to products page with anchor.
            // We keep product context in querystring (optional).
            const productId = btn.getAttribute('data-product-id') || btn.getAttribute('data-id') || '';
            const url = `data-product.html${productId ? `?id=${encodeURIComponent(productId)}` : ''}`;
            window.location.href = url;
        });
    });
});

function productNameFromButton(btn) {
    return (btn && btn.textContent) ? btn.textContent.trim() : 'Produk';
}


// Generic Modal functions
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
    }
}

// Form validation
function validateForm(formElement) {
    const inputs = formElement.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#ff6b6b';
            isValid = false;
        } else {
            input.style.borderColor = 'rgba(255,255,255,0.1)';
        }
    });

    return isValid;
}

// Search functionality
function setupSearch() {
    const searchInputs = document.querySelectorAll('input[placeholder*="Cari"]');
    
    searchInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const tables = document.querySelectorAll('table tbody tr');
            const productCards = document.querySelectorAll('.product-card');

            // Search in tables
            if (tables.length > 0) {
                tables.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            }

            // Search in product cards
            if (productCards.length > 0) {
                productCards.forEach(card => {
                    const text = card.textContent.toLowerCase();
                    card.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            }
        });
    });
}

// Initialize search
document.addEventListener('DOMContentLoaded', setupSearch);

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#') {
            e.preventDefault();
            const element = document.querySelector(href);
            if (element) {
                element.scrollIntoView({ behavior: 'smooth' });
            }
        }
    });
});

// Price formatter
function formatPrice(price) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(price);
}

// Local storage for cart
function addItemToCart(productId, productName, price) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({ id: productId, name: productName, price: price, quantity: 1 });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    alert(`${productName} ditambahkan ke keranjang!`);
}

function getCartItems() {
    return JSON.parse(localStorage.getItem('cart') || '[]');
}

function clearCart() {
    localStorage.removeItem('cart');
}
