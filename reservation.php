<?php
$servername = "localhost";
$username = "root"; // Change if needed
$password = "";     // Change if needed
$dbname = "restaurant_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Sanitize input
$people = $_POST['people'];
$date = $_POST['date'];
$time = $_POST['time'];
$name = $_POST['name'];
$phone = $_POST['phone'];

// Prepare and bind (email removed)
$stmt = $conn->prepare("INSERT INTO reservations (people, date, time, name, phone) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $people, $date, $time, $name, $phone);

if ($stmt->execute()) {
  header("Location: paymentoptions.html"); // Redirect after successful reservation
  exit();
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
