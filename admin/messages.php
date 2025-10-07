<?php
$page_title = 'Berichten Beheer';
include 'includes/admin_header.php';

// PHPMailer includes
require_once 'includes/PHPMailer/src/Exception.php';
require_once 'includes/PHPMailer/src/PHPMailer.php';
require_once 'includes/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$error_message = '';
$success_message = '';

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $message_id = (int)$_POST['message_id'];
    $new_status = $_POST['status'];
    
    try {
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $message_id]);
        $success_message = 'Status succesvol bijgewerkt.';
    } catch (PDOException $e) {
        error_log("Message status update error: " . $e->getMessage());
        $error_message = 'Er is een fout opgetreden bij het bijwerken van de status.';
    }
}

// Handle message deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_message'])) {
    $message_id = (int)$_POST['message_id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$message_id]);
        $success_message = 'Bericht succesvol verwijderd.';
    } catch (PDOException $e) {
        error_log("Message deletion error: " . $e->getMessage());
        $error_message = 'Er is een fout opgetreden bij het verwijderen van het bericht.';
    }
}


// Handle reply to message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_message'])) {
    $message_id = (int)$_POST['message_id'];
    $reply_message = trim($_POST['reply_message']);
    
    // Debug: Log the received data
    error_log("=== REPLY DEBUG START ===");
    error_log("Reply attempt - Message ID: " . $message_id . ", Reply: '" . $reply_message . "'");
    error_log("POST data: " . print_r($_POST, true));
    error_log("Reply message length: " . strlen($reply_message));
    error_log("Reply message empty check: " . (empty($reply_message) ? 'YES' : 'NO'));
    error_log("Raw POST reply_message: '" . (isset($_POST['reply_message']) ? $_POST['reply_message'] : 'NOT SET') . "'");
    error_log("Trimmed POST reply_message: '" . (isset($_POST['reply_message']) ? trim($_POST['reply_message']) : 'NOT SET') . "'");
    error_log("=== REPLY DEBUG END ===");
    
    // Check if reply message is empty - if so, stop processing
    if (empty($reply_message)) {
        $error_message = 'Het antwoord veld is leeg. Typ een antwoord voordat je verzendt.';
        error_log("Empty reply message detected - stopping email processing");
        // Don't continue with email processing
    } else {
        // Add visual debug info to success message
        $debug_info = "Server ontving: '" . htmlspecialchars($reply_message) . "' (Lengte: " . strlen($reply_message) . ")";
        // Show what was received for debugging
        $debug_message = 'Debug: Ontvangen antwoord: "' . htmlspecialchars($reply_message) . '" (Lengte: ' . strlen($reply_message) . ' karakters)';
        error_log($debug_message);
    
        try {
            // Get original message details
            $stmt = $pdo->prepare("SELECT name, email, subject FROM contact_messages WHERE id = ?");
            $stmt->execute([$message_id]);
            $original_message = $stmt->fetch();
            
            if ($original_message) {
                $subject = 'Re: ' . $original_message['subject'];
                $message_body = "Beste " . $original_message['name'] . ",\n\n";
                $message_body .= "Bedankt voor uw bericht via onze website. Hier is ons antwoord:\n\n";
                $message_body .= "========================================\n";
                $message_body .= "ANTWOORD VAN KAPPER OMID:\n";
                $message_body .= "========================================\n\n";
                $message_body .= $reply_message . "\n\n";
                $message_body .= "========================================\n\n";
                $message_body .= "Met vriendelijke groet,\n";
                $message_body .= "Het team van KapperOmid\n\n";
                $message_body .= "---\n";
                $message_body .= "Dit is een automatisch gegenereerd antwoord op uw bericht.";
                
                // Debug: Log the email content
                error_log("Email content - Subject: " . $subject);
                error_log("Email body: " . $message_body);
                
                $email_sent = false;
                
                // Try PHPMailer first if available
                if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
                    try {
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
                        $mail->addAddress($original_message['email'], $original_message['name']);
                        $mail->addCC(ADMIN_EMAIL, 'KapperOmid Admin'); // Send copy to admin
                        $mail->addReplyTo(SMTP_USERNAME, SMTP_FROM_NAME);
                        
                        // Content
                        $mail->isHTML(true);
                        $mail->Subject = $subject;
                        
                        // Create HTML email body
                        $html_body = '
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <meta charset="UTF-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                            <title>Antwoord van KapperOmid</title>
                            <style>
                                body {
                                    font-family: Arial, sans-serif;
                                    line-height: 1.6;
                                    color: #333;
                                    max-width: 600px;
                                    margin: 0 auto;
                                    padding: 20px;
                                    background-color: #f4f4f4;
                                }
                                .email-container {
                                    background-color: #ffffff;
                                    border-radius: 10px;
                                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                                    overflow: hidden;
                                }
                                .header {
                                    background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
                                    color: white;
                                    padding: 30px 20px;
                                    text-align: center;
                                }
                                .header h1 {
                                    margin: 0;
                                    font-size: 24px;
                                    font-weight: bold;
                                }
                                .header p {
                                    margin: 10px 0 0 0;
                                    opacity: 0.9;
                                }
                                .content {
                                    padding: 30px 20px;
                                }
                                .greeting {
                                    font-size: 16px;
                                    margin-bottom: 20px;
                                    color: #555;
                                }
                                .reply-section {
                                    background-color: #f8f9fa;
                                    border-left: 4px solid #ffd700;
                                    padding: 20px;
                                    margin: 20px 0;
                                    border-radius: 0 8px 8px 0;
                                }
                                .reply-header {
                                    font-weight: bold;
                                    color: #ffd700;
                                    margin-bottom: 15px;
                                    font-size: 18px;
                                }
                                .reply-content {
                                    background-color: #ffffff;
                                    padding: 15px;
                                    border-radius: 6px;
                                    border: 1px solid #e9ecef;
                                    font-size: 16px;
                                    line-height: 1.8;
                                    white-space: pre-wrap;
                                }
                                .footer {
                                    background-color: #f8f9fa;
                                    padding: 20px;
                                    text-align: center;
                                    border-top: 1px solid #e9ecef;
                                }
                                .footer p {
                                    margin: 5px 0;
                                    color: #666;
                                }
                                .signature {
                                    margin-top: 20px;
                                    font-weight: bold;
                                    color: #333;
                                }
                                .divider {
                                    height: 2px;
                                    background: linear-gradient(90deg, #ffd700, #ffed4e);
                                    margin: 20px 0;
                                    border-radius: 1px;
                                }
                            </style>
                        </head>
                        <body>
                            <div class="email-container">
                                <div class="header">
                                    <h1>✂️ KapperOmid</h1>
                                    <p>Uw vertrouwde kapper</p>
                                </div>
                                
                                <div class="content">
                                    <div class="greeting">
                                        Beste ' . htmlspecialchars($original_message['name']) . ',
                                    </div>
                                    
                                    <p>Bedankt voor uw bericht via onze website. Hier is ons antwoord:</p>
                                    
                                    <div class="reply-section">
                                        <div class="reply-header">
                                            💬 Antwoord van KapperOmid
                                        </div>
                                        <div class="reply-content">' . nl2br(htmlspecialchars($reply_message)) . '</div>
                                    </div>
                                    
                                    <div class="divider"></div>
                                    
                                    <div class="signature">
                                        Met vriendelijke groet,<br>
                                        Het team van KapperOmid
                                    </div>
                                </div>
                                
                                <div class="footer">
                                    <p><strong>KapperOmid</strong></p>
                                    <p>Uw vertrouwde kapper voor alle haarverzorging</p>
                                    <p style="font-size: 12px; color: #999; margin-top: 15px;">
                                        Dit is een automatisch gegenereerd antwoord op uw bericht.
                                    </p>
                                </div>
                            </div>
                        </body>
                        </html>';
                        
                        $mail->Body = $html_body;
                        
                        // Add plain text version as fallback
                        $mail->AltBody = $message_body;
                        
                        $mail->send();
                        $email_sent = true;
                    } catch (Exception $e) {
                        error_log("PHPMailer error: " . $e->getMessage());
                        // Fall back to basic mail() function
                    }
                }
                
                // No fallback to mail() function since XAMPP doesn't have mail server
                // Only use PHPMailer for reliable email sending
                
                if ($email_sent) {
                    // Update message status to replied
                    $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'replied' WHERE id = ?");
                    $stmt->execute([$message_id]);
                    
                    $success_message = '✅ Antwoord succesvol verzonden naar ' . htmlspecialchars($original_message['email']) . '<br>📧 Kopie verzonden naar ' . ADMIN_EMAIL . '<br><strong>Jouw antwoord:</strong> "' . htmlspecialchars(substr($reply_message, 0, 100)) . (strlen($reply_message) > 100 ? '...' : '') . '"<br><small style="color: #ccc;">' . $debug_info . '</small>';
                } else {
                    if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
                        $error_message = 'PHPMailer is niet geïnstalleerd. Installeer PHPMailer om emails te kunnen verzenden.';
                    } else {
                        $error_message = 'Kon het antwoord niet verzenden. Controleer de SMTP configuratie in includes/config.php.';
                    }
                }
            }
        } catch (Exception $e) {
            error_log("Reply email error: " . $e->getMessage());
            $error_message = 'Er is een fout opgetreden bij het verzenden van het antwoord.';
        }
    }
}

