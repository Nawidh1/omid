<?php
$page_title = 'Afspraak Maken';
$current_page = 'reservation';
require_once 'includes/header.php';
require_once 'includes/db.php';
?>

<!-- Link page-specific CSS -->
<link rel="stylesheet" href="css/reservation.css">

<!-- Modern Hero Section -->
<div class="modern-hero position-relative overflow-hidden py-4">
    <!-- Modern background overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); opacity: 0.03;"></div>
    
    <!-- Decorative elements -->
    <div class="position-absolute top-0 end-0 w-50 h-50" style="background: radial-gradient(circle at 50% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%);"></div>
    <div class="position-absolute bottom-0 start-0 w-50 h-50" style="background: radial-gradient(circle at 50% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%);"></div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <!-- Modern badge -->
                <div class="modern-badge mb-3">
                    <span>Afspraak Maken</span>
                </div>
                
                <!-- Modern title -->
                <h1 class="modern-title mb-3">
                    Maak Uw Afspraak
                </h1>
                
                <!-- Modern subtitle -->
                <p class="modern-subtitle mb-0">
                    Transformeer uw look met onze ervaren stylisten - Plan vandaag nog uw perfecte tijdstip
                </p>
            </div>
        </div>
    </div>
</div>

<div class="container">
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

                <form method="POST" action="includes/process_reservation.php" class="needs-validation" novalidate>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="modern-form-label" for="name">Volledige Naam</label>
                            <input type="text" class="modern-form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="modern-form-label" for="email">E-mail</label>
                            <input type="email" class="modern-form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="modern-form-label" for="phone">Telefoonnummer</label>
                            <input type="tel" class="modern-form-control" id="phone" name="phone" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="modern-form-label" for="service">Dienst</label>
                            <select class="modern-form-control" id="service" name="service" required>
                                <option value="" disabled selected>Selecteer een dienst</option>
                                <option value="haircut">Knippen</option>
                                <option value="coloring">Kleuren</option>
                                <option value="styling">Styling</option>
                                <option value="treatment">Behandeling</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="modern-form-label" for="date">Gewenste Datum</label>
                            <input type="date" class="modern-form-control" id="date" name="date" required onchange="updateAvailableTimeSlots()">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="modern-form-label" for="time">Gewenste Tijd</label>
                            <select class="modern-form-control" id="time" name="time" required>
                                <option value="" disabled selected>Selecteer een tijd</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="modern-form-label" for="notes">Extra Opmerkingen (Optioneel)</label>
                            <textarea class="modern-form-control" id="notes" name="notes" rows="3"></textarea>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="modern-button">
                                <span>Afspraak Bevestigen</span>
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
        
        const matchingOption = options.find(option => 
            option.value.toLowerCase() === serviceParam.toLowerCase()
        );
        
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