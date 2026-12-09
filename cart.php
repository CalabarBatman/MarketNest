<?php
$pageTitle = 'Shopping Cart';
$activeNav = 'cart';
include 'includes/header.php';
?>

<h2 class="mb-4">🛒 Shopping Cart</h2>

<div id="cart-content">
    <p class="text-muted">Loading cart...</p>
</div>

<script>
// main.js calls onCartReady() once the cart (local or saved in the database) is loaded
function onCartReady() {
    renderCart();
}

function renderCart() {
    var cart = getCart();
    var container = document.getElementById('cart-content');

    if (cart.length === 0) {
        container.innerHTML =
            '<div class="alert alert-info">Your cart is empty. <a href="products.php">Start shopping!</a></div>';
        return;
    }

    var total = 0;
    var rows = '';
    for (var i = 0; i < cart.length; i++) {
        var item = cart[i];
        var subtotal = item.price * item.qty;
        total += subtotal;
        rows += '<tr>' +
            '<td>' + item.name + '</td>' +
            '<td>$' + item.price.toFixed(2) + '</td>' +
            '<td>' +
                '<input type="number" class="form-control form-control-sm" style="width:70px" ' +
                'value="' + item.qty + '" min="1" onchange="updateQty(' + item.id + ', this.value)">' +
            '</td>' +
            '<td>$' + subtotal.toFixed(2) + '</td>' +
            '<td><button class="btn btn-danger btn-sm" onclick="removeItem(' + item.id + ')">Remove</button></td>' +
            '</tr>';
    }

    var html = '<div class="row">';
    html += '<div class="col-md-8">';
    html += '<table class="table table-bordered">';
    html += '<thead class="table-light"><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>';
    html += '<tbody>' + rows + '</tbody>';
    html += '</table>';
    html += '</div>';

    html += '<div class="col-md-4">';
    html += '<div class="card p-3">';
    html += '<h5>Order Summary</h5>';
    html += '<hr>';
    html += '<div class="d-flex justify-content-between"><span>Subtotal:</span><strong>$' + total.toFixed(2) + '</strong></div>';
    html += '<div class="d-flex justify-content-between mt-1"><span>Shipping:</span><span>Free</span></div>';
    html += '<hr>';
    html += '<div class="d-flex justify-content-between"><span>Total:</span><strong class="text-primary">$' + total.toFixed(2) + '</strong></div>';
    html += '<a href="checkout.php" class="btn btn-primary w-100 mt-3">Proceed to Checkout</a>';
    html += '</div>';
    html += '</div>';

    html += '</div>';
    container.innerHTML = html;
}

function updateQty(id, newQty) {
    newQty = parseInt(newQty);
    if (newQty < 1) newQty = 1;
    var cart = getCart();
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].id == id) {
            cart[i].qty = newQty;
            break;
        }
    }
    saveCart(cart);
    updateCartCount();
    renderCart();
}

function removeItem(id) {
    var cart = getCart();
    cart = cart.filter(function(item) { return item.id != id; });
    saveCart(cart);
    updateCartCount();
    renderCart();
}
</script>

<?php include 'includes/footer.php'; ?>
