<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="delivery.css">

<div class="row" style="width: 150%">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Delivery Management</h4>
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
                            <th>Delivery ID</th>
                            <th>Order ID</th>
                            <th>Delivery Address</th>
                            <th>Delivery Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all deliveries from the 'deliveries' table
                        $query = "SELECT * FROM deliveries";
                        $result = mysqli_query($mysqli, $query);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['DeliveryID']); ?></td>
                                    <td><?= htmlspecialchars($row['OrderID']); ?></td>
                                    <td><?= htmlspecialchars($row['DeliveryAddress']); ?></td>
                                    <td><?= htmlspecialchars($row['DeliveryDate']); ?></td>
                                    <td><?= htmlspecialchars($row['Status']); ?></td>
                                    <td>
                                        <form method="POST" action="update_delivery_status.php">
                                            <input type="hidden" name="delivery_id" value="<?= $row['DeliveryID']; ?>">
                                            <?php if ($row['Status'] === 'Pending') { ?>
                                                <button type="submit" name="status" value="In Transit" class="btn btn-warning btn-sm">Mark as In Transit</button>
                                            <?php } elseif ($row['Status'] === 'In Transit') { ?>
                                                <button type="submit" name="status" value="Delivered" class="btn btn-success btn-sm">Mark as Delivered</button>
                                            <?php } else { ?>
                                                <button class="btn btn-secondary btn-sm" disabled>Completed</button>
                                            <?php } ?>
                                        </form>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center'>No Delivery Records Found</td></tr>";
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
