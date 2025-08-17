<?php
// Handle contact form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"] ?? '';
    $email = $_POST["email"] ?? '';
    $message = $_POST["message"] ?? '';

    if (!empty($name) && !empty($email) && !empty($message)) {
        $conn = new mysqli("localhost", "root", "", "restaurant_db");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $successMessage = "Thank you for contacting us!";
        } else {
            $errorMessage = "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    } else {
        $errorMessage = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Thank You</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #f4e2d8, #ba5370);
      color: #333;
    }

    .container {
      max-width: 900px;
      margin: 50px auto;
      background: white;
      border-radius: 12px;
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    header {
      background-color: #865d36;
      color: #fff;
      padding: 20px;
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 32px;
    }

    .content {
      padding: 30px;
      text-align: center;
    }

    .content h2 {
      color: #0082c6;
    }

    .social {
      margin-top: 20px;
    }

    .social a {
      display: inline-block;
      margin: 0 10px;
      text-decoration: none;
      padding: 10px 15px;
      border-radius: 5px;
      color: white;
      font-weight: bold;
    }

    .facebook { background: #3b5998; }
    .instagram { background:rgb(218, 73, 121); }
    .home { background: #4caf50; }

    form {
      padding: 30px;
      text-align: left;
      background-color: #f9f9f9;
    }

    form h3 {
      margin-bottom: 15px;
      color: #865d36;
    }

    form label {
      display: block;
      margin: 10px 0 5px;
    }

    form input, form textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      margin-bottom: 10px;
      font-size: 14px;
    }

    form button {
      background-color: #865d36;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .message {
      padding: 15px;
      margin-top: 10px;
      font-weight: bold;
      text-align: center;
    }

    .success {
      color: green;
    }

    .error {
      color: red;
    }

    footer {
      text-align: center;
      padding: 15px;
      background-color: #865d36;
      color: #fff;
    }
  </style>
</head>
<body>

<div class="container">
  <header>
    <h1>Thank You!</h1>
  </header>

  <div class="content">
    <h2>Your reservation has been confirmed.</h2>
    <p>We’re excited to serve you soon!</p>

    <div class="social">
      <a href="#" class="facebook">Facebook</a>
      <a href="https://www.instagram.com/sizzlesandspice_restaurnt?igsh=b21mYTliZXB5bjk5&utm_source=qr" class="instagram">Instagram</a>
      <a href="index.html" class="home">Home</a>
    </div>
  </div>

  <form method="POST" action="">
    <h3>Contact Us</h3>
    <label for="name">Name *</label>
    <input type="text" name="name" required>

    <label for="email">Email *</label>
    <input type="email" name="email" required>

    <label for="message">Message *</label>
    <textarea name="message" rows="5" required></textarea>

    <button type="submit">Send Message</button>

    <?php if (!empty($successMessage)): ?>
      <div class="message success"><?= htmlspecialchars($successMessage) ?></div>
    <?php elseif (!empty($errorMessage)): ?>
      <div class="message error"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>
  </form>

  <footer>
    Have Questions? Call us: +91 99705645122
  </footer>
</div>

</body>
</html>
