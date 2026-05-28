<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="order.css">

<div class="row" style="width: 150%">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Product Categories</h4>
            </div>
            <div class="card-body">
                <?php
                // Show success/error messages
                if (isset($_GET['message'])) {
                    $messageType = $_GET['message'];
                    $messageText = $_GET['text'];
                    echo "<div class='alert alert-{$messageType}'>{$messageText}</div>";
                }
                ?>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Category Name</th>
                            <th>Total Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query to group products by category and calculate total quantity
                        $query = "SELECT ProductCategory, SUM(Quantity) AS TotalQuantity FROM product GROUP BY ProductCategory";
                        $result = mysqli_query($mysqli, $query);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['ProductCategory']); ?></td>
                                    <td><?= htmlspecialchars($row['TotalQuantity']); ?></td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='2' class='text-center'>No Categories Found</td></tr>";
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
