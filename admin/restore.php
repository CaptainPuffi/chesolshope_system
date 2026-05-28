<?php
include("includes/header.php");
include("../Config/config.php"); // Ensure you have the database connection here

// Backup functionality
if (isset($_POST['backup'])) {
    // Path to save the backup file
    $backupFile = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    // Command to dump the database into a file
    $command = "mysqldump -u {$host} -p{$password} {$dbname} > {$backupFile}";
    
    // Execute the command and check if it was successful
    $output = null;
    $resultCode = null;
    exec($command, $output, $resultCode);
    
    if ($resultCode === 0) {
        $message = "Database backup successful! Download the backup <a href='$backupFile' target='_blank'>here</a>.";
        $messageType = "success";
    } else {
        $message = "Error occurred while creating backup.";
        $messageType = "danger";
    }
}

// Restore functionality
if (isset($_POST['restore']) && isset($_FILES['backup_file'])) {
    $backupFile = $_FILES['backup_file']['tmp_name'];
    
    // Command to restore the database from the uploaded file
    $command = "mysql -u {$host} -p{$password} {$dbname} < {$backupFile}";
    
    // Execute the command and check if it was successful
    $output = null;
    $resultCode = null;
    exec($command, $output, $resultCode);
    
    if ($resultCode === 0) {
        $message = "Database restored successfully.";
        $messageType = "success";
    } else {
        $message = "Error occurred while restoring the database.";
        $messageType = "danger";
    }
}

?>

<link rel="stylesheet" href="user.css">

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Section -->
        <div class="col-md-3">
            <?php include("includes/sidebar.php"); ?> <!-- Include your sidebar here -->
        </div>

        <!-- Main Content Section -->
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4>Database Management: Backup and Restore</h4>
                </div>
                <div class="card-body">
                    <?php
                    // Show success/error messages if any
                    if (isset($message)) {
                        echo "<div class='alert alert-{$messageType}'>{$message}</div>";
                    }
                    ?>

                    <!-- Backup Section -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Create Backup</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST">
                                        <button type="submit" name="backup" class="btn btn-primary btn-block">Create Backup</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Restore Section -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Restore Backup</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="backup_file">Choose Backup File:</label>
                                            <input type="file" name="backup_file" class="form-control" required>
                                        </div>
                                        <button type="submit" name="restore" class="btn btn-warning btn-block">Restore Backup</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php
include("includes/footer.php");
?>
