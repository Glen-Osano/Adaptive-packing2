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
$stmt->close();

// Handle Add, Update, and Delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $slot_name = $_POST['slot_name'] ?? '';
    $status = $_POST['status'] ?? 'Available';

    if ($action === 'add' && !empty($slot_name)) {
        // Add new slot
        $stmt = $conn->prepare("INSERT INTO slots (name, status) VALUES (?, ?)");
        $stmt->bind_param("ss", $slot_name, $status);
        if ($stmt->execute()) {
            echo "Slot added successfully.";
        } else {
            echo "Error adding slot: " . $stmt->error;
        }
        $stmt->close();
    } elseif ($action === 'update' && isset($_POST['slot_id'])) {
        // Update existing slot
        $slot_id = $_POST['slot_id'];
        $stmt = $conn->prepare("UPDATE slots SET name = ?, status = ? WHERE slot_id = ?");
        $stmt->bind_param("ssi", $slot_name, $status, $slot_id);
        if ($stmt->execute()) {
            echo "Slot updated successfully.";
        } else {
            echo "Error updating slot: " . $stmt->error;
        }
        $stmt->close();
    } elseif ($action === 'delete' && isset($_POST['slot_id'])) {
        // Delete slot
        $slot_id = $_POST['slot_id'];
        $stmt = $conn->prepare("DELETE FROM slots WHERE slot_id = ?");
        $stmt->bind_param("i", $slot_id);
        if ($stmt->execute()) {
            echo "Slot deleted successfully.";
        } else {
            echo "Error deleting slot: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Fetch existing slots
$result = $conn->query("SELECT * FROM slots");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Parking Slots</title>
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
    <h1>Add Parking Slots</h1>

    <!-- Add Slot Form -->
    <form method="POST" action="" class="slot-form">
        <input type="hidden" name="action" value="add">
        <label>Slot Name:</label>
        <input type="text" name="slot_name" required>
        <label>Status:</label>
        <select name="status">
            <option value="Available">Available</option>
            <option value="Occupied">Occupied</option>
            <option value="Reserved">Reserved</option>
        </select>
        <button type="submit" class="save-btn">Add Slot</button>
    </form>

    <hr>

    <!-- Display Existing Slots with Edit and Delete options -->
    <table class="slots-table">
        <tr>
            <th>Slot ID</th>
            <th>Name</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <form method="POST" action="">
                    <td><?= htmlspecialchars($row['slot_id']) ?></td>
                    <td><input type="text" name="slot_name" value="<?= htmlspecialchars($row['name']) ?>" required></td>
                    <td>
                        <select name="status">
                            <option value="Available" <?= $row['status'] == 'Available' ? 'selected' : '' ?>>Available</option>
                            <option value="Occupied" <?= $row['status'] == 'Occupied' ? 'selected' : '' ?>>Occupied</option>
                            <option value="Reserved" <?= $row['status'] == 'Reserved' ? 'selected' : '' ?>>Reserved</option>
                        </select>
                    </td>
                    <td>
                        <input type="hidden" name="slot_id" value="<?= $row['slot_id'] ?>">
                        <button type="submit" name="action" value="update" class="save-btn">Update</button>
                        <button type="submit" name="action" value="delete" onclick="return confirm('Are you sure you want to delete this slot?')" class="save-btn">Delete</button>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</div>
</body>
</html>

<?php
$conn->close();
?>
