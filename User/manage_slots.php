<?php 
session_start();

$host = 'localhost';
$dbname = 'adpsdb';
$username = 'root';
$password = '';
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user_id is set in the session
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Fetch user's first and last name
    $userQuery = "SELECT first_name, last_name FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($userQuery);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $userResult = $stmt->get_result();
    $userData = $userResult->fetch_assoc();

    // Set welcome message
    $welcomeMessage = isset($userData) ? "Welcome, " . htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']) : "Welcome, User";

    // Update expired reservations
    $updateExpiredQuery = "UPDATE reservations SET status = 'Expired' WHERE status = 'Active' AND reservation_expiry < NOW()";
    $stmt = $conn->prepare($updateExpiredQuery);
    if (!$stmt->execute()) {
        die("Error updating expired reservations: " . $stmt->error);
    }

    // Check if the user has an active reservation
    $activeReservationQuery = "SELECT slot_id, reservation_start, reservation_expiry FROM reservations WHERE user_id = ? AND status = 'Active'";
    $stmt = $conn->prepare($activeReservationQuery);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $reservationResult = $stmt->get_result();
    $activeReservation = $reservationResult->fetch_assoc();

} else {
    $welcomeMessage = "Please log in to view your dashboard.";
    header("Location: ../login.php");
    exit;
}

// Handle reservation actions
if (isset($_POST['reserve'])) {
    // Check if the user already has an active reservation
    if ($activeReservation) {
        echo "<script>alert('You already have an active reservation. Please unreserve it before making a new one.');</script>";
    } else {
        $slot_id = $_POST['slot_id'];
        $user_id = $_SESSION['user_id'];

        // Reserve the new slot
        $reserveQuery = "INSERT INTO reservations (user_id, slot_id, reservation_start, reservation_expiry, status)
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
}

// Handle unreserve action
if (isset($_POST['unreserve'])) {
    $slot_id = $_POST['slot_id'];
    $user_id = $_SESSION['user_id'];

    // Check if the user is trying to unreserve their own slot
    $checkOwnershipQuery = "SELECT user_id FROM reservations WHERE slot_id = ? AND status = 'Active'";
    $stmt = $conn->prepare($checkOwnershipQuery);
    $stmt->bind_param("i", $slot_id);
    $stmt->execute();
    $ownershipResult = $stmt->get_result();
    $owner = $ownershipResult->fetch_assoc();

    // Check if the logged-in user is the owner of the reservation
    if ($owner && $owner['user_id'] == $user_id) {
        // Proceed with unreserving the slot
        $unreserveSlotQuery = "UPDATE slots SET status = 'Available' WHERE slot_id = ?";
        $stmt = $conn->prepare($unreserveSlotQuery);
        $stmt->bind_param("i", $slot_id);
        if (!$stmt->execute()) {
            die("Error unreserving slot: " . $stmt->error);
        }

        // Cancel the reservation
        $cancelReservationQuery = "UPDATE reservations SET status = 'Cancelled' WHERE slot_id = ? AND user_id = ? AND status = 'Active'";
        $stmt = $conn->prepare($cancelReservationQuery);
        $stmt->bind_param("ii", $slot_id, $user_id);
        if (!$stmt->execute()) {
            die("Error updating reservation status: " . $stmt->error);
        }

        // Clear active reservation
        $activeReservation = null;
    } else {
        echo "<script>alert('You can only unreserve slots that you have reserved.');</script>";
    }
}

// Fetch all parking slots for display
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
    <link href="../logo1.png" rel="icon" sizes="16x16" type="image/gif" />
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="sidebar">
<header style="display: flex; justify-content: space-between; align-items: center;">
    <img src="userlogo.png" alt="User Logo" style="width: 5em; height: auto; margin-bottom: 20px; border-radius: 10px;">
	<h2><?php echo $welcomeMessage; ?></h2>
    </header>
    <h2 style="text-decoration: underline;">MANAGEMENT</h2>
    <a href="dashboard.php">Home</a>
    <a href="manage_slots.php">Reservations</a>
	<a href="manage_vehicles.php">Vehicles</a>
		<a href="logout.php" style="text-decoration: none; color: aliceblue; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">Logout</a>
</div>
<div class="content">
	<div class="dashboard">

<div class="manage-slots">

<div class="manage-slots">
    <h1>Manage Parking Slots</h1>
    <table class="slots-table">
        <thead>
            <tr>
                <th>Slot ID</th>
                <th>Name</th>
                <th>Status</th>
                <th>Reservation Start</th>
                <th>Reservation End</th>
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
                        <?php if ($activeReservation && $activeReservation['slot_id'] == $slot['slot_id']): ?>
                            <?php echo date('Y-m-d H:i:s', strtotime($activeReservation['reservation_start'])); ?>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($activeReservation && $activeReservation['slot_id'] == $slot['slot_id']): ?>
                            <?php echo date('Y-m-d H:i:s', strtotime($activeReservation['reservation_expiry'])); ?>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($slot['status'] == 'Available'): ?>
                            <form method="post" action="manage_slots.php">
                                <input type="hidden" name="slot_id" value="<?php echo $slot['slot_id']; ?>">
                                <button type="submit" name="reserve" class="save-btn">Reserve</button>
                            </form>
                        <?php elseif ($slot['status'] == 'Reserved'): ?>
                            <form method="post" action="manage_slots.php">
                                <input type="hidden" name="slot_id" value="<?php echo $slot['slot_id']; ?>">
                                <button type="submit" name="unreserve" class="save-btn">Unreserve</button>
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
