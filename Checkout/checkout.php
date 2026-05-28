<?php
session_start();

// Include the database connection and helper functions
include("../Config/config.php");
include("../Config/function.php");

// Check if the user is logged in
$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    header("Location: ../Login/login.php");
    exit(); // Make sure to call exit after a redirect
}

// Fetch user details
$user = getOne('register_view', 'id', $userId);
if (!$user) {
    die("User  not found!");
}

// Fetch user address
$address = getOne('addresses_view', 'user_id', $userId);
$fullAddress = '';
$addressId = $address['address_id'] ?? null; // Get the address ID
if ($address) {
    $fullAddress = trim(
        (isset($address['region']) ? $address['region'] . ', ' : '') .
            (isset($address['province']) ? $address['province'] . ', ' : '') .
            (isset($address['city']) ? $address['city'] . ', ' : '') .
            (isset($address['barangay']) ? $address['barangay'] . ', ' : '') .
            (isset($address['street_name']) ? $address['street_name'] . ', ' : '') .
            (isset($address['building']) ? $address['building'] . ', ' : '') .
            (isset($address['house_no']) ? $address['house_no'] : '')
    );
} else {
    die("No address found.");
}

// Fetch cart items
$cart = $_SESSION['cart'] ?? [];

// Handle item deletion
if (isset($_POST['delete_item'])) {
    $itemIndex = $_POST['delete_item'];
    if (isset($cart[$itemIndex])) {
        unset($cart[$itemIndex]); // Remove item from cart
        $_SESSION['cart'] = array_values($cart); // Reindex the cart array after deletion
    }
}

// Recalculate subtotal
$subtotal = array_reduce($cart, function ($total, $item) {
    return $total + ($item['Price'] * $item['Quantity']);
}, 0);
$shipping = 50; // Flat shipping fee
$totalPayment = $subtotal + $shipping;

// Retrieve selected payment option from session
$selectedPaymentOption = $_POST['payment-option'] ?? ''; // Default to empty string if not set

