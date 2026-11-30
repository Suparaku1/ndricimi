<?php include 'includes/header.php'; ?>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Hiq session_start() nëse është startuar tashmë
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';
require_once 'db.php';

// Kontrollo nëse përdoruesi është admin
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Merr të dhënat nga databaza
$street_lights = db_fetch_all("SELECT * FROM street_lights");

// Nëse kërkohet përditësim i statusit
if (isset($_GET['update_status'])) {
    $light_id = intval($_GET['light_id']);
    $new_status = $_GET['new_status'];
    
    // Përditëso statusin në databazë
    db_query("UPDATE street_lights SET status = '$new_status' WHERE id = $light_id");
    
    // Kthim përgjigje për JavaScript
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Statusi u përditësua']);
    exit;
}

// Nëse kërkohen të dhënat për hartën
if (isset($_GET['get_map_data'])) {
    header('Content-Type: application/json');
    echo json_encode($street_lights);
    exit;
}

// Nëse kërkohet eksporti i raportit
if (isset($_GET['export_report'])) {
    $fault_lights = array_filter($street_lights, function($light) {
        return $light['status'] === 'fault';
    });
    
    // Krijo raportin në formatin CSV
    $csv = "ID,Emri,Vendndodhja,Statusi,Bateria,Prodhimi Diellor,Konsumi,Koha e Fundit,Mirëmbajtja,Problemi\n";
    foreach ($fault_lights as $light) {
        $csv .= "{$light['id']},{$light['name']},{$light['address']},{$light['status']},{$light['battery']}%,";
        $csv .= "{$light['solar_power']}kWh,{$light['energy_consumption']}kWh,{$light['last_active']},{$light['maintenance']},{$light['problem_description']}\n";
    }
    
    // Dërgo skedarin për shkarkim
    header('Content-Type: application/csv');
    header('Content-Disposition: attachment; filename="raporti_shtyllat_problem.csv"');
    echo $csv;
    exit;
}

// Llogarit statistikat
$lights_on = count(array_filter($street_lights, function($light) { return $light['status'] === 'on'; }));
$lights_off = count(array_filter($street_lights, function($light) { return $light['status'] === 'off'; }));
$lights_fault = count(array_filter($street_lights, function($light) { return $light['status'] === 'fault'; }));

// Llogarit efikasitetin energjetik
$total_solar = array_sum(array_column($street_lights, 'solar_power'));
$total_consumption = array_sum(array_column($street_lights, 'energy_consumption'));
$energy_efficiency = $total_consumption > 0 ? round(($total_solar / $total_consumption) * 100) : 0;

