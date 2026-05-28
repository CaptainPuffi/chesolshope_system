<?php
// Include the required files
include("../Config/function.php");

// Start the session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if `product_id` is passed in the URL
if (!isset($_GET['product_id'])) {
    die("Product ID is missing!");
}

// Retrieve and sanitize the product ID from the URL
$product_id = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);

// Fetch the product details
$product = getOne('product', 'ProductID', $product_id);

if (!$product) {
    die("Product not found!");
}

// Handle add-to-cart functionality
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT) ?: 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Add product to the cart or update the quantity if it already exists
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['Quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'ProductID' => $product['ProductID'],
            'ProductName' => $product['ProductName'],
            'Price' => $product['Price'],
            'ProductImage' => $product['ProductImage'],
            'Quantity' => $quantity,
        ];
    }

    // Prepare the alert and redirect to the same product page
    echo "<script>
            alert('Product added to cart successfully!');
            window.location.href = 'order.php?product_id=" . htmlspecialchars($product_id) . "';
          </script>";
    exit;
}

// Fetch all products and exclude the current product
$products = array_filter(getAll('product'), function ($item) use ($product_id) {
    return $item['ProductID'] !== $product_id;
});
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="order.css">
    <link rel="stylesheet" href="home.css">
    <link rel="icon" type="image/png" href="../Logo/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Che's Olshope | Product Details - <?= htmlspecialchars($product['ProductName']); ?></title>
</head>

<body>
    <nav class="navbar">
        <a href="../Home/home.php">
            <div class="logo">
                <img src="../Logo/logo.png" class="logo-img" alt="Logo">
                <span class="logo-name">Che's Olshope</span>
            </div>
        </a>
        <div class="search-container">
            <input type="text" placeholder="Search..." class="search-box" aria-label="Search">
            <button class="search-button"><i class="fas fa-search"></i></button>
            <a href="../Cart/cart.php">
                <button class="cart-icon-button" aria-label="View Cart"><i class="fas fa-shopping-cart cart-icon"></i></button>
            </a>
            <a href="../User_Profile/user_profile.php">
                <button aria-label="UserProfile"><i class="fas fa-user user-icon"></i></button>
            </a>
        </div>
    </nav>

    <!-- Product Details Section -->
    <div class="shopee-product-container">
        <div class="product-left">
            <img src="../admin/Uploads/<?= htmlspecialchars($product['ProductImage']); ?>" alt="Product Image" class="main-product-image">
        </div>
        <div class="product-right">
            <h1 class="product-name"><?= htmlspecialchars($product['ProductName']); ?></h1>
            <div class="price-container">
                <span class="current-price">₱<?= number_format($product['Price'], 2); ?></span>
            </div>

            <p class="product-description"><?= htmlspecialchars($product['ProductDescription']); ?></p>
            <form method="POST" action="">
                <div class="quantity-selector">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?= htmlspecialchars($product['Quantity']); ?>" required>
                </div>
                
                <div class="button-container">
                    <button type="submit" class="btn add-to-cart"><i class="fa-solid fa-cart-shopping icon"></i> Add to Cart</button>


                    <a href="../Reservation/reservation.php?product_id=<?= htmlspecialchars($product['ProductID']); ?>" class="btn reserve">Reserve</a>
                    <!-- Buy Now Button (Modified) -->
                    <a href="../Checkout/checkout.php?product_id=<?= htmlspecialchars($product['ProductID']); ?>&quantity="
                        id="buy-now-btn"
                        class="btn buy-now">
                       Buy Now
                    </a>


                </div>
            </form>
        </div>
    </div>

    <!-- Other Products Section -->
    <section class="shop" id="shop">
        <div class="container" id="product-container">
            <?php if (!empty($products) && count($products) > 0) { ?>
                <?php foreach ($products as $otherProduct) { ?>
                    <div class="box" data-category="<?= isset($otherProduct['Category']) ? htmlspecialchars($otherProduct['Category']) : ''; ?>">
                        <a href="../Order/order.php?product_id=<?= htmlspecialchars($otherProduct['ProductID']); ?>">
                            <img src="../admin/Uploads/<?= htmlspecialchars($otherProduct['ProductImage']); ?>" alt="Product Image">
                            <h2 class="product-name"><?= htmlspecialchars($otherProduct['ProductName']); ?></h2>
                            <p>₱<?= number_format($otherProduct['Price'], 2); ?></p>
                        </a>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="no-products-message">No products available at the moment.</div>
            <?php } ?>
        </div>
        <div class="no-products-message" id="no-results" style="display: none;">
            No products available for the selected category.
        </div>
    </section>
</body>

</html>