// Store selected payment option in session (if POSTed)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment-option'])) {
    $_SESSION['payment-option'] = $_POST['payment-option'];
} else {
    // Reset payment option on page reload (clear session if needed)
    unset($_SESSION['payment-option']);
}

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // Ensure payment option is selected
    if (empty($selectedPaymentOption)) {
        echo "<script>alert('Please select a payment option.');</script>";
        exit();
    }

    // Start transaction
    $mysqli->autocommit(false);
    try {
        // Insert order into `orders` table
        $stmt = $mysqli->prepare("
            INSERT INTO orders_view (user_id, address_id, payment_option, total_amount, status)
            VALUES (?, ?, ?, ?, 'Pending')
        ");
        $stmt->bind_param('iisd', $userId, $addressId, $selectedPaymentOption, $totalPayment);
        $stmt->execute();
        $orderId = $stmt->insert_id; // Get the inserted order ID
        $stmt->close();

        // Insert items into `order_items` table
        foreach ($cart as $item) {
            $stmt = $mysqli->prepare("
                INSERT INTO order_items_view (order_id, product_id, quantity, price)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->bind_param('iiid', $orderId, $item['ProductID'], $item['Quantity'], $item['Price']);
            $stmt->execute();
            $stmt->close();
        }

        // Commit the transaction
        $mysqli->commit();
        $_SESSION['cart'] = []; // Clear the cart
        echo "<script>alert('Order placed successfully!'); window.location.href='../Home/home.php';</script>";
    } catch (Exception $e) {
        $mysqli->rollback();
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="checkout.css">
    <link rel="stylesheet" href="../Home/home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" type="image/png" href="/Logo/logo.png">
    <title>Che's Olshope | Checkout</title>
</head>

<body>
    <nav class="navbar">
        <a href="../Home/home.php">
            <div class="logo">
                <img src="../Logo/logo.png" class="logo-img">
                <span class="logo-name">Che's Olshope | Checkout</span>
            </div>
        </a>
        <a href="../User _Profile/user_profile.php">
            <button><i class="fas fa-user user-icon"></i></button>
        </a>
    </nav>

    <div class="checkout-container">
        <!-- Address Section -->
        <div class="address-section">
            <h4><i class="fa-solid fa-location-dot"></i> Delivery Address</h4>
            <p><strong><?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></strong> | <strong><?= htmlspecialchars($user['telephone']); ?></strong></p>
            <p><?= htmlspecialchars($fullAddress); ?></p>
        </div>

        <!-- Product Details Section -->
        <div class="item-section">
            <h4>Product Details</h4>
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Image</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                        <th>Action</th> <!-- Column for the delete button -->
                    </tr>
                </thead>
                <tbody id="product-list">
                    <?php if (empty($cart)): ?>
                        <tr>
                            <td colspan="6">No items in the cart.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($cart as $index => $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['ProductName']); ?></td>
                                <td><img src="../admin/Uploads/<?= htmlspecialchars($item['ProductImage']); ?>" alt="Product Image" width="50"></td>
                                <td><?= htmlspecialchars($item['Quantity']); ?></td>
                                <td>₱<?= number_format($item['Price'], 2); ?></td>
                                <td>₱<?= number_format($item['Price'] * $item['Quantity'], 2); ?></td>
                                <td>
                                    <form method="POST" action="">
                                        <button type="submit" name="delete_item" value="<?= $index ?>" class="delete-btn">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Payment Option Section -->
        <div class="total-section">
            <h4>Payment Option</h4>
            <form method="POST" action="">
                <select name="payment-option" id="payment-option" required>
                    <option value="">Select Payment Option</option>
                    <option value="COD" <?= $selectedPaymentOption === 'COD' ? 'selected' : ''; ?>>Cash on Delivery</option>
                    <option value="GCash" <?= $selectedPaymentOption === 'GCash' ? 'selected' : ''; ?>>G-Cash</option>
                </select>
                <hr>
                <div class="pricing">
                    <p><strong>Subtotal:</strong> <span id="subtotal">₱<?= number_format($subtotal, 2); ?></span></p>
                    <p><strong>Shipping Fee:</strong> <span id="shipping">₱<?= number_format($shipping, 2); ?></span></p>
                    <p class="total"><strong>Total Payment:</strong> <span id="total">₱<?= number_format($totalPayment, 2); ?></span></p>
                </div>
                <hr>
                <div id="qr-code-container" style="display: none; text-align: center;">
                    <div id="qr-code-background">
                        <img id="qr-code" src="qr.jpg" alt="QR Code" style="max-width: 300px; margin: 10px auto;">
                    </div>
                    <br>
                    <button type="button" id="back-to-checkout">Back to Checkout</button>
                </div>

                <button type="submit" name="place_order" class="btn-place-order-btn">Place Order</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('payment-option').addEventListener('change', function() {
            const qrCodeContainer = document.getElementById('qr-code-container');
            const qrCodeImage = document.getElementById('qr-code');

            if (this.value === 'GCash') {
                qrCodeImage.src = 'qr.jpg'; // Replace with your QR code image path
                qrCodeContainer.style.display = 'block'; // Show QR code container
            } else {
                qrCodeContainer.style.display = 'none'; // Hide QR code container
            }
        });

        // Handle "Back to Checkout" button click
        document.getElementById('back-to-checkout').addEventListener('click', function() {
            const qrCodeContainer = document.getElementById('qr-code-container');
            qrCodeContainer.style.display = 'none'; // Hide the QR code container
        });

        // Initialize the QR code display on page load if GCash is already selected
        if (document.getElementById('payment-option').value === 'GCash') {
            document.getElementById('qr-code-container').style.display = 'block';
        }
    </script>
    <script src="checkout.js"></script>

    <style>
        /* Center the QR code and back button on the page */
        #qr-code-container {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
            z-index: 9999;
        }

        #qr-code-background {
            border-radius: 8px;
            padding: 20px;
            background: linear-gradient(to right, #ff66c4, #ff9966, #ffde59);
        }

        #back-to-checkout {
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #ff66c4;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        #back-to-checkout:hover {
            background-color: #e0559b;
        }
    </style>

</body>

</html>