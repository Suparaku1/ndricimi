<?php
require_once 'config.php';
require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';

// Merr të gjitha projektet nga databaza
$projects = db_fetch_all("SELECT * FROM projects ORDER BY created_at DESC");
?>

<style>
    .projects-section {
        padding: 80px 0;
        background-color: #f9f9f9;
    }
    
    .project-card {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        height: 100%;
    }
    
    .project-card:hover {
        transform: translateY(-10px);
    }
    
    .project-image-container {
        height: 250px;
        overflow: hidden;
        position: relative;
    }
    
    .project-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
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
    
    .project-image-container:hover .project-image {
        transform: scale(1.1);
    }
    
    .project-image-container:hover .project-image-hover {
        opacity: 1;
    }
    
    .project-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        background: var(--primary);
        color: white;
        padding: 15px;
    }
    
    .stat-item {
        text-align: center;
    }
    
    .stat-item i {
        display: block;
        font-size: 1.5rem;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 0.8rem;
        margin-bottom: 3px;
    }
    
    .stat-value {
        font-weight: bold;
        font-size: 1rem;
    }
</style>

<div class="container py-5">
    <h1 class="mb-4 text-center">Projektet Tona</h1>
    
    <div class="row">
        <?php foreach ($projects as $project): 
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
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h极速飞艇开奖直播官网-100 shadow-sm">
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
                
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($project['title']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($project['description']) ?></p>
                    
                    <?php
                    // Përcakto statistikat bazuar në lokacion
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
                    
                    <div class="project-stats mt-3">
                        <div class="stat-item">
                            <i class="fas fa-bolt text-warning"></i>
                            <div class="stat-label">Prodhimi</div>
                            <div class="stat-value"><?= $stats['production'] ?></div>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-piggy-bank text-success"></i>
                            <div class="stat-label">Kursimi</div>
                            <div class="stat-value"><?= $stats['savings'] ?></div>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-clock text-primary"></i>
                            <div class="stat-label">Koha</div>
                            <div class="stat-value"><?= $stats['time'] ?></div>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-battery-full text-info"></i>
                            <div class="stat-label">Autonomia</div>
                            <div class="stat-value"><?= $stats['autonomy'] ?></div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="<?= BASE_URL ?>project_details.php?id=<?= $project['id'] ?>" 
                       class="btn btn-custom w-100">
                       <i class="fas fa-info-circle me-2"></i>Shiko Detajet
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
require_once 'includes/footer.php';