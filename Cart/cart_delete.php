<?php
session_start();
include '../Config/config.php'; // Your database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Login/login.php");
    exit;
}

// Check if ProductID is provided in POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ProductID'])) {
    $productId = $_POST['ProductID'];
    $userId = $_SESSION['user_id']; // Get the logged-in user's ID

    // Remove the product from the cart in the session
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['ProductID'] == $productId) {
                unset($_SESSION['cart'][$key]); // Remove item from session cart
                break;
            }
        }

        // Re-index the cart array to avoid gaps in keys
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }

    // Prepare SQL query to delete the product from the cart table in the database
    $query = "DELETE FROM cart WHERE user_id = ? AND productid = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ii', $userId, $productId);

    if ($stmt->execute()) {
        // Redirect to cart page after removal
        header('Location: cart.php');
        exit;
    } else {
        // Handle the error if the deletion fails
        echo "Error: Unable to remove item from the cart.";
    }

    $stmt->close();
} else {
    // In case ProductID is not set in POST data
    echo "No ProductID found.";
}
?>
