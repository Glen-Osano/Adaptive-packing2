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

// Handle form submissions for add/update slot
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slot_name = $_POST['slot_name'];
    $status = $_POST['status'];
    $slot_id = $_POST['slot_id'] ?? null;

    if ($slot_id) {
        // Update slot
        $updateQuery = "UPDATE slots SET name = ?, status = ? WHERE slot_id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("ssi", $slot_name, $status, $slot_id);
        $stmt->execute();
    } else {
        // Add new slot
        $addQuery = "INSERT INTO slots (name, status) VALUES (?, ?)";
        $stmt = $conn->prepare($addQuery);
        $stmt->bind_param("ss", $slot_name, $status);
        $stmt->execute();
    }
}

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $deleteQuery = "DELETE FROM slots WHERE slot_id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
}

// Fetch all slots for display
$slotsQuery = "SELECT * FROM slots";
$slotsResult = $conn->query($slotsQuery);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Slots</title>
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
    <h1>Manage Parking Slots</h1>

    <!-- Add/Update Slot Form -->
    <form method="POST" action="manage_slots.php" class="slot-form">
        <input type="hidden" name="slot_id" id="slot_id">
        <label for="slot_name">Slot Name:</label>
        <input type="text" id="slot_name" name="slot_name" required>

        <label for="status">Status:</label>
        <select id="status" name="status">
            <option value="Available">Available</option>
            <option value="Occupied">Occupied</option>
            <option value="Reserved">Reserved</option>
        </select>

        <button type="submit" class="save-btn">Save Slot</button>
    </form>

    <!-- Slots Table -->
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
                    <td>
                        <span class="status <?php echo strtolower($slot['status']); ?>">
                            <?php echo htmlspecialchars($slot['status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="#" onclick="editSlot(<?php echo $slot['slot_id']; ?>, '<?php echo htmlspecialchars($slot['name']); ?>', '<?php echo $slot['status']; ?>')" class="edit-btn">Edit</a>
                        <a href="manage_slots.php?delete_id=<?php echo $slot['slot_id']; ?>" onclick="return confirm('Are you sure you want to delete this slot?');" class="delete-btn">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</div>
<script>
// Function to pre-fill the form for editing a slot
function editSlot(slotId, slotName, slotStatus) {
    document.getElementById('slot_id').value = slotId;
    document.getElementById('slot_name').value = slotName;
    document.getElementById('status').value = slotStatus;
}
</script>

</body>
</html>
