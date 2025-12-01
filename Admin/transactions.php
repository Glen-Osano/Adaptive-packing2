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

// Handle check-in action when 'check_in_id' is posted
if (isset($_POST['check_in_id'])) {
    $transaction_id = $_POST['check_in_id'];

    try {
        // Step 1: Check if the transaction already has a check-in time
        $checkInQuery = "SELECT check_in FROM transactions WHERE transaction_id = ?";
        $stmt = $conn->prepare($checkInQuery);
        $stmt->bind_param("i", $transaction_id);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($check_in_time);
        $stmt->fetch();

        // If check-in time is already set, do not update it again
        if ($check_in_time) {
            $message = "Check-in already recorded for this transaction.";
        } else {
            // Update the `check_in` time in the `transactions` table
            $checkInQuery = "UPDATE transactions SET check_in = NOW() WHERE transaction_id = ?";
            $stmt = $conn->prepare($checkInQuery);
            $stmt->bind_param("i", $transaction_id);
            $stmt->execute();
            $stmt->close();

            // Step 2: Update the `status` of the slot to 'Occupied'
            $updateSlotStatusQuery = "UPDATE slots SET status = 'Occupied' WHERE slot_id = 
                (SELECT slot_id FROM transactions WHERE transaction_id = ?)";
            $stmt = $conn->prepare($updateSlotStatusQuery);
            $stmt->bind_param("i", $transaction_id);
            $stmt->execute();
            $stmt->close();

            // Redirect to the page with a success message
            header("Location: book_slot.php?message=Checked in successfully");
            exit;
        }

    } catch (Exception $e) {
        // Handle any errors during the process
        $message = "Error during check-in: " . $e->getMessage();
    }
}

// Handle check-out action when 'check_out_id' is posted
if (isset($_POST['check_out_id'])) {
    $transaction_id = $_POST['check_out_id'];

    try {
        // Step 1: Check if the transaction already has a check-out time
        $checkOutQuery = "SELECT check_out FROM transactions WHERE transaction_id = ?";
        $stmt = $conn->prepare($checkOutQuery);
        $stmt->bind_param("i", $transaction_id);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($check_out_time);
        $stmt->fetch();

        // If check-out time is already set, do not update it again
        if ($check_out_time) {
            $message = "Check-out already recorded for this transaction.";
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

// Fetch transactions and join with users, slots, and vehicles using LEFT JOIN
$transactionsQuery = "
    SELECT t.transaction_id, u.first_name, u.last_name, s.name AS slot_name,
           t.check_in, t.check_out, v.reg_vehicle AS vehicle_registration, v.model AS vehicle_model
    FROM transactions t
    LEFT JOIN users u ON t.user_id = u.user_id
    LEFT JOIN slots s ON t.slot_id = s.slot_id
    LEFT JOIN vehicles v ON t.vehicle_id = v.vehicle_id
    ORDER BY t.timestamp DESC";

$transactionsResult = $conn->query($transactionsQuery);

// Error handling for query execution
if (!$transactionsResult) {
    die("Query failed: " . $conn->error);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions</title>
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
        <h1>Transaction Records</h1>
        <table class="slots-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Slot</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Vehicle</th>
                    <th>Model</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($transaction = $transactionsResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($transaction['first_name'] . ' ' . $transaction['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['slot_name']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['check_in']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['check_out']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['vehicle_registration']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['vehicle_model']); ?></td>
                        <td>
                            <!-- Check-in and Check-out buttons -->
                            <?php if (is_null($transaction['check_in'])): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="check_in_id" value="<?php echo htmlspecialchars($transaction['transaction_id']); ?>">
                                    <button type="submit" name="check_in" class="save-btn">Check In</button>
                                </form>
                            <?php elseif (is_null($transaction['check_out'])): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="check_out_id" value="<?php echo htmlspecialchars($transaction['transaction_id']); ?>">
                                    <button type="submit" name="check_out" class="save-btn">Check Out</button>
                                </form>
                            <?php else: ?>
                                <span>Completed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    </div>
</div>
</body>
</html>
