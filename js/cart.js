// js/cart.js

function addToCart(menuItemId) {
    const formData = new URLSearchParams();
    formData.append('menu_item_id', menuItemId);

    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: formData.toString()
    })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                alert(data.message || 'Error adding to cart');
                return;
            }

            // Update cart summary text in the header
            const summary = document.getElementById('cart-summary');
            if (summary) {
                summary.textContent = `Cart: ${data.itemCount} item(s) | €${data.totalPrice}`;
            }
        })
        .catch(err => {
            console.error('Error in addToCart:', err);
            alert('Network error while adding to cart');
        });
}
