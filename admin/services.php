<?php
$page_title = 'Diensten Beheer';
include 'includes/admin_header.php';

$error_message = '';
$success_message = '';

// Handle service updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_service'])) {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $duration = (int)$_POST['duration'];
        
        if (!empty($name) && $price > 0 && $duration > 0) {
            try {
                $stmt = $pdo->prepare("INSERT INTO services (name, description, price, duration) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $description, $price, $duration]);
                $success_message = 'Dienst succesvol toegevoegd.';
            } catch (PDOException $e) {
                error_log("Service add error: " . $e->getMessage());
                $error_message = 'Er is een fout opgetreden bij het toevoegen van de dienst.';
            }
        } else {
            $error_message = 'Vul alle verplichte velden correct in.';
        }
    }
    
    if (isset($_POST['update_service'])) {
        $service_id = (int)$_POST['service_id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $duration = (int)$_POST['duration'];
        
        if (!empty($name) && $price > 0 && $duration > 0) {
            try {
                $stmt = $pdo->prepare("UPDATE services SET name = ?, description = ?, price = ?, duration = ? WHERE id = ?");
                $stmt->execute([$name, $description, $price, $duration, $service_id]);
                $success_message = 'Dienst succesvol bijgewerkt.';
            } catch (PDOException $e) {
                error_log("Service update error: " . $e->getMessage());
                $error_message = 'Er is een fout opgetreden bij het bijwerken van de dienst.';
            }
        } else {
            $error_message = 'Vul alle verplichte velden correct in.';
        }
    }
    
    if (isset($_POST['delete_service'])) {
        $service_id = (int)$_POST['service_id'];
        
        try {
            $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
            $stmt->execute([$service_id]);
            $success_message = 'Dienst succesvol verwijderd.';
        } catch (PDOException $e) {
            error_log("Service delete error: " . $e->getMessage());
            $error_message = 'Er is een fout opgetreden bij het verwijderen van de dienst.';
        }
    }
}

// Get all services
try {
    $stmt = $pdo->query("SELECT * FROM services ORDER BY name ASC");
    $services = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Services fetch error: " . $e->getMessage());
    $services = [];
}
?>

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-left">
                <h1 class="header-title">
                    <i class="fas fa-cut"></i>
                    Diensten Beheer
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
                    <?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

        <!-- Add Service Form -->
        <div class="modern-card mb-4">
            <div class="card-header">
                <h5>Nieuwe Dienst Toevoegen</h5>
                    </div>
            <div class="card-body">
                <form method="POST">
                <div class="row">
                        <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Naam *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Prijs (€) *</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="duration" class="form-label">Duur (minuten) *</label>
                            <input type="number" class="form-control" id="duration" name="duration" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="description" class="form-label">Beschrijving</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <button type="submit" name="add_service" class="btn btn-outline-primary">
                        <i class="fas fa-plus me-2"></i>Dienst Toevoegen
                    </button>
                </form>
            </div>
        </div>

        <!-- Services List -->
        <?php if (empty($services)): ?>
            <div class="modern-card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-cut fa-3x mb-3" style="color: rgba(255, 255, 255, 0.5);"></i>
                    <h4 style="color: rgba(255, 255, 255, 0.8);">Geen diensten gevonden</h4>
                    <p style="color: rgba(255, 255, 255, 0.6);">Voeg je eerste dienst toe om te beginnen.</p>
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
                                    <th>Beschrijving</th>
                                    <th>Prijs</th>
                                    <th>Duur</th>
                                    <th>Acties</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($services as $service): ?>
                                    <tr>
                                        <td><?php echo $service['id']; ?></td>
                                        <td><?php echo htmlspecialchars($service['name']); ?></td>
                                        <td><?php echo htmlspecialchars($service['description']); ?></td>
                                        <td>€<?php echo number_format($service['price'], 2); ?></td>
                                        <td><?php echo $service['duration']; ?> min</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $service['id']; ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je deze dienst wilt verwijderen?');">
                                                    <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                                                    <button type="submit" name="delete_service" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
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


<?php include 'includes/admin_footer.php'; ?>