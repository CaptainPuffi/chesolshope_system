<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="inventory.css">

<div class="row" style="width: 150%">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Inventory Management</h4>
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
                            <th>Category</th>
                            <th>Total Quantity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query to group inventory by ProductCategory
                        $query = "SELECT ProductCategory, SUM(Quantity) AS TotalQuantity FROM product GROUP BY ProductCategory";
                        $result = mysqli_query($mysqli, $query);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                // Determine if row should be highlighted
                                $lowStockClass = ($row['TotalQuantity'] < 20) ? 'style="background-color: #ffcccc;"' : '';
                        ?>
                                <tr <?= $lowStockClass; ?>>
                                    <td><?= htmlspecialchars($row['ProductCategory']); ?></td>
                                    <td><?= htmlspecialchars($row['TotalQuantity']); ?></td>
                                    <td>
                                        <?php if ($row['TotalQuantity'] < 20) { ?>
                                            <form method="POST" action="restock.php">
                                                <input type="hidden" name="category" value="<?= htmlspecialchars($row['ProductCategory']); ?>">
                                                <button type="submit" class="btn btn-warning btn-sm">Restock</button>
                                            </form>
                                        <?php } else { ?>
                                            <button class="btn btn-secondary btn-sm" disabled>Stock Sufficient</button>
                                        <?php } ?>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center'>No Stock Found</td></tr>";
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
