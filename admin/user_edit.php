<?php
include("includes/header.php");
include("../Config/Config.php");

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = isset($_GET['message']) ? $_GET['message'] : '';
$text = isset($_GET['text']) ? $_GET['text'] : '';

if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    $userId = mysqli_real_escape_string($mysqli, $_GET['id']);

    $query = "SELECT * FROM register_view WHERE id = '$userId'";
    $result = mysqli_query($mysqli, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
    } else {
        header("Location: user.php?message=error&text=User not found");
        exit();
    }
} else {
    header("Location: user.php?message=error&text=Invalid user ID");
    exit();
}

if (isset($_POST['updateUser'])) {
    $lastname = mysqli_real_escape_string($mysqli, $_POST['lastname']);
    $firstname = mysqli_real_escape_string($mysqli, $_POST['firstname']);
    $email = mysqli_real_escape_string($mysqli, $_POST['email']);
    $telephone = mysqli_real_escape_string($mysqli, $_POST['telephone']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if (!empty($password) && $password !== $confirmPassword) {
        header("Location: user_edit.php?id=$userId&message=error&text=Passwords do not match");
        exit();
    }

    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE register_view SET 
                  lastname = '$lastname', 
                  firstname = '$firstname', 
                  email = '$email', 
                  telephone = '$telephone', 
                  password = '$password' 
                  WHERE id = '$userId'";
    } else {
        $query = "UPDATE register_view SET 
                  lastname = '$lastname', 
                  firstname = '$firstname', 
                  email = '$email', 
                  telephone = '$telephone' 
                  WHERE id = '$userId'";
    }

    if (mysqli_query($mysqli, $query)) {
        header("Location: user.php?message=success&text=User updated successfully");
    } else {
        $error = mysqli_error($mysqli);
        header("Location: user_edit.php?id=$userId&message=error&text=Failed to update user: $error");
    }
    exit();
}
?>



<link rel="stylesheet" href="form-style.css">
<div class="row" width="100%">
    <div class="col-md-12">
        <!-- Display Notification -->
        <?php if ($message === 'success') : ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($text); ?>
            </div>
        <?php elseif ($message === 'error') : ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($text); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h4>
                    Edit User
                    <a href="user.php" class="btn btn-danger float-end">Back</a>
                </h4>
            </div>
            <div class="card-body">
                <form action="user.php" method="POST">
                    <input type="hidden" name="user_id" value="<?= $user['id']; ?>">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Lastname</label>
                                <input type="text" name="lastname" class="form-control" value="<?= $user['lastname']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Firstname</label>
                                <input type="text" name="firstname" class="form-control" value="<?= $user['firstname']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="<?= $user['email']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Phone</label>
                                <input type="tel" name="telephone" class="form-control" value="<?= $user['telephone']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>New Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter new password (optional)">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter new password">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <br>
                            <button type="submit" name="updateUser" class="btn btn-primary">Update</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
