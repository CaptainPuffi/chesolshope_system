let quantities = {};  // Initialize an object to keep track of product quantities

function changeQuantity(productName, productPrice, productImage, action) {  // Function to change the quantity of a product
    if (!quantities[productName]) {  // If the product does not exist in quantities
        quantities[productName] = 0;  // Initialize its quantity to 0
    }

    if (action === 'increase') {  // If the action is to increase quantity
        quantities[productName]++;  // Increment the quantity for the product
    } else if (action === 'decrease' && quantities[productName] > 0) {  // If action is to decrease and quantity is greater than 0
        quantities[productName]--;  // Decrement the quantity for the product
    }

    document.getElementById('quantity-${productName.toLowerCase().replace(" ", "")}').innerText = quantities[productName];  // Update the displayed quantity for the product
}

// Update the addToCart function to handle quantities
function addToCart(productName, productPrice, productImage) {  // Function to add a product to the cart
    let quantity = quantities[productName] || 0;  // Get the quantity for the product or default to 0
    if (quantity > 0) {  // If quantity is greater than 0
        let cart = JSON.parse(localStorage.getItem('cart')) || [];  // Retrieve cart from local storage or initialize as empty array
        let productIndex = cart.findIndex(item => item.name === productName);  // Find index of the product in the cart

        if (productIndex > -1) {  // If product already exists in the cart
            // If the product already exists in the cart, update the quantity
            cart[productIndex].quantity += quantity;  // Increase the quantity of the existing product
        } else {  // If the product does not exist in the cart
            // If the product does not exist, add it to the cart
            cart.push({ name: productName, price: productPrice, image: productImage, quantity: quantity });  // Add new product to cart
        }

        localStorage.setItem('cart', JSON.stringify(cart));  // Update cart in local storage
        alert('${productName} x${quantity} has been added to your cart!');  // Alert user that the product has been added
    } else {  // If quantity is 0
        alert('Please select a quantity for ${productName}.');  // Alert user to select a quantity
    }
}