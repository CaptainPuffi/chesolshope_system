<?php

require '../Config/function.php';

if (isset($_POST['saveUser'])) {
    // Validate and sanitize the inputs
    $lastname = validate($_POST['lastname']);
    $firstname = validate($_POST['firstname']);
    $email = validate($_POST['email']);
    $telephone = validate($_POST['telephone']);
    $password = validate($_POST['password']);

    // Ensure all fields are filled
    if ($lastname != '' && $firstname != '' && $email != '' && $telephone != '' && $password != '') {

        // Limit the password to a maximum of 12 characters (if necessary)
        if (strlen($password) > 12) {
            $password = substr($password, 0, 12);  // Truncate to 12 characters if necessary
        }

        // Hash the password using bcrypt (stronger hashing)
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Optionally truncate the hash to 12 characters for storage (if desired)
        $truncatedHash = substr($hashedPassword, 0, 12);  // Truncate hash to 12 characters

        // Prepare the query
        $query = "INSERT INTO register_view (lastname, firstname, email, telephone, password) 
                 VALUES ('$lastname','$firstname','$email','$telephone','$truncatedHash')";

        // Perform the database query
        $result = mysqli_query($mysqli, $query);

        // Check for errors in the query
        if ($result) {
            redirect('user.php', 'User Added Successfully');
        } else {
            // Get the error message from MySQL if the query failed
            $error_message = mysqli_error($mysqli);
            redirect('user.php', 'Error: ' . $error_message);
        }
    } else {
        redirect('user_create.php', 'Please fill up all the input fields');
    }
}
?>
