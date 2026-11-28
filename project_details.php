<?php
require_once 'config.php';
require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: projects.php");
    exit();
}

$project_id = intval($_GET['id']);
$project = db_fetch("SELECT * FROM projects WHERE id = ?", [$project_id]);

if (!$project) {
    header("Location: projects.php");
    exit();
}

// Vendosim emrat e fotove manualisht bazuar në vendndodhje
$location = strtolower($project['location']);
$main_image = '';
$hover_image = '';

// Përcakto fotot bazuar në vendndodhje
if ($location === 'elbasan') {
    $main_image = 'elbasan.jpg';
    $hover_image = 'elbasan1.jpg';
} elseif ($location === 'tirane') {
    $main_image = 'tirane.jpg';
    $hover_image = 'tirane1.jpg';
} elseif ($location === 'shkoder') {
    $main_image = 'shkoder.jpg';
    $hover_image = 'shkoder1.jpg';
} elseif ($location === 'durres') {
    $main_image = 'durres.jpg';
    $hover_image = 'durres1.jpg';
}

// Përcakto statistikat specifike për çdo projekt
$stats = [];
switch ($project['location']) {
    case 'Elbasan':
        $stats = [
            'production' => '120 MWh/vit',
            'savings' => '15,000€/vit',
            'time' => '6 javë',
            'autonomy' => '48 orë'
        ];
        break;
    case 'Tirane':
        $stats = [
            'production' => '85,000 kWh/vit',
            'savings' => '85,000€/vit',
            'time' => '8 javë',
            'autonomy' => '72 orë'
        ];
        break;
    case 'Shkoder':
        $stats = [
            'production' => '750 MWh/vit',
            'savings' => '110,000€/vit',
            'time' => '12 javë',
            'autonomy' => 'e pakufizuar'
        ];
        break;
    case 'Durres':
        $stats = [
            'production' => '180 MWh/vit',
            'savings' => '22,000€/vit',
            'time' => '8 javë',
            'autonomy' => '72 orë'
        ];
        break;
    default:
        $stats = [
            'production' => 'N/A',
            'savings' => 'N/A',
            'time' => 'N/A',
            'autonomy' => 'N/A'
        ];
}
?>

<style>
    .project-image-container {
        position: relative;
        height: 500px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    
    .project-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .project-image-hover {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0;
        transition: opacity 0.5s ease;
        z-index: 2;
    }
    
    .project-image-container:hover .project-image-hover {
        opacity: 1;
    }
    
    .project-description {
        font-size: 1.1rem;
        line-height: 1.8;
    }
    
    .tech-badge {
        display: inline-block;
        margin-right: 8px;
        margin-bottom: 8px;
    }
    
    .tech-badge .badge {
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .list-group-item {
        padding: 12px 15px;
        border-left: none;
        border-right: none;
    }
</style>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-4"><?= htmlspecialchars($project['title']) ?></h1>
            
            <div class="mb-5">
                <div class="project-image-container">
                    <?php if (!empty($main_image)): ?>
                        <img src="<?= BASE_URL ?>images/<?= $main_image ?>" 
                             class="project-image" 
                             alt="<?= htmlspecialchars($project['title']) ?>">
                    <?php else: ?>
                        <div style="background-color: #f0f0f0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                            <span>Foto nuk u gjet</span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($hover_image)): ?>
                        <img src="<?= BASE_URL ?>images/<?= $hover_image ?>" 
                             class="project-image-hover" 
                             alt="<?= htmlspecialchars($project['title']) ?> - Hover">
                    <?php endif; ?>
                </div>
                
                <div class="project-description">
                    <?= nl2br(htmlspecialchars($project['description'])) ?>
                </div>
                
                <div class="row mt-5">
                    <div class="col-md-6 mb-4">
                        <div class="card bg-light h-100">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Inovacionet</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <i class="fas fa-solar-panel me-2 text-success"></i>
                                        Panele solare me efikasitet 22%
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-brain me-2 text-info"></i>
                                        Sistemi i menaxhimit me inteligjencë artificiale
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-mobile-alt me-2 text-warning"></i>
                                        Monitorim në kohë reale përmes aplikacionit
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-battery-full me-2 text-danger"></i>
                                        Bateri litium me jetëgjatësi 10 vjet
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card bg-light h-100">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Statistikat</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-3">
                                    <span><i class="fas fa-bolt me-2 text-warning"></i>Prodhimi:</span>
                                    <strong><?= $stats['production'] ?></strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span><i class="fas fa-piggy-bank me-2 text-success"></i>Kursimi:</span>
                                    <strong><?= $stats['savings'] ?></strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span><i class="fas fa-clock me-2 text-primary"></i>Koha e prodhimit:</span>
                                    <strong><?= $stats['time'] ?></strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-battery-full me-2 text-info"></i>Autonomia:</span>
                                    <strong><?= $stats['autonomy'] ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Detaje të Projektit</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <p class="mb-1"><strong>Vendndodhja:</strong></p>
                        <p><i class="fas fa-map-marker-alt me-2 text-danger"></i> <?= htmlspecialchars($project['location']) ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <p class="mb-1"><strong>Data e fillimit:</strong></p>
                        <p><i class="fas fa-calendar-alt me-2 text-success"></i> <?= date('d.m.Y', strtotime($project['created_at'])) ?></极速飞艇开奖直播官网>
                    </div>
                    
                    <div class="mb-3">
                        <p class="mb-1"><strong>Statusi:</strong></p>
                        <p><span class="badge bg-success p-2"><i class="fas fa-check-circle me-1"></i> E përfunduar</span></p>
                    </div>
                    
                    <div class="mb-3">
                        <p class="mb-1"><strong>Klienti:</strong></p>
                        <p><?= 
                            $project['location'] === 'Elbasan' ? 'Ndërmarrja Industriale "Elbasani"' : 
                            ($project['location'] === 'Tirane' ? 'Bashkia e Tiranës' : 
                            ($project['location'] === 'Shkoder' ? 'Biznesi Lokal "Shkodra Premium"' :
                            ($project['location'] === 'Durres' ? 'Hoteli "Durrës Beach Resort"' : 'Klient i panjohur')))
                        ?></p>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Teknologjitë e përdorura</h5>
                </div>
                <div class="card-body">
                    <div class="tech-badge mb-2">
                        <span class="badge bg-info p-2">Panele Monokristaline</span>
                    </div>
                    <div class="tech-badge mb-2">
                        <span class="badge bg-info p-2">Inverter Huawei</span>
                    </div>
                    <div class="tech-badge mb-2">
                        <span class="badge bg-info p-2">Bateri Litium</span>
                    </div>
                    <div class="tech-badge mb-2">
                        <span class="badge bg-info p-2">Sistem Menaxhimi Solar</span>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Kontakto për më shumë</h5>
                </div>
                <div class="card-body">
                    <p>Interesoheni për një projekt të ngjashëm për biznesin ose shtëpinë tuaj?</p>
                    <a href="<?= BASE_URL ?>contact.php" class="btn btn-custom w-100">
                        <i class="fas fa-envelope me-2"></i>Dërgo Mesazh
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';