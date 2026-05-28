
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Che's Olshope</title>
    <link rel="icon" href="../Logo/logo.png">
    <link rel="stylesheet" href="forgot.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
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

            <header>Reset Password</header>

             <form method="post" action="../Reset/send_password_reset.php">
                <div class="field-input">
                    <i class="fa-solid fa-envelope icon"></i>
                    <input type="email" name="email" id="email" placeholder="Email" required pattern="[a-z0-9._%+-]+@email\\.com" title="Email must end with @email.com">
                </div>


                <div class="field">
                    <button type="submit" name="login" value="Login">Reset</button>
                </div>

                <div class="name-container">
                    <div class="forgot">
                        <a href="../Login/Login.php">Login with password</a>
                    </div>

                    <div class="phone">
                        <a href="../Phone/Phone.php">Login with phone</a>
                    </div>
                </div>


                <div class="links">
                    New to Che's Olshope? <a href="../Register/Register.php">Sign Up Now!</a>
                </div>
            </form>
        </div>
    </div>

    <script src="Login.js"></script>
</body>
</html>
