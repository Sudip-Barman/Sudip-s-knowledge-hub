<?php
session_start();
include('connection.php');
$config = include('config_493x_secret.php');


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

$email = $_POST['email'];
$otp = rand(100000, 999999);
$_SESSION['otp'] = $otp;
$_SESSION['otp_email'] = $email;

$html = "Your OTP is: <b>$otp</b>";

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->Port = 587;
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = 'tls';
    $mail->Username = $config['EMAIL_USER']; // Replace
    $mail->Password = $config['EMAIL_PASS'];    // Replace with app password
    $mail->setFrom("sudipbarmab61@gmail.com", "Sudip's knowledge hub");
    $mail->addAddress($email);
    $mail->Subject = "OTP Verification";
    $mail->isHTML(true);
    $mail->Body = $html;

    $mail->send();
    echo "OTP sent successfully!";
} catch (Exception $e) {
    echo "OTP could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
