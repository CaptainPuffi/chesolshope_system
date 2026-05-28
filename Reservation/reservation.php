<?php
include('../Config/config.php'); // Include database connection file
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $subtotal = $_POST['subtotal']; // Assuming you will send this from your form
    $downpayment = $_POST['downpayment']; // Assuming you will send this from your form
    $shipping_fee = 50; // Fixed shipping fee
    $total = $downpayment + $shipping_fee;

    // Handle file upload
    $reservation_image = $_FILES['reservation_image']['name'];
    $target_dir = "../admin/Reserve/";
    $target_file = $target_dir . basename($reservation_image);
    move_uploaded_file($_FILES['reservation_image']['tmp_name'], $target_file);

    // Insert reservation into the database
    $query = "INSERT INTO reservation (user_id, reservation_image, subtotal, downpayment, shipping_fee, total) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("issddd", $user_id, $reservation_image, $subtotal, $downpayment, $shipping_fee, $total);

    if ($stmt->execute()) {
        // Success message
        echo "<script>alert('Product reserved successfully!'); window.location.href='../Home/home.php';</script>";
    } else {
        // Error message
        echo "<script>alert('Error reserving product. Please try again.');</script>";
    }
}

// Assuming user ID is stored in session
$user_id = $_SESSION['user_id']; // Ensure the session has the user_id

// Fetch user's information (name, address, etc.)
$query = "
SELECT r.firstname, r.lastname, r.email, r.telephone, a.region, a.province, a.city, a.barangay, a.street_name, a.building, a.house_no
FROM register_view r
JOIN addresses_view a ON r.id = a.user_id
WHERE r.id = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();

// Format the full address
$full_address = $user_data['house_no'] . ' ' . $user_data['building'] . ', ' .
    $user_data['street_name'] . ', ' . $user_data['barangay'] . ', ' .
    $user_data['city'] . ', ' . $user_data['province'] . ', ' .
    $user_data['region'];

// Fetch the product IDs from the URL (multiple products can be selected)
$product_ids = isset($_GET['product_id']) ? (array) $_GET['product_id'] : []; // Retrieve multiple products
$product_details = [];

if (!empty($product_ids)) {
    // Fetch details for the selected products including product image
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $query = "SELECT ProductID, ProductName, Price, ProductImage FROM product WHERE ProductID IN ($placeholders)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param(str_repeat('i', count($product_ids)), ...$product_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $product_details[] = $row;
    }
}

// Encode product details to pass them into JavaScript
$product_details_json = json_encode($product_details);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Home/home.css">
    <link rel="stylesheet" href="reservation.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="../Logo/logo.png">
    <title>Che's Olshope | Reservation</title>
</head>

