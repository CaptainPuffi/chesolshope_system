<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="user.css">

<div class="row" style="width: 150%">
    <div class="col-md-12"> <!-- Changed from col-md-30 to col-md-12 for proper column sizing -->
        <div class="card">
            <div class="card-header">
                <h4>
                    Order-Items Lists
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
                            <th>Order-items ID</th>
                            <th>Order ID</th>
                            <th>Product ID</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all users from the 'register' table
                        $users = getAll('order_items');

                        if (count($users) > 0) { // Check if there are users in the array
                            foreach ($users as $userItem) {
                        ?>
                                <tr>
                                        <td><?= $userItem['order_item_id']; ?></td>
                                        <td><?= $userItem['order_id']; ?></td>
                                        <td><?= $userItem['product_id']; ?></td>
                                        <td><?= $userItem['quantity']; ?></td>
                                        <td><?= $userItem['price']; ?></td>
                                        <td><?= $userItem['total_price']; ?></td>
                                       
                                </tr>
                        <?php
                            }
                        } else {
                            // If no users are found, show a message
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