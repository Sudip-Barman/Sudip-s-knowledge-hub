<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php");
    exit();
}

include("../connection.php");
$config = include('../config_493x_secret.php');

// Load PHPMailer classes relative to the admin folder
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../phpmailer/PHPMailer.php';
require '../phpmailer/SMTP.php';
require '../phpmailer/Exception.php';

if (isset($_POST['upload'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $alert_type = mysqli_real_escape_string($conn, $_POST['alert_type']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);

    // Insert alert into the database
    $query = "INSERT INTO user_alert(email, alert_type, message, duration) 
              VALUES('$email', '$alert_type', '$message', '$duration')";
    $data = mysqli_query($conn, $query);

    if ($data) {
        // Setup PHPMailer
        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        try {
            // Server configuration
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username = $config['EMAIL_USER']; // Replace
            $mail->Password = $config['EMAIL_PASS'];     // 🔁 App password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            // Email content
            $mail->setFrom($config['EMAIL_USER'], "Sudip's knowledge hub");
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = "New Alert from Sudip's Knowledge Hub – {$alert_type}";
// Determine background color based on alert type
$bgColor = ($alert_type === '🚫alert' || $alert_type === '⚠️Warning') ? '#ffe5e5' : '#f4f6f8';
$cardBg = ($alert_type === '🚫alert' || $alert_type === '⚠️Warning') ? '#fff0f0' : '#fff';
$headerColor = ($alert_type === '🚫alert' || $alert_type === '⚠️Warning') ? '#c62828' : '#1976d2';

$mail->Body = "
    <div style='font-family:Segoe UI, sans-serif; background:$bgColor; padding:30px; border-radius:12px; color:#333; max-width:600px; margin:auto;'>
        <div style='text-align:center; padding-bottom:15px;'>
            <h2 style='color:$headerColor; margin-bottom:5px;'>📢 Sudip's Knowledge Hub</h2>
            <p style='margin:0; font-size:14px; color:#666;'>Empowering Knowledge Creators</p>
        </div>

        <div style='background:$cardBg; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.05);'>
            <h3 style='color:#444;'>🔔 You've received a new alert</h3>
            <p><strong>Type:</strong> {$alert_type}</p>
            <p><strong>Message:</strong><br>
                <span style='background:#f1f1f1; display:inline-block; padding:8px 12px; border-radius:5px;'>{$message}</span>
            </p>
        </div>

        <div style='margin-top:25px; text-align:center;'>
            <a href='https://sudipsknowledgehub.great-site.net' style='display:inline-block; padding:10px 20px; background:$headerColor; color:#fff; text-decoration:none; border-radius:6px;'>Go to Website</a>
        </div>

        <hr style='margin:30px 0; border:none; border-top:1px solid #ddd;'>

        <p style='font-size:12px; color:#777; text-align:center;'>
            This email was sent by <strong>Sudip's Knowledge Hub</strong>. Please do not reply to this message.<br>
            For help, contact support at <a href='mailto:sudipbarmab61@gmail.com' style='color:$headerColor;'>sudipbarmab61@gmail.com</a>
        </p>
    </div>";

            $mail->send();

            echo "<script>alert('✅ Alert saved and email sent!'); window.location.href='admin_dashboard.php';</script>";

        } catch (Exception $e) {
            echo "<script>alert('❌ Alert saved but email failed: {$mail->ErrorInfo}'); window.location.href='admin_dashboard.php';</script>";
        }

    } else {
        echo "<script>alert('❌ Failed to save alert.'); window.location.href='send_alert.php';</script>";
    }
} else {
    header("Location: send_alert.php");
    exit();
}
?>
