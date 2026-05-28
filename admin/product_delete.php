<?php
// Include the database connection
include("../Config/config.php");

// Check if `id` is passed via GET
if (isset($_GET['id'])) {
    // Get the product ID from the URL
    $productId = $_GET['id'];

    // Sanitize the input (important for security)
    $productId = mysqli_real_escape_string($mysqli, $productId);

    // Query to delete the product from the database
    $query = "DELETE FROM product_view WHERE ProductID = '$productId'";

    // Execute the query
    if (mysqli_query($mysqli, $query)) {
        // Redirect to the product list with a success message
        header("Location: product.php?message=success&text=Product deleted successfully");
        exit();
    } else {
        // If deletion fails, redirect with an error message
        header("Location: product.php?message=error&text=Failed to delete product");
        exit();
    }
} else {
    // If `id` is not provided, redirect back to the product list
    header("Location: product.php");
    exit();
}
?>
