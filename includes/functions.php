<?php
// Authentication helper functions
function requireLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    
    if ($_SESSION['user_role'] !== 'admin') {
        header('Location: index.php');
        exit();
    }
}

function isLoggedIn() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && $_SESSION['user_role'] === 'admin';
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'email' => $_SESSION['user_email'],
        'name' => $_SESSION['user_name'],
        'role' => $_SESSION['user_role']
    ];
}

// Simple i18n helper
function t($key) {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    // Force Dutch language across the site
    $lang = 'nl';
    $dict = [
        'nl' => [
            'nav_home' => 'Home',
            'nav_services' => 'Diensten',
            'nav_reservation' => 'Afspraak Maken',
            'nav_contact' => 'Contact',
            'nav_webshop' => 'Webshop',
            'nav_gallery' => 'Galerij',
            'hero_title' => 'Uw Stijl, Onze Passie',
            'hero_book' => 'Afspraak Maken',
            'hero_services' => 'Onze Diensten',
            'hero_about' => 'Over mij',
            'srv_hero_badge' => 'Herenkapper',
            'srv_hero_title' => 'Moderne <strong>Herenkapsels</strong> & Barber Services',
            'srv_hero_sub' => 'Skin fade, klassiek model, baardtrim en meer – altijd strak en verzorgd',
            'srv_hero_cta' => 'Bekijk Onze Diensten',
            'srv_section_title' => 'Premium <strong>Barberservices</strong>',
            'srv_section_sub' => 'Gespecialiseerd in herenkapsels en baardverzorging. Persoonlijk advies en oog voor detail.',
            'srv_cut' => 'Heren knippen & fade',
            'srv_cut_desc' => 'Skin fade, classic cut, crop, pompadour – passend bij jouw stijl en gezichtsvorm.',
            'srv_color' => 'Baard trim & contouren',
            'srv_color_desc' => 'Strakke contouren met trimmer/schaar, hete handdoek en verzorging.',
            'srv_style' => 'Styling & finish',
            'srv_style_desc' => 'Mat of shine finish, föhn-volume en productadvies voor thuis.',
            'srv_treat' => 'Hoofdhuid & haarbehandeling',
            'srv_treat_desc' => 'Diepe reiniging, hydratatie en vitaliteit voor haar en hoofdhuid.',
            'srv_feature_1' => 'Gratis consult',
            'srv_feature_2' => 'Wassen & styling',
            'srv_feature_3' => 'Productadvies',
            'srv_feature_col_1' => 'Strakke lijnen',
            'srv_feature_col_2' => 'Hete handdoek',
            'srv_feature_col_3' => 'Aftershave balsem',
            'srv_feature_style_1' => 'Mat/shine keuze',
            'srv_feature_style_2' => 'Föhn & volume',
            'srv_feature_style_3' => 'Langhoudende fixatie',
            'srv_feature_treat_1' => 'Diepe reiniging',
            'srv_feature_treat_2' => 'Hydratatie boost',
            'srv_feature_treat_3' => 'Gezonde hoofdhuid',
            'srv_book' => 'Afspraak Maken',
            'res_badge' => 'Afspraak Maken',
            'res_title' => 'Maak Uw Afspraak',
            'res_sub' => 'Plan vandaag nog uw perfecte tijdstip',
            'res_name' => 'Volledige Naam',
            'res_email' => 'E-mail',
            'res_phone' => 'Telefoonnummer',
            'res_service' => 'Dienst',
            'res_select_service' => 'Selecteer een dienst',
            'res_date' => 'Gewenste Datum',
            'res_time' => 'Gewenste Tijd',
            'res_select_time' => 'Selecteer een tijd',
            'res_notes' => 'Extra Opmerkingen (Optioneel)',
            'res_submit' => 'Afspraak Bevestigen',
            'foot_quick' => 'Snelmenu',
            'foot_services' => 'Diensten',
            'foot_contact' => 'Contactgegevens',
            'shop_title' => 'Onze Webshop',
            'shop_sub' => 'Koop uw favoriete haarproducten direct online.',
            'shop_view_cart' => 'Bekijk winkelwagen',
            'cart_title' => 'Winkelwagen',
            'cart_continue' => 'Verder winkelen',
            'home_lead' => 'Ontdek uw unieke stijl met onze vakkundige stylisten. Wij benadrukken uw natuurlijke schoonheid met een look die perfect bij u past.',
            'why_choose' => 'Waarom Kiezen voor Ons',
            'why_subtitle' => 'Ervaar het verschil met onze premium kapsalondiensten',
            'feat1_title' => 'Ervaren Stylisten',
            'feat1_desc' => 'Ons team van professionele stylisten brengt jarenlange ervaring en creativiteit in elke knipbeurt. We blijven op de hoogte van de laatste trends en technieken.',
            'feat2_title' => 'Premium Producten',
            'feat2_desc' => 'We gebruiken alleen de hoogste kwaliteit haarverzorgingsproducten van vertrouwde merken, zodat uw haar gezond, levendig en mooi blijft.',
            'feat3_title' => 'Flexibele Openingstijden',
            'feat3_desc' => '6 dagen per week open met handige afspraaktijden. Vroege ochtend- en avondafspraken beschikbaar om aan te sluiten bij uw drukke schema.',
            'reviews_title' => 'Klantreviews',
            'reviews_based_on' => 'Gebaseerd op',
            'reviews_reviews' => 'reviews',
        ],
        'en' => [
            'nav_home' => 'Home',
            'nav_services' => 'Services',
            'nav_reservation' => 'Book Appointment',
            'nav_contact' => 'Contact',
            'nav_webshop' => 'Shop',
            'nav_gallery' => 'Gallery',
            'hero_title' => 'Your Style, Our Passion',
            'hero_book' => 'Book Now',
            'hero_services' => 'Our Services',
            'hero_about' => 'About me',
            'srv_hero_badge' => 'Barber Shop',
            'srv_hero_title' => 'Modern <strong>Men’s Cuts</strong> & Barber Services',
            'srv_hero_sub' => 'Skin fade, classic cut, beard trim and more – sharp and confident',
            'srv_hero_cta' => 'View Our Services',
            'srv_section_title' => 'Premium <strong>Barber Services</strong>',
            'srv_section_sub' => 'Specialized in men’s hairstyles and beard grooming. Personal advice with attention to detail.',
            'srv_cut' => 'Men’s haircut & fade',
            'srv_cut_desc' => 'Skin fade, classic cut, crop, pompadour – tailored to your style and face.',
            'srv_color' => 'Beard trim & contouring',
            'srv_color_desc' => 'Clean lines with trimmer/scissors, hot towel and aftercare.',
            'srv_style' => 'Styling & finish',
            'srv_style_desc' => 'Matte or shine finish, blow‑dry volume and product advice.',
            'srv_treat' => 'Scalp & hair treatment',
            'srv_treat_desc' => 'Deep cleanse, hydration and vitality for hair and scalp.',
            'srv_feature_1' => 'Free consult',
            'srv_feature_2' => 'Wash & style',
            'srv_feature_3' => 'Product advice',
            'srv_feature_col_1' => 'Sharp lines',
            'srv_feature_col_2' => 'Hot towel',
            'srv_feature_col_3' => 'Aftershave balm',
            'srv_feature_style_1' => 'Matte/shine choice',
            'srv_feature_style_2' => 'Blow‑dry & volume',
            'srv_feature_style_3' => 'Long‑lasting hold',
            'srv_feature_treat_1' => 'Deep cleanse',
            'srv_feature_treat_2' => 'Hydration boost',
            'srv_feature_treat_3' => 'Healthy scalp',
            'srv_book' => 'Book Now',
            'res_badge' => 'Book Appointment',
            'res_title' => 'Book Your Appointment',
            'res_sub' => 'Pick the perfect time today',
            'res_name' => 'Full Name',
            'res_email' => 'Email',
            'res_phone' => 'Phone Number',
            'res_service' => 'Service',
            'res_select_service' => 'Select a service',
            'res_date' => 'Preferred Date',
            'res_time' => 'Preferred Time',
            'res_select_time' => 'Select a time',
            'res_notes' => 'Additional Notes (Optional)',
            'res_submit' => 'Confirm Appointment',
            'foot_quick' => 'Quick Links',
            'foot_services' => 'Services',
            'foot_contact' => 'Contact Details',
            'shop_title' => 'Our Shop',
            'shop_sub' => 'Buy your favorite hair products online.',
            'shop_view_cart' => 'View cart',
            'cart_title' => 'Cart',
            'cart_continue' => 'Continue shopping',
            'home_lead' => 'Transform your look with our experienced barbers. We create the perfect style that fits your personality and enhances your natural look.',
            'why_choose' => 'Why Choose Us',
            'why_subtitle' => 'Experience the difference with our premium salon services',
            'feat1_title' => 'Experienced Stylists',
            'feat1_desc' => 'Professional stylists bringing years of experience and creativity to every cut. We stay on top of the latest trends and techniques.',
            'feat2_title' => 'Premium Products',
            'feat2_desc' => 'We use high‑quality haircare products from trusted brands, keeping your hair healthy and vibrant.',
            'feat3_title' => 'Flexible Hours',
            'feat3_desc' => 'Open 6 days a week with convenient appointment times, including early mornings and evenings.',
            'reviews_title' => 'Client Reviews',
            'reviews_based_on' => 'Based on',
            'reviews_reviews' => 'reviews',
        ],
    ];
    return $dict[$lang][$key] ?? $key;
}
// Function to get available time slots for a specific date
function getAvailableTimeSlots($date) {
    global $pdo;
    
    // Define business hours (9 AM to 6 PM)
    $start_time = '09:00:00';
    $end_time = '18:00:00';
    $interval = 30; // 30-minute intervals
    
    try {
        // Get all booked slots for the date
        $stmt = $pdo->prepare("SELECT TIME_FORMAT(time, '%H:%i') as time FROM reservations WHERE date = ? AND status != 'cancelled'");
        $stmt->execute([$date]);
        $booked_slots = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // Generate all possible time slots
        $available_slots = [];
        $current_time = strtotime($start_time);
        $end_timestamp = strtotime($end_time);
        
        // If the date is today, only show future time slots
        $is_today = date('Y-m-d') === $date;
        $current_time_today = $is_today ? strtotime(date('H:i:s')) : 0;
        
        while ($current_time < $end_timestamp) {
            $time_slot = date('H:i', $current_time);
            // Only add the slot if:
            // 1. It's not already booked
            // 2. If it's today, only show future times
            if (!in_array($time_slot, $booked_slots) && 
                (!$is_today || $current_time > $current_time_today)) {
                $available_slots[] = $time_slot;
            }
            $current_time += $interval * 60; // Add interval in seconds
        }
        
        return $available_slots;
    } catch(PDOException $e) {
        error_log("Error getting available time slots: " . $e->getMessage());
        throw new Exception("Unable to fetch available time slots. Please try again.");
    }
}

