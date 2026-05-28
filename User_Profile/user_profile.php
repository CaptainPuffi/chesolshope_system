<?php
session_start();
include('../Config/config.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Login/login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Check if the form has been submitted to update account details or address
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_account'])) {
        // Collect the input data for account details
        $firstName = $_POST['first_name'];
        $lastName = $_POST['last_name'];
        $email = $_POST['email'];
        $telephone = $_POST['telephone'];

        // Update account details in the database
        $updateAccountQuery = "
        UPDATE register_view
        SET firstname = ?, lastname = ?, email = ?, telephone = ?
        WHERE id = ?";
        $stmt = $mysqli->prepare($updateAccountQuery);
        $stmt->bind_param("ssssi", $firstName, $lastName, $email, $telephone, $userId);
        $stmt->execute();
    }

    if (isset($_POST['update_address'])) {
        // Collect the input data for address
        $region = $_POST['region'];
        $province = $_POST['province'];
        $city = $_POST['city'];
        $barangay = $_POST['barangay'];
        $street_name = $_POST['street_name'];
        $building = $_POST['building'];
        $house_no = $_POST['house_no'];

        // Update the address in the database
        $updateQuery = "
        INSERT INTO addresses (user_id, region, province, city, barangay, street_name, building, house_no)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
        region = VALUES(region),
        province = VALUES(province),
        city = VALUES(city),
        barangay = VALUES(barangay),
        street_name = VALUES(street_name),
        building = VALUES(building),
        house_no = VALUES(house_no)
        ";

        $stmt = $mysqli->prepare($updateQuery);
        $stmt->bind_param("isssssss", $userId, $region, $province, $city, $barangay, $street_name, $building, $house_no);
        $stmt->execute();
    }
}

// Fetch user data along with address (if any)
$query = "
SELECT r.firstname, r.lastname, r.email, r.telephone, a.region, a.province, a.city, a.barangay, a.street_name, a.building, a.house_no
FROM register_view r
LEFT JOIN addresses a ON r.id = a.user_id
WHERE r.id = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle missing address fields and concatenate address if available
$address = trim(
    (isset($user['region']) ? $user['region'] . ', ' : '') .
    (isset($user['province']) ? $user['province'] . ', ' : '') .
    (isset($user['city']) ? $user['city'] . ', ' : '') .
    (isset($user['barangay']) ? $user['barangay'] . ', ' : '') .
    (isset($user['street_name']) ? $user['street_name'] . ', ' : '') .
    (isset($user['building']) ? $user['building'] . ', ' : '') .
    (isset($user['house_no']) ? $user['house_no'] : '')
);

// Remove trailing commas and spaces
$address = rtrim($address, ', ');

// If no address is available, provide a default message
if (empty($address)) {
    $address = 'Address not available.';
}

// Check if first_name, last_name, email, and telephone are set
$firstName = isset($user['firstname']) ? $user['firstname'] : 'N/A';
$lastName = isset($user['lastname']) ? $user['lastname'] : 'N/A';
$email = isset($user['email']) ? $user['email'] : 'N/A';
$telephone = isset($user['telephone']) ? $user['telephone'] : 'N/A';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" href="../Logo/logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="user_profile.css">
    <title>Che's Olshope | My Purchases</title>
</head>

