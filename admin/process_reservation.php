<?php
include("../Config/config.php"); // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservation_id = $_POST['reservation_id'];
    $action = $_POST['action'];

    if ($action === 'approved') {
        // Fetch reservation details
        $query = "SELECT * FROM reservation WHERE reservation_id = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("i", $reservation_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $reservation = $result->fetch_assoc();

            // Calculate the total if not present in the reservation table
            $total = $reservation['subtotal'] + $reservation['shipping_fee'] - $reservation['downpayment'];

            // Fetch the address_id for the user from the 'addresses' table (assuming there's only one address per user)
            $address_query = "SELECT address_id FROM addresses WHERE user_id = ? LIMIT 1";
            $address_stmt = $mysqli->prepare($address_query);
            $address_stmt->bind_param("i", $reservation['user_id']);
            $address_stmt->execute();
            $address_result = $address_stmt->get_result();

            if ($address_result->num_rows > 0) {
                $address = $address_result->fetch_assoc();
                $address_id = $address['address_id']; // Get the address_id
            } else {
                // Handle case where no address exists (you can either create a default or handle the error)
                $address_id = null; // You could assign a default address ID or handle the missing address error
                // Optionally, redirect or show an error message if there's no address
                // header("Location: reservation_list.php?message=error&text=User does not have an address.");
                // exit;
            }

            // Insert into 'orders' table
            $order_query = "INSERT INTO `orders` (user_id, address_id, total_amount, status) VALUES (?, ?, ?, 'Approved')";
            $order_stmt = $mysqli->prepare($order_query);
            $order_stmt->bind_param("iid", $reservation['user_id'], $address_id, $total);
            $order_stmt->execute();

            // Get the last inserted order ID
            $order_id = $mysqli->insert_id;

            // Insert into 'order-items' table from 'reservation_items' table
            $order_items_query = "INSERT INTO `order_items` (order_id, product_id, quantity, price)
                                  SELECT ?, product_id, quantity, price FROM reservation_items WHERE reservation_id = ?";
            $order_items_stmt = $mysqli->prepare($order_items_query);
            $order_items_stmt->bind_param("ii", $order_id, $reservation_id);
            $order_items_stmt->execute();

            // Delete the reservation
            $delete_reservation_query = "DELETE FROM reservation WHERE reservation_id = ?";
            $delete_reservation_stmt = $mysqli->prepare($delete_reservation_query);
            $delete_reservation_stmt->bind_param("i", $reservation_id);
            $delete_reservation_stmt->execute();

            // Redirect after success
            header("Location: reservation_list.php?message=success&text=Reservation Approved Successfully");
        } else {
            // Handle case where reservation does not exist
            header("Location: reservation.php?message=error&text=Reservation Not Found");
        }
    } elseif ($action === 'rejected') {
        // Delete the reservation
        $delete_query = "DELETE FROM reservation WHERE reservation_id = ?";
        $stmt = $mysqli->prepare($delete_query);
        $stmt->bind_param("i", $reservation_id);
        $stmt->execute();

        // Redirect after rejection
        header("Location:  reservation.php?message=success&text=Reservation Rejected Successfully");
    }
}
?>
