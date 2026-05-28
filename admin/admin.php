<?php
include("includes/header.php");

// Function to fetch all users from the 'admin_register' table
function getAllUsers() {
    global $mysqli;  // Ensure you have a database connection variable $mysqli

    // SQL query to fetch all users from the admin_register table
    $query = "SELECT * FROM admin_register";

    // Prepare and execute the query
    if ($stmt = $mysqli->prepare($query)) {
        $stmt->execute();

        // Get the result
        $result = $stmt->get_result();

        // Fetch all users as an associative array
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    return [];
}

?>

<link rel="stylesheet" href="user.css">

<div class="row" style="width: 150%">
    <div class="col-md-12"> <!-- Changed from col-md-30 to col-md-12 for proper column sizing -->
        <div class="card">
            <div class="card-header">
                <h4>User Lists</h4>
            </div>
            <div class="card-body">
                <?php
                // Show success/error messages if any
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
                        // Fetch all users from the 'admin_register' table
                        $users = getAllUsers(); // Fetch all users

                        if (count($users) > 0) { // Check if there are users in the array
                            foreach ($users as $userItem) {
                        ?>
                                <tr>
                                    <td><?= $userItem['id']; ?></td>
                                    
                                    <!-- Display Profile Image -->
                                    <td>
                                        <?php if (!empty($userItem['profile_image'])) { ?>
                                            <img src="<?= $userItem['profile_image']; ?>" alt="Profile Image" class="img-fluid" style="max-width: 50px; max-height: 50px;">
                                        <?php } else { ?>
                                            <img src="default-profile.png" alt="Default Profile Image" class="img-fluid" style="max-width: 50px; max-height: 50px;">
                                        <?php } ?>
                                    </td>

                                    <td><?= $userItem['lastname']; ?></td>
                                    <td><?= $userItem['firstname']; ?></td>
                                    <td><?= $userItem['email']; ?></td>
                                    <td><?= $userItem['telephone']; ?></td>
                                    <td>*****</td> <!-- Hide password for security reasons -->

                                    <td>
                                        <a href="user_edit.php?id=<?= $userItem['id']; ?>" class="btn btn-success btn-sm">Archive</a>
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
