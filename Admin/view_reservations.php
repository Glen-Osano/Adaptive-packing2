<?php
session_start();

// Admin check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../login.php");
    exit;
}

// Database Connection
$host = 'localhost';
$dbname = 'adpsdb';
$username = 'root';
$password = '';
$conn = new mysqli($host, $username, $password, $dbname);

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

// Reject reservation
if (isset($_GET['reject_id'])) {
    $reservation_id = $_GET['reject_id'];

    $rejectReservationQuery = "UPDATE reservations SET status = 'Cancelled' WHERE reservation_id = ?";
    $updateSlotStatusQuery = "UPDATE slots SET status = 'Available' WHERE slot_id = 
        (SELECT slot_id FROM reservations WHERE reservation_id = ?)";
    
    $stmt = $conn->prepare($rejectReservationQuery);
    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();

    $stmt = $conn->prepare($updateSlotStatusQuery);
    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();

    header("Location: view_reservations.php?message=Reservation rejected successfully");
    exit;
}

// New reservation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['slot_id'], $_POST['vehicle_id'])) {
    $user_id = $_POST['user_id'];
    $slot_id = $_POST['slot_id'];
    $vehicle_id = $_POST['vehicle_id'];
    $reservation_start = date('Y-m-d H:i:s');

    // Insert reservation including vehicle_id
    $reserveQuery = "INSERT INTO reservations (user_id, slot_id, reservation_start, vehicle_id) VALUES (?, ?, ?, ?)";
    $updateSlotStatusQuery = "UPDATE slots SET status = 'Reserved' WHERE slot_id = ?";

    $stmt = $conn->prepare($reserveQuery);
    $stmt->bind_param("iiis", $user_id, $slot_id, $reservation_start, $vehicle_id);
    $stmt->execute();

    $stmt = $conn->prepare($updateSlotStatusQuery);
    $stmt->bind_param("i", $slot_id);
    $stmt->execute();

    header("Location: view_reservations.php?message=Slot reserved successfully");
    exit;
}

// Fetch data
$usersQuery = "SELECT user_id, first_name, last_name FROM users";
$usersResult = $conn->query($usersQuery);

$slotsQuery = "SELECT slot_id, name FROM slots WHERE status = 'Available'";
$slotsResult = $conn->query($slotsQuery);

// Initially fetch all vehicles
$vehiclesQuery = "SELECT vehicle_id, reg_vehicle FROM vehicles";
$vehiclesResult = $conn->query($vehiclesQuery);

$reservationsQuery = "
    SELECT r.reservation_id, r.reservation_start, r.reservation_end, s.name AS slot_name,
           u.first_name, u.last_name, u.email, u.phone, v.reg_vehicle,
           r.status, r.reservation_type, r.reservation_expiry
    FROM reservations r
    INNER JOIN slots s ON r.slot_id = s.slot_id
    INNER JOIN users u ON r.user_id = u.user_id
    LEFT JOIN vehicles v ON r.vehicle_id = v.vehicle_id
    WHERE r.status = 'Active'";
$reservationsResult = $conn->query($reservationsQuery);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Reservations</title>
    <link href="../logo1.png" rel="icon" sizes="16x16" type="image/gif" />
    <link rel="stylesheet" href="styles.css">
    <script>
        // JavaScript function to fetch vehicles for selected user
        function fetchVehicles(userId) {
            if (userId == "") {
                document.getElementById("vehicle_id").innerHTML = "<option value=''>Select Vehicle</option>";
                return;
            }

            var xhr = new XMLHttpRequest();
            xhr.open("GET", "fetch_vehicles.php?user_id=" + userId, true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("vehicle_id").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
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

    <div class="reserve-slot">
        <h1>Reserve Slot for User</h1>
        <form method="POST" action="view_reservations.php" class="slot-form">
            <label for="user_id">Select User:</label>
            <select name="user_id" id="user_id" required onchange="fetchVehicles(this.value)">
                <option value="">Select User</option>
                <?php while ($user = $usersResult->fetch_assoc()): ?>
                    <option value="<?php echo $user['user_id']; ?>">
                        <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="slot_id">Select Slot:</label>
            <select name="slot_id" id="slot_id" required>
                <option value="">Select Slot</option>
                <?php while ($slot = $slotsResult->fetch_assoc()): ?>
                    <option value="<?php echo $slot['slot_id']; ?>">
                        <?php echo htmlspecialchars($slot['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="vehicle_id">Select Vehicle:</label>
            <select name="vehicle_id" id="vehicle_id" required>
                <option value="">Select Vehicle</option>
                <?php while ($vehicle = $vehiclesResult->fetch_assoc()): ?>
                    <option value="<?php echo $vehicle['vehicle_id']; ?>">
                        <?php echo htmlspecialchars($vehicle['reg_vehicle']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <button type="submit" class="save-btn">Reserve Slot</button>
        </form>
    </div>

    <div class="reservations">
        <h1>Current Reservations</h1>
        <table class="slots-table">
            <thead>
                <tr>
                    <th>Slot</th>
                    <th>User</th>
                    <th>Contact</th>
                    <th>Vehicle</th>
                    <th>Status</th>
                    <th>Reservation Type</th>
                    <th>Expiry</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($reservation = $reservationsResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reservation['slot_name']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['first_name'] . ' ' . $reservation['last_name']); ?></td>
                        <td>Email: <?php echo htmlspecialchars($reservation['email']); ?><br>Phone: <?php echo htmlspecialchars($reservation['phone']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['reg_vehicle']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['status']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['reservation_type']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['reservation_expiry']); ?></td>
                        <td>
                            <a href="view_reservations.php?reject_id=<?php echo $reservation['reservation_id']; ?>" onclick="return confirm('Are you sure you want to reject this reservation?');">Park Now</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
