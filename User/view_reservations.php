<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$host = 'localhost';
$dbname = 'adpsdb';
$username = 'root';
$password = '';
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Fetch user's first and last name
$userQuery = "SELECT first_name, last_name FROM users WHERE user_id = ?";
$stmt = $conn->prepare($userQuery);

if ($stmt === false) {
    die("Error preparing statement: " . htmlspecialchars($conn->error));
}

// Bind parameters
if (!$stmt->bind_param("i", $user_id)) {
    die("Error binding parameters: " . htmlspecialchars($stmt->error));
}

$stmt->execute();
$userResult = $stmt->get_result();

if ($userResult === false) {
    die("Error executing query: " . htmlspecialchars($stmt->error));
}

$userData = $userResult->fetch_assoc();
$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Reservations</title>
    <link href="../logo1.png" rel="icon" sizes="16x16" type="image/gif" />
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Basic styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #333;
            color: white;
        }
        .reserve-btn {
            background-color: green;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
    <script>
        function confirmReservation(slotId) {
            if (confirm("Do you want to reserve this slot?")) {
                window.location.href = "reserve.php?slot_id=" + slotId;
            }
        }
    </script>
</head>
<body>
<header style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Welcome, <?php echo htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']); ?></h1>
    <a href="logout.php" style="text-decoration: none; color: #333; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">Logout</a>
</header>
<nav>
    <a href="dashboard.php">Home</a>
    <a href="view_reservations.php">View Reservations</a>
</nav>
<main>
    <h2>Current Reservations</h2>

    <?php
    // Query to fetch current reservations for this user
    $reservationSql = "SELECT r.reservation_id, s.name AS slot_name, r.start_time, r.end_time, r.status 
                       FROM reservations r 
                       JOIN slots s ON r.slot_id = s.slot_id 
                       WHERE r.user_id = ? AND r.status = 'Active'";
    
    $stmt = $conn->prepare($reservationSql);
    
    if ($stmt === false) {
        die("Error preparing statement: " . htmlspecialchars($conn->error));
    }
    
    if (!$stmt->bind_param("i", $user_id)) {
        die("Error binding parameters: " . htmlspecialchars($stmt->error));
    }
    
    $stmt->execute();
    $reservationsResult = $stmt->get_result();
    
    if ($reservationsResult === false) {
        die("Error executing query: " . htmlspecialchars($stmt->error));
    }

    if ($reservationsResult->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>Reservation ID</th><th>Slot Name</th><th>Start Time</th><th>End Time</th><th>Status</th></tr>";

        while ($row = $reservationsResult->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['reservation_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['slot_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['start_time']) . "</td>";
            echo "<td>" . htmlspecialchars($row['end_time']) . "</td>";
            echo "<td>" . htmlspecialchars($row['status']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>You have no active reservations at the moment.</p>";
    }

    $stmt->close();
    ?>

    <h2>Available Slots for Reservation</h2>

    <?php
    // Query to display available slots
    $availableSlotsSql = "SELECT slot_id, name, status FROM slots WHERE status = 'Available'";
    $availableSlotsResult = $conn->query($availableSlotsSql);

    if ($availableSlotsResult->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>Slot ID</th><th>Slot Name</th><th>Status</th><th>Action</th></tr>";

        while ($row = $availableSlotsResult->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['slot_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['status']) . "</td>";
            echo "<td><button class='reserve-btn' onclick='confirmReservation(" . $row['slot_id'] . ")'>Reserve</button></td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No slots are currently available for reservation.</p>";
    }

    $conn->close();
    ?>
</main>
<footer>
    <p>&copy; <?php echo date('Y'); ?> Parking System. All rights reserved.</p>
</footer>
</body>
</html>
