<?php

$token = $_GET["token"];

$token_hash = hash("sha256", $token);

$mysqli = require __DIR__ . "/../Config/config.php";

$sql = "SELECT * FROM register_view
        WHERE reset_token_hash = ?";

$stmt = $mysqli->prepare($sql);

$stmt->bind_param("s", $token_hash);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

if ($user === null) {
    die("token not found");
}

if (strtotime($user["reset_token_expires_at"]) <= time()) {
    die("token has expired");
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="reset-password.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<div class="container">
    <div class="header-text">
        <h1>Reset<span class="highlight">&nbsp;<br>Password</span></h1>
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
        <header>New Password</header>
        <form method="post" action="process-reset-password.php">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        
            <div class="name-container">
            <div class="field-input">
                <i class="fa-solid fa-lock icon"></i>
                <input type="input" id="password" name="password" maxlength="12" placeholder="New password">
            </div>
            <div class="field-input">
                <i class="fa-solid fa-lock icon"></i>
                <input type="input" id="password_confirmation" name="password_confirmation" maxlength="12" placeholder="Confirm new password">
            </div>
            </div>
            <div class="field">
                <button type="submit" name="login" value="Login">Confirm</button>
            </div>
        </form>
    </div>
</div>
<script src="reset-password.js"></script>

</body>
</html>