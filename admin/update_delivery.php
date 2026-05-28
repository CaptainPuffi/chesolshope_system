<?php
include("../Config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $delivery_id = $_POST['delivery_id'];
    $status = $_POST['status'];

    $query = "UPDATE deliveries SET Status = ? WHERE DeliveryID = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("si", $status, $delivery_id);

    if ($stmt->execute()) {
        header("Location: delivery.php?message=success&text=Delivery status updated successfully!");
    } else {
        header("Location: delivery.php?message=danger&text=Failed to update delivery status.");
    }
}
?>