// Merr shtyllat me probleme
$fault_lights = array_filter($street_lights, function($light) {
    return $light['status'] === 'fault';
});
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistemi i Monitorimit të Shtyllave të Ndriçimit</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/favicon-192.png">
    <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Leaflet CSS & JS (FALAS) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #3b82f6;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #1e293b;
            --light: #f1f5f9;
            --card-gradient: linear-gradient(135deg, #1e3a8a, #3b82f6);
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            overflow-x: hidden;
        }
        
        .navbar {
            background: var(--card-gradient);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .dashboard-container {
            margin-top: 20px;
            padding: 20px;
        }
        
        .card {
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            margin-bottom: 24px;
            overflow: hidden;
            background: white;
        }
        
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }
        
        .status-card {
            text-align: center;
            padding: 30px 20px;
            position: relative;
            overflow: hidden;
        }
        
        .status-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--success);
        }
        
        .status-card.status-off::before { background: var(--dark); }
        .status-card.status-fault::before { background: var(--danger); }
        
        .status-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        
        .status-on { color: var(--success); }
        .status-off { color: var(--dark); }
        .status-fault { color: var(--danger); }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin: 15px 0;
            position: relative;
            z-index: 1;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }
        
        #map {
            height: 650px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }
        
        .light-details {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }
        
        .detail-item {
            padding: 15px 0;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .detail-item:last-child {
            border-bottom: none;
        }
        
        .light-status {
            display: inline-block;
            padding: 7px 15px;
            border-radius: 24px;
            font-size: 0.9rem;
            font-weight: 700;
        }
        
        .status-on-bg { background: rgba(16, 185, 129, 0.15); color: var(--success); }
        .status-off-bg { background: rgba(30, 41, 59, 0.15); color: var(--dark); }
        .status-fault-bg { background: rgba(239, 68, 68, 0.15); color: var(--danger); }
        
        .battery-level {
            height: 28px;
            background: #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            margin-top: 10px;
        }
        
        .battery-fill {
            height: 100%;
            border-radius: 14px;
            background: linear-gradient(90deg, var(--danger), var(--warning), var(--success));
            transition: width 0.7s;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .chart-container {
            height: 280px;
            position: relative;
            margin-top: 20px;
        }
        
        .real-time-indicator {
            display: inline-block;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--success);
            margin-right: 10px;
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0% { 
                opacity: 1; 
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            70% { 
                opacity: 0.7;
                box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
            }
            100% { 
                opacity: 1; 
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }
        
        .notification-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: bold;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .fault-item {
            padding: 15px;
            border-left: 5px solid var(--danger);
            background: rgba(239, 68, 68, 0.08);
            border-radius: 8px;
            margin-bottom: 12px;
            transition: all 0.4s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        
        .fault-item:hover {
            background: rgba(239, 68, 68, 0.15);
            transform: translateX(8px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        
        .last-updated {
            font-size: 0.9rem;
            color: #64748b;
            font-style: italic;
            font-weight: 500;
        }
        
        .map-controls {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .map-control-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .map-control-btn:hover {
            background: var(--light);
            transform: translateY(-2px);
        }
        
        .light-marker {
            position: relative;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
        
        .light-marker.on { background: var(--success); }
        .light-marker.off { background: var(--dark); }
        .light-marker.fault { background: var(--danger); }
        
        .light-marker::after {
            content: '';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 6px;
            height: 15px;
            background: inherit;
            border-radius: 3px 3px 0 0;
        }
        
        .advanced-filter {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }
        
        @media (max-width: 992px) {
            #map {
                height: 500px;
            }
            
            .stat-number {
                font-size: 2.2rem;
            }
        }
        
        @media (max-width: 768px) {
            #map {
                height: 400px;
            }
        }
        
        .glow-on {
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.5);
            animation: glow 2s infinite alternate;
        }
        
        @keyframes glow {
            from { box-shadow: 0 0 15px rgba(16, 185, 129, 0.5); }
            to { box-shadow: 0 0 30px rgba(16, 185, 129, 0.8); }
        }
        
        /* Modal për filtrin */
        .filter-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }
        
        .filter-content {
            background: white;
            border-radius: 16px;
            padding: 30px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
        }
        
        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .filter-options {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .filter-option {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .filter-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 25px;
        }
        
        /* Butoni i ri për filtrat në krye të hartës */
        .map-top-controls {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 1000;
            display: flex;
            gap: 10px;
        }
        
        .map-top-controls .btn {
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        /* Stil për seksionet e targetuara */
        .section-target {
            padding-top: 80px;
            margin-top: -80px;
        }
    </style>
</head>
<body>
    <!-- Navbar i përditësuar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="fas fa-lightbulb me-2"></i>
                <span class="fw-bold">Sistemi i Monitorimit të Shtyllave të Ndriçimit</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>view_monitor.php">Lista</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>add_monitor.php">Shto Shtylle</a></li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#map-section"><i class="fas fa-map-marked-alt me-2"></i> Harta</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#consumption-stats"><i class="fas fa-chart-line me-2"></i> Statistikat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#light-details"><i class="fas fa-cog me-2"></i> Cilësimet</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fault-reports"><i class="fas fa-flag me-2"></i> Raportet</a>
                    </li>
                    <?php if($is_admin): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php"><i class="fas fa-user-shield me-2"></i> Admin</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container dashboard-container">
        <!-- Statistikat e Përgjithshme -->
        <div class="row">
            <div class="col-md-3">
                <div class="card status-card">
                    <div class="status-icon status-on">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div class="stat-number" id="lights-on"><?= $lights_on ?></div>
                    <div class="stat-label">Shtylla të Ndezura</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card status-card status-off">
                    <div class="status-icon status-off">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div class="stat-number" id="lights-off"><?= $lights_off ?></div>
                    <div class="stat-label">Shtylla të Fikura</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card status-card status-fault">
                    <div class="status-icon status-fault">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-number" id="lights-fault"><?= $lights_fault ?></div>
                    <div class="stat-label">Probleme</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card status-card">
                    <div class="status-icon">
                        <i class="fas fa-solar-panel"></i>
                    </div>
                    <div class="stat-number"><?= $energy_efficiency ?>%</div>
                    <div class="stat-label">Efikasitet Energjetik</div>
                </div>
            </div>
        </div>
        
        <!-- Harta dhe Detajet -->
        <div class="row mt-4">
            <div class="col-lg-8">
                <div class="card" id="map-section">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-map-marked-alt me-2"></i> 
                            Shpërndarja e Shtyllave në Harte
                        </h5>
                        <div>
                            <span class="real-time-indicator"></span>
                            <span class="last-updated">Përditësuar: <span id="last-updated-time">momentshëm</span></span>
                        </div>
                    </div>
                    <div class="card-body p-0 position-relative">
                        <div id="map"></div>
                        <div class="map-top-controls">
                            <button class="btn btn-light" id="open-filter-btn">
                                <i class="fas fa-filter"></i> Filtro
                            </button>
                            <button class="btn btn-light" id="refresh-map-btn">
                                <i class="fas fa-sync-alt"></i> Rifresko
                            </button>
                        </div>
                        <div class="map-controls">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="auto-refresh" checked>
                                <label class="form-check-label" for="auto-refresh">Përditësim Automatik</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 section-target" id="light-details">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-info-circle me-2"></i> 
                            Detajet e Shtyllës
                        </h5>
                        <span class="light-status status-on-bg" id="selected-status">ON</span>
                    </div>
                    <div class="card-body">
                        <div class="light-details">
                            <div class="text-center mb-4">
                                <h4 id="light-name" class="fw-bold">Zgjidhni një shtyllë</h4>
                                <p id="light-id" class="text-muted">ID: -</p>
                            </div>
                            
                            <div class="detail-item">
                                <span><i class="fas fa-map-marker-alt me-2 text-primary"></i> Vendndodhja</span>
                                <span id="light-location">-</span>
                            </div>
                            
                            <div class="detail-item">
                                <span><i class="fas fa-battery-full me-2 text-success"></i> Niveli i Baterisë</span>
                                <span id="light-battery">-</span>
                            </div>
                            <div class="battery-level">
                                <div class="battery-fill" id="battery-fill" style="width: 0%"></div>
                            </div>
                            
                            <div class="detail-item">
                                <span><i class="fas fa-sun me-2 text-warning"></i> Prodhimi Diellor (24h)</span>
                                <span id="light-solar">-</span>
                            </div>
                            
                            <div class="detail-item">
                                <span><i class="fas fa-bolt me-2 text-info"></i> Konsumi (24h)</span>
                                <span id="light-consumption">-</span>
                            </div>
                            
                            <div class="detail-item">
                                <span><i class="fas fa-history me-2 text-secondary"></i> Koha e Fundit e Aktivizimit</span>
                                <span id="light-last-active">-</span>
                            </div>
                            
                            <div class="detail-item">
                                <span><i class="fas fa-wrench me-2 text-dark"></i> Mirëmbajtja</span>
                                <span id="light-maintenance">-</span>
                            </div>
                            
                            <div class="detail-item">
                                <span><i class="fas fa-exclamation-circle me-2 text-danger"></i> Problemi</span>
                                <span id="light-problem">-</span>
                            </div>
                            
                            <?php if($is_admin): ?>
                            <div class="mt-4">
                                <button class="btn btn-primary w-100 py-3 fw-bold" id="refresh-status-btn">
                                    <i class="fas fa-sync-alt me-2"></i> Rifresko Statusin
                                </button>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Problemet dhe Njoftimet -->
        <div class="row mt-4">
            <div class="col-md-6 section-target" id="fault-reports">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-exclamation-triangle me-2 text-danger"></i> 
                            Problemet Aktuale
                        </h5>
                        <span class="badge bg-danger py-2 px-3"><?= count($fault_lights) ?></span>
                    </div>
                    <div class="card-body">
                        <?php if(empty($fault_lights)): ?>
                            <div class="alert alert-info text-center">
                                Nuk ka shtylla me probleme aktualisht.
                            </div>
                        <?php else: ?>
                            <?php foreach ($fault_lights as $light): 
                                // Përcakto rëndësinë e problemit bazuar në mirëmbajtjen
                                $urgency_class = 'bg-secondary';
                                $urgency_text = 'NË KOHË';
                                if ($light['maintenance'] === 'Urgjente') {
                                    $urgency_class = 'bg-danger';
                                    $urgency_text = 'URGJENT';
                                } elseif ($light['maintenance'] === 'Planifikuar') {
                                    $urgency_class = 'bg-warning';
                                    $urgency_text = 'PLANIFIKUAR';
                                }
                            ?>
                            <div class="fault-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong><?= $light['name'] ?></strong>
                                    <span class="badge <?= $urgency_class ?> py-2"><?= $urgency_text ?></span>
                                </div>
                                <div class="mt-2">
                                    <?php if ($light['battery'] < 20): ?>
                                    <span class="badge bg-danger me-2"><i class="fas fa-battery-quarter me-1"></i> Bateria nën 20%</span>
                                    <?php endif; ?>
                                    <?php if ($light['solar_power'] < 1): ?>
                                    <span class="badge bg-warning me-2"><i class="fas fa-solar-panel me-1"></i> Prodhim i ulët</span>
                                    <?php endif; ?>
                                    <?php if (!empty($light['problem_description'])): ?>
                                    <span class="badge bg-info"><i class="fas fa-info-circle me-1"></i> <?= $light['problem_description'] ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-muted mt-2"><i class="fas fa-clock me-1"></i> Zbuluar: <?= $light['last_active'] ?></div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <div class="text-center mt-3">
                            <a href="monitorimi.php?export_report=1" class="btn btn-outline-danger" id="export-report-btn">
                                <i class="fas fa-file-excel me-2"></i> Eksporto Raportin
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 section-target" id="consumption-stats">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-chart-line me-2 text-primary"></i> 
                            Statistikat e Konsumit
                        </h5>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-primary active">24h</button>
                            <button class="btn btn-sm btn-outline-primary">7 ditë</button>
                            <button class="btn btn-sm btn-outline-primary">30 ditë</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="consumptionChart"></canvas>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-6">
                                <div class="text-center p-3 bg-light rounded">
                                    <div class="text-success fw-bold fs-5"><?= $total_solar ?> kWh</div>
                                    <div class="text-muted small">Energji e gjeneruar</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center p-3 bg-light rounded">
                                    <div class="text-primary fw-bold fs-5"><?= $total_consumption ?> kWh</div>
                                    <div class="text-muted small">Energji e konsumuar</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal për filtrin -->
    <div class="filter-modal" id="filter-modal">
        <div class="filter-content">
            <div class="filter-header">
                <h4 class="mb-0 fw-bold"><i class="fas fa-filter me-2"></i> Filtro Shtyllat</h4>
                <button class="btn-close" id="close-filter-modal"></button>
            </div>
            <div class="filter-options">
                <div class="filter-option">
                    <label class="form-check-label fw-bold">Statusi</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="filter-on" value="on" checked>
                            <label class="form-check-label" for="filter-on">Ndezur</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="filter-off" value="off" checked>
                            <label class="form-check-label" for="filter-off">Fikur</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="filter-fault" value="fault" checked>
                            <label class="form-check-label" for="filter-fault">Probleme</label>
                        </div>
                    </div>
                </div>
                
                <div class="filter-option">
                    <label class="form-check-label fw-bold">Niveli i Baterisë</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="filter-battery-low" value="low" checked>
                            <label class="form-check-label" for="filter-battery-low">Nën 20%</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="filter-battery-medium" value="medium" checked>
                            <label class="form-check-label" for="filter-battery-medium">20-70%</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="filter-battery-high" value="high" checked>
                            <label class="form-check-label" for="filter-battery-high">Mbi 70%</label>
                        </div>
                    </div>
                </div>
                
                <div class="filter-option">
                    <label class="fw-bold">Zona</label>
                    <select class="form-select" id="filter-area">
                        <option value="all">Të gjitha zonat</option>
                        <option value="center">Qendra e qytetit</option>
                        <option value="industrial">Zona industriale</option>
                        <option value="residential">Zona banimi</option>
                    </select>
                </div>
            </div>
            <div class="filter-buttons">
                <button class="btn btn-outline-secondary" id="reset-filters">Rivendos</button>
                <button class="btn btn-primary" id="apply-filters">Apliko Filtra</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Variabla globale
        let map, markers = [];
        let selectedLight = null;
        let allLights = <?= json_encode($street_lights) ?>;
        
        // Funksioni për inicializimin e hartës (Leaflet.js)
        function initMap() {
            // Vendos lokacionin fillestar (Elbasan)
            const center = [41.1125, 20.0822];
            map = L.map('map').setView(center, 15);
            
            // Shto shtresën e hartës (OpenStreetMap)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Shto markerat në hartë
            allLights.forEach(light => {
                addLightMarker(light);
            });
            
            // Inicializo grafikun e konsumit
            initConsumptionChart();
            
            // Përditësimi automatik
            setInterval(() => {
                if (document.getElementById('auto-refresh').checked) {
                    refreshMapData();
                }
            }, 30000); // 30 sekonda
            
            // Shto scroll smooth për anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 70,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        }
        
        // Shton marker në hartë (Leaflet.js)
        function addLightMarker(light) {
            // Përcakto ngjyrën e markerit sipas statusit
            let markerColor;
            switch(light.status) {
                case 'on': markerColor = 'green'; break;
                case 'off': markerColor = 'blue'; break;
                case 'fault': markerColor = 'red'; break;
                default: markerColor = 'gray';
            }
            
            // Krijo markerin e personalizuar
            const marker = L.circleMarker(
                [parseFloat(light.lat), parseFloat(light.lng)], 
                {
                    radius: 10,
                    fillColor: markerColor,
                    color: '#fff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.8
                }
            ).addTo(map);
            
            // Ruaj ID e shtyllës në marker
            marker.lightId = light.id;
            markers.push(marker);
            
            // Event listener për klikimin në marker
            marker.on('click', () => {
                // Gjej shtyllën përkatëse
                const lightData = allLights.find(l => l.id === light.id);
                if (lightData) {
                    showLightDetails(lightData);
                    highlightSelectedMarker(marker);
                }
            });
        }
        
        // Thekso markerin e zgjedhur
        function highlightSelectedMarker(marker) {
            // Hiq theksin nga të gjithë markerat
            markers.forEach(m => {
                if (m !== marker) {
                    const light = allLights.find(l => l.id === m.lightId);
                    if (light) {
                        let markerColor;
                        switch(light.status) {
                            case 'on': markerColor = 'green'; break;
                            case 'off': markerColor = 'blue'; break;
                            case 'fault': markerColor = 'red'; break;
                        }
                        m.setStyle({fillColor: markerColor});
                    }
                }
            });
            
            // Thekso markerin e zgjedhur
            marker.setStyle({fillColor: 'yellow', radius: 12});
            
            // Qendro në marker
            map.panTo(marker.getLatLng());
        }
        
        // Shfaq detajet e shtyllës
        function showLightDetails(light) {
            selectedLight = light;
            
            document.getElementById('light-name').textContent = light.name;
            document.getElementById('light-id').textContent = `ID: SL-${light.id.toString().padStart(3, '0')}`;
            document.getElementById('light-location').textContent = light.address;
            document.getElementById('light-battery').textContent = `${light.battery}%`;
            document.getElementById('battery-fill').style.width = `${light.battery}%`;
            
            // Përditëso statusin
            const statusElement = document.getElementById('selected-status');
            statusElement.textContent = light.status === "on" ? "ON" : 
                                      light.status === "off" ? "OFF" : "PROBLEM";
            
            // Ndrysho ngjyrën e statusit
            statusElement.className = 'light-status ';
            if(light.status === "on") {
                statusElement.classList.add('status-on-bg');
            } else if(light.status === "off") {
                statusElement.classList.add('status-off-bg');
            } else {
                statusElement.classList.add('status-fault-bg');
            }
            
            // Përditëso të dhënat
            document.getElementById('light-solar').textContent = `${light.solar_power} kWh`;
            document.getElementById('light-consumption').textContent = `${light.energy_consumption} kWh`;
            document.getElementById('light-last-active').textContent = light.last_active;
            document.getElementById('light-maintenance').textContent = light.maintenance;
            document.getElementById('light-problem').textContent = light.problem_description || 'Nuk ka përshkrim problemimi';
        }
        
        // Rifresko të dhënat e hartës
        function refreshMapData() {
            fetch('monitorimi.php?get_map_data=1')
                .then(response => response.json())
                .then(data => {
                    allLights = data;
                    
                    // Fshi markerat ekzistuese
                    markers.forEach(marker => marker.remove());
                    markers = [];
                    
                    // Shto markerat e rinj
                    allLights.forEach(light => {
                        addLightMarker(light);
                    });
                    
                    // Përditëso kohën e fundit
                    const now = new Date();
                    const hours = now.getHours().toString().padStart(2, '0');
                    const minutes = now.getMinutes().toString().padStart(2, '0');
                    document.getElementById('last-updated-time').textContent = `${hours}:${minutes}`;
                });
        }
        
        // Inicializo grafikun e konsumit
        function initConsumptionChart() {
            const ctx = document.getElementById('consumptionChart').getContext('2d');
            
            // Të dhëna të rastësishme për grafik
            const hours = [];
            const solarData = [];
            const consumptionData = [];
            
            for(let i = 0; i <= 23; i++) {
                hours.push(`${i}:00`);
                
                // Prodhimi diellor - më i lartë mesditë
                const solar = Math.round(20 + 80 * Math.sin(Math.PI * i / 24) + (Math.random() * 20 - 10));
                solarData.push(solar);
                
                // Konsumi - më i lartë në mbrëmje
                const consumption = Math.round(30 + 50 * Math.sin(Math.PI * (i-6) / 12) + (Math.random() * 15 - 7.5));
                consumptionData.push(consumption);
            }
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: hours,
                    datasets: [
                        {
                            label: 'Prodhimi Diellor',
                            data: solarData,
                            borderColor: '#f59e0b',
                            backgroundColor: 'rgba(245, 158, 11, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.3,
                            pointRadius: 4,
                            pointBackgroundColor: '#fff',
                            pointBorderWidth: 2
                        },
                        {
                            label: 'Konsumi i Energjisë',
                            data: consumptionData,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.3,
                            pointRadius: 4,
                            pointBackgroundColor: '#fff',
                            pointBorderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14,
                                    family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(30, 41, 59, 0.9)',
                            titleFont: {
                                size: 16
                            },
                            bodyFont: {
                                size: 14
                            },
                            padding: 12,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Energjia (kWh)',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            },
                            grid: {
                                color: 'rgba(226, 232, 240, 0.8)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
        
        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializo hartën pasi të jetë ngarkuar faqja
            initMap();
            
            // Butoni për rifreskimin e hartës
            document.getElementById('refresh-map-btn').addEventListener('click', function() {
                refreshMapData();
                
                // Animoj butonin
                this.querySelector('i').classList.add('fa-spin');
                setTimeout(() => {
                    this.querySelector('i').classList.remove('fa-spin');
                }, 1000);
            });
            
            // Butoni për rifreskimin e statusit
            document.getElementById('refresh-status-btn')?.addEventListener('click', function() {
                if (!selectedLight) return;
                
                // Përditëso statusin në server
                fetch(`monitorimi.php?update_status=1&light_id=${selectedLight.id}&new_status=on`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Rifresko hartën
                            refreshMapData();
                            
                            // Shfaq mesazhin e suksesit
                            const alert = document.createElement('div');
                            alert.className = 'alert alert-success position-fixed top-0 start-50 translate-middle-x mt-3';
                            alert.textContent = 'Statusi u përditësua me sukses!';
                            document.body.appendChild(alert);
                            
                            // Fshi mesazhin pas 3 sekondave
                            setTimeout(() => {
                                alert.remove();
                            }, 3000);
                        }
                    });
            });
            
            // Butoni për hapjen e filtrimit
            document.getElementById('open-filter-btn').addEventListener('click', function() {
                document.getElementById('filter-modal').style.display = 'flex';
            });
            
            // Butoni për mbylljen e modalit të filtrimit
            document.getElementById('close-filter-modal').addEventListener('click', function() {
                document.getElementById('filter-modal').style.display = 'none';
            });
            
            // Butoni për aplikimin e filtrave
            document.getElementById('apply-filters').addEventListener('click', function() {
                // Merr vlerat e filtrave
                const showOn = document.getElementById('filter-on').checked;
                const showOff = document.getElementById('filter-off').checked;
                const showFault = document.getElementById('filter-fault').checked;
                const batteryLow = document.getElementById('filter-battery-low').checked;
                const batteryMedium = document.getElementById('filter-battery-medium').checked;
                const batteryHigh = document.getElementById('filter-battery-high').checked;
                
                // Filtro shtyllat
                const filteredLights = allLights.filter(light => {
                    // Filtro sipas statusit
                    if (light.status === 'on' && !showOn) return false;
                    if (light.status === 'off' && !showOff) return false;
                    if (light.status === 'fault' && !showFault) return false;
                    
                    // Filtro sipas baterisë
                    if (light.battery < 20 && !batteryLow) return false;
                    if (light.battery >= 20 && light.battery <= 70 && !batteryMedium) return false;
                    if (light.battery > 70 && !batteryHigh) return false;
                    
                    return true;
                });
                
                // Fshi markerat ekzistuese
                markers.forEach(marker => marker.remove());
                    markers = [];
                    
                    // Shto markerat e filtruara
                    filteredLights.forEach(light => {
                        addLightMarker(light);
                    });
                    
                    // Mbyll modalën
                    document.getElementById('filter-modal').style.display = 'none';
                });
                
                // Butoni për rivendosjen e filtrave
                document.getElementById('reset-filters').addEventListener('click', function() {
                    // Rivendos checkbox-et
                    document.getElementById('filter-on').checked = true;
                    document.getElementById('filter-off').checked = true;
                    document.getElementById('filter-fault').checked = true;
                    document.getElementById('filter-battery-low').checked = true;
                    document.getElementById('filter-battery-medium').checked = true;
                    document.getElementById('filter-battery-high').checked = true;
                    
                    // Rivendos markerat
                    markers.forEach(marker => marker.remove());
                    markers = [];
                    
                    // Shto të gjitha markerat
                    allLights.forEach(light => {
                        addLightMarker(light);
                    });
                    
                    // Mbyll modalën
                    document.getElementById('filter-modal').style.display = 'none';
                });
            });
        </script>
    </body>
    </html>
    <?php include 'includes/footer.php'; ?>