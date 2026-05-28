<?php
include("includes/header.php");
include("../Config/config.php"); // Include database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    // Update the order status in the database
    $stmt = $mysqli->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param('si', $status, $order_id);

    if ($stmt->execute()) {
        // Redirect back to the order list page with success message
        header("Location: order_list.php?message=success&text=Order status updated successfully.");
    } else {
        // Redirect back to the order list page with error message
        header("Location: order_list.php?message=danger&text=Failed to update order status.");
    }

    $stmt->close();
} else {
    // If not a POST request, redirect to order list
    header("Location: order_list.php");
}

include("includes/footer.php");
?>
