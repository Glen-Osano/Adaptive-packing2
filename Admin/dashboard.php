<?php
session_start();

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../login.php");
    exit;
}

$host = 'localhost';
$dbname = 'adpsdb';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch admin's first and last name
$admin_id = $_SESSION['user_id'];
$adminQuery = "SELECT first_name, last_name FROM users WHERE user_id = ?";
$stmt = $conn->prepare($adminQuery);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$adminResult = $stmt->get_result();
$adminData = $adminResult->fetch_assoc();

// Fetch summary data for dashboard
$slotQuery = "SELECT COUNT(*) AS total, 
                     SUM(status = 'Available') AS available,
                     SUM(status = 'Occupied') AS occupied,
                     SUM(status = 'Reserved') AS reserved
              FROM slots";
$slotResult = $conn->query($slotQuery);
$slotData = $slotResult->fetch_assoc();

$userQuery = "SELECT COUNT(*) AS total_users FROM users";
$userResult = $conn->query($userQuery);
$userData = $userResult->fetch_assoc();

$transactionQuery = "SELECT COUNT(*) AS total_transactions FROM transactions";
$transactionResult = $conn->query($transactionQuery);
$transactionData = $transactionResult->fetch_assoc();

$vehicleQuery = "SELECT COUNT(*) AS total_vehicles FROM vehicles";
$vehicleResult = $conn->query($vehicleQuery);
$vehicleData = $vehicleResult->fetch_assoc();

// Process search request
$searchResults = [];
if (isset($_POST['search'])) {
    $keyword = '%' . $_POST['keyword'] . '%';
    $searchQuery = "SELECT u.user_id, u.first_name, u.last_name, v.model, v.reg_vehicle
                    FROM users u
                    LEFT JOIN vehicles v ON u.user_id = v.user_id
                    WHERE u.first_name LIKE ? OR u.last_name LIKE ? OR u.user_id LIKE ?";
    $stmt = $conn->prepare($searchQuery);
    $stmt->bind_param("sss", $keyword, $keyword, $keyword);
    $stmt->execute();
    $searchResults = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="../logo1.png" rel="icon" sizes="16x16" type="image/gif" />
    <link rel="stylesheet" href="styles.css">
    <script>
        function printResults() {
            const printContents = document.getElementById("search-results").innerHTML;
            const originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>
</head>
<body>
<div class="sidebar">
    <header style="display: flex; justify-content: space-between; align-items: center;">
        <img src="userlogo.png" alt="User Logo" style="width: 5em; height: auto; margin-bottom: 20px; border-radius: 10px;">
        <h2>Welcome, <?php echo htmlspecialchars($adminData['first_name'] . ' ' . $adminData['last_name']); ?></h2>
    </header>
    <h2 style="text-decoration: underline;">MANAGEMENT</h2>
    <a href="manage_slots.php">Manage Slots</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="manage_vehicles.php">Manage Vehicles</a>
    <a href="add_slots.php">Add Parking Slots</a>
    <a href="roles.php">Roles</a>
    <a href="logout.php" style="text-decoration: none; color: aliceblue; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">Logout</a>
</div>
<div class="content">
	<div class="dashboard">


    <nav>
        <a href="dashboard.php">Home</a>
        <a href="transactions.php">Transaction</a>
        <a href="book_slot.php">Parking</a>
        <a href="view_reservations.php">View Reservations</a>
    </nav>

    <main>
        <h1>Parking Dashboard</h1>
        <div class="overview">
            <div class="card">
                <h3>Total Parking Slots</h3>
                <p><?php echo htmlspecialchars($slotData['total']); ?></p>
            </div>
            <div class="card">
                <h3>Available Slots</h3>
                <p class="green"><?php echo htmlspecialchars($slotData['available']); ?></p>
            </div>
            <div class="card">
                <h3>Occupied Slots</h3>
                <p class="red"><?php echo htmlspecialchars($slotData['occupied']); ?></p>
            </div>
            <div class="card">
                <h3>Reserved Slots</h3>
                <p class="grey"><?php echo htmlspecialchars($slotData['reserved']); ?></p>
            </div>
            <div class="card">
                <h3>Total Users</h3>
                <p><?php echo htmlspecialchars($userData['total_users']); ?></p>
            </div>
            <div class="card">
                <h3>Total Vehicles</h3>
                <p><?php echo htmlspecialchars($vehicleData['total_vehicles']); ?></p>
            </div>
            <div class="card">
                <h3>Total Transactions</h3>
                <p><?php echo htmlspecialchars($transactionData['total_transactions']); ?></p>
            </div>
        </div><br><br>

<div class="manage-slots">
        <!-- Search Form -->
        <h2>Search User Information</h2>
        <form method="POST" action="">
            <input type="text" name="keyword" placeholder="Enter user name or ID" required>
            <button type="submit" name="search">Search</button>
        </form>
<br>
<hr>
<br>
        <!-- Display Search Results with Print Button -->
        <?php if (isset($_POST['search'])): ?>
            <h3>Search Results</h3>
            <div id="search-results">
                <?php if (count($searchResults) > 0): ?>
                    <table class="slots-table">
                        <tr>
                            <th>User ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Vehicle Model</th>
                            <th>Vehicle Registration</th>
                        </tr>
                        <?php foreach ($searchResults as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['user_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['first_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['model']); ?></td>
                                <td><?php echo htmlspecialchars($row['reg_vehicle']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>No results found for "<?php echo htmlspecialchars($_POST['keyword']); ?>"</p>
                <?php endif; ?>
            </div><br>
            <!-- Print Button -->
            <button onclick="printResults()" class="save-btn">Print Results</button>
        <?php endif; ?>
	</div>
    </main>
</div>
</div>
</body>
</html>
