<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="user.css">

<div class="row" style="width: 150%">
    <div class="col-md-12"> <!-- Changed from col-md-30 to col-md-12 for proper column sizing -->
        <div class="card">
            <div class="card-header">
                <h4>
                    Sales List
                </h4>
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
                            <th>Sale ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all completed sales from the 'orders' table
                        $query_sales = "SELECT o.order_id, o.created_at, c.firstname, c.lastname, o.total_amount, o.status
                                        FROM orders o
                                        JOIN register c ON o.user_id = c.id
                                        WHERE o.status = 'Completed'
                                        ORDER BY o.created_at DESC";  // Adjust query as per your actual database structure
                        $result_sales = $mysqli->query($query_sales);

                        if ($result_sales && $result_sales->num_rows > 0) {
                            while ($saleItem = $result_sales->fetch_assoc()) {
                        ?>
                                <tr>
                                    <td><?= $saleItem['order_id']; ?></td> <!-- Changed from id to order_id -->
                                    <td><?= date('Y-m-d H:i:s', strtotime($saleItem['created_at'])); ?></td>
                                    <td><?= $saleItem['firstname'] . ' ' . $saleItem['lastname']; ?></td>
                                    <td><?= number_format($saleItem['total_amount'], 2); ?></td>
                                    <td><?= $saleItem['status']; ?></td>
                                    <td>
                                        <a href="sale_detail.php?id=<?= $saleItem['order_id']; ?>" class="btn btn-info btn-sm">View</a> <!-- Changed from id to order_id -->
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            // If no sales are found, show a message
                            echo "<tr><td colspan='6' class='text-center'>No Completed Sales Found</td></tr>";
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
