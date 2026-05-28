<?php
include("includes/header.php");

// Function to fetch user data by ID
function getUserById($userId) {
    // Assuming you have a database connection
    global $mysqli;  // Ensure you have a database connection variable $mysqli

    // SQL query to fetch user by ID from the admin_register table
    $query = "SELECT * FROM admin_register WHERE id = ?"; // Changed table name to admin_register
    
    // Prepare the statement
    if ($stmt = $mysqli->prepare($query)) {
        // Bind the user ID to the prepared statement
        $stmt->bind_param("i", $userId);

        // Execute the statement
        $stmt->execute();

        // Get the result
        $result = $stmt->get_result();

        // Check if a user is found
        if ($result->num_rows > 0) {
            // Return the user data as an associative array
            return $result->fetch_assoc();
        } else {
            return false;  // No user found with the given ID
        }

        // Close the statement
        $stmt->close();
    }

    // Return false if the query fails
    return false;
}

?>

<link rel="stylesheet" href="user.css">

<div class="row" style="width: 100%">
    <div class="col-md-12"> <!-- Changed from col-md-30 to col-md-12 for proper column sizing -->
        <div class="card">
            <div class="card-header">
                <h4>User Profile</h4>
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

                <?php
                // Fetch the user details based on ID passed via the query string
                if (isset($_GET['id'])) {
                    $userId = $_GET['id'];
                    // Fetch user details from the database
                    $user = getUserById($userId); // Fetch user data from admin_register table

                    if ($user) {
                ?>
                    <div class="row">
                        <!-- Display user profile picture -->
                        <div class="col-md-4">
                            <img src="<?= $user['profile_image'] ?>" alt="Profile Image" class="img-fluid rounded-circle" style="max-width: 150px;">
                        </div>

                        <!-- Display user details -->
                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Last Name</th>
                                    <td><?= $user['lastname']; ?></td>
                                </tr>
                                <tr>
                                    <th>First Name</th>
                                    <td><?= $user['firstname']; ?></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><?= $user['email']; ?></td>
                                </tr>
                                <tr>
                                    <th>Telephone</th>
                                    <td><?= $user['telephone']; ?></td>
                                </tr>
                                <tr>
                                    <th>Password</th>
                                    <td>*****</td> <!-- Hide the password for security reasons -->
                                </tr>
                            </table>

                            <a href="user_edit.php?id=<?= $user['id']; ?>" class="btn btn-primary btn-sm">Edit Profile</a>
                            <a href="user_archive.php?id=<?= $user['id']; ?>" class="btn btn-warning btn-sm">Archive</a>
                        </div>
                    </div>
                <?php
                    } else {
                        echo "<div class='alert alert-danger'>User not found.</div>";
                    }
                }
                ?>

            </div>
        </div>
    </div>
</div>

<?php
include("includes/footer.php");
?>
