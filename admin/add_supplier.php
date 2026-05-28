<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $supplier_name = $_POST['supplier_name'];
    $supplier_contact = $_POST['supplier_contact'];
    $supplier_email = $_POST['supplier_email'];
    $supplier_address = $_POST['supplier_address'];

    $query = "INSERT INTO suppliers (SupplierName, SupplierContact, SupplierEmail, SupplierAddress) VALUES (?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ssss", $supplier_name, $supplier_contact, $supplier_email, $supplier_address);

    if ($stmt->execute()) {
        header("Location: supplier.php?message=success&text=Supplier added successfully!");
    } else {
        header("Location: supplier.php?message=danger&text=Failed to add supplier.");
    }
}
?>
