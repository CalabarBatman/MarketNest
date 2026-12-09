// MarketNest — Main JavaScript
// Handles the shopping cart.
//
// Guests: the cart is stored in the browser's localStorage.
// Logged-in customers: the cart is ALSO saved to the `cart` database table
// (through actions/cart/sync.php), so it is kept between visits and devices.
// Each cart item looks like: { id, name, price, qty }

var MN_CART_KEY  = 'mn_cart';
var MN_OWNER_KEY = 'mn_cart_owner'; // which user ID the local cart belongs to

function isCustomerLoggedIn() {
    return typeof MN_USER_ID !== 'undefined' && MN_USER_ID !== null;
}

// Get the cart array from localStorage
function getCart() {
    try {
        var data = localStorage.getItem(MN_CART_KEY);
        return data ? JSON.parse(data) : [];
    } catch (e) {
        return [];
    }
}

// Save the cart locally, and to the database if the customer is logged in
function saveCart(cart) {
    try {
        localStorage.setItem(MN_CART_KEY, JSON.stringify(cart));
    } catch (e) { /* storage unavailable — ignore */ }
    if (isCustomerLoggedIn()) {
        syncCartToServer(cart);
    }
}

// Send the whole cart to the server so it is stored in the cart table
function syncCartToServer(cart) {
    if (typeof MN_SYNC_URL === 'undefined') return;
    fetch(MN_SYNC_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(cart),
        credentials: 'same-origin',
        keepalive: true
    }).catch(function () { /* offline — the local copy is still saved */ });
}

// Add a product to the cart (or increase qty if already there)
function addToCart(productId, productName, productPrice, qty) {
    qty = qty || 1;
    var cart = getCart();
    var found = false;

    for (var i = 0; i < cart.length; i++) {
        if (cart[i].id == productId) {
            cart[i].qty += qty;
            found = true;
            break;
        }
    }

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
    saveCart([]);
    try { localStorage.removeItem(MN_CART_KEY); } catch (e) {}
    updateCartCount();
}

// Decide which cart to use when a page loads
function initCart() {
    var owner;
    try { owner = localStorage.getItem(MN_OWNER_KEY); } catch (e) { return; }

    if (isCustomerLoggedIn()) {
        var serverCart = (typeof MN_SERVER_CART !== 'undefined') ? MN_SERVER_CART : [];
        var userId = String(MN_USER_ID);

        if (owner === null && getCart().length > 0) {
            // Guest just logged in with items in the cart: merge them into the saved cart
            var merged = serverCart.slice();
            getCart().forEach(function (item) {
                var match = merged.find(function (m) { return m.id == item.id; });
                if (match) { match.qty += item.qty; } else { merged.push(item); }
            });
            localStorage.setItem(MN_OWNER_KEY, userId);
            saveCart(merged);
        } else {
            // The database is the source of truth for logged-in customers
            localStorage.setItem(MN_OWNER_KEY, userId);
            localStorage.setItem(MN_CART_KEY, JSON.stringify(serverCart));
        }
    } else if (owner !== null) {
        // The customer logged out: don't leave their cart behind for the next visitor
        localStorage.removeItem(MN_OWNER_KEY);
        localStorage.removeItem(MN_CART_KEY);
    }
}

// Run when any page loads
document.addEventListener('DOMContentLoaded', function() {
    initCart();
    updateCartCount();
    if (typeof onCartReady === 'function') {
        onCartReady(); // pages like cart.php can render after the cart is loaded
    }
});
