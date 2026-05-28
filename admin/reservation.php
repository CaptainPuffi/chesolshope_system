<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="user.css">
<link rel="stylesheet" href="reservation.php">

<div class="row" style="width: 150%">
    <div class="col-md-12"> <!-- Changed from col-md-30 to col-md-12 for proper column sizing -->
        <div class="card">
            <div class="card-header">
                <h4>
                    Reservation Lists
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
                            <th>Reservation ID</th>
                            <th>User ID</th>
                            <th>Reservation Image</th>
                            <th>Reservation Date</th>
                            <th>Subtotal</th>
                            <th>Downpayment</th>
                            <th>Shipping Fee</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all users from the 'register' table
                        $users = getAll('reservation');

                        if (count($users) > 0) { // Check if there are users in the array
                            foreach ($users as $userItem) {
                        ?>
                                <tr>
                                    <td><?= $userItem['reservation_id']; ?></td>
                                    <td><?= $userItem['user_id']; ?></td>


                                    <td>
                                        <img src="Reserve/<?= $userItem['reservation_image']; ?>"
                                            alt="reservation-image"
                                            style="width: 100px; height: auto;" />
                                    </td>

                                    <!-- Adjusted image source path to include the correct directory -->
                                    <td><?= $userItem['reservation_date']; ?></td>
                                    <td><?= $userItem['subtotal']; ?></td>
                                    <td><?= $userItem['downpayment']; ?></td>
                                    <td><?= $userItem['shipping_fee']; ?></td>
                                    <td><?= $userItem['total']; ?></td>
                                    <td><?= $userItem['status']; ?></td>
                                    <td>
                                    <td>
                                        <form action="process_reservation.php" method="post" style="display:inline;">
                                            <input type="hidden" name="reservation_id" value="<?= $userItem['reservation_id']; ?>">
                                            <button type="submit" name="action" value="approved" class="btn btn-success btn-sm">Approved</button>
                                        </form>
                                        <form action="process_reservation.php" method="post" style="display:inline;">
                                            <input type="hidden" name="reservation_id" value="<?= $userItem['reservation_id']; ?>">
                                            <button type="submit" name="action" value="rejected" class="btn btn-danger btn-sm">Rejected</button>
                                        </form>
                                    </td>

                                    </td>


                                </tr>
                        <?php
                            }
                        } else {
                            // If no users are found, show a message
                            echo "<tr><td colspan='10' class='text-center'>No Record Found</td></tr>";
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