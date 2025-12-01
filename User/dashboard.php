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
    header("Location: ../login.php");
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

// Query to get all parking slots
$slotQuery = "SELECT slot_id, name, status FROM slots";
$slotResult = $conn->query($slotQuery);

// Notification logic
$notifQuery = "SELECT message FROM notifications WHERE user_id = ? AND status = 'unread'";
$notifStmt = $conn->prepare($notifQuery);

if ($notifStmt) {
    $notifStmt->bind_param("i", $user_id);
    $notifStmt->execute();
    $notifResult = $notifStmt->get_result();

    if ($notifResult->num_rows > 0) {
        while ($notif = $notifResult->fetch_assoc()) {
            echo "<div class='notification' style='padding: 10px; border: 1px solid red; background-color: #ffdddd; color: #d9534f;'>
                    <strong>Notice:</strong> " . htmlspecialchars($notif['message']) . "
                  </div>";
        }

        // Mark notifications as read
        $updateStmt = $conn->prepare("UPDATE notifications SET status = 'read' WHERE user_id = ?");
        $updateStmt->bind_param("i", $user_id);
        $updateStmt->execute();
        $updateStmt->close();
    }
    $notifStmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link href="../logo1.png" rel="icon" sizes="16x16" type="image/gif" />
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .header-left img {
            width: 50px;
            height: auto;
        }
        .header-left h1 {
            margin: 0;
            font-size: 1.5rem;
        }
        nav {
            display: flex;
            gap: 1rem;
        }
        nav a {
            text-decoration: none;
            color: #dd9933;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        nav a:hover {
            background-color: #ffcc00;
            color: #333;
        }
        main {
            padding: 2rem;
            text-align: center;
        }
        footer {
            background-color: #013378;
            color: #fff;
            text-align: center;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
        .slots-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
        }
        .slot {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 100px;
            text-align: center;
            color: white;
        }
        .slot.available {
            background-color: green;
        }
        .slot.reserved {
            background-color: orange;
        }
        .slot.occupied {
            background-color: red;
        }
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: center;
                padding: 1rem;
            }
            nav {
                flex-direction: row;
                justify-content: center;
                flex-wrap: wrap;
                gap: 10px;
                width: 100%;
            }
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
        <main>
            <h2>Your Reliable Parking Solution</h2>
            <p>Register and book your spot with ease. Keep track of your reservations and payments all in one place.</p>

            <?php if ($slotResult->num_rows > 0): ?>
                <div class="slots-container">
                    <?php while ($row = $slotResult->fetch_assoc()): ?>
                        <?php
                            $slot_name = $row['name'];
                            $status = strtolower($row['status']); 
                        ?>
                        <div class="slot <?php echo htmlspecialchars($status); ?>">
                            <strong><?php echo htmlspecialchars($slot_name); ?></strong><br>
                            <span><?php echo ucfirst($status); ?></span>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p>No parking slots found.</p>
            <?php endif; ?>
        </main>
    </div>
</div>
<footer>
    <p>&copy; <?php echo date('Y'); ?> Parking System. All rights reserved.</p>
</footer>
</body>
</html>
