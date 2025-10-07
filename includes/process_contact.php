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
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port = SMTP_PORT;
    $mail->CharSet = 'UTF-8';

    // Recipients
    $mail->setFrom(SMTP_USERNAME, SMTP_FROM_NAME);
    $mail->addAddress(ADMIN_EMAIL, 'Admin');
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = "💌 New Message - " . $subject;

    // Email body with completely new modern design
    $mail->Body = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>New Message - KapperOmid</title>
    </head>
    <body style='margin: 0; padding: 0; background-color: #f5f5f5; font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif;'>
        <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%' style='background-color: #f5f5f5;'>
            <tr>
                <td align='center' style='padding: 20px 0;'>
                    <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='600' style='max-width: 600px; background-color: #ffffff; border-radius: 16px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); overflow: hidden;'>
                        
                            <!-- Header Section -->
                            <tr>
                                <td style='background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%); padding: 40px 30px; text-align: center;'>
                                    <div style='margin-bottom: 20px;'>
                                        <img src='https://kapperomid.nl/images/logo.jpeg' alt='KapperOmid Logo' style='max-width: 120px; height: auto; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);'>
                                    </div>
                                    <h1 style='color: #ffffff; margin: 0; font-size: 28px; font-weight: 700; letter-spacing: -0.5px;'>New Message</h1>
                                    <p style='color: rgba(255, 255, 255, 0.9); margin: 8px 0 0; font-size: 16px; font-weight: 400;'>" . date('l, F j, Y \a\t g:i A') . "</p>
                                </td>
                            </tr>
                        
                        <!-- Content Section -->
                        <tr>
                            <td style='padding: 40px 30px;'>
                                
                                <!-- Sender Info Card -->
                                <div style='background-color: #f8f9fa; border-radius: 12px; padding: 24px; margin-bottom: 24px; border-left: 4px solid #ffd700;'>
                                    <h2 style='color: #2c3e50; margin: 0 0 20px; font-size: 18px; font-weight: 600;'>
                                        Sender Information
                                    </h2>
                                    
                                    <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'>
                                        <tr>
                                            <td style='padding: 12px 0; border-bottom: 1px solid #e9ecef;'>
                                                <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'>
                                                    <tr>
                                                        <td style='color: #6c757d; font-size: 14px; font-weight: 500; width: 80px;'>Name:</td>
                                                        <td style='color: #2c3e50; font-size: 15px; font-weight: 600;'>" . htmlspecialchars($name) . "</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style='padding: 12px 0; border-bottom: 1px solid #e9ecef;'>
                                                <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'>
                                                    <tr>
                                                        <td style='color: #6c757d; font-size: 14px; font-weight: 500; width: 80px;'>Email:</td>
                                                        <td style='color: #2c3e50; font-size: 15px; font-weight: 500;'>" . htmlspecialchars($email) . "</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style='padding: 12px 0;'>
                                                <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'>
                                                    <tr>
                                                        <td style='color: #6c757d; font-size: 14px; font-weight: 500; width: 80px;'>Subject:</td>
                                                        <td style='color: #2c3e50; font-size: 15px; font-weight: 600;'>" . htmlspecialchars($subject) . "</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
            </div>

                                <!-- Message Content Card -->
                                <div style='background-color: #ffffff; border: 2px solid #ffd700; border-radius: 12px; padding: 24px; margin-bottom: 24px;'>
                                    <h2 style='color: #2c3e50; margin: 0 0 16px; font-size: 18px; font-weight: 600;'>
                                        Message Content
                </h2>
                                    <div style='background-color: #f8f9fa; border-radius: 8px; padding: 20px; border-left: 4px solid #ffd700;'>
                                        <p style='color: #2c3e50; margin: 0; font-size: 15px; line-height: 1.6; white-space: pre-line;'>" . nl2br(htmlspecialchars($message)) . "</p>
                </div>
            </div>

                                <!-- Action Button -->
                                <div style='text-align: center; margin: 32px 0;'>
                                    <a href='mailto:" . htmlspecialchars($email) . "?subject=Re: " . urlencode($subject) . "' style='display: inline-block; background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%); color: #ffffff; text-decoration: none; padding: 16px 32px; border-radius: 8px; font-weight: 600; font-size: 16px; box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);'>
                                        Reply to Message
                                    </a>
            </div>

                            </td>
                        </tr>
                        
                        <!-- Footer Section -->
                        <tr>
                            <td style='background-color: #2c3e50; padding: 24px 30px; text-align: center;'>
                                <div style='margin-bottom: 16px;'>
                                    <h3 style='color: #ffffff; margin: 0; font-size: 18px; font-weight: 600;'>KapperOmid</h3>
                                    <p style='color: rgba(255, 255, 255, 0.8); margin: 4px 0 0; font-size: 14px;'>Professional Hair Care Services</p>
                </div>
                                <div style='border-top: 1px solid rgba(255, 255, 255, 0.2); padding-top: 16px;'>
                                    <p style='color: rgba(255, 255, 255, 0.6); margin: 0; font-size: 12px;'>This is an automated message from your website contact form.</p>
            </div>
                            </td>
                        </tr>
                        
                    </table>
                </td>
            </tr>
        </table>
    </body>
    </html>";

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
