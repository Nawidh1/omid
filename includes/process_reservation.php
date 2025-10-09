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
    $voucherCodeInput = trim($_POST['voucher_code'] ?? '');
    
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
        
        // Check if user is logged in to link reservation
        $user_id = null;
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
        }
        
        // Validate and process coupon code if provided
        $coupon_discount = 0;
        $coupon_id = null;
        if (!empty($voucherCodeInput) && $user_id) {
            $coupon_validation = validateCouponCode($voucherCodeInput, $user_id);
            if ($coupon_validation['valid']) {
                $coupon = $coupon_validation['coupon'];
                $coupon_discount = $coupon['discount_percentage'];
                $coupon_id = $coupon['id'];
            } else {
                throw new Exception($coupon_validation['message']);
            }
        }
        
        // Insert reservation
        $stmt = $pdo->prepare("INSERT INTO reservations (user_id, name, email, phone, service, date, time, notes) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $name, $email, $phone, $service, $date, $time, $notes]);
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
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';

        // Recipients
        $mail->setFrom(SMTP_USERNAME, SMTP_FROM_NAME);
        $mail->addAddress($email, $name); // Send to customer
        $mail->addAddress(ADMIN_EMAIL, 'Admin'); // Send to admin

        // Content
        $mail->isHTML(true);
        $mail->Subject = "✨ Reservation Confirmation - " . date('F j, Y', strtotime($date));

        // Email body with completely new modern design
        $mail->Body = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Reservation Confirmation - KapperOmid</title>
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
                                    <h1 style='color: #ffffff; margin: 0; font-size: 28px; font-weight: 700; letter-spacing: -0.5px;'>Reservation Confirmed!</h1>
                                    <p style='color: rgba(255, 255, 255, 0.9); margin: 8px 0 0; font-size: 16px; font-weight: 400;'>" . date('l, F j, Y', strtotime($date)) . " at " . date('g:i A', strtotime($time)) . "</p>
                                </td>
                            </tr>
                            
                            <!-- Content Section -->
                            <tr>
                                <td style='padding: 40px 30px;'>
                                    
                                    <!-- Reservation Details Card -->
                                    <div style='background-color: #f8f9fa; border-radius: 12px; padding: 24px; margin-bottom: 24px; border-left: 4px solid #ffd700;'>
                                        <h2 style='color: #2c3e50; margin: 0 0 20px; font-size: 18px; font-weight: 600;'>
                                            Reservation Details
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
                                                            <td style='color: #6c757d; font-size: 14px; font-weight: 500; width: 80px;'>Service:</td>
                                                            <td style='color: #2c3e50; font-size: 15px; font-weight: 600;'>" . htmlspecialchars($service) . "</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style='padding: 12px 0; border-bottom: 1px solid #e9ecef;'>
                                                    <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'>
                                                        <tr>
                                                            <td style='color: #6c757d; font-size: 14px; font-weight: 500; width: 80px;'>Date:</td>
                                                            <td style='color: #2c3e50; font-size: 15px; font-weight: 600;'>" . date('l, F j, Y', strtotime($date)) . "</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style='padding: 12px 0; border-bottom: 1px solid #e9ecef;'>
                                                    <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'>
                                                        <tr>
                                                            <td style='color: #6c757d; font-size: 14px; font-weight: 500; width: 80px;'>Time:</td>
                                                            <td style='color: #2c3e50; font-size: 15px; font-weight: 600;'>" . date('g:i A', strtotime($time)) . "</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style='padding: 12px 0;'>
                                                    <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'>
                                                        <tr>
                                                            <td style='color: #6c757d; font-size: 14px; font-weight: 500; width: 80px;'>Phone:</td>
                                                            <td style='color: #2c3e50; font-size: 15px; font-weight: 500;'>" . htmlspecialchars($phone) . "</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                </div>

                                    " . (!empty($notes) ? "
                <!-- Notes Section -->
                                    <div style='background-color: #ffffff; border: 2px solid #ffd700; border-radius: 12px; padding: 24px; margin-bottom: 24px;'>
                                        <h2 style='color: #2c3e50; margin: 0 0 16px; font-size: 18px; font-weight: 600;'>
                                            Additional Notes
                                        </h2>
                                        <div style='background-color: #f8f9fa; border-radius: 8px; padding: 20px; border-left: 4px solid #ffd700;'>
                                            <p style='color: #2c3e50; margin: 0; font-size: 15px; line-height: 1.6; white-space: pre-line;'>" . htmlspecialchars($notes) . "</p>
                                        </div>
                </div>
                " : "") . "

                                    <!-- Action Button -->
                                    <div style='text-align: center; margin: 32px 0;'>
                                        <a href='mailto:info@kapperomid.nl?subject=Reservation Question' style='display: inline-block; background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%); color: #ffffff; text-decoration: none; padding: 16px 32px; border-radius: 8px; font-weight: 600; font-size: 16px; box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);'>
                                            Contact Us
                                        </a>
                    </div>
                                    
                                    <!-- Contact Information -->
                                    <div style='background-color: #f8f9fa; border-radius: 12px; padding: 24px; margin-bottom: 24px; border-left: 4px solid #ffd700;'>
                                        <h3 style='color: #2c3e50; margin: 0 0 16px; font-size: 16px; font-weight: 600;'>
                                            Need to reach us?
                                        </h3>
                                        <p style='color: #6c757d; margin: 0 0 12px; font-size: 14px; line-height: 1.5;'>
                                            If you need to make any changes to your reservation or have any questions, please don't hesitate to contact us:
                                        </p>
                                        <div style='margin: 16px 0;'>
                                            <p style='color: #2c3e50; margin: 0; font-size: 16px; font-weight: 600;'>
                                                📞 " . SALON_PHONE . "
                                            </p>
                                            <p style='color: #6c757d; margin: 4px 0 0; font-size: 12px;'>
                                                Available during business hours: Monday - Saturday, 9:00 AM - 7:00 PM
                                            </p>
                                        </div>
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
                                        <p style='color: rgba(255, 255, 255, 0.6); margin: 0; font-size: 12px;'>Thank you for choosing our services! We look forward to seeing you.</p>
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
CONTACT INFORMATION
------------------
If you need to make any changes to your reservation or have any questions, please contact us:

Phone: " . SALON_PHONE . "
Available: Monday - Saturday, 9:00 AM - 7:00 PM

Thank you for choosing our services! We look forward to seeing you.";

        $mail->send();

        // Record user visit for loyalty program (if user is logged in)
        if ($user_id) {
            // Get service price for the visit record
            $service_stmt = $pdo->prepare("SELECT price FROM services WHERE name = ?");
            $service_stmt->execute([$service]);
            $service_price = $service_stmt->fetchColumn();
            
            // Record the visit
            recordUserVisit($user_id, $reservation_id, $service, $service_price);
        }
        
        // Mark coupon as redeemed if used
        if ($coupon_id) {
            $stmt = $pdo->prepare("UPDATE vouchers SET redeemed_at = NOW(), redeemed_reservation_id = ? WHERE id = ?");
            $stmt->execute([$reservation_id, $coupon_id]);
        }
        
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