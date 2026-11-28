<?php
require_once 'includes/header.php';

// Kontrollo nëse përdoruesi është admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: view_monitor.php');
    exit;
}

$id = (int)$_GET['id'];
$light = db_fetch("SELECT * FROM street_lights WHERE id = $id");

if (!$light) {
    echo '<div class="alert alert-danger">Shtylla nuk u gjet!</div>';
    require_once 'footer.php';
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
    
    // Përditëso shtyllën në databazë
    $sql = "UPDATE street_lights SET
            name = '$name',
            address = '$address',
            lat = $lat,
            lng = $lng,
            status = '$status',
            battery = $battery,
            solar_power = $solar_power,
            energy_consumption = $energy_consumption,
            last_active = '$last_active',
            maintenance = '$maintenance',
            problem_description = '$problem_description'
            WHERE id = $id";
    
    db_query($sql);
    
    echo '<div class="alert alert-success">Shtylla u përditësua me sukses!</div>';
    // Rifresko të dhënat
    $light = db_fetch("SELECT * FROM street_lights WHERE id = $id");
}
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4><i class="fas fa-edit me-2"></i> Edito Shtyllën #<?= $light['id'] ?></h4>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Emri i Shtyllës</label>
                        <input type="text" class="form-control" name="name" value="<?= $light['name'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Vendndodhja</label>
                        <input type="text" class="form-control" name="address" value="<?= $light['address'] ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Gjerësia Gjeografike (lat)</label>
                            <input type="number" step="0.000001" class="form-control" name="lat" value="<?= $light['lat'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Gjatësia Gjeografike (lng)</label>
                            <input type="number" step="0.000001" class="form-control" name="lng" value="<?= $light['lng'] ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Statusi</label>
                        <select class="form-select" name="status" id="status" required>
                            <option value="on" <?= $light['status'] === 'on' ? 'selected' : '' ?>>Ndezur</option>
                            <option value="off" <?= $light['status'] === 'off' ? 'selected' : '' ?>>Fikur</option>
                            <option value="fault" <?= $light['status'] === 'fault' ? 'selected' : '' ?>>Problem</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Niveli i Baterisë (%)</label>
                        <input type="number" min="0" max="100" class="form-control" name="battery" value="<?= $light['battery'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Prodhimi Diellor (kWh)</label>
                        <input type="number" step="0.1" class="form-control" name="solar_power" value="<?= $light['solar_power'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Konsumi i Energjisë (kWh)</label>
                        <input type="number" step="0.1" class="form-control" name="energy_consumption" value="<?= $light['energy_consumption'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mirëmbajtja</label>
                        <select class="form-select" name="maintenance" required>
                            <option value="Në kohë" <?= $light['maintenance'] === 'Në kohë' ? 'selected' : '' ?>>Në kohë</option>
                            <option value="Urgjente" <?= $light['maintenance'] === 'Urgjente' ? 'selected' : '' ?>>Urgjente</option>
                            <option value="Planifikuar" <?= $light['maintenance'] === 'Planifikuar' ? 'selected' : '' ?>>Planifikuar</option>
                        </select>
                    </div>
                    <div class="mb-3" id="problem-description-field" style="display: <?= $light['status'] === 'fault' ? 'block' : 'none' ?>;">
                        <label class="form-label fw-bold">Përshkrimi i Problemimit</label>
                        <textarea class="form-control" name="problem_description" rows="3"><?= $light['problem_description'] ?? '' ?></textarea>
                    </div>
                </div>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">
                    <i class="fas fa-save me-2"></i> Ruaj Ndryshimet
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
    });
</script>

<?php require_once 'includes/footer.php'; ?>