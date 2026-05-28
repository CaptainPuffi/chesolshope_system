document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.delete-item');

    function recalculateTotal() {
        let subtotal = 0;
        const rows = document.querySelectorAll('#product-list tr');

        rows.forEach(row => {
            const totalCell = row.querySelector('td:nth-child(5)');
            if (totalCell) {
                const totalValue = parseFloat(totalCell.textContent.replace(/[₱,]/g, '')) || 0;
                subtotal += totalValue;
            }
        });

        const shipping = 0; // Replace if dynamic shipping is needed
        const totalPayment = subtotal + shipping;

        document.querySelector('.pricing p:nth-child(1)').innerHTML = `<strong>Subtotal:</strong> ₱${subtotal.toFixed(2)}`;
        document.querySelector('.pricing p:nth-child(2)').innerHTML = `<strong>Shipping Fee:</strong> ₱${shipping.toFixed(2)}`;
        document.querySelector('.pricing p.total').innerHTML = `<strong>Total Payment:</strong> ₱${totalPayment.toFixed(2)}`;
    }

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
            const productId = this.dataset.productId;

            const row = document.querySelector(`tr[data-product-id="${productId}"]`);
            row.remove();

            recalculateTotal();

            fetch('update_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ productId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Item deleted successfully!');
                } else {
                    alert('Error deleting item.');
                }
            })
            .catch(err => console.error('Error:', err));
        });
    });
});