// Get all messages
try {
    $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
    $messages = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Messages fetch error: " . $e->getMessage());
    $messages = [];
}
?>

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-left">
                <h1 class="header-title">
                    <i class="fas fa-envelope"></i>
                    Berichten Beheer
                </h1>
            </div>
            <div class="header-center">
                <div class="header-links">
                    <a href="../index.php" class="modern-header-btn btn-website">
                        <i class="fas fa-external-link-alt"></i>
                        Website Bekijken
                    </a>
                    <a href="../logout.php" class="modern-header-btn btn-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Uitloggen
                    </a>
                </div>
            </div>
            <div class="header-right">
                <div class="header-date">
                    <i class="fas fa-calendar"></i>
                    <?php echo date('d-m-Y H:i'); ?>
                </div>
            </div>
        </div>
        </div>
        
    <div class="content-body">

            <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show modern-card" role="alert" style="background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; border: 1px solid #ef4444;">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo htmlspecialchars($error_message); ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show modern-card" role="alert" style="background: linear-gradient(135deg, #059669, #047857); color: white; border: 1px solid #10b981;">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $success_message; ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (empty($messages)): ?>
            <div class="modern-card">
                    <div class="card-body text-center py-5">
                    <i class="fas fa-envelope-open fa-3x mb-3" style="color: rgba(255, 255, 255, 0.5);"></i>
                    <h4 style="color: rgba(255, 255, 255, 0.8);">Geen berichten gevonden</h4>
                    <p style="color: rgba(255, 255, 255, 0.6);">Er zijn nog geen berichten ontvangen.</p>
                </div>
                </div>
            <?php else: ?>
            <div class="modern-card">
                <div class="card-body">
                    <div class="modern-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Naam</th>
                                    <th>E-mail</th>
                                    <th>Onderwerp</th>
                                    <th>Datum</th>
                                    <th>Status</th>
                                    <th>Acties</th>
                                </tr>
                            </thead>
                            <tbody>
                    <?php foreach ($messages as $message): ?>
                                    <tr>
                                        <td><?php echo $message['id']; ?></td>
                                        <td><?php echo htmlspecialchars($message['name']); ?></td>
                                        <td><?php echo htmlspecialchars($message['email']); ?></td>
                                        <td><?php echo htmlspecialchars($message['subject']); ?></td>
                                        <td><?php echo date('d-m-Y H:i', strtotime($message['created_at'])); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $message['status'] === 'read' ? 'success' : 
                                                    ($message['status'] === 'unread' ? 'warning' : 
                                                    ($message['status'] === 'replied' ? 'info' : 'secondary')); 
                                    ?>">
                                        <?php echo ucfirst($message['status']); ?>
                                    </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 8px; align-items: center; flex-wrap: nowrap;">
                                                <button type="button" class="btn btn-primary" 
                                                        onclick="viewMessage(<?php echo $message['id']; ?>, '<?php echo htmlspecialchars($message['name']); ?>', '<?php echo htmlspecialchars($message['email']); ?>', '<?php echo htmlspecialchars($message['subject']); ?>', '<?php echo htmlspecialchars($message['message']); ?>', '<?php echo date('d-m-Y H:i', strtotime($message['created_at'])); ?>')"
                                                        style="font-size: 12px; padding: 6px 12px; border-radius: 6px; font-weight: 500; white-space: nowrap;">
                                                    <i class="fas fa-eye me-1"></i> View Message
                                                </button>
                                                
                                                <form method="POST" style="display: inline; margin: 0;" onsubmit="return confirm('Weet je zeker dat je dit bericht wilt verwijderen? Deze actie kan niet ongedaan worden gemaakt.');">
                                                    <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                                    <button type="submit" name="delete_message" 
                                                            class="btn btn-danger" 
                                                            style="font-size: 12px; padding: 6px 12px; border-radius: 6px; font-weight: 500; white-space: nowrap;">
                                                        <i class="fas fa-trash me-1"></i> Verwijderen
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                                </div>
                            </div>
                </div>
            <?php endif; ?>
    </div>
