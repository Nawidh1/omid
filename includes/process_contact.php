<?php
session_start();
require_once 'db.php';

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Validate and sanitize input
$name = filter_var($_POST['name'] ?? '', FILTER_SANITIZE_STRING);
$email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$subject = filter_var($_POST['subject'] ?? '', FILTER_SANITIZE_STRING);
$message = filter_var($_POST['message'] ?? '', FILTER_SANITIZE_STRING);

// Validate required fields
$errors = [];
if (empty($name)) $errors[] = "Name is required";
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
if (empty($subject)) $errors[] = "Subject is required";
if (empty($message)) $errors[] = "Message is required";

// If there are validation errors
if (!empty($errors)) {
    $_SESSION['error_message'] = "Please correct the following errors: " . implode(", ", $errors);
    header("Location: ../contact.php");
    exit();
}

try {
    // First save to database
    $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message
    ]);

    // Then send email
    $mail = new PHPMailer(true);
    
    // Server settings
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port = SMTP_PORT;
    $mail->CharSet = 'UTF-8';

    // Recipients
    $mail->setFrom(SMTP_USER, SMTP_FROM_NAME);
    $mail->addAddress(ADMIN_EMAIL, 'Admin');
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = "💌 New Message - " . $subject;

    // Email body with enhanced modern styling
    $mail->Body = "
    <div style='font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Helvetica, Arial, sans-serif; max-width: 600px; margin: 0 auto; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); padding: 40px 20px;'>
        <div style='background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);'>
            <!-- Enhanced Header -->
            <div style='text-align: center; margin-bottom: 40px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); padding: 30px; border-radius: 15px;'>
                <div style='font-size: 48px; margin-bottom: 15px;'>💌</div>
                <h1 style='color: #0f172a; margin: 0; font-size: 28px; font-weight: 800; background: linear-gradient(to right, #1e40af, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;'>New Message Received</h1>
                <div style='color: #64748b; font-size: 15px; margin-top: 10px; font-weight: 500;'>" . date('l, F j, Y \a\t g:i A') . "</div>
            </div>

            <!-- Enhanced Sender Info Box -->
            <div style='background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%); border-radius: 15px; padding: 30px; margin-bottom: 30px; border: 1px solid #cbd5e1;'>
                <h2 style='color: #0f172a; font-size: 20px; margin: 0 0 20px; padding-bottom: 15px; border-bottom: 2px solid #cbd5e1; display: flex; align-items: center; gap: 10px;'>
                    <span style='font-size: 24px;'>👤</span>
                    <span style='background: linear-gradient(to right, #334155, #475569); -webkit-background-clip: text; -webkit-text-fill-color: transparent;'>Sender Details</span>
                </h2>
                <div style='display: grid; gap: 15px;'>
                    <div style='display: flex; justify-content: space-between; align-items: center; padding: 10px; background: rgba(255, 255, 255, 0.7); border-radius: 8px;'>
                        <span style='color: #64748b; font-size: 15px; font-weight: 500;'>Name</span>
                        <span style='color: #1e293b; font-weight: 600; letter-spacing: 0.5px;'>" . htmlspecialchars($name) . "</span>
                    </div>
                    <div style='display: flex; justify-content: space-between; align-items: center; padding: 10px; background: rgba(255, 255, 255, 0.7); border-radius: 8px;'>
                        <span style='color: #64748b; font-size: 15px; font-weight: 500;'>Email</span>
                        <span style='color: #1e293b; letter-spacing: 0.5px;'>" . htmlspecialchars($email) . "</span>
                    </div>
                    <div style='display: flex; justify-content: space-between; align-items: center; padding: 10px; background: rgba(255, 255, 255, 0.7); border-radius: 8px;'>
                        <span style='color: #64748b; font-size: 15px; font-weight: 500;'>Subject</span>
                        <span style='color: #1e293b; font-weight: 600; letter-spacing: 0.5px;'>" . htmlspecialchars($subject) . "</span>
                    </div>
                </div>
            </div>

            <!-- Enhanced Message Box -->
            <div style='background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 15px; padding: 30px; margin-bottom: 30px; border: 1px solid #bae6fd;'>
                <h2 style='color: #0f172a; font-size: 20px; margin: 0 0 20px; padding-bottom: 15px; border-bottom: 2px solid #bae6fd; display: flex; align-items: center; gap: 10px;'>
                    <span style='font-size: 24px;'>✉️</span>
                    <span style='background: linear-gradient(to right, #0c4a6e, #0284c7); -webkit-background-clip: text; -webkit-text-fill-color: transparent;'>Message Content</span>
                </h2>
                <div style='color: #0c4a6e; line-height: 1.8; font-size: 15px; background: rgba(255, 255, 255, 0.7); padding: 20px; border-radius: 8px; white-space: pre-line;'>" . nl2br(htmlspecialchars($message)) . "</div>
            </div>

            <!-- Enhanced Footer -->
            <div style='text-align: center; margin-top: 40px; padding-top: 40px; border-top: 1px solid #e2e8f0;'>
                <div style='background: linear-gradient(135deg, #1e293b 0%, #334155 100%); padding: 20px; border-radius: 12px; margin-bottom: 20px;'>
                    <p style='color: #f8fafc; margin: 0; font-size: 16px; font-weight: 600;'>Kapsalon Contact System</p>
                    <p style='color: #cbd5e1; margin: 8px 0 0; font-size: 13px;'>💌 Connecting with our customers</p>
                </div>
                <p style='color: #94a3b8; margin: 0; font-size: 12px; font-style: italic;'>This is an automated message</p>
            </div>
        </div>
    </div>";

    // Plain text version
    $mail->AltBody = "
NEW MESSAGE RECEIVED
==================
Received on " . date('F j, Y \a\t g:i A') . "

SENDER DETAILS
-------------
Name: {$name}
Email: {$email}
Subject: {$subject}

MESSAGE CONTENT
--------------
{$message}

This is an automated message from your website's contact form.";

    $mail->send();
    $_SESSION['success_message'] = "Thank you for your message! We will get back to you soon.";
    
} catch(Exception $e) {
    $_SESSION['error_message'] = "Sorry, there was an error sending your message. Please try again later.";
}

// Redirect back to contact page
header("Location: ../contact.php");
exit();
?> 