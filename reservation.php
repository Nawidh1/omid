<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Now load the page
$page_title = 'Afspraak Maken';
$current_page = 'reservation';
require_once 'includes/header.php';
require_once 'includes/db.php';

// Get services from database
try {
    $stmt = $pdo->query("SELECT * FROM services ORDER BY created_at DESC");
    $services = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Services fetch error: " . $e->getMessage());
    $services = [];
}

// Get user data if logged in
$user_data = null;
if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'customer') {
    try {
        $stmt = $pdo->prepare("SELECT first_name, last_name, email, phone FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user_data = $stmt->fetch();
    } catch (PDOException $e) {
        error_log("User data fetch error: " . $e->getMessage());
    }
}

?>

<!-- Link page-specific CSS -->
<link rel="stylesheet" href="css/reservation.css">

<div class="container py-4">
    <!-- Page header -->
    <div class="styled-header text-center py-5 mb-5">
        <div class="header-icon mb-3">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <h1 class="styled-title mb-3">Afspraak Maken</h1>
        <p class="styled-subtitle mb-4">Plan uw bezoek bij KapperOmid</p>
        <div class="header-ornament">
            <div class="ornament-line"></div>
            <div class="ornament-diamond"></div>
            <div class="ornament-line"></div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="modern-form-container">
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="modern-alert modern-alert-success" role="alert">
                        <?php 
                        echo $_SESSION['success_message'];
                        unset($_SESSION['success_message']);
                        ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="modern-alert modern-alert-danger" role="alert">
                        <?php 
                        echo $_SESSION['error_message'];
                        unset($_SESSION['error_message']);
                        ?>
                    </div>
                <?php endif; ?>

                <?php if ($user_data): ?>
                    <div class="alert alert-info mb-4" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Welkom terug!</strong> Uw gegevens zijn automatisch ingevuld. U kunt deze aanpassen indien nodig.
                    </div>
                <?php endif; ?>

                <form method="POST" action="includes/process_reservation.php" class="needs-validation" novalidate>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="modern-form-label" for="name"><?php echo t('res_name'); ?></label>
                            <input type="text" class="modern-form-control" id="name" name="name" 
                                   value="<?php echo $user_data ? htmlspecialchars($user_data['first_name'] . ' ' . $user_data['last_name']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="modern-form-label" for="email"><?php echo t('res_email'); ?></label>
                            <input type="email" class="modern-form-control" id="email" name="email" 
                                   value="<?php echo $user_data ? htmlspecialchars($user_data['email']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="modern-form-label" for="phone"><?php echo t('res_phone'); ?></label>
                            <input type="tel" class="modern-form-control" id="phone" name="phone" 
                                   value="<?php echo $user_data ? htmlspecialchars($user_data['phone']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="modern-form-label" for="service"><?php echo t('res_service'); ?></label>
                            <select class="modern-form-control" id="service" name="service" required>
                                <option value="" disabled selected><?php echo t('res_select_service'); ?></option>
                                <?php foreach ($services as $service): ?>
                                    <option value="<?php echo htmlspecialchars($service['name']); ?>">
                                        <?php echo htmlspecialchars($service['name']); ?> - €<?php echo number_format($service['price'], 2); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="modern-form-label" for="date"><?php echo t('res_date'); ?></label>
                            <input type="date" class="modern-form-control" id="date" name="date" required onchange="updateAvailableTimeSlots()">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="modern-form-label" for="time"><?php echo t('res_time'); ?></label>
                            <select class="modern-form-control" id="time" name="time" required>
                                <option value="" disabled selected><?php echo t('res_select_time'); ?></option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="modern-form-label" for="notes"><?php echo t('res_notes'); ?></label>
                            <textarea class="modern-form-control" id="notes" name="notes" rows="3"></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="modern-form-label" for="voucher_code">Voucher code (optioneel)</label>
                            <input type="text" class="modern-form-control" id="voucher_code" name="voucher_code" placeholder="Voer uw kortingscode in">
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="modern-button">
                                <span><?php echo t('res_submit'); ?></span>
                                <i class="fas fa-calendar-check ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})()

// Pre-select service from URL parameter
function preSelectService() {
    const urlParams = new URLSearchParams(window.location.search);
    const serviceParam = urlParams.get('service');
    
    if (serviceParam) {
        const serviceSelect = document.getElementById('service');
        const options = Array.from(serviceSelect.options);
        
        // Try exact match first
        let matchingOption = options.find(option => 
            option.value.toLowerCase() === serviceParam.toLowerCase()
        );
        
        // If no exact match, try partial match
        if (!matchingOption) {
            matchingOption = options.find(option => 
                option.value.toLowerCase().includes(serviceParam.toLowerCase()) ||
                serviceParam.toLowerCase().includes(option.value.toLowerCase())
            );
        }
        
        if (matchingOption) {
            matchingOption.selected = true;
        }
    }
}

// Call the function when the page loads
window.addEventListener('DOMContentLoaded', preSelectService);

function updateAvailableTimeSlots() {
    const dateInput = document.getElementById('date');
    const timeSelect = document.getElementById('time');
    
    if (dateInput.value) {
        // Clear current options
        timeSelect.innerHTML = '<option value="">Beschikbare tijden laden...</option>';
        
        // Fetch available time slots
        fetch(`includes/get_available_times.php?date=${dateInput.value}`)
            .then(response => response.json())
            .then(availableSlots => {
                timeSelect.innerHTML = '<option value="">Selecteer een tijd</option>';
                availableSlots.forEach(slot => {
                    const option = document.createElement('option');
                    option.value = slot;
                    option.textContent = slot;
                    timeSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error fetching time slots:', error);
                timeSelect.innerHTML = '<option value="">Fout bij laden tijden</option>';
            });
    } else {
        timeSelect.innerHTML = '<option value="">Selecteer een tijd</option>';
    }
}

// Set minimum date to today
const dateInput = document.getElementById('date');
const today = new Date().toISOString().split('T')[0];
dateInput.min = today;
</script>

<?php require_once 'includes/footer.php'; ?> 