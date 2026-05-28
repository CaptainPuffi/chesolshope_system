<?php
session_start();
include '../Config/config.php'; // Your database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Login/login.php");
    exit;
}

// Check if the necessary data was passed via POST
if (isset($_POST['productid'], $_POST['quantity'])) {
    $user_id = $_SESSION['user_id']; // Get the user ID from the session
    $productid = $_POST['productid']; // Get the product ID
    $quantity = $_POST['quantity']; // Get the quantity selected

    // Fetch product details from the products table
    $query = "SELECT product_name, price, product_image FROM products WHERE productid = ?";
    if ($stmt = $mysqli->prepare($query)) {
        $stmt->bind_param('i', $productid);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();

        if ($product) {
            $product_name = $product['product_name'];
            $price = $product['price'];
            $product_image = $product['product_image'];

            // Insert product details into the cart table
            $insert_query = "INSERT INTO cart_view (user_id, productid, product_name, quantity, price, product_image) VALUES (?, ?, ?, ?, ?, ?)";
            if ($insert_stmt = $mysqli->prepare($insert_query)) {
                $insert_stmt->bind_param('iissds', $user_id, $productid, $product_name, $quantity, $price, $product_image);
                if ($insert_stmt->execute()) {
                    // Redirect to the cart page after successful addition
                    header("Location: cart.php");
                    exit;
                } else {
                    echo "Error: Could not add to cart.";
                }
            } else {
                echo "Error: Could not prepare insert statement.";
            }
        } else {
            echo "Error: Product not found.";
        }
    } else {
        echo "Error: Could not fetch product details.";
    }
} else {
    echo "Error: Missing product information.";
}
?>