</div>

<!-- View Message Modal -->
<div id="viewMessageModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 99999; backdrop-filter: blur(5px);">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: linear-gradient(145deg, #1e1e1e, #2a2a2a); border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.7), 0 0 0 1px rgba(255,255,255,0.1); min-width: 700px; max-width: 95%; max-height: 85%; overflow-y: auto;">
        
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; padding: 20px 25px; border-radius: 16px 16px 0 0; position: relative;">
            <h5 style="margin: 0; display: flex; align-items: center; font-size: 18px; font-weight: 600;">
                <i class="fas fa-envelope me-3" style="font-size: 20px;"></i>Bericht Details
            </h5>
            <button type="button" onclick="closeViewModal()" style="position: absolute; top: 15px; right: 20px; background: rgba(255,255,255,0.2); border: none; color: white; font-size: 24px; cursor: pointer; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                &times;
            </button>
        </div>
        
        <!-- Content -->
        <div style="padding: 25px; background: #1e1e1e;">
            
            <!-- Message Info Cards -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px;">
                <div style="background: #2a2a2a; padding: 15px; border-radius: 10px; border-left: 4px solid #ffd700;">
                    <div style="color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px;">Van</div>
                    <div id="viewSenderName" style="color: #ffffff; font-weight: 500; font-size: 16px;"></div>
                </div>
                <div style="background: #2a2a2a; padding: 15px; border-radius: 10px; border-left: 4px solid #ffed4e;">
                    <div style="color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px;">E-mail</div>
                    <div id="viewSenderEmail" style="color: #ffed4e; font-weight: 500; font-size: 16px;"></div>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px; margin-bottom: 25px;">
                <div style="background: #2a2a2a; padding: 15px; border-radius: 10px; border-left: 4px solid #ffd700;">
                    <div style="color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px;">Onderwerp</div>
                    <div id="viewSubject" style="color: #ffffff; font-weight: 500; font-size: 16px;"></div>
                </div>
                <div style="background: #2a2a2a; padding: 15px; border-radius: 10px; border-left: 4px solid #ffed4e;">
                    <div style="color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px;">Datum</div>
                    <div id="viewDate" style="color: #ffffff; font-weight: 500; font-size: 16px;"></div>
                </div>
            </div>
            
            <!-- Message Content -->
            <div style="background: #2a2a2a; padding: 20px; border-radius: 12px; margin-bottom: 25px; border: 1px solid #333;">
                <div style="color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px;">Bericht</div>
                <div id="viewMessage" style="color: #ffffff; line-height: 1.6; white-space: pre-wrap; word-wrap: break-word; font-size: 15px;"></div>
            </div>
            
            <!-- Reply Section -->
            <div style="background: linear-gradient(145deg, #2a2a2a, #333); padding: 25px; border-radius: 12px; border: 1px solid #444;">
                <div style="display: flex; align-items: center; margin-bottom: 20px;">
                    <div style="background: #ffd700; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                        <i class="fas fa-reply" style="color: white; font-size: 16px;"></i>
                    </div>
                    <div>
                        <h6 style="margin: 0; color: #ffffff; font-size: 16px; font-weight: 600;">Antwoord Verzenden</h6>
                        <p style="margin: 0; color: #888; font-size: 13px;">Typ hieronder uw antwoord</p>
                    </div>
                </div>
                
                <form method="POST" id="modalReplyForm" onsubmit="return submitReplyForm(event)">
                    <input type="hidden" name="message_id" id="modalMessageId">
                    <div style="margin-bottom: 20px;">
                        <textarea name="reply_message" id="modalReplyMessage" rows="5" 
                                  placeholder="Typ hier uw antwoord..." required
                                  style="width: 100%; background: #1e1e1e; border: 2px solid #444; color: #ffffff; padding: 15px; border-radius: 8px; resize: vertical; box-sizing: border-box; font-size: 14px; line-height: 1.5; transition: border-color 0.3s ease;" 
                                  onfocus="this.style.borderColor='#ffd700'" 
                                  onblur="this.style.borderColor='#444'"></textarea>
                        <div id="replyPreview" style="margin-top: 10px; padding: 12px; background: #1e1e1e; border-radius: 6px; color: #ccc; font-size: 13px; display: none; border: 1px solid #333;">
                            <strong style="color: #ffd700;">Preview:</strong> <span id="replyText"></span>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <button type="submit" name="reply_message" 
                                style="background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);"
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(40, 167, 69, 0.4)'"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(40, 167, 69, 0.3)'">
                            <i class="fas fa-paper-plane me-2"></i>Verzenden
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div style="background: #1a1a1a; padding: 15px 25px; border-radius: 0 0 16px 16px; border-top: 1px solid #333;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div style="color: #888; font-size: 12px;">
                    <i class="fas fa-info-circle me-1"></i>
                    Klik buiten de modal om te sluiten
                </div>
                <button type="button" onclick="closeViewModal()" style="background: #444; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 13px; transition: background 0.3s ease;" onmouseover="this.style.background='#555'" onmouseout="this.style.background='#444'">
                    <i class="fas fa-times me-2"></i>Sluiten
                </button>
            </div>
        </div>
    </div>
</div>


<script>
function viewMessage(id, name, email, subject, message, date) {
    // Fill modal with message data
    document.getElementById('viewSenderName').textContent = name;
    document.getElementById('viewSenderEmail').textContent = email;
    document.getElementById('viewSubject').textContent = subject;
    document.getElementById('viewDate').textContent = date;
    document.getElementById('viewMessage').textContent = message;
    
    // Set message ID for reply form
    document.getElementById('modalMessageId').value = id;
    
    // Clear previous reply
    document.getElementById('modalReplyMessage').value = '';
    
    // Show modal
    document.getElementById('viewMessageModal').style.display = 'block';
    
    // Automatically mark message as read (but don't close modal)
    markAsRead(id);
}

function markAsRead(messageId) {
    // Use fetch to update status without page reload
    const formData = new FormData();
    formData.append('message_id', messageId);
    formData.append('status', 'read');
    formData.append('update_status', '1');
    
    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.ok) {
            // Update the status badge in the table without page reload
            updateStatusBadge(messageId, 'read');
        }
    })
    .catch(error => {
        console.error('Error updating status:', error);
    });
}

