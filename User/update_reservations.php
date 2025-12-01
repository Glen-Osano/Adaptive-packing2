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

// Unreserve expired reservations
$unreserveQuery = "UPDATE reservations SET status = 'Expired' WHERE reservation_expiry < NOW() AND status = 'Active'";
if ($conn->query($unreserveQuery) === TRUE) {
    echo "Expired reservations unreserved successfully.";
} else {
    echo "Error updating reservations: " . $conn->error;
}

// Update the slots accordingly
$updateSlotsQuery = "UPDATE slots SET status = 'Available' WHERE slot_id IN (SELECT slot_id FROM reservations WHERE status = 'Expired')";
if ($conn->query($updateSlotsQuery) === TRUE) {
    echo "Slots updated to available successfully.";
} else {
    echo "Error updating slots: " . $conn->error;
}

$conn->close();
?>
