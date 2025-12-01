<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Slot Status</title>
	<link href="logo1.png" rel="icon" sizes="16x16" type="image/gif" />
</head>
<body>

<h2>Parking Slot Status</h2>




<?php
$host = 'localhost';
$dbname = 'adpsdb';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get all parking slots
$sql = "SELECT slot_id, name, status FROM slots";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo '<div style="display: flex; flex-wrap: wrap; gap: 10px;">';

    // Loop through each slot
    while ($row = $result->fetch_assoc()) {
        $slot_name = $row['name'];
        $status = $row['status'];

        // Color based on slot status
        $color = ($status === 'Available') ? 'green' : 'red';

        // Display slot with color-coded status
        echo "<div style='padding: 10px; border: 1px solid #ddd; border-radius: 5px; width: 100px; text-align: center; background-color: $color; color: white;'>";
        echo "<strong>$slot_name</strong><br>";
        echo "<span>$status</span>";
        echo "</div>";
    }
    
    echo '</div>';
} else {
    echo "No parking slots found.";
}

$conn->close();
?>

</body>
</html>