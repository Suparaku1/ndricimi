<?php
require_once 'includes/header.php';

if (!isset($_GET['id'])) {
    header('Location: view_monitor.php');
    exit;
}

$id = (int)$_GET['id'];
$light = db_fetch("SELECT * FROM street_lights WHERE id = $id");

if (!$light) {
    echo '<div class="alert alert-danger">Shtylla nuk u gjet!</div>';
    require_once 'includes/footer.php';
    exit;
}
?>

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Detajet e Shtyllës #<?= $light['id'] ?></h4>
        <a href="view_monitor.php" class="btn btn-light">
            <i class="fas fa-arrow-left me-2"></i> Kthehu
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Emri:</label>
                    <p><?= htmlspecialchars($light['name']) ?></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Vendndodhja:</label>
                    <p><?= htmlspecialchars($light['address']) ?></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Koordinatat:</label>
                    <p><?= $light['lat'] ?>, <?= $light['lng'] ?></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Statusi:</label>
                    <?php 
                    $status_class = '';
                    if ($light['status'] === 'on') $status_class = 'status-on';
                    elseif ($light['status'] === 'off') $status_class = 'status-off';
                    else $status_class = 'status-fault';
                    ?>
                    <p><span class="status-badge <?= $status_class ?>">
                        <?= $light['status'] === 'on' ? 'Ndezur' : ($light['status'] === 'off' ? 'Fikur' : 'Problem') ?>
                    </span></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Niveli i Baterisë:</label>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar 
                            <?= $light['battery'] > 70 ? 'bg-success' : ($light['battery'] > 30 ? 'bg-warning' : 'bg-danger') ?>" 
                            role="progressbar" 
                            style="width: <?= $light['battery'] ?>%;"
                            aria-valuenow="<?= $light['battery'] ?>" 
                            aria-valuemin="0" 
                            aria-valuemax="100">
                            <?= $light['battery'] ?>%
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Prodhimi Diellor (24h):</label>
                    <p><?= $light['solar_power'] ?> kWh</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Konsumi i Energjisë (24h):</label>
                    <p><?= $light['energy_consumption'] ?> kWh</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Koha e Fundit e Aktivizimit:</label>
                    <p><?= date('d/m/Y H:i', strtotime($light['last_active'])) ?></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Mirëmbajtja:</label>
                    <p><?= $light['maintenance'] ?></p>
                </div>
                <?php if ($light['status'] === 'fault' && !empty($light['problem_description'])): ?>
                <div class="mb-3">
                    <label class="form-label fw-bold">Përshkrimi i Problemimit:</label>
                    <p><?= nl2br(htmlspecialchars($light['problem_description'])) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>