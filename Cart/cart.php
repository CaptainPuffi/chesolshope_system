<?php
session_start();

// Retrieve cart from the session or initialize it as an empty array
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Retrieve selected products and total price from session
$selectedProducts = isset($_SESSION['selected_products']) ? $_SESSION['selected_products'] : [];
$savedTotalPrice = isset($_SESSION['total_price']) ? $_SESSION['total_price'] : 0;

// Handle form submission for saving selected products and total price
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['selectedProducts'])) {
        $_SESSION['selected_products'] = $_POST['selectedProducts'];  // Save selected products to session
    }
    if (isset($_POST['totalPrice'])) {
        $_SESSION['total_price'] = $_POST['totalPrice'];  // Save total price to session
    }

    // Redirect to checkout page
    header("Location:../Checkout/checkout.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cart.css">
    <link rel="icon" type="image/png" href="../Logo/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Che's Olshope | Cart</title>
</head>
<body>
    <div class="navbar">
        <a href="../Home/home.php">
            <div class="logo">
                <img src="../Logo/logo.png" class="logo-img">
                <span class="logo-name">Che's Olshope | Shopping Cart</span>
            </div>
        </a>
        <div class="search-container">
            <input type="text" placeholder="Search..." class="search-box">
            <button class="search-button"><i class="fas fa-search"></i></button>
            <a href="../User_Profile/user_profile.php"><button style = 'background: transparent; border: 0;'><i class="fas fa-user user-icon" style='color: white;'></i></button></a>
        </div>
    </div>

    <h2><i class="fa-solid fa-cart-shopping icon"></i> Your Cart</h2>
    <form action="" method="POST" id="cart-form">
        <table id="cart-table">
            <thead>
                <tr>
                    <th></th>
                    <th>Product Name</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="cart-items">
                <?php if (count($cart) > 0): ?>
                    <?php foreach ($cart as $item): ?>
                        <tr data-product-id="<?= htmlspecialchars($item['ProductID']); ?>">
                            <td>
                                <input type="checkbox" class="product-checkbox" name="selectedProducts[]" value="<?= htmlspecialchars($item['ProductID']); ?>" 
                                <?= in_array($item['ProductID'], $selectedProducts) ? 'checked' : ''; ?>>
                            </td>
                            <td><?= htmlspecialchars($item['ProductName']); ?></td>
                            <td>
                                <img src="../admin/Uploads/<?= htmlspecialchars($item['ProductImage']); ?>" alt="<?= htmlspecialchars($item['ProductName']); ?>" width="50" height="50">
                            </td>
                            <td>₱<?= number_format($item['Price'], 2); ?></td>
                            <td><input type="number" class="quantity-input" name="products[<?= htmlspecialchars($item['ProductID']); ?>][Quantity]" value="<?= $item['Quantity']; ?>" min="1"></td>
                            <td>₱<span class="item-total"><?= number_format($item['Price'] * $item['Quantity'], 2); ?></span></td>
                            <td>
                                <form action="cart_delete.php" method="POST">
                                    <input type="hidden" name="ProductID" value="<?= htmlspecialchars($item['ProductID']); ?>">
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Your cart is empty.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="checkout-container">
            <div class="select-all-container">
                <label for="select-all"><input type="checkbox" id="select-all">Select All (<?= count($cart); ?>)</label>
            </div>
            <div class="total-price-container">
                <h3>Total Price: ₱<span id="total-price"><?= number_format($savedTotalPrice, 2); ?></span></h3>
                <button type="submit" id="checkout-btn" class="checkout-btn" <?= empty($selectedProducts) ? 'disabled' : ''; ?>>Checkout</button>
            </div>
        </div>
    </form>

    <script src="cart.js"></script>
</body>
</html>
