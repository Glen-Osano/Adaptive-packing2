<?php
session_start();

// Check if user is logged in and has the Admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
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
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

// Fetch admin's first and last name
$admin_id = $_SESSION['user_id'];
$adminQuery = "SELECT first_name, last_name FROM users WHERE user_id = ?";
$stmt = $conn->prepare($adminQuery);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$adminResult = $stmt->get_result();
$adminData = $adminResult->fetch_assoc();
$stmt->close();

// Handle booking a slot
if (isset($_POST['book_slot'])) {
    $vehicle_id = $_POST['vehicle_id'];
    $slot_id = $_POST['slot_id'];
    $user_id = $_POST['user_id'];

    try {
        // Check if the slot is available
        $checkSlotQuery = "SELECT status FROM slots WHERE slot_id = ?";
        $stmt = $conn->prepare($checkSlotQuery);
        $stmt->bind_param("i", $slot_id);
        $stmt->execute();
        $stmt->bind_result($status);
        $stmt->fetch();
        $stmt->close();

        if ($status !== 'Available') {
            $message = "The selected slot is not available.";
        } else {
            // Book the slot for the vehicle
            $updateSlotQuery = "UPDATE slots SET status = 'Occupied', vehicle_id = ? WHERE slot_id = ?";
            $stmt = $conn->prepare($updateSlotQuery);
            $stmt->bind_param("ii", $vehicle_id, $slot_id);
            $stmt->execute();
            $stmt->close();

            // Add entry to transactions table with NULL for check_in and check_out initially
            $addTransactionQuery = "INSERT INTO transactions (user_id, slot_id, vehicle_id, check_in, check_out, timestamp) VALUES (?, ?, ?, NULL, NULL, NOW())";
            $stmt = $conn->prepare($addTransactionQuery);
            $stmt->bind_param("iii", $user_id, $slot_id, $vehicle_id);
            $stmt->execute();
            $stmt->close();

            $message = "Slot booked successfully.";
        }
    } catch (Exception $e) {
        $message = "Error booking slot: " . $e->getMessage();
    }
}

// Handle check-out action when 'check_out_id' is posted
if (isset($_POST['check_out_id'])) {
    $transaction_id = $_POST['check_out_id'];

    try {
        // Step 1: Check if check_in is already set. If not, set it to the current time
        $checkTransactionQuery = "SELECT check_in FROM transactions WHERE transaction_id = ?";
        $stmt = $conn->prepare($checkTransactionQuery);
        $stmt->bind_param("i", $transaction_id);
        $stmt->execute();
        $stmt->bind_result($check_in);
        $stmt->fetch();
        $stmt->close();

        // Ensure check_in is set before allowing check-out
        if ($check_in === NULL) {
            $message = "Error: Check-in time is not set. Cannot proceed with check-out.";
        } else {
            // Step 2: Update the `check_out` time in the `transactions` table
            $checkOutQuery = "UPDATE transactions SET check_out = NOW() WHERE transaction_id = ?";
            $stmt = $conn->prepare($checkOutQuery);
            $stmt->bind_param("i", $transaction_id);
            $stmt->execute();
            $stmt->close();

            // Step 3: Update the `status` of the slot to 'Available'
            $updateSlotStatusQuery = "UPDATE slots SET status = 'Available' WHERE slot_id = 
                (SELECT slot_id FROM transactions WHERE transaction_id = ?)";
            $stmt = $conn->prepare($updateSlotStatusQuery);
            $stmt->bind_param("i", $transaction_id);
            $stmt->execute();
            $stmt->close();

            // Redirect to the page with a success message
            header("Location: book_slot.php?message=Checked out successfully and slot is now available");
            exit;
        }
    } catch (Exception $e) {
        // Handle any errors during the process
        $message = "Error during check-out: " . $e->getMessage();
    }
}

// Fetch all users for the dropdown
try {
    $usersQuery = "SELECT user_id, first_name, last_name FROM users";
    $usersResult = $conn->query($usersQuery);
} catch (Exception $e) {
    die("Error fetching users: " . $e->getMessage());
}

// Fetch vehicles for the selected user (if any user is selected)
$vehiclesResult = null;
if (isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];
    $vehiclesQuery = "SELECT vehicle_id, reg_vehicle, model FROM vehicles WHERE user_id = ?";
    $stmt = $conn->prepare($vehiclesQuery);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $vehiclesResult = $stmt->get_result();
    $stmt->close();
}

// Fetch all available slots for booking
try {
    $slotsQuery = "SELECT slot_id, name FROM slots WHERE status = 'Available'";
    $slotsResult = $conn->query($slotsQuery);
} catch (Exception $e) {
    die("Error fetching available slots: " . $e->getMessage());
}

// Fetch current reservations (reserved or checked-in transactions)
$reservationsQuery = "
    SELECT t.transaction_id, s.name AS slot_name,
           u.first_name, u.last_name, v.reg_vehicle,
           t.check_in, t.check_out
    FROM transactions t
    INNER JOIN slots s ON t.slot_id = s.slot_id
    INNER JOIN users u ON t.user_id = u.user_id
    LEFT JOIN vehicles v ON t.vehicle_id = v.vehicle_id
    WHERE t.check_out IS NULL";
$reservationsResult = $conn->query($reservationsQuery);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Parking Slot</title>
    <link href="../logo1.png" rel="icon" sizes="16x16" type="image/gif" />
    <link rel="stylesheet" href="styles.css">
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

   <div class="manage-slots">
        <?php if (isset($message)) : ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <h1>Select User, Vehicle, and Slot</h1>
        <form method="post" action="book_slot.php" class="slot-form">
            <select name="user_id" required onchange="this.form.submit()">
                <option value="">Select User</option>
                <?php while ($user = $usersResult->fetch_assoc()) : ?>
                    <option value="<?php echo $user['user_id']; ?>" <?php echo isset($user_id) && $user_id == $user['user_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            
            <?php if (isset($vehiclesResult)) : ?>
                <select name="vehicle_id" required>
                    <option value="">Select Vehicle</option>
                    <?php while ($vehicle = $vehiclesResult->fetch_assoc()) : ?>
                        <option value="<?php echo $vehicle['vehicle_id']; ?>">
                            <?php echo htmlspecialchars($vehicle['reg_vehicle'] . ' - ' . $vehicle['model']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            <?php endif; ?>

            <select name="slot_id" required>
                <option value="">Select Slot</option>
                <?php while ($slot = $slotsResult->fetch_assoc()) : ?>
                    <option value="<?php echo $slot['slot_id']; ?>">
                        <?php echo htmlspecialchars($slot['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <button type="submit" name="book_slot" class="save-btn">Book Slot</button>
        </form>

        <h1>Parking</h1>
        <table class="slots-table">
            <thead>
                <tr>
                    <th>Slot</th>
                    <th>User</th>
                    <th>Vehicle</th>
                    <th>Check-in</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($reservation = $reservationsResult->fetch_assoc()) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reservation['slot_name']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['first_name'] . ' ' . $reservation['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['reg_vehicle']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['check_in']); ?></td>
                        <td>
                            <form method="post" action="book_slot.php">
                                <input type="hidden" name="check_out_id" value="<?php echo $reservation['transaction_id']; ?>">
                                <button type="submit" class="save-btn">Check Out</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
