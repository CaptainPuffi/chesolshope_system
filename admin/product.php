<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="user.css">
<div class="row" style="width: 150%">
    <div class="col-md-30">
        <div class="card">
            <div class="card-header">
                <h4>
                    Product Lists
                    <a href="product_create.php" class="btn btn-primary float-end">Add Products</a>
                </h4>
            </div>
            <div class="card-body">
                <?php alertMessage(); ?>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ProductID</th>
                            <th>ProductImage</th>
                            <th>ProductName</th>
                            <th>ProductDescription</th>
                            <th>ProductCategory</th>
                            <th>Quantity</th>
                            <th>Size</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all products from the 'product' table
                        $products = getAll('product');

                        if (count($products) > 0) { // Check if there are products in the array
                            foreach ($products as $product) {
                        ?>
                                <tr>
                                    <td><?= $product['ProductID']; ?></td>
                                    <td>
                                        <img src="Uploads/<?= $product['ProductImage']; ?>"
                                            alt="Product Image"
                                            style="width: 100px; height: auto;" />
                                    </td>

                                    <td><?= $product['ProductName']; ?></td>
                                    <td><?= $product['ProductDescription']; ?></td>
                                    <td><?= $product['ProductCategory']; ?></td>
                                    <td><?= $product['Quantity']; ?></td>
                                    <td><?= $product['Size']; ?></td>
                                    <td><?= $product['Price']; ?></td>
                                    <td>
                                        <a href="product_edit.php?id=<?= $product['ProductID']; ?>"
                                            class="btn btn-success btn-sm">Edit</a>
                                        <a href="product_delete.php?id=<?= $product['ProductID']; ?>"
                                            class="btn btn-danger btn-sm mx-2">Delete</a>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='9' class='text-center'>No Record Found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
include("includes/footer.php");
?>