<?php
// Database connection settings
$servername = "localhost";
$username = "root"; // Change if using a different MySQL user
$password = "";     // Your MySQL password
$database = "restaurant_db"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $upi_id = $_POST['upi_id'] ?? '';

    // Basic validation
    if (!empty($upi_id)) {
        // Prepare and bind to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO payments (upi_id) VALUES (?)");
        $stmt->bind_param("s", $upi_id);

        // Execute
        if ($stmt->execute()) {
            echo "<h2 style='color:green;'>Payment received successfully!</h2>";
            echo "<p>UPI ID: " . htmlspecialchars($upi_id) . "</p>";
        } else {
            echo "<h2 style='color:red;'>Error saving payment: " . $stmt->error . "</h2>";
        }

        $stmt->close();
    } else {
        echo "<h2 style='color:red;'>UPI ID cannot be empty.</h2>";
    }
}

$conn->close();
?>
