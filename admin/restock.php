<?php
include("../Config/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category'])) {
    $category = mysqli_real_escape_string($mysqli, $_POST['category']);

    // Add 50 to each product in the selected category
    $query = "UPDATE product SET Quantity = Quantity + 50 WHERE ProductCategory = '$category'";
    if (mysqli_query($mysqli, $query)) {
        header("Location: inventory.php?message=success&text=Restock successful for category: $category");
    } else {
        header("Location: inventory.php?message=danger&text=Error restocking category: $category");
    }
    exit;
} else {
    header("Location: inventory.php?message=danger&text=Invalid request");
    exit;
}
?>