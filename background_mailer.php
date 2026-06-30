<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

$config = include('config_493x_secret.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';

    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['EMAIL_USER'];
        $mail->Password   = $config['EMAIL_PASS'];
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom($config['EMAIL_USER'], "Sudip's Knowledge Hub");
        $mail->addAddress('sudipbarmab66@gmail.com');
        $mail->isHTML(true);

        if ($action === 'normal_register') {
            $mail->Subject = "📝 New Normal User Registered";
            $mail->Body = "
                <div style='font-family:Segoe UI, sans-serif; padding:20px;'>
                    <h2>📥 New Normal User Registration</h2>
                    <p><strong>Name:</strong> {$name}</p>
                    <p><strong>Email:</strong> {$email}</p>
                    <p><strong>Type:</strong> Normal User</p>
                    <hr>
                    <p style='color:#888;'>This is an automated message from your site.</p>
                </div>";
        } elseif ($action === 'creator_register') {
            $phone = $_POST['phone'] ?? '';
            $filepath = $_POST['file'] ?? '';

            $mail->Subject = "📝 New Creator Registered";
            $mail->Body = "
                <div style='font-family:Segoe UI, sans-serif; padding:20px;'>
                    <h2>👨‍🎨 New Creator Registration</h2>
                    <p><strong>Name:</strong> {$name}</p>
                    <p><strong>Email:</strong> {$email}</p>
                    <p><strong>Phone:</strong> {$phone}</p>
                    <p><strong>Uploaded File:</strong> <a href='https://Sudipsknowledgehub.great-site.net/images/{$file}' target='_blank'>View File</a></p>
                    <p><strong>Type:</strong> Creator</p>
                    <hr>
                    <p style='color:#888;'>This is an automated message from your site.</p>
                </div>";

            // ✅ Attach uploaded image if exists and real
            if (!empty($filepath)) {
    $fullPath = __DIR__ . "/images/" . basename($filepath);
    if (file_exists($fullPath)) {
        $mail->addAttachment($fullPath);
    }
}

        }

        $mail->send();
    } catch (Exception $e) {
        error_log("Mail failed: " . $mail->ErrorInfo);
    }
}
?>
