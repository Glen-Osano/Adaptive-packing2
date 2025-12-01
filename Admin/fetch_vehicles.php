<?php
// Database Connection
$host = 'localhost';
$dbname = 'adpsdb';
$username = 'root';
$password = '';
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    // Fetch vehicles for the selected user
    $vehiclesQuery = "SELECT vehicle_id, reg_vehicle FROM vehicles WHERE user_id = ?";
    $stmt = $conn->prepare($vehiclesQuery);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $vehiclesResult = $stmt->get_result();

    if ($vehiclesResult->num_rows > 0) {
        echo "<option value=''>Select Vehicle</option>";
        while ($vehicle = $vehiclesResult->fetch_assoc()) {
            echo "<option value='" . $vehicle['vehicle_id'] . "'>" . htmlspecialchars($vehicle['reg_vehicle']) . "</option>";
        }
    } else {
        echo "<option value=''>No vehicles found</option>";
    }
}

$conn->close();
?>