// Function to book a time slot
function bookTimeSlot($date, $time, $reservation_id, $handle_transaction = true) {
    global $pdo;
    
    try {
        // Start a transaction if we're handling transactions
        if ($handle_transaction) {
            $pdo->beginTransaction();
        }
        
        // Format time to ensure consistency
        $formatted_time = date('H:i:s', strtotime($time));
        
        // Check if the slot is already booked in either table
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count
            FROM (
                SELECT 1 
                FROM time_slots 
                WHERE date = ? 
                AND time = ? 
                AND (is_booked = 1 OR reservation_id IS NOT NULL)
                UNION ALL
                SELECT 1 
                FROM reservations 
                WHERE date = ? 
                AND time = ?
                AND status != 'cancelled'
                AND id != ?  -- Exclude current reservation
            ) as combined_check
        ");
        
        if (!$stmt->execute([$date, $formatted_time, $date, $formatted_time, $reservation_id])) {
            if ($handle_transaction) {
                $pdo->rollBack();
            }
            throw new Exception("Database error while checking time slot.");
        }
        
        $result = $stmt->fetch();
        if ($result['count'] > 0) {
            if ($handle_transaction) {
                $pdo->rollBack();
            }
            throw new Exception("Sorry, this time slot is no longer available. Please choose another time.");
        }
        
        // Create new slot
        $stmt = $pdo->prepare("
            INSERT INTO time_slots (date, time, is_booked, reservation_id) 
            VALUES (?, ?, 1, ?)
            ON DUPLICATE KEY UPDATE is_booked = 1, reservation_id = ?
        ");
        
        if (!$stmt->execute([$date, $formatted_time, $reservation_id, $reservation_id])) {
            if ($handle_transaction) {
                $pdo->rollBack();
            }
            throw new Exception("Failed to book the time slot. Please try again.");
        }
        
        // Commit the transaction if we're handling it
        if ($handle_transaction) {
            $pdo->commit();
        }
        return true;
        
    } catch(PDOException $e) {
        if ($handle_transaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("PDO Error booking time slot: " . $e->getMessage());
        throw new Exception("Database error while booking time slot: " . $e->getMessage());
    } catch(Exception $e) {
        if ($handle_transaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

// Function to check if a specific time slot is available
function isTimeSlotAvailable($date, $time) {
    global $pdo;
    
    try {
        // Format time to ensure consistency
        $formatted_time = date('H:i:s', strtotime($time));
        
        // Check if the requested time is in the past
        $requested_datetime = strtotime($date . ' ' . $time);
        $current_datetime = strtotime('now');
        
        if ($requested_datetime < $current_datetime) {
            throw new Exception("Cannot book a time slot in the past.");
        }
        
        // Check if the slot is already booked
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE date = ? AND time = ? AND status != 'cancelled'");
        $stmt->execute([$date, $formatted_time]);
        $count = $stmt->fetchColumn();
        
        return $count === 0;
        
    } catch(PDOException $e) {
        error_log("Error checking time slot availability: " . $e->getMessage());
        throw new Exception("Unable to check time slot availability. Please try again.");
    }
}

// Function to get all booked slots for a specific date
function getBookedTimeSlots($date) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT TIME_FORMAT(time, '%H:%i') as time, name, service 
            FROM reservations 
            WHERE date = ? AND status != 'cancelled'
            ORDER BY time ASC
        ");
        $stmt->execute([$date]);
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        error_log("Error getting booked time slots: " . $e->getMessage());
        throw new Exception("Unable to fetch booked time slots.");
    }
}

// Loyalty system functions using existing vouchers table
function recordUserVisit($user_id, $reservation_id = null, $service_name = null, $amount_paid = null) {
    global $pdo;
    
    try {
        // Count reservations for this user to determine visit count
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $visit_count = $stmt->fetchColumn();
        
        // Check if user should receive a coupon
        checkAndIssueLoyaltyCoupon($user_id, $visit_count);
        
        return true;
    } catch (PDOException $e) {
        error_log("Error recording user visit: " . $e->getMessage());
        return false;
    }
}

function getUserVisitCount($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error getting user visit count: " . $e->getMessage());
        return 0;
    }
}

function checkAndIssueLoyaltyCoupon($user_id, $visit_count = null) {
    global $pdo;
    
    try {
        if ($visit_count === null) {
            $visit_count = getUserVisitCount($user_id);
        }
        
        // Check if user has exactly 5, 10, 15, etc. visits (every 5 visits)
        if ($visit_count > 0 && $visit_count % 5 === 0) {
            // Check if user already has a coupon for this milestone
            $stmt = $pdo->prepare("
                SELECT COUNT(*) FROM vouchers 
                WHERE user_id = ? AND issued_for_count = ? AND is_active = 1
            ");
            $stmt->execute([$user_id, $visit_count]);
            $existing_coupon = $stmt->fetchColumn();
            
            if ($existing_coupon == 0) {
                // Generate new coupon
                generateLoyaltyCoupon($user_id, $visit_count);
            }
        }
    } catch (PDOException $e) {
        error_log("Error checking loyalty coupon eligibility: " . $e->getMessage());
    }
}

function generateLoyaltyCoupon($user_id, $visits_required) {
    global $pdo;
    
    try {
        // Get user email for the voucher
        $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user_email = $stmt->fetchColumn();
        
        if (!$user_email) {
            return false;
        }
        
        // Generate unique coupon code
        $coupon_code = generateUniqueCouponCode();
        
        // Free haircut coupon (100% discount on haircut service)
        $discount_percentage = 100.00; // 100% discount for free haircut
        $minimum_amount = 0.00; // No minimum amount for free haircut
        $expires_at = date('Y-m-d H:i:s', strtotime('+6 months')); // 6 months validity
        
        $stmt = $pdo->prepare("
            INSERT INTO vouchers 
            (user_id, email, code, issued_for_count, discount_percentage, minimum_amount, expires_at, is_active) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 1)
        ");
        
        $stmt->execute([
            $user_id, 
            $user_email,
            $coupon_code, 
            $visits_required, 
            $discount_percentage, 
            $minimum_amount, 
            $expires_at
        ]);
        
        // Send email notification about the new coupon
        sendCouponNotificationEmail($user_email, $coupon_code, $visits_required);
        
        return $coupon_code;
    } catch (PDOException $e) {
        error_log("Error generating loyalty coupon: " . $e->getMessage());
        return false;
    }
}

function generateUniqueCouponCode() {
    global $pdo;
    
    do {
        // Generate a coupon code: LOYAL + 3 random letters + 3 random numbers
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        
        $code = 'LOYAL' . 
                $letters[rand(0, strlen($letters) - 1)] . 
                $letters[rand(0, strlen($letters) - 1)] . 
                $letters[rand(0, strlen($letters) - 1)] . 
                $numbers[rand(0, strlen($numbers) - 1)] . 
                $numbers[rand(0, strlen($numbers) - 1)] . 
                $numbers[rand(0, strlen($numbers) - 1)];
        
        // Check if code already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM vouchers WHERE code = ?");
        $stmt->execute([$code]);
        $exists = $stmt->fetchColumn();
        
    } while ($exists > 0);
    
    return $code;
}

function getUserLoyaltyCoupons($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT *, discount_percentage as discount_value, issued_for_count as visits_required
            FROM vouchers 
            WHERE user_id = ? AND is_active = 1 
            ORDER BY issued_at DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting user loyalty coupons: " . $e->getMessage());
        return [];
    }
}

function getUserVisitHistory($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT r.*, r.date as visit_date, r.service as service_name, 
                   NULL as amount_paid, r.status as reservation_status
            FROM reservations r
            WHERE r.user_id = ?
            ORDER BY r.date DESC, r.time DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting user visit history: " . $e->getMessage());
        return [];
    }
}

function validateCouponCode($coupon_code, $user_id, $order_amount = 0) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM vouchers 
            WHERE code = ? AND user_id = ? AND is_active = 1 
            AND (expires_at IS NULL OR expires_at > NOW()) 
            AND redeemed_at IS NULL
        ");
        $stmt->execute([$coupon_code, $user_id]);
        $coupon = $stmt->fetch();
        
        if (!$coupon) {
            return ['valid' => false, 'message' => 'Ongeldige of verlopen couponcode.'];
        }
        
        if ($order_amount < $coupon['minimum_amount']) {
            return [
                'valid' => false, 
                'message' => 'Minimum bestelbedrag van €' . number_format($coupon['minimum_amount'], 2) . ' vereist.'
            ];
        }
        
        return ['valid' => true, 'coupon' => $coupon];
    } catch (PDOException $e) {
        error_log("Error validating coupon code: " . $e->getMessage());
        return ['valid' => false, 'message' => 'Fout bij valideren van couponcode.'];
    }
}

