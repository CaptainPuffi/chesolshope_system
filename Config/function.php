<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include("config.php"); // Ensure config.php is included

function validate($inputData) {
    global $mysqli;
    return mysqli_real_escape_string($mysqli, $inputData);
}

function redirect($page, $status) {
    $_SESSION['status'] = $status;
    header('Location: ' . $page);
    exit(0);
}

function alertMessage() {
    if (isset($_SESSION['status'])) {
        echo '<div class="alert alert-success">
        <h4>' . $_SESSION['status'] . '</h4>
        </div>';
        unset($_SESSION['status']);
    }
}

function getAll($table) {
    global $mysqli; // Use MySQLi connection
    $query = "SELECT * FROM $table";
    $result = mysqli_query($mysqli, $query);

    if ($result) {
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        return [];
    }
}




function getOne($table, $column, $value) {
    global $mysqli; // Use the global database connection

    // Prepare and execute the query
    $stmt = $mysqli->prepare("SELECT * FROM `$table` WHERE `$column` = ?");
    $stmt->bind_param('s', $value);  // Bind the parameter to prevent SQL injection
    $stmt->execute();

    // Fetch the result
    $result = $stmt->get_result();

    // Return the row as an associative array or false if not found
    return $result->fetch_assoc();
}
?>






