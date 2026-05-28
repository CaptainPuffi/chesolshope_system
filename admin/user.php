<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="user.css">

<div class="row" style="width: 150%">
    <div class="col-md-12"> <!-- Changed from col-md-30 to col-md-12 for proper column sizing -->
        <div class="card">
            <div class="card-header">
                <h4>
                    User Lists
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
                            <th>User ID</th>
                            <th>Profile</th>
                            <th>Lastname</th>
                            <th>Firstname</th>
                            <th>Email</th>
                            <th>Telephone</th>
                            <th>Password</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all users from the 'register' table
                        $users = getAll('register_view');

                        if (count($users) > 0) { // Check if there are users in the array
                            foreach ($users as $userItem) {
                        ?>
                                <tr>
                                    <td><?= $userItem['id']; ?></td>
                                    <!-- Display Profile Image -->

                                
                                    <td>
                                        <?= $userItem['profile_image']; ?>
                                            
                                    </td>

                                    <!-- Adjusted image source path to include the correct directory -->
                                        <td><?= $userItem['lastname']; ?></td>
                                        <td><?= $userItem['firstname']; ?></td>
                                        <td><?= $userItem['email']; ?></td>
                                        <td><?= $userItem['telephone']; ?></td>
                                        <td><?= $userItem['password']; ?></td>
                                        <td>
                                            <a href="user_edit.php?id=<?= $userItem['id']; ?>" class="btn btn-success btn-sm">Archieve</a>
                                        </td>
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