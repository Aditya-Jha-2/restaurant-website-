<?php
// Database connection variables
$host = "localhost";
$user = "root";
$pass = ""; // Use your actual password
$dbname = "restaurant_db";

$successMsg = "";
$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        $errorMsg = "Connection failed: " . $conn->connect_error;
    } else {
        $name = $conn->real_escape_string($_POST["name"]);
        $email = $conn->real_escape_string($_POST["email"]);
        $subject = $conn->real_escape_string($_POST["subject"]);
        $message = $conn->real_escape_string($_POST["message"]);

        $sql = "INSERT INTO contact_messages1 (name, email, subject, message)
                VALUES ('$name', '$email', '$subject', '$message')";

        if ($conn->query($sql) === TRUE) {
            $successMsg = "Thank you! Your message has been sent.";
        } else {
            $errorMsg = "Error: " . $sql . "<br>" . $conn->error;
        }

        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us - Sizzle & Spice</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&family=Forum&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1400&q=80') no-repeat center center/cover;
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 40px 20px;
      position: relative;
    }

    body::before {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.4);
      z-index: 0;
    }

    .contact-container {
      position: relative;
      max-width: 800px;
      width: 100%;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
      z-index: 1;
      animation: fadeIn 1s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h1 {
      font-family: 'Forum', cursive;
      font-size: 42px;
      color: #fffaf0;
      text-align: center;
      margin-bottom: 20px;
    }

    p.description {
      font-size: 18px;
      text-align: center;
      margin-bottom: 30px;
      color: #f5f5f5;
    }

    .form-group {
      position: relative;
      margin-bottom: 25px;
    }

    input, textarea {
      width: 100%;
      padding: 16px 12px;
      background: rgba(255, 255, 255, 0.9);
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 16px;
      outline: none;
      color: #333;
      transition: all 0.3s ease;
    }

    input:focus, textarea:focus {
      border-color: #865d36;
      box-shadow: 0 0 8px rgba(134, 93, 54, 0.4);
    }

    label {
      position: absolute;
      top: 16px;
      left: 14px;
      background: transparent;
      padding: 0 5px;
      color: #5c4033;
      pointer-events: none;
      transition: 0.3s ease;
      font-weight: bold;
    }

    input:focus + label,
    input:not(:placeholder-shown) + label,
    textarea:focus + label,
    textarea:not(:placeholder-shown) + label {
      top: -12px;
      left: 10px;
      font-size: 13px;
      background: rgba(255,255,255,0.8);
      color: #865d36;
    }

    textarea {
      resize: vertical;
      min-height: 150px;
    }

    .submit-btn {
      background: linear-gradient(135deg, #8b4513, #a67950);
      color: white;
      border: none;
      padding: 16px 28px;
      font-size: 18px;
      border-radius: 12px;
      cursor: pointer;
      width: 100%;
      transition: transform 0.2s, box-shadow 0.2s;
      animation: pulse 2s infinite;
    }

    .submit-btn:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 18px rgba(0,0,0,0.3);
    }

    @keyframes pulse {
      0%, 100% { box-shadow: 0 0 0 rgba(255, 215, 0, 0); }
      50% { box-shadow: 0 0 12px rgba(255, 215, 0, 0.3); }
    }

    .message {
      text-align: center;
      font-size: 16px;
      margin-bottom: 20px;
      color: #dff0d8;
    }

    .error {
      color: #f8d7da;
    }

    .home-button {
      position: absolute;
      top: 20px;
      right: 20px;
      background-color: rgba(255, 255, 255, 0.9);
      color: #5a3a1e;
      padding: 10px 18px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      z-index: 2;
      text-decoration: none;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .home-button:hover {
      background-color: #ffe9d6;
      transform: scale(1.05);
    }

    @media (max-width: 600px) {
      .contact-container { padding: 25px; }
      h1 { font-size: 32px; }
    }
  </style>
</head>
<body>

<a href="index1.html" class="home-button">Home</a>

<div class="contact-container">
  <h1>Contact Us</h1>
  <p class="description">Have a question or want to make a reservation? Drop us a message below!</p>

  <?php if ($successMsg): ?>
    <p class="message"><?= $successMsg ?></p>
  <?php elseif ($errorMsg): ?>
    <p class="message error"><?= $errorMsg ?></p>
  <?php endif; ?>

  <form action="" method="POST">
    <div class="form-group">
      <input type="text" id="name" name="name" placeholder=" " required />
      <label for="name">Your Name</label>
    </div>

    <div class="form-group">
      <input type="email" id="email" name="email" placeholder=" " required />
      <label for="email">Your Email</label>
    </div>

    <div class="form-group">
      <input type="text" id="subject" name="subject" placeholder=" " />
      <label for="subject">Subject</label>
    </div>

    <div class="form-group">
      <textarea id="message" name="message" placeholder=" " required></textarea>
      <label for="message">Your Message</label>
    </div>

    <button class="submit-btn" type="submit">Send Message</button>
  </form>
</div>

</body>
</html>
