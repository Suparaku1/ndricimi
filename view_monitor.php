<?php
require_once 'includes/header.php';

// Kontrollo aksesin e përdoruesit
if (!isset($_SESSION['role'])) {
    header('Location: index.php');
    exit;
}

// Merr të gjitha shtyllat nga databaza
$lights = db_fetch_all("SELECT * FROM street_lights ORDER BY created_at DESC");
?>

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-list me-2"></i> Lista e Shtyllave të Ndriçimit</h4>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="add_monitor.php" class="btn btn-light">
            <i class="fas fa-plus-circle me-2"></i> Shto të Re
        </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Emri</th>
                        <th>Vendndodhja</th>
                        <th>Statusi</th>
                        <th>Bateria</th>
                        <th>Koha e Fundit</th>
                        <th>Veprime</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lights as $light): ?>
                    <tr>
                        <td><?= $light['id'] ?></td>
                        <td><?= htmlspecialchars($light['name']) ?></td>
                        <td><?= htmlspecialchars($light['address']) ?></td>
                        <td>
                            <?php 
                            $status_class = '';
                            if ($light['status'] === 'on') $status_class = 'status-on';
                            elseif ($light['status'] === 'off') $status_class = 'status-off';
                            else $status_class = 'status-fault';
                            ?>
                            <span class="status-badge <?= $status_class ?>">
                                <?= $light['status'] === 'on' ? 'Ndezur' : ($light['status'] === 'off' ? 'Fikur' : 'Problem') ?>
                                <?php if ($light['status'] === 'fault' && !empty($light['problem_description'])): ?>
                                    <i class="fas fa-info-circle ms-1" title="<?= htmlspecialchars($light['problem_description']) ?>"></i>
                                <?php endif; ?>
                            </span>
                        </td>
                        <td>
                            <div class="progress" style="height: 20px;">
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
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($light['last_active'])) ?></td>
                        <td>
                            <a href="detail_monitor.php?id=<?= $light['id'] ?>" class="btn btn-sm btn-info" title="Shiko Detajet">
                                <i class="fas fa-eye"></i>
                            </a>
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <a href="edit_monitor.php?id=<?= $light['id'] ?>" class="btn btn-sm btn-primary" title="Edito">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="delete_monitor.php?id=<?= $light['id'] ?>" class="btn btn-sm btn-danger" 
                                title="Fshi" onclick="return confirm('A jeni i sigurt?')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>