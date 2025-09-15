<?php
session_start(); // Start session at the beginning
require_once 'db.php';
require_once 'functions.php';

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $service = $_POST['service'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($phone) || empty($service) || empty($date) || empty($time)) {
        $_SESSION['error_message'] = "All required fields must be filled out.";
        header('Location: ../reservation.php');
        exit;
    }
    
    try {
        // Check if time slot is available before starting transaction
        if (!isTimeSlotAvailable($date, $time)) {
            throw new Exception("Sorry, this time slot has just been booked. Please select another time.");
        }
        
        // Start transaction
        $pdo->beginTransaction();
        
        // Insert reservation
        $stmt = $pdo->prepare("INSERT INTO reservations (name, email, phone, service, date, time, notes) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $service, $date, $time, $notes]);
        $reservation_id = $pdo->lastInsertId();
        
        // Book the time slot without starting a new transaction
        if (!bookTimeSlot($date, $time, $reservation_id, false)) {
            throw new Exception("Error booking time slot. Please try again.");
        }
        
        // Send confirmation email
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
        $mail->addAddress($email, $name); // Send to customer
        $mail->addAddress(ADMIN_EMAIL, 'Admin'); // Send to admin

        // Content
        $mail->isHTML(true);
        $mail->Subject = "✨ Reservation Confirmation - " . date('F j, Y', strtotime($date));

        // Email body with modern styling
        $mail->Body = "
        <div style='font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Helvetica, Arial, sans-serif; max-width: 600px; margin: 0 auto; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); padding: 40px 20px;'>
            <div style='background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);'>
                <!-- Enhanced Header -->
                <div style='text-align: center; margin-bottom: 40px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); padding: 30px; border-radius: 15px;'>
                    <div style='font-size: 48px; margin-bottom: 15px;'>✨</div>
                    <h1 style='color: #0f172a; margin: 0; font-size: 28px; font-weight: 800; background: linear-gradient(to right, #1e40af, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;'>Reservation Confirmed!</h1>
                    <div style='color: #64748b; font-size: 15px; margin-top: 10px; font-weight: 500;'>" . date('l, F j, Y', strtotime($date)) . " at " . date('g:i A', strtotime($time)) . "</div>
                </div>

                <!-- Reservation Details -->
                <div style='background: #f8fafc; border-radius: 15px; padding: 30px; margin-bottom: 30px;'>
                    <h2 style='color: #0f172a; margin: 0 0 20px; font-size: 20px; font-weight: 600;'>Reservation Details</h2>
                    <div style='color: #334155; font-size: 15px; line-height: 1.6;'>
                        <p style='margin: 0 0 10px;'><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
                        <p style='margin: 0 0 10px;'><strong>Service:</strong> " . htmlspecialchars($service) . "</p>
                        <p style='margin: 0 0 10px;'><strong>Date:</strong> " . date('l, F j, Y', strtotime($date)) . "</p>
                        <p style='margin: 0 0 10px;'><strong>Time:</strong> " . date('g:i A', strtotime($time)) . "</p>
                        <p style='margin: 0;'><strong>Phone:</strong> " . htmlspecialchars($phone) . "</p>
                    </div>
                </div>

                <!-- Notes Section -->
                " . (!empty($notes) ? "
                <div style='margin-bottom: 30px;'>
                    <h3 style='color: #0f172a; margin: 0 0 10px; font-size: 16px; font-weight: 600;'>Additional Notes</h3>
                    <p style='color: #334155; font-size: 15px; line-height: 1.6; margin: 0;'>" . htmlspecialchars($notes) . "</p>
                </div>
                " : "") . "

                <!-- Enhanced Footer -->
                <div style='text-align: center; margin-top: 40px; padding-top: 40px; border-top: 1px solid #e2e8f0;'>
                    <div style='background: linear-gradient(135deg, #1e293b 0%, #334155 100%); padding: 20px; border-radius: 12px; margin-bottom: 20px;'>
                        <p style='color: #f8fafc; margin: 0; font-size: 16px; font-weight: 600;'>Thank you for choosing our services!</p>
                        <p style='color: #cbd5e1; margin: 8px 0 0; font-size: 13px;'>We look forward to seeing you</p>
                    </div>
                    <p style='color: #94a3b8; margin: 0; font-size: 12px; font-style: italic;'>If you need to modify or cancel your reservation, please contact us.</p>
                </div>
            </div>
        </div>";

        // Plain text version
        $mail->AltBody = "
RESERVATION CONFIRMATION
=======================
Date: " . date('F j, Y', strtotime($date)) . "
Time: " . date('g:i A', strtotime($time)) . "

RESERVATION DETAILS
------------------
Name: {$name}
Service: {$service}
Phone: {$phone}

" . (!empty($notes) ? "
ADDITIONAL NOTES
---------------
{$notes}

" : "") . "
Thank you for choosing our services! We look forward to seeing you.

If you need to modify or cancel your reservation, please contact us.";

        $mail->send();
        
        // Commit transaction
        $pdo->commit();
        
        $_SESSION['success_message'] = "Reservation successfully booked! We'll see you on " . date('F j, Y', strtotime($date)) . " at $time.";
        header('Location: ../reservation.php');
        exit;
        
    } catch (Exception $e) {
        // Rollback transaction on error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        
        $_SESSION['error_message'] = $e->getMessage();
        header('Location: ../reservation.php');
        exit;
    }
}

// If not POST request, redirect to reservation page
header('Location: ../reservation.php');
exit;
?> 