<body>
    <nav class="navbar">
        <a href="../Home/home.php">
            <div class="logo">
                <img src="../Logo/logo.png" class="logo-img" alt="Logo">
                <span class="logo-name">Che's Olshope</span>
            </div>
        </a>
        <div class="search-container">
            <input type="text" id="search-box" placeholder="Search..." class="search-box">
            <button class="search-button"><i class="fas fa-search"></i></button>
        </div>
        <div class="nav-actions">
            <a href="../Cart/cart.php"><i class="fas fa-shopping-cart" style='color: white; margin-right: 50px;'></i></a>
            <a href="../User_Profile/user_profile.php"><i class="fas fa-user" style='color: white;'></i></a>
        </div>
    </nav>

    <div class="profile-page">
        <div class="left-panel">
            <div class="profile-menu">
                <button onclick="openTab(event, 'my-account')"><i class="fa-solid fa-user icon"></i>My Account</button>
                <button onclick="openTab(event, 'addresses')"><i class="fa-solid fa-house icon"></i>Addresses</button>
                <button onclick="openTab(event, 'purchases')"><i class="fa-solid fa-bag-shopping icon"></i>My Purchases</button>
            </div>
        </div>

        <div class="right-panel">
            <div id="my-account" class="content">
                <h2>My Account</h2>
                <hr>
                <p><strong>Name:&nbsp;</strong> <?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></p>
                <p><strong>Email:&nbsp;</strong> <?php echo htmlspecialchars($email); ?></p>
                <p><strong>Telephone:&nbsp;</strong> <?php echo htmlspecialchars($telephone); ?></p>

                <h3>Update Account</h3>
                <form action="" method="POST">
                    <label for="first_name">First Name:</label>
                    <input type="text" name="first_name" id="first_name" value="<?php echo htmlspecialchars($firstName); ?>" required><br><br>

                    <label for="last_name">Last Name:</label>
                    <input type="text" name="last_name" id="last_name" value="<?php echo htmlspecialchars($lastName); ?>" required><br><br>

                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>

                    <label for="telephone">Telephone:</label>
                    <input type="text" name="telephone" id="telephone" value="<?php echo htmlspecialchars($telephone); ?>" required><br><br>

                    <button type="submit" name="update_account">Update Account</button>
                </form>
            </div>

            <div id="addresses" class="content">
                <h2>Addresses</h2>
                <hr>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>

                <h3>Update Address</h3>
                <form action="" method="POST">
                    <label for="region">Region:</label>
                    <input type="text" name="region" id="region" value="<?php echo htmlspecialchars($user['region']); ?>" required><br><br>

                    <label for="province">Province:</label>
                    <input type="text" name="province" id="province" value="<?php echo htmlspecialchars($user['province']); ?>" required><br><br>

                    <label for="city">City:</label>
                    <input type="text" name="city" id="city" value="<?php echo htmlspecialchars($user['city']); ?>" required><br><br>

                    <label for="barangay">Barangay:</label>
                    <input type="text" name="barangay" id="barangay" value="<?php echo htmlspecialchars($user['barangay']); ?>"><br><br>

                    <label for="street_name">Street Name:</label>
                    <input type="text" name="street_name" id="street_name" value="<?php echo htmlspecialchars($user['street_name']); ?>"><br><br>

                    <label for="building">Building:</label>
                    <input type="text" name="building" id="building" value="<?php echo htmlspecialchars($user['building']); ?>"><br><br>

                    <label for="house_no">House No:</label>
                    <input type="text" name="house_no" id="house_no" value="<?php echo htmlspecialchars($user['house_no']); ?>"><br><br>

                    <button type="submit" name="update_address">Update Address</button>
                </form>
            </div>

            <div id="purchases" class="content">
                <h2>My Purchases</h2>
                <hr>
                <div class="purchases-navbar">
                    <button onclick="filterPurchases(event, 'all')" class="active">All</button>
                    <button onclick="filterPurchases(event, 'to-pay')"><i class="fa-solid fa-wallet"></i> To Pay</button>
                    <button onclick="filterPurchases(event, 'to-ship')"><i class="fa-solid fa-truck-fast"></i> To Ship</button>
                    <button onclick="filterPurchases(event, 'to-receive')"><i class="fa-solid fa-box"></i> To Receive</button>
                    <button onclick="filterPurchases(event, 'cancelled')"><i class="fa-solid fa-box-open"></i> Completed</button>
                </div>
                <div class="purchases-list">
                    <div class="purchases-item" data-category="to-pay">Product 1 - To Pay</div>
                    <div class="purchases-item" data-category="to-ship">Product 2 - To Ship</div>
                </div>
            </div>
        </div>
    </div>

    <script src="user_profile.js"></script>
</body>

</html>
