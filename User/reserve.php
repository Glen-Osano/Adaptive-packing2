<?php
session_start();

// Check if user is logged in and has the User role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'User') {
    header("Location: ../login.php");
    exit;
}

// Database connection details
$host = 'localhost';
$dbname = 'adpsdb';
$username = 'root';
$password = '';

// Enable MySQLi error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Establish a database connection
    $conn = new mysqli($host, $username, $password, $dbname);

    // Set character set to UTF-8
    $conn->set_charset("utf8mb4");

    // Check connection status
    if ($conn->connect_errno) {
        throw new Exception("Failed to connect to database: " . $conn->connect_error);
    }

} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

// Handle reservation actions
if (isset($_POST['reserve'])) {
    $slot_id = $_POST['slot_id'];
    $user_id = $_SESSION['user_id'];

    // Unreserve any existing slot for the user
    $unreserveQuery = "UPDATE reservations SET status = 'Expired' WHERE user_id = ? AND status = 'Active'";
    $stmt = $conn->prepare($unreserveQuery);
    $stmt->bind_param("i", $user_id);

    if (!$stmt->execute()) {
        die("Error unreserving existing reservations: " . $stmt->error);
    }

    // Reserve the new slot
    $reserveQuery = "INSERT INTO reservations (user_id, slot_id, reservation_start, expiration_time, status)
                     VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 15 MINUTE), 'Active')";
    $stmt = $conn->prepare($reserveQuery);
    $stmt->bind_param("ii", $user_id, $slot_id);

    if (!$stmt->execute()) {
        die("Error inserting reservation: " . $stmt->error);
    }

    // Update slot status to 'Reserved'
    $slotUpdateQuery = "UPDATE slots SET status = 'Reserved' WHERE slot_id = ?";
    $stmt = $conn->prepare($slotUpdateQuery);
    $stmt->bind_param("i", $slot_id);

    if (!$stmt->execute()) {
        die("Error updating slot status: " . $stmt->error);
    }
}

// Fetch all slots for display
$slotsQuery = "SELECT * FROM slots";
$slotsResult = $conn->query($slotsQuery);
if (!$slotsResult) {
    die("Error fetching slots: " . $conn->error);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reservation Slots</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="dashboard">
<header>
    <h1>Welcome to the Reservation System</h1>
    <a href="logout.php">Logout</a>
</header>

<div class="manage-slots">
    <h1>Manage Parking Slots</h1>
    <table class="slots-table">
        <thead>
            <tr>
                <th>Slot ID</th>
                <th>Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($slot = $slotsResult->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $slot['slot_id']; ?></td>
                    <td><?php echo htmlspecialchars($slot['name']); ?></td>
                    <td><?php echo htmlspecialchars($slot['status']); ?></td>
                    <td>
                        <?php if ($slot['status'] == 'Available'): ?>
                            <form method="post" action="manage_slots.php">
                                <input type="hidden" name="slot_id" value="<?php echo $slot['slot_id']; ?>">
                                <button type="submit" name="reserve">Reserve</button>
                            </form>
                        <?php elseif ($slot['status'] == 'Reserved'): ?>
                            <form method="post" action="manage_slots.php">
                                <input type="hidden" name="slot_id" value="<?php echo $slot['slot_id']; ?>">
                                <button type="submit" name="unreserve">Unreserve</button>
                            </form>
                        <?php else: ?>
                            Occupied
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</div>
</body>
</html>
