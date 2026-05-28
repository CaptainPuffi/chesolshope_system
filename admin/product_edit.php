<?php
include("includes/header.php");
include("../Config/Config.php");


ob_start();


// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = isset($_GET['message']) ? $_GET['message'] : '';
$text = isset($_GET['text']) ? $_GET['text'] : '';


if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    $productId = mysqli_real_escape_string($mysqli, $_GET['id']);

    $query = "SELECT * FROM product WHERE ProductID = '$productId'";
    $result = mysqli_query($mysqli, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $product = mysqli_fetch_assoc($result);
    } else {
        header("Location: product.php?message=error&text=Product not found");
        exit();
    }
} else {
    header("Location: product.php?message=error&text=Invalid product ID");
    exit();
}

if (isset($_POST['updateProduct'])) {
    $productName = mysqli_real_escape_string($mysqli, $_POST['ProductName']);
    $productDescription = mysqli_real_escape_string($mysqli, $_POST['ProductDescription']);
    $productCategory = mysqli_real_escape_string($mysqli, $_POST['ProductCategory']);
    $quantity = mysqli_real_escape_string($mysqli, $_POST['Quantity']);
    $size = mysqli_real_escape_string($mysqli, $_POST['Size']);
    $price = mysqli_real_escape_string($mysqli, $_POST['Price']);

    // Handle file upload for ProductImage
    $productImage = $product['ProductImage']; // Default to the existing image
    if (isset($_FILES['ProductImage']) && $_FILES['ProductImage']['error'] === UPLOAD_ERR_OK) {
        $productImage = basename($_FILES['ProductImage']['name']);
        $targetDir = "Uploads/";
        $targetFile = $targetDir . $productImage;
        move_uploaded_file($_FILES['ProductImage']['tmp_name'], $targetFile);
    }

    $query = "UPDATE product_view SET 
              ProductName = '$productName', 
              ProductDescription = '$productDescription', 
              ProductCategory = '$productCategory', 
              Quantity = '$quantity', 
              Size = '$size', 
              Price = '$price', 
              ProductImage = '$productImage' 
              WHERE ProductID = '$productId'";

    if (mysqli_query($mysqli, $query)) {
        header("Location: product.php?message=success&text=Product updated successfully");
    } else {
        $error = mysqli_error($mysqli);
        header("Location: product_edit.php?id=$productId&message=error&text=Failed to update product: $error");
    }
    exit();
}
ob_end_flush();
?>

<link rel="stylesheet" href="form-style.css">
<div class="row">
    <div class="col-md-12">
        <!-- Display Notification -->
        <?php if ($message === 'success') : ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($text); ?>
            </div>
        <?php elseif ($message === 'error') : ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($text); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h4>
                    Edit Product
                    <a href="product.php" class="btn btn-danger float-end">Back</a>
                </h4>
            </div>
            <div class="card-body">
                <form action="product_edit.php?id=<?= $product['ProductID']; ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="product_id" value="<?= $product['ProductID']; ?>">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Product Name</label>
                                <input type="text" name="ProductName" class="form-control" value="<?= $product['ProductName']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Product Category</label>
                                <select name="ProductCategory" class="form-select" required>
                                    <option value="">Tops</option>
                                    <option value="Bottoms">Bottoms</option>
                                    <option value="Outerwear">Outerwear</option>
                                    <option value="Dresses">Dresses</option>
                                    <option value="Undergarments">Undergarments</option>
                                    <option value="Footwear">Footwear</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="ProductDescription" class="form-control" required><?= $product['ProductDescription']; ?></textarea>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Quantity</label>
                                <input type="number" name="Quantity" class="form-control" value="<?= $product['Quantity']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Size</label>
                                <select name="Size" class="form-select" required>
                                    <option value="3XS">3XS</option>
                                    <option value="2XS">2XS</option>
                                    <option value="XS">XS</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                    <option value="2XL">2XL</option>
                                    <option value="3XL">3XL</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Price</label>
                                <input type="number" step="0.01" name="Price" class="form-control" value="<?= $product['Price']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Image</label>
                                <input type="file" name="ProductImage" class="form-control">
                                <p>Current Image: <?= $product['ProductImage']; ?></p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <br>
                            <button type="submit" name="updateProduct" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
