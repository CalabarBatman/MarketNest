// MarketNest — Main JavaScript
// Handles the shopping cart using localStorage (browser storage)

// -------------------------------------------------------
// Cart Functions
// The cart is stored in the browser's localStorage as JSON.
// Each cart item looks like: { id, name, price, qty }
// -------------------------------------------------------

// Get the cart array from localStorage
function getCart() {
    var data = localStorage.getItem('mn_cart');
    return data ? JSON.parse(data) : [];
}

// Save the cart array to localStorage
function saveCart(cart) {
    localStorage.setItem('mn_cart', JSON.stringify(cart));
}

// Add a product to the cart (or increase qty if already there)
// Parameters now come directly from the page (not a JS products array)
function addToCart(productId, productName, productPrice, qty) {
    qty = qty || 1;
    var cart = getCart();
    var found = false;

    // Check if the product is already in the cart
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].id == productId) {
            cart[i].qty += qty;  // just increase the quantity
            found = true;
            break;
        }
    }

    // If not found, add it as a new item
    if (!found) {
        cart.push({
            id:    productId,
            name:  productName,
            price: parseFloat(productPrice),
            qty:   qty
        });
    }

    saveCart(cart);
    updateCartCount();
}

// Update the cart badge number in the navbar
function updateCartCount() {
    var cart = getCart();
    var total = 0;
    for (var i = 0; i < cart.length; i++) {
        total += cart[i].qty;
    }
    var badge = document.getElementById('cart-count');
    if (badge) {
        badge.textContent = total;
    }
}

// Clear the entire cart (called after a successful order)
function clearCart() {
    localStorage.removeItem('mn_cart');
    updateCartCount();
}

// Run when any page loads — keep the cart count badge up to date
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});
