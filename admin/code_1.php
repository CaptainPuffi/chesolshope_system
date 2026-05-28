<?php
include("../Config/config.php"); // Ensure you have a database connection setup here

if (isset($_POST['saveUser'])) {
    // Collect form data
    $productName = $_POST['ProductName'];
    $productDescription = $_POST['ProductDescription'];
    $productCategory = $_POST['ProductCategory'];
    $quantity = $_POST['Quantity'];
    $size = $_POST['Size'];
    $price = $_POST['Price'];

    // Handle file upload
    $productImage = $_FILES['ProductImage'];

    if ($productImage['error'] == 0) {
        // Ensure a valid upload
        $imageName = $productImage['name'];
        $imageTempPath = $productImage['tmp_name'];

        // Generate unique name for the image
        $imageExtension = pathinfo($imageName, PATHINFO_EXTENSION);
        $newImageName = uniqid('product_', true) . '.' . $imageExtension;

        // Set the upload directory (use absolute path here for clarity)
        $uploadDir = "Uploads/"; // Target directory where files should be uploaded

        // Debugging: Check if the directory exists and is writable
        if (!is_dir($uploadDir)) {
            echo "<script>alert('Upload directory does not exist. Please create it.');</script>";
        } elseif (!is_writable($uploadDir)) {
            echo "<script>alert('Upload directory is not writable. Please check directory permissions.');</script>";
        } else {
            $uploadPath = $uploadDir . $newImageName;

            // Attempt to move the uploaded file to the target directory
            if (move_uploaded_file($imageTempPath, $uploadPath)) {
                // Insert product data into the database
                $sql = "INSERT INTO product_view (ProductName, ProductDescription, ProductCategory, Quantity, Size, Price, ProductImage) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $mysqli->prepare($sql);
                $stmt->bind_param("sssisss", $productName, $productDescription, $productCategory, $quantity, $size, $price, $newImageName);

                if ($stmt->execute()) {
                    echo "<script>alert('Product added successfully!'); window.location.href='product.php';</script>";
                } else {
                    echo "<script>alert('Failed to add product.');</script>";
                }
            } else {
                echo "<script>alert('Failed to upload image.');</script>";
            }
        }
    } else {
        echo "<script>alert('Error uploading file.');</script>";
    }
}
?>
