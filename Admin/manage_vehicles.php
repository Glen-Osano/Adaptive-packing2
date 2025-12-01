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

// Fetch all users and their vehicles
$sql = "SELECT u.user_id, u.first_name, u.last_name, v.vehicle_id, v.reg_vehicle, v.model 
        FROM users u
        LEFT JOIN vehicles v ON u.user_id = v.user_id";
$result = $conn->query($sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Add a new vehicle
    if (isset($_POST['add_vehicle'])) {
        $user_id = $_POST['user_id'];
        $reg_vehicle = $_POST['reg_vehicle'];
        $model = $_POST['model'];

        $stmt = $conn->prepare("INSERT INTO vehicles (user_id, reg_vehicle, model) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $reg_vehicle, $model);
        $stmt->execute();
        $stmt->close();
        header("Location: manage_vehicles.php");
        exit;
    }

    // Update a vehicle
    if (isset($_POST['update_vehicle'])) {
        $vehicle_id = $_POST['vehicle_id'];
        $reg_vehicle = $_POST['reg_vehicle'];
        $model = $_POST['model'];

        $stmt = $conn->prepare("UPDATE vehicles SET reg_vehicle = ?, model = ? WHERE vehicle_id = ?");
        $stmt->bind_param("ssi", $reg_vehicle, $model, $vehicle_id);
        $stmt->execute();
        $stmt->close();
        header("Location: manage_vehicles.php");
        exit;
    }

    // Delete a vehicle and notify the user
    if (isset($_POST['delete_vehicle'])) {
        $vehicle_id = $_POST['vehicle_id'];

        // Fetch the user ID before deletion
        $stmt = $conn->prepare("SELECT user_id FROM vehicles WHERE vehicle_id = ?");
        $stmt->bind_param("i", $vehicle_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $vehicle = $result->fetch_assoc();
        $stmt->close();

        if ($vehicle) {
            $user_id = $vehicle['user_id'];
            $notification = "Your vehicle has been removed by the admin.";

            // Insert notification into notifications table
            $stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
            $stmt->bind_param("is", $user_id, $notification);
            $stmt->execute();
            $stmt->close();
        }

        // Delete vehicle from the database
        $stmt = $conn->prepare("DELETE FROM vehicles WHERE vehicle_id = ?");
        $stmt->bind_param("i", $vehicle_id);
        $stmt->execute();
        $stmt->close();

        header("Location: manage_vehicles.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vehicles</title>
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
            <h1>Manage Vehicles</h1>

            <table class="slots-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Vehicle Registration</th>
                        <th>Model</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['reg_vehicle']); ?></td>
                            <td><?php echo htmlspecialchars($row['model']); ?></td>
                            <td>
                                <button onclick="document.getElementById('updateModal_<?php echo $row['vehicle_id']; ?>').style.display='block'" class="save-btn">Update</button>

                                <form method="POST" style="display:inline-block;">
                                    <input type="hidden" name="vehicle_id" value="<?php echo $row['vehicle_id']; ?>">
                                    <button type="submit" name="delete_vehicle" onclick="return confirm('Are you sure you want to delete this vehicle?');" class="save-btn">Delete</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Update Modal -->
                        <div id="updateModal_<?php echo $row['vehicle_id']; ?>" style="display:none;">
                            <form method="POST">
                                <input type="hidden" name="vehicle_id" value="<?php echo $row['vehicle_id']; ?>">
                                <label>Registration:</label>
                                <input type="text" name="reg_vehicle" value="<?php echo htmlspecialchars($row['reg_vehicle']); ?>" required>
                                <label>Model:</label>
                                <input type="text" name="model" value="<?php echo htmlspecialchars($row['model']); ?>" required>
                                <button type="submit" name="update_vehicle" class="save-btn">Update Vehicle</button>
                                <button type="button" onclick="document.getElementById('updateModal_<?php echo $row['vehicle_id']; ?>').style.display='none'" class="save-btn">Close</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <h1>Add New Vehicle To User</h1>
            <form method="POST" class="slot-form">
                <label for="user_id">User:</label>
                <select name="user_id" required>
                    <?php
                    $user_sql = "SELECT user_id, first_name, last_name FROM users";
                    $user_result = $conn->query($user_sql);
                    while ($user = $user_result->fetch_assoc()):
                    ?>
                        <option value="<?php echo $user['user_id']; ?>">
                            <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <label for="reg_vehicle">Vehicle Registration:</label>
                <input type="text" name="reg_vehicle" required>
                <label for="model">Model:</label>
                <input type="text" name="model" required>
                <button type="submit" name="add_vehicle" class="save-btn">Add Vehicle</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>

<?php $conn->close(); ?>
