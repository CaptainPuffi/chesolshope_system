        // Save selected products and total price to session via AJAX
        function saveStateToSession(selectedProducts, totalPrice) {
            fetch('save_cart_state.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ selectedProducts, totalPrice })
            });
        }

        // Update total price and selected products
        function updateTotalFromCheckboxes() {
            let total = 0;
            let selectedProducts = [];

            document.querySelectorAll('.product-checkbox:checked').forEach(checkbox => {
                let row = checkbox.closest('tr'); // Get the table row of the checked item
                let price = parseFloat(row.querySelector('.item-total').textContent.replace('₱', '').trim());
                total += price;
                selectedProducts.push(checkbox.value);
            });

            document.getElementById('total-price').textContent = total.toFixed(2); // Update displayed total

            // Save state to session
            saveStateToSession(selectedProducts, total);

            // Enable or disable checkout button based on selected checkboxes
            const checkoutButton = document.getElementById('checkout-btn');
            checkoutButton.disabled = selectedProducts.length === 0;
        }

        // Event listener for individual product checkboxes
        document.querySelectorAll('.product-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateTotalFromCheckboxes);
        });

        // Event listener for "Select All" checkbox
        document.getElementById('select-all').addEventListener('change', function () {
            let isChecked = this.checked;
            document.querySelectorAll('.product-checkbox').forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            updateTotalFromCheckboxes();
        });

        // Initialize total price on page load
        updateTotalFromCheckboxes();
    