<?php
$eventType = $_POST['eventType'];
$eventDate = $_POST['date'];
$guests = $_POST['guests'];
$servicesArray = $_POST['services'];
$services = implode(", ", $servicesArray); // Convert array to comma-separated string

$conn = new mysqli('localhost', 'root', '', 'event_management');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO plans (event_type, event_date, guests, services) 
        VALUES ('$eventType', '$eventDate', '$guests', '$services')";

if ($conn->query($sql) === TRUE) {
    echo "Thanks for planning your event with us!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
