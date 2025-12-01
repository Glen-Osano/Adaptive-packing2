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
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user's first and last name
$userQuery = "SELECT first_name, last_name FROM users WHERE user_id = ?";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$userResult = $stmt->get_result();
$userData = $userResult->fetch_assoc();

$welcomeMessage = isset($userData) ? "Welcome, " . htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']) : "Welcome, User";

// Fetch vehicles for the logged-in user only
$sql = "SELECT vehicle_id, reg_vehicle, model 
        FROM vehicles 
        WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Add a new vehicle
    if (isset($_POST['add_vehicle'])) {
        $reg_vehicle = $_POST['reg_vehicle'];
        $model = $_POST['model'];
        
        $stmt = $conn->prepare("INSERT INTO vehicles (user_id, reg_vehicle, model) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $reg_vehicle, $model);
        if ($stmt->execute()) {
            header("Location: manage_vehicles.php");
            exit;
        }
        $stmt->close();
    }
    
    // Update a vehicle
    if (isset($_POST['update_vehicle'])) {
        $vehicle_id = $_POST['vehicle_id'];
        $reg_vehicle = $_POST['reg_vehicle'];
        $model = $_POST['model'];
        
        // Ensure the vehicle belongs to the user
        $stmt = $conn->prepare("UPDATE vehicles SET reg_vehicle = ?, model = ? WHERE vehicle_id = ? AND user_id = ?");
        $stmt->bind_param("ssii", $reg_vehicle, $model, $vehicle_id, $user_id);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            header("Location: manage_vehicles.php");
            exit;
        }
        $stmt->close();
    }
    
    // Delete a vehicle
    if (isset($_POST['delete_vehicle'])) {
        $vehicle_id = $_POST['vehicle_id'];
        
        // Ensure the vehicle belongs to the user
        $stmt = $conn->prepare("DELETE FROM vehicles WHERE vehicle_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $vehicle_id, $user_id);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            header("Location: manage_vehicles.php");
            exit;
        }
        $stmt->close();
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
    <style>
        /* Basic styles for the modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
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

    <div class="manage-vehicles">
        <h1>Manage Vehicles</h1>
        
        <table class="slots-table">
            <thead>
                <tr>
                    <th>Vehicle Registration</th>
                    <th>Model</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['reg_vehicle']); ?></td>
                        <td><?php echo htmlspecialchars($row['model']); ?></td>
                        <td>
                            <!-- Update Button -->
                            <button onclick="document.getElementById('updateModal_<?php echo $row['vehicle_id']; ?>').style.display='block'" class="save-btn">Update</button>
                            
                            <!-- Delete Button -->
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="vehicle_id" value="<?php echo $row['vehicle_id']; ?>">
                                <button type="submit" name="delete_vehicle" onclick="return confirm('Are you sure you want to delete this vehicle?');" class="save-btn">Delete</button>
                            </form>
                        </td>
                    </tr>

                    <!-- Update Modal -->
                    <div id="updateModal_<?php echo $row['vehicle_id']; ?>" class="modal">
                        <div class="modal-content">
                            <span onclick="document.getElementById('updateModal_<?php echo $row['vehicle_id']; ?>').style.display='none'" class="close">&times;</span>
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
                    </div>
                <?php endwhile; ?>
            </tbody>
        </table>

        <hr><br>
        
        <!-- Add New Vehicle Form -->
        <h1>Add New Vehicle</h1>
        <form method="POST" class="slot-form">
            <label for="reg_vehicle">Vehicle Registration:</label>
            <input type="text" name="reg_vehicle" required>
            <label for="model">Model:</label>
            <input type="text" name="model" required>
            <button type="submit" name="add_vehicle" class="save-btn">Add Vehicle</button>
        </form>
    </div>
</div>

<script>
    // Close modal when clicking outside of it
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = "none";
        }
    }
</script>
</div>
</body>
</html>

<?php
$conn->close();
?>
