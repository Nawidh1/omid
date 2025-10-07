<?php
$page_title = 'Over mij';
$current_page = 'about_stylist';
require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center align-items-start g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <img src="images/omid.jpeg" class="card-img-top" alt="Omid">
                <div class="card-body">
                    <h1 class="h3 mb-2">Omid</h1>
                    <div class="text-primary mb-3">Eigenaar • Kapper</div>
                    <p class="text-muted mb-0">Met passie voor het vak en oog voor detail help ik je aan een frisse, zelfverzekerde look. Ik neem de tijd om te luisteren naar je wensen en geef eerlijk advies dat bij jou past.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h4">Specialisaties</h2>
                    <ul class="mt-2 mb-4">
                        <li>Heren knippen en moderne fades</li>
                        <li>Baardtrim en contouren</li>
                        <li>Styling en haarverzorgingstips</li>
                    </ul>

                    <h2 class="h4">Werkwijze</h2>
                    <p class="text-muted">Elke afspraak begint met een korte consultatie: jouw stijl, haarstructuur en gezichtsvorm bepalen het resultaat. Daarna zorg ik voor een nauwkeurige knipbeurt en styling zodat je met een topgevoel de deur uitgaat.</p>

                    <div class="bg-light rounded p-3 mb-4">
                        <div class="small text-muted"><i class="fas fa-info-circle me-2"></i>Tip</div>
                        <div>Boek tijdig voor drukke momenten (don/vrij/za). Kies eventueel voor een notitie bij je afspraak.</div>
                    </div>

                    <a href="reservation.php?service=haircut" class="btn btn-primary">
                        <i class="fas fa-calendar-plus me-2"></i>Afspraak maken
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>


