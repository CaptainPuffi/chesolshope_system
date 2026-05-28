<?php
session_start();
include("../Config/config.php"); // Database connection

function validate($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);

    // Query to retrieve user data by email from the admin_register table
    $query = "SELECT * FROM admin_register WHERE email = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Fetch user data
        $user = $result->fetch_assoc();
        $stored_password = $user['password']; // Hashed password

        // Verify password using password_verify() for hashed passwords
        if (password_verify($password, $stored_password)) {
            $_SESSION['user_id'] = $user['id']; // Save user ID in session
            header("Location: /admin");
            exit();
        } else {
            $message = "<div class='message'><p>Incorrect password, please try again.</p></div>";
        }
    } else {
        $message = "<div class='message'><p>No account found with that email.</p></div>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Che's Olshope</title>
    <link rel="icon" href="../Logo/logo.png">
    <link rel="stylesheet" href="Login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header-text">
            <h1>Welcome Back, <span class="highlight">&nbsp;<br>Admin</span></h1>
            <p>Discover Quality Pre-Loved Fashion at Unbeatable Prices!</p>
            <p>Your Next Favorite Outfit is Just a Click Away!</p>
            <div class="follow">
                <a href="https://www.facebook.com/profile.php?id=61566078002736" target="_blank">
                    <button><i></i>Follow for more..</button>
                </a>
            </div>
        </div>
        <div class="form box-form">
            <div class="logo">
                <img src="../Logo/logo.png" alt="Logo">
            </div>
            
            <header>Login</header>
            <form action="" method="post">
                <div id="message-container">
                    <?= $message; ?>
                </div>

                <div class="field-input">
                    <i class="fa-solid fa-envelope icon"></i>
                    <input type="email" name="email" id="email" placeholder="Email" required pattern="[a-z0-9._%+-]+@email\\.com" title="Email must end with @email.com">
                </div>

                <div class="field-input">
                    <i class="fa-solid fa-lock icon"></i>
                    <input type="password" name="password" id="password" placeholder="Password" required maxlength="12">
                    <span class="eye-toggle" id="togglePassword">
                        <i class="fa-solid fa-eye-slash"></i>
                    </span>
                </div>

                <div class="field">
                    <button type="submit" name="login" value="Login">Login</button>
                </div>

                <div class="name-container">
                    <div class="forgot">
                        <a href="../Forgot/Forgot.php">Forgot Password</a>
                    </div>

                    <div class="phone">
                        <a href="../Phone/Phone.php">Login with phone</a>
                    </div>
                </div>

                <div class="links">
                    New to Che's Olshope? <a href="../admin-register/Register.php">Sign Up Now!</a>
                </div>
            </form>
        </div>
    </div>

    <script src="Login.js"></script>
</body>
</html>
