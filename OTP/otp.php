<?php
session_start();

$otpSuccess = false; // Variable to track OTP success

// Display OTP success message if OTP is correct
if (isset($_POST['confirm'])) {
    $user_otp = implode('', $_POST['otp']); // Combine input digits into one string

    if ($user_otp == $_SESSION['otp']) {
        // OTP is correct
        $otpSuccess = true; // Set success flag
        
        // Clear OTP and email from session
        unset($_SESSION['otp']);
        unset($_SESSION['email']);

        // Redirect to login page
        header('Location: ../Login/login.php');
        exit();
    } else {
        $error_message = "Invalid OTP, please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation Account | Che's Olshope</title>
    <link rel="icon" href="../Logo/logo.png">
    <link rel="stylesheet" href="otp.css">
</head>
<body>
    <!-- OTP Form -->
    <form action="" method="post">
        <div class="form box-form">
            <div class="header-container">
                <a href="../Register/register.php" class="back-button">
                    <i class="fa-solid fa-arrow-left icon"></i>
                </a>
                <div class="logo">
                    <img src="../Logo/logo.png" alt="Logo">
                </div>
                <header>Enter OTP</header>
            </div>

            <!-- OTP Input Fields -->
            <div id="inputs" class="inputs">
                <?php for ($i = 0; $i < 6; $i++): ?>
                    <input class="input" type="text" name="otp[]" inputmode="numeric" maxlength="1" required />
                <?php endfor; ?>
            </div>

            <!-- Submit Button -->
            <div class="field">
                <button type="submit" name="confirm">Confirm</button>
            </div>

            <!-- Error Message -->
            <?php if (isset($error_message)): ?>
                <div class="error-message">
                    <p><?php echo htmlspecialchars($error_message); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </form>

    <!-- Redirect after OTP confirmation -->
    <script src="/OTP/otp.js"></script>
</body>
</html>
