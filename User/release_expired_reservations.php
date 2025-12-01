<?php
$host = 'localhost';
$dbname = 'adpsdb';
$username = 'root';
$password = '';
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Release expired reservations
$releaseSql = "UPDATE slots s
               JOIN reservations r ON s.slot_id = r.slot_id
               SET s.status = 'Available', r.status = 'Cancelled'
               WHERE r.status = 'Active' AND r.expiration_time <= NOW()";
$conn->query($releaseSql);

$conn->close();
?>
