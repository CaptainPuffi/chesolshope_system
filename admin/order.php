<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="order.css">

<div class="row" style="width: 150%">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Order Lists</h4>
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
                            <th>Order ID</th>
                            <th>User ID</th>
                            <th>Address ID</th>
                            <th>Payment Option</th>
                            <th>Total Price</th>
                            <th>Order Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all orders from the 'orders' table
                        $orders = getAll('orders');

                        if (count($orders) > 0) {
                            foreach ($orders as $orderItem) {
                        ?>
                                <tr>
                                    <td><?= $orderItem['order_id']; ?></td>
                                    <td><?= $orderItem['user_id']; ?></td>
                                    <td><?= $orderItem['address_id']; ?></td>
                                    <td><?= $orderItem['payment_option']; ?></td>
                                    <td><?= $orderItem['total_amount']; ?></td>
                                    <td><?= $orderItem['created_at']; ?></td>
                                    <td><?= $orderItem['status']; ?></td>
                                    <td>
                                        <!-- Change Status Buttons -->
                                        <?php if ($orderItem['status'] == 'Pending') { ?>
                                            <form method="POST" action="update_order_status.php">
                                                <input type="hidden" name="order_id" value="<?= $orderItem['order_id']; ?>">
                                                <button type="submit" name="status" value="Completed" class="btn btn-success btn-sm">Mark as Completed</button>
                                                <button type="submit" name="status" value="Cancelled" class="btn btn-danger btn-sm">Mark as Cancelled</button>
                                            </form>
                                        <?php } else { ?>
                                            <button class="btn btn-secondary btn-sm" disabled>Already Processed</button>
                                        <?php } ?>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center'>No Record Found</td></tr>";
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
