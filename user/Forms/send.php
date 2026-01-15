<?php session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

include 'db.php';

if (isset($_POST['send'])) {
    $random = rand(1000, 9999);

    $email = $_POST['email'];
    $query = "UPDATE user SET OTP = '$random 'WHERE email = '$email'";
    mysqli_query($connection,$query);
    $_SESSION['email'] = $email;
    try {
        $mail = new PHPMailer(true);

        
        // Set SMTP to Gmail's SMTP server
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'santoswendell158@gmail.com'; // Use your Gmail
        $mail->Password = 'pymremkovwrzhcbr'; // Use your App Password
        $mail->SMTPSecure = 'ssl'; // SSL for port 465
        $mail->Port = 465;

        // Enable debugging
        $mail->SMTPDebug = 2; // Debug level 2 (Server + Client messages)

        // Set sender email
        $mail->setFrom('santoswendell158@gmail.com','Furnihaven'); // Sender's email

        // Add recipient (validate email address)
        if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $mail->addAddress($_POST['email']); // Recipient's email
        } else {
            echo "Invalid email address.";
            exit;
        }

        // Set email content
        $mail->isHTML(true);
        $mail->Subject = "Your One-Time Password (OTP)";
        $mail->Body = "Your OTP is: " . $random; // Add OTP value

        // Send email
        $mail->send();
        echo "OTP sent successfully!";
    } catch (Exception $e) {
        echo "Error sending OTP: {$mail->ErrorInfo}";
    }

    header("location: confirmOtp.php");
    
}
?>