function getUserLoyaltyProgress($user_id) {
    global $pdo;
    
    try {
        $visit_count = getUserVisitCount($user_id);
        $next_milestone = ceil($visit_count / 5) * 5;
        $visits_needed = $next_milestone - $visit_count;
        $progress_percentage = ($visit_count % 5) * 20; // 20% per bezoek
        $current_cycle = ($visit_count % 5); // 0-4 bezoeken in huidige cyclus
        
        return [
            'total_visits' => $visit_count,
            'next_milestone' => $next_milestone,
            'visits_needed' => $visits_needed,
            'progress_percentage' => $progress_percentage,
            'current_cycle' => $current_cycle,
            'is_milestone_reached' => $visits_needed == 0
        ];
    } catch (Exception $e) {
        error_log("Error getting loyalty progress: " . $e->getMessage());
        return [
            'total_visits' => 0,
            'next_milestone' => 5,
            'visits_needed' => 5,
            'progress_percentage' => 0,
            'current_cycle' => 0,
            'is_milestone_reached' => false
        ];
    }
}

function sendCouponNotificationEmail($email, $coupon_code, $visits_required) {
    try {
        require_once 'PHPMailer/src/PHPMailer.php';
        require_once 'PHPMailer/src/SMTP.php';
        require_once 'PHPMailer/src/Exception.php';
        
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'your-email@gmail.com'; // Replace with your email
        $mail->Password = 'your-app-password'; // Replace with your app password
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        // Recipients
        $mail->setFrom('noreply@kapperomid.nl', 'KapperOmid');
        $mail->addAddress($email);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = '🎉 Gratis Knipbeurt Coupon - KapperOmid';
        
        $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #ffd700, #b8860b); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .coupon-code { background: #007bff; color: white; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; border-radius: 8px; margin: 20px 0; font-family: monospace; }
                .highlight { background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0; }
                .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎉 Gefeliciteerd!</h1>
                    <p>U heeft een gratis knipbeurt verdiend!</p>
                </div>
                <div class='content'>
                    <h2>Uw Loyaliteitscoupon</h2>
                    <p>Hartelijk dank voor uw loyaliteit! Na <strong>$visits_required bezoeken</strong> heeft u een gratis knipbeurt verdiend.</p>
                    
                    <div class='coupon-code'>
                        $coupon_code
                    </div>
                    
                    <div class='highlight'>
                        <h3>📋 Hoe te gebruiken:</h3>
                        <ol>
                            <li>Ga naar onze website en maak een nieuwe afspraak</li>
                            <li>Voer uw couponcode in tijdens het boeken</li>
                            <li>Geniet van uw gratis knipbeurt!</li>
                        </ol>
                    </div>
                    
                    <p><strong>Belangrijke informatie:</strong></p>
                    <ul>
                        <li>✅ Deze coupon is 6 maanden geldig</li>
                        <li>✅ Geldig voor 1 gratis knipbeurt</li>
                        <li>✅ Niet overdraagbaar aan anderen</li>
                        <li>✅ Kan niet worden gecombineerd met andere aanbiedingen</li>
                    </ul>
                    
                    <p style='text-align: center; margin-top: 30px;'>
                        <a href='http://localhost/omid/reservation.php' style='background: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;'>
                            Maak Nu Een Afspraak
                        </a>
                    </p>
                </div>
                <div class='footer'>
                    <p>KapperOmid - Professionele Herenkapsels</p>
                    <p>Voor vragen kunt u contact met ons opnemen</p>
                </div>
            </div>
        </body>
        </html>";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Error sending coupon email: " . $e->getMessage());
        return false;
    }
}
?>