<?php

$email = $_POST["email"];
$token = bin2hex(random_bytes(16));
$token_hash = hash("sha256", $token);
$expiry = date("Y-m-d H:i:s", time() + 60 * 30);

$mysqli = require __DIR__ . "/../Config/config.php";


$sql = "UPDATE register_view
        SET reset_token_hash = ?,
            reset_token_expires_at = ?
        WHERE email = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("sss", $token_hash, $expiry, $email);
$stmt->execute();

$message = "An error occurred while processing your request.";
$messageColor = "red";

if ($mysqli->affected_rows) {
    $mail = require __DIR__ . "/../mailer.php";
    $mail->setFrom("noreply@example.com");
    $mail->addAddress($email);
    $mail->Subject = "Password Reset";
    $mail->Body = <<<END
        Click <a href="http://192.168.100.15/Reset/reset-password.php?token=$token">here</a> 
        to reset your password.
    END;

    try {
        $mail->send();
        $message = "Message sent, please check your inbox.";
        $messageColor = "green";
    } catch (Exception $e) {
        $message = "Message could not be sent. Mailer error: {$mail->ErrorInfo}";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="send_password_reset.php">
    <title>Password Reset</title>
    <style>
    body {

    background-image: url('../Logo/background.png');
    backdrop-filter: blur(5px);
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover; /* Ensures the image covers the full viewport */
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    font-family: Arial, sans-serif;
    margin: 0;
        }
        .message-box {
            text-align: center;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            max-width: 400px;
            color: <?= $messageColor ?>;
            background-color: #fff;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <p><?= htmlspecialchars($message) ?></p>
    </div>
</body>
</html>
