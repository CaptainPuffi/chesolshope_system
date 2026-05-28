<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="user.css">

<div class="row" style="width: 150%">
    <div class="col-md-12"> <!-- Changed from col-md-30 to col-md-12 for proper column sizing -->
        <div class="card">
            <div class="card-header">
                <h4>
                    User Address Lists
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
                            <th>Address ID</th>
                            <th>User ID</th>
                            <th>Region</th>
                            <th>Province</th>
                            <th>City</th>
                            <th>Barangay</th>
                            <th>Street Name</th>
                            <th>Building</th>
                            <th>House No.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all addresses from the 'addresses' table
                        $addresses = getAll('addresses');
                        
                        if (count($addresses) > 0) { // Check if there are addresses in the array
                            foreach ($addresses as $addressItem) {
                        ?>
                                <tr>
                                    <td><?=$addressItem['address_id']; ?></td>
                                    <td><?=$addressItem['user_id']; ?></td>
                                    <td><?=$addressItem['region']; ?></td>
                                    <td><?=$addressItem['province']; ?></td>
                                    <td><?=$addressItem['city']; ?></td>
                                    <td><?=$addressItem['barangay']; ?></td>
                                    <td><?=$addressItem['street_name']; ?></td>
                                    <td><?=$addressItem['building']; ?></td>
                                    <td><?=$addressItem['house_no']; ?></td>
                                </tr>
                        <?php
                            }
                        } else {
                            // If no addresses are found, show a message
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