function updateStatusBadge(messageId, newStatus) {
    // Find all table rows and update the status badge for the matching message ID
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const firstCell = row.querySelector('td:first-child');
        if (firstCell && firstCell.textContent.trim() === messageId.toString()) {
            const statusBadge = row.querySelector('.badge');
            if (statusBadge) {
                statusBadge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                statusBadge.className = 'badge bg-success'; // Green for read
            }
        }
    });
}

function closeViewModal() {
    document.getElementById('viewMessageModal').style.display = 'none';
}


function submitReplyForm(event) {
    event.preventDefault(); // Prevent default form submission
    
    const messageId = document.getElementById('modalMessageId').value;
    const replyMessage = document.getElementById('modalReplyMessage').value.trim();
    
    console.log('Form submission - Message ID:', messageId);
    console.log('Form submission - Raw value:', document.getElementById('modalReplyMessage').value);
    console.log('Form submission - Trimmed value:', replyMessage);
    console.log('Form submission - Length:', replyMessage.length);
    
    if (replyMessage === '' || replyMessage.length === 0) {
        alert('Typ een antwoord voordat je verzendt. Het veld is leeg.');
        document.getElementById('modalReplyMessage').focus();
        return false;
    }
    
    // Create FormData object
    const formData = new FormData();
    formData.append('message_id', messageId);
    formData.append('reply_message', replyMessage);
    
    console.log('Sending FormData:', {
        message_id: messageId,
        reply_message: replyMessage
    });
    
    // Submit form using fetch
    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.ok) {
            // Reload page to show success/error message
            window.location.reload();
        } else {
            alert('Er is een fout opgetreden bij het verzenden van het antwoord.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Er is een fout opgetreden bij het verzenden van het antwoord.');
    });
    
    return false; // Prevent default form submission
}


// Add event listener for textarea changes
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('modalReplyMessage');
    if (textarea) {
        textarea.addEventListener('input', function() {
            const preview = document.getElementById('replyPreview');
            const replyText = document.getElementById('replyText');
            
            if (this.value.trim() !== '') {
                replyText.textContent = this.value.trim();
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        });
    }
});

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('viewMessageModal');
    if (event.target === modal) {
        closeViewModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeViewModal();
    }
});

// Clean up modal-backdrop elements
function cleanupModalBackdrops() {
    const backdrops = document.querySelectorAll('.modal-backdrop');
    backdrops.forEach(backdrop => backdrop.remove());
    
    // Reset body classes
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
}

// Run cleanup on page load and periodically
document.addEventListener('DOMContentLoaded', function() {
    cleanupModalBackdrops();
    
    // Periodic cleanup every 2 seconds
    setInterval(cleanupModalBackdrops, 2000);
});

</script>


<?php include 'includes/admin_footer.php'; ?>