<?php
// Ensure the session is started only once
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include("../Config/function.php");

// Fetch products from the database
$products = getAll('product');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="home.css"> <!-- Link to external CSS -->
    <link rel="icon" href="../Logo/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Che's Olshope | Main Page</title>
</head>

<body>

    <nav class="navbar">
        <a href="#">
            <div class="logo">
                <img src="../Logo/logo.png" class="logo-img" alt="Logo">
                <span class="logo-name">Che's Olshope</span>
            </div>
        </a>
        <div class="search-container">
            <input type="text" id="search-box" placeholder="Search..." class="search-box">
            <button class="search-button" id="search-button"><i class="fas fa-search"></i></button>
        </div>
        <div class="nav-actions">
            <a href="../Cart/cart.php">
                <button class="cart-icon-button"><i class="fas fa-shopping-cart cart-icon"></i></button>
            </a>
            <a href="../User_Profile/user_profile.php">
                <button><i class="fas fa-user user-icon"></i></button>
            </a>
        </div>
    </nav>

    <div class="categories" id="categories">
        <span>
            <button data-category="All">All</button><span>|</span>
            <button data-category="Tops">Tops</button><span>|</span>
            <button data-category="Bottoms">Bottoms</button><span>|</span>
            <button data-category="Outwears">Outwears</button><span>|</span>
            <button data-category="Dresses">Dresses</button><span>|</span>
            <button data-category="Undergarments">Undergarments</button><span>|</span>
            <button data-category="Footwear">Footwear</button>
        </span>
    </div>

    <section class="shop" id="shop">
        <div class="container" id="product-container">
            <?php if (!empty($products) && count($products) > 0) { ?>
                <?php foreach ($products as $product) { ?>
                    <div class="box" data-category="<?= isset($product['ProductCategory']) ? htmlspecialchars($product['ProductCategory']) : ''; ?>">
                        <a href="../Order/order.php?product_id=<?= htmlspecialchars($product['ProductID']); ?>">
                            <img src="../admin/Uploads/<?= htmlspecialchars($product['ProductImage']); ?>" alt="Product Image">
                            <h2 class="product-name"><?= htmlspecialchars($product['ProductName']); ?></h2>
                            <p>₱<?= number_format($product['Price'], 2); ?></p>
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

    <script src="home.js"></script>
</body>

</html>
