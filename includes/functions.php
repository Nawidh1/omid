<?php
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
?> 