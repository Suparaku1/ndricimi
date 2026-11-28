<?php
require_once 'includes/header.php';

// Kontrollo nëse përdoruesi është admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Përpunimi i formës
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name']);
    $address = sanitize_input($_POST['address']);
    $lat = (float)$_POST['lat'];
    $lng = (float)$_POST['lng'];
    $status = sanitize_input($_POST['status']);
    $battery = (int)$_POST['battery'];
    $solar_power = (float)$_POST['solar_power'];
    $energy_consumption = (float)$_POST['energy_consumption'];
    $maintenance = sanitize_input($_POST['maintenance']);
    $problem_description = sanitize_input($_POST['problem_description'] ?? '');
    $last_active = date('Y-m-d H:i:s');
    
    // Shto shtyllën në databazë
    $pdo = Database::getInstance();
    $stmt = $pdo->prepare("INSERT INTO street_lights (name, address, lat, lng, status, battery, solar_power, energy_consumption, last_active, maintenance, problem_description)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->execute([
        $name, 
        $address, 
        $lat, 
        $lng, 
        $status, 
        $battery, 
        $solar_power, 
        $energy_consumption, 
        $last_active, 
        $maintenance,
        $problem_description
    ]);
    
    echo '<div class="alert alert-success">Shtylla u shtua me sukses!</div>';
}
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4><i class="fas fa-plus-circle me-2"></i> Shto Shtyllë të Re</h4>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Emri i Shtyllës</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Vendndodhja</label>
                        <input type="text" class="form-control" name="address" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Gjerësia Gjeografike (lat)</label>
                            <input type="number" step="0.000001" class="form-control" name="lat" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Gjatësia Gjeografike (lng)</label>
                            <input type="number" step="0.000001" class="form-control" name="lng" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Statusi</label>
                        <select class="form-select" name="status" id="status" required>
                            <option value="on">Ndezur</option>
                            <option value="off">Fikur</option>
                            <option value="fault">Problem</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Niveli i Baterisë (%)</label>
                        <input type="number" min="0" max="100" class="form-control" name="battery" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Prodhimi Diellor (kWh)</label>
                        <input type="number" step="0.1" class="form-control" name="solar_power" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Konsumi i Energjisë (kWh)</label>
                        <input type="number" step="0.1" class="form-control" name="energy_consumption" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mirëmbajtja</label>
                        <select class="form-select" name="maintenance" required>
                            <option value="Në kohë">Në kohë</option>
                            <option value="Urgjente">Urgjente</option>
                            <option value="Planifikuar">Planifikuar</option>
                        </select>
                    </div>
                    <div class="mb-3" id="problem-description-field" style="display: none;">
                        <label class="form-label fw-bold">Përshkrimi i Problemimit</label>
                        <textarea class="form-control" name="problem_description" rows="3"></textarea>
                    </div>
                </div>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">
                    <i class="fas fa-plus me-2"></i> Shto Shtyllën
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const problemField = document.getElementById('problem-description-field');
        
        function toggleProblemField() {
            if (statusSelect.value === 'fault') {
                problemField.style.display = 'block';
            } else {
                problemField.style.display = 'none';
            }
        }
        
        statusSelect.addEventListener('change', toggleProblemField);
        toggleProblemField(); // Ekzekuto në fillim
    });
</script>

<?php require_once 'includes/footer.php'; ?>