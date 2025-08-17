<?php
$host = 'localhost';      // Change if hosted elsewhere
$user = 'root';           // Your DB username
$pass = '';               // Your DB password
$dbname = 'restaurant_db'; // Your DB name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check DB connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Sanitize input
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$rating = $conn->real_escape_string($_POST['rating']);
$message = $conn->real_escape_string($_POST['message']);

// Insert query
$sql = "INSERT INTO reviews (name, email, rating, message) VALUES ('$name', '$email', '$rating', '$message')";

if ($conn->query($sql) === TRUE) {
  echo "<script>alert('Thank you for your review!'); window.location.href='review.html';</script>";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
