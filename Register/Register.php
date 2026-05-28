<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Che's Olshope</title>
    <link rel="icon" href="../Logo/logo.png">
    <link rel="stylesheet" href="Register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <div class="container">
        <div class="left">
            <div class="header-text">
                <h1>Welcome New,<span class="highlight">&nbsp;<br> Olshopers</span></h1>
                <p>Discover Quality Pre-Loved Fashion at Unbeatable Prices!</p>
                <p>Your Next Favorite Outfit is Just a Click Away!</p>
                <div class="follow">
                    <a href="https://www.facebook.com/profile.php?id=61566078002736" target="_blank">
                        <button><i></i>Follow for more..</button>
                    </a>
                </div>
            </div>
        </div>

        <div class="right">
            <div class="form box-form">
                <div class="logo-and-header">
                    <img src="../Logo/logo.png" alt="Logo" style="width: 45px; height: auto; object-fit: contain; margin-right: 10px;">
                    <header>Register</header>
                </div>

                <form action="" method="post" enctype="multipart/form-data">
                    <?php
                    session_start();
                    include("../Config/config.php");
                    include("../mailer.php");

                    $message = ''; // Initialize the message variable

                    if (isset($_POST['submit'])) {
                        $firstname = $_POST['firstname'];
                        $lastname = $_POST['lastname'];
                        $email = $_POST['email'];
                        $telephone = $_POST['telephone'];
                        $password = $_POST['password'];
                        $password_confirmation = $_POST['cpassword'];

                        // Validate input
                        if ($password !== $password_confirmation) {
                            $message = "Passwords do not match. Please try again.";
                        } elseif (strlen($password) < 12) {
                            $message = "Password must be at least 12 characters long.";
                        } else {
                            // Truncate the password to 12 characters (if longer) and hash it
                            $password = substr($password, 0, 12);  // Truncate to 12 characters
                            $hashed_password = password_hash($password, PASSWORD_BCRYPT);  // Encrypt the password

                            // Check if email already exists
                            $verifying_email = mysqli_query($mysqli, "SELECT * FROM register_view WHERE email = '$email'");
                            if (mysqli_num_rows($verifying_email) > 0) {
                                $message = "This email is already registered. Please use a different email.";
                            } else {
                                // Handle optional profile image upload
                                $profile_image = null;
                                if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
                                    $fileTmpPath = $_FILES['profile_image']['tmp_name'];
                                    $fileNameCmps = explode(".", $_FILES['profile_image']['name']);
                                    $fileExtension = strtolower(end($fileNameCmps));
                                    $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

                                    if (in_array($fileExtension, $allowedExts)) {
                                        $newFileName = md5(time() . $_FILES['profile_image']['name']) . '.' . $fileExtension;
                                        $uploadFileDir = '../admin/Profile/'; // Relative path to the Profile directory
                                        $destFilePath = $uploadFileDir . $newFileName;

                                        // Create the Profile directory if it doesn't exist
                                        if (!is_dir($uploadFileDir)) {
                                            mkdir($uploadFileDir, 0777, true);
                                        }

                                        // Move the uploaded file to the Profile directory
                                        if (move_uploaded_file($fileTmpPath, $destFilePath)) {
                                            $profile_image = $destFilePath; // Save the relative path for the database
                                        } else {
                                            $message = "Error uploading the file. Please try again.";
                                        }
                                    } else {
                                        $message = "Only image files (JPG, PNG, JPEG, GIF) are allowed.";
                                    }
                                }

                                // Insert user details into the database
                                if (empty($message)) {
                                    $query = "INSERT INTO register_view (firstname, lastname, email, telephone, password, profile_image) 
                          VALUES ('$firstname', '$lastname', '$email', '$telephone', '$hashed_password', '$profile_image')";

                                    if (mysqli_query($mysqli, $query)) {
                                        // Generate a 6-digit OTP
                                        $otp = rand(100000, 999999);

                                        // Save OTP and email in session
                                        $_SESSION['otp'] = $otp;
                                        $_SESSION['email'] = $email;

                                        // Send OTP email
                                        $mail->setFrom('versulajesus@gmail.com', 'Che\'s Olshope');
                                        $mail->addAddress($email);
                                        $mail->Subject = 'Your OTP Code';
                                        $mail->Body = "Your OTP code is: <strong>$otp</strong>";
                                        $mail->send();

                                        // Redirect to OTP verification page
                                        header("Location: ../OTP/otp.php");
                                        exit();
                                    } else {
                                        $message = "Error: " . mysqli_error($mysqli);
                                    }
                                }
                            }
                        }
                    }
                    ?>

                    <!-- Display error message -->
                    <div id="message-container">
                        <?php if (!empty($message)): ?>
                            <div class="message">
                                <p><?php echo htmlspecialchars($message); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="profile-image">
                        <label for="profileImage" class="image-label">
                            <img id="profilePreview" src="" alt="Profile Preview" class="profile-preview-image" style="display: none;">
                            <i class="fa-solid fa-user" id="placeholderIcon"></i>
                            <input type="file" name="profile_image" id="profileImage" class="file-input" accept="image/*">
                        </label>
                        <button type="button" class="set-profile-btn" disabled>Set Profile</button>
                    </div>

                    <div class="name-container">
                        <div class="field-input">
                            <i class="fa-solid fa-user icon"></i>
                            <input type="text" name="lastname" id="lastname" placeholder="Last Name" required>
                        </div>
                        <div class="field-input">
                            <i class="fa-solid fa-user icon"></i>
                            <input type="text" name="firstname" id="firstname" placeholder="First Name" required>
                        </div>
                    </div>

                    <div class="field-input">
                        <i class="fa-solid fa-envelope icon"></i>
                        <input type="email" name="email" id="email" placeholder="Email" required pattern="[a-z0-9._%+-]+@email\\.com" title="Email must end with @email.com">
                    </div>

                    <div class="field-input">
                        <i class="fa-solid fa-phone icon"></i>
                        <input type="tel" name="telephone" id="telephone" placeholder="Phone Number" maxlength="12">
                    </div>

                    <div class="name-container">
                        <div class="field-input">
                            <i class="fa-solid fa-lock icon"></i>
                            <input type="password" name="password" id="password" placeholder="Password" required maxlength="12">
                            <span class="eye-toggle" id="togglePassword">
                                <i class="fa-solid fa-eye-slash" id="passwordEyeIcon"></i>
                            </span>
                        </div>
                        <div class="field-input">
                            <i class="fa-solid fa-lock icon"></i>
                            <input type="password" name="cpassword" id="cpassword" placeholder="Confirm Password" required maxlength="12">
                            <span class="eye-toggle" id="toggleCPassword">
                                <i class="fa-solid fa-eye-slash" id="cpasswordEyeIcon"></i>
                            </span>
                        </div>
                    </div>

                    <div class="field">
                        <button type="submit" name="submit" value="register">Register</button>
                    </div>

                    <div class="links">
                        Already have an account? <a href="../Login/Login.php">Login Now!</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="Register.js"></script>
</body>

</html>