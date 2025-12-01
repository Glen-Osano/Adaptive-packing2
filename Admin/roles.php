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

    // Set character set to UTF-8
    $conn->set_charset("utf8mb4");

    // Check connection status
    if ($conn->connect_errno) {
        throw new Exception("Failed to connect to database: " . $conn->connect_error);
    }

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

// Handle role change
if (isset($_POST['update_role'])) {
    $user_id = $_POST['user_id'];
    $new_role = $_POST['role'];

    // Map role names to role IDs
    $role_id = ($new_role === 'Admin') ? 2 : 1; // 1 for User, 2 for Admin

    // Update the user's role
    $updateRoleQuery = "UPDATE users SET role_id = ? WHERE user_id = ?";
    $stmt = $conn->prepare($updateRoleQuery);
    $stmt->bind_param("ii", $role_id, $user_id);

    if (!$stmt->execute()) {
        die("Error updating user role: " . $stmt->error);
    }

    // Optionally, you can set a success message here
    $message = "User role updated successfully.";
}

// Fetch all users for display
$usersQuery = "SELECT u.user_id, u.first_name, u.last_name, r.role_name FROM users u JOIN roles r ON u.role_id = r.role_id";
$usersResult = $conn->query($usersQuery);

if (!$usersResult) {
    die("Error fetching users: " . $conn->error); // Improved error handling
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roles</title>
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
        <h1>Manage User Roles</h1>

        <?php if (isset($message)) : ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <table class="slots-table">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Current Role</th>
                    <th>Change Role</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $usersResult->fetch_assoc()) : ?>
                    <tr>
                        <td><?php echo $user['user_id']; ?></td>
                        <td><?php echo htmlspecialchars($user['first_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['role_name']); ?></td>
                        <td>
                            <form method="post" action="roles.php">
                                <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                <select name="role">
                                    <option value="User" <?php if ($user['role_name'] == 'User') echo 'selected'; ?>>User</option>
                                    <option value="Admin" <?php if ($user['role_name'] == 'Admin') echo 'selected'; ?>>Admin</option>
                                </select>
                                <button type="submit" name="update_role" class="save-btn">Update Role</button>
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