<body>
    <nav class="navbar">
        <a href="../Home/home.php">
            <div class="logo">
                <img src="/Logo/logo.png" class="logo-img" alt="Logo">
                <span class="logo-name">Che's Olshope | Reservation</span>
            </div>
        </a>
        <div class="nav-actions">
            <a href="../Cart/cart.php">
                <button class="cart-icon-button"><i class="fas fa-shopping-cart cart-icon"></i></button>
            </a>
            <a href="../User _Profile/user_profile.php">
                <button><i class="fas fa-user user-icon"></i></button>
            </a>
        </div>
    </nav>

    <form id="reservation-form" method="POST" enctype="multipart/form-data">
        <div class="reservation-container">
            <div class="qr-section">
                <img src="../Checkout/qr.jpg" alt="Reservation QR Code">
                <p>Scan this QR code to confirm your reservation or for additional details.</p>
                <br><br>
                <div class="upload-reserve">
                    <label for="reservation_image">Upload Reservation Image:</label>
                    <input type="file" id="reservation_image" name="reservation_image" accept=".jpg, .jpeg, .png, .gif">
                    <p id="image-error" style="color: red; display: none;">Please upload a reservation image before proceeding.</p> <!-- Error Message -->
                </div>
            </div>

            <div class="reservation-info">
                <h2>Reservation Details</h2>
                <p><strong>Name:</strong> <?php echo $user_data['lastname'] . ', ' . $user_data['firstname']; ?></p>
                <p><strong>Email:</strong> <?php echo $user_data['email']; ?></p>
                <p><strong>Telephone:</strong> <?php echo $user_data['telephone']; ?></p>
                <p><strong>Address:</strong> <?php echo $full_address; ?></p>
            </div>
        </div>

        <div class="product-container">
            <div class="item-section">
                <h4>Product Details</h4>
                <table>
                    <tr>
                        <th>Product</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    foreach ($product_details as $product) {
                        $quantity = 1; // Assuming quantity is 1 for now
                        echo '<tr data-product-id="' . $product['ProductID'] . '" data-product-price="' . $product['Price'] . '">';
                        echo '<td>' . $product['ProductName'] . '</td>';
                        echo '<td><img src="../admin/Uploads/' . $product['ProductImage'] . '" alt="' . $product['ProductName'] . '" width="50"></td>';
                        echo '<td>₱' . number_format($product['Price'], 2) . '</td>';
                        echo '<td class="quantity-display">' . $quantity . '</td>';
                        echo '<td><button class="delete-btn" onclick="deleteProduct(this)">Remove</button></td>';
                        echo '</tr>';
                    }
                    ?>
                </table>
            </div>
        </div>

        <div class="total-container">
            <h4>Payment</h4>
            <hr>
            <div class="total-section">
                <div class="total-item">
                    <span>Subtotal:</span>
                    <span id="subtotal">₱0.00</span>
                </div>
                <div class="total-item">
                    <span>Downpayment:</span>
                    <span id="downpayment">₱0.00</span>
                </div>
                <div class="total-item">
                    <span>Shipping Fee:</span>
                    <span id="shipping">₱50.00</span>
                </div>
                <div class="total-item">
                    <span>Balance:</span>
                    <span id="balance">₱0.00</span>
                </div>
                <div class="total-item">
                    <span>Total Payment:</span>
                    <span id="total">₱0.00</span>
                </div>
            </div>
            <div class="reserve-btn-container">
                <button type="submit" class="btn-reserve">Reserve</button>
            </div>
        </div>
    </form>

    <script>
        // Function to compute the subtotal, downpayment, and total payment
        const products = <?php echo $product_details_json; ?>;
        let subtotal = 0;
        const shippingFee = 50; // Shipping fee is fixed at ₱50

        function calculateTotals() {
            subtotal = 0;

            // Loop through the products to calculate the subtotal
            products.forEach(product => {
                const quantity = 1; // Assuming 1 item per product for now
                subtotal += product.Price * quantity;
            });

            // Calculate downpayment (50 % of subtotal)
            const downpayment = subtotal / 2;

            // Calculate balance (remaining amount after downpayment and shipping fee are deducted from the subtotal)
            const balance = subtotal - downpayment - shippingFee;

            // Calculate total payment (downpayment + shipping fee)
            const totalPayment = downpayment + shippingFee;

            // Update the HTML elements with the computed values
            document.getElementById("subtotal").textContent = `₱${subtotal.toFixed(2)}`;
            document.getElementById("downpayment").textContent = `₱${downpayment.toFixed(2)}`;
            document.getElementById("shipping").textContent = `₱${shippingFee.toFixed(2)}`;
            document.getElementById("total").textContent = `₱${totalPayment.toFixed(2)}`;
            document.getElementById("balance").textContent = `₱${balance.toFixed(2)}`;
        }

        // Function to delete product
        function deleteProduct(button) {
            const row = button.closest('tr');
            const productId = row.getAttribute('data-product-id');
            const productPrice = parseFloat(row.getAttribute('data-product-price'));

            // Remove the product from the products array
            const productIndex = products.findIndex(product => product.ProductID == productId);
            if (productIndex > -1) {
                products.splice(productIndex, 1); // Remove the product from the array
            }

            // Remove the product row from the table
            row.remove();

            // Update the totals after deletion
            calculateTotals();
        }

        // Run the calculation when the page loads
        window.onload = function() {
            calculateTotals();
        }

        // Validation for reserving without uploading a picture
        document.querySelector('#reservation-form').addEventListener('submit', function(event) {
            const fileInput = document.getElementById('reservation_image');
            const errorMessage = document.getElementById('image-error');

            // Check if a file is selected
            if (fileInput.files.length === 0) {
                // If no file is selected, show the error message and prevent form submission
                errorMessage.style.display = 'block';
                event.preventDefault(); // Prevent the default action (form submission)
            } else {
                // If a file is selected, hide the error message and allow form submission
                errorMessage.style.display = 'none';

                const subtotal = parseFloat(document.getElementById("subtotal").textContent.replace('₱', '').replace(',', ''));
                const downpayment = parseFloat(document.getElementById("downpayment").textContent.replace('₱', '').replace(',', ''));

                // Create hidden inputs for subtotal and downpayment
                const subtotalInput = document.createElement('input');
                subtotalInput.type = 'hidden';
                subtotalInput.name = 'subtotal';
                subtotalInput.value = subtotal;

                const downpaymentInput = document.createElement('input');
                downpaymentInput.type = 'hidden';
                downpaymentInput.name = 'downpayment';
                downpaymentInput.value = downpayment;

                // Append hidden inputs to the form
                this.appendChild(subtotalInput);
                this.appendChild(downpaymentInput);
            }
        });
    </script>
</body>

</html>