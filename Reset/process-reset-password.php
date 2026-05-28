<?php

// Get the reset token from the POST request
$token = $_POST["token"];

// Hash the token to compare it securely
$token_hash = hash("sha256", $token);

// Include the database connection file
$mysqli = require __DIR__ . "/../Config/config.php";

// Query to fetch the user with the corresponding reset token
$sql = "SELECT * FROM register_view WHERE reset_token_hash = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $token_hash);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Check if the user exists based on the reset token
if ($user === null) {
    die("Token not found");
}

// Check if the reset token has expired
if (strtotime($user["reset_token_expires_at"]) <= time()) {
    die("Token has expired");
}

// Validate password length (at least 8 characters, at most 12 characters)
if (strlen($_POST["password"]) < 8) {
    die("Password must be at least 8 characters");
}

if (strlen($_POST["password"]) > 12) {
    die("Password must be at most 12 characters");
}

// Check if the password contains at least one letter
if (!preg_match("/[a-z]/i", $_POST["password"])) {
    die("Password must contain at least one letter");
}

// Check if the password contains at least one number
if (!preg_match("/[0-9]/", $_POST["password"])) {
    die("Password must contain at least one number");
}

// Check if the password and confirmation match
if ($_POST["password"] !== $_POST["password_confirmation"]) {
    die("Passwords must match");
}

// Hash the new password (bcrypt, which generates a 60-character hash)
$password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

// Truncate the password hash to 12 characters (if required by your limit)
$password_hash = substr($password_hash, 0, 12);  // Limit the stored hash to 12 characters

// Update the password in the database and clear the reset token
$sql = "UPDATE register_view
        SET password = ?,
            reset_token_hash = NULL,
            reset_token_expires_at = NULL
        WHERE id = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ss", $password_hash, $user["id"]);
$stmt->execute();

// Display the success message with a delay before redirecting
echo "<script type='text/javascript'>
        alert('Password updated. You can now login.');
        setTimeout(function() {
            window.location.href = '../Login/login.php';
        }, 3000); // Delay of 3 seconds (3000 milliseconds)
      </script>";

exit;
