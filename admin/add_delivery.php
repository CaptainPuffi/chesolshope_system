<?php
include("../Config/config.phpconfig.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $delivery_address = $_POST['delivery_address'];
    $delivery_date = $_POST['delivery_date'];
    $status = "Pending";

    $query = "INSERT INTO delivery (OrderID, DeliveryAddress, DeliveryDate, Status) VALUES (?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("isss", $order_id, $delivery_address, $delivery_date, $status);

    if ($stmt->execute()) {
        header("Location: delivery.php?message=success&text=Delivery added successfully!");
    } else {
        header("Location: delivery.php?message=danger&text=Failed to add delivery.");
    }
}
?>
