<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if (isset($_FILES['pdf']) && isset($_POST['email'])) {
    $email = $_POST['email'];
    $pdfTmpPath = $_FILES['pdf']['tmp_name'];

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.example.com'; // Replace with your SMTP host
        $mail->SMTPAuth = true;
        $mail->Username = 'your@email.com'; // SMTP username
        $mail->Password = 'yourpassword';   // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('your@email.com', 'Sizzles & Spice');
        $mail->addAddress($email);
        $mail->addAttachment($pdfTmpPath, 'Payment_Receipt.pdf');
        $mail->isHTML(true);
        $mail->Subject = 'Your Payment Receipt';
        $mail->Body = '<h3>Thank you for your payment!</h3><p>Your receipt is attached.</p>';

        $mail->send();
        echo "success";
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}
