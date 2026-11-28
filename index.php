<?php
require_once 'config.php';
require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';
include 'chatbot_widget.php';

$products = db_fetch_all("SELECT * FROM products ORDER BY created_at DESC LIMIT 4");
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
    
    .project-image {
        height: 250px;
        overflow: hidden;
    }
    
    .project-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .project-card:hover .project-image img {
        transform: scale(1.1);
    }
    
    .project-stats {
        display: flex;
        justify-content: space-between;
        background: var(--primary);
        color: white;
        padding: 15px;
    }
    
    .stat-item {
        text-align: center;
    }
    
    .stat-number {
        font-size: 1.5rem;
        font-weight: bold;
    }
    
    .stat-label {
        font-size: 0.9rem;
    }

    /* Karuseli i ri */
    .hero-carousel {
        position: relative;
        height: 80vh;
        min-height: 600px;
        overflow: hidden;
    }
    
    .carousel-item {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        transition: opacity 1s ease-in-out;
        opacity: 0;
    }
    
    .carousel-item.active {
        opacity: 1;
        z-index: 1;
    }
    
    .hero-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: white;
        z-index: 2;
        width: 80%;
        max-width: 800px;
    }
    
    .carousel-controls {
        position: absolute;
        bottom: 40px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 3;
        display: flex;
        gap: 10px;
    }
    
    .carousel-indicator {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .carousel-indicator.active {
        background-color: white;
        transform: scale(1.2);
    }
    
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        z-index: 1;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .hero-carousel {
            height: 60vh;
        }
        
        .hero-content h1 {
            font-size: 2.5rem;
        }
        
        .hero-content p {
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        .hero-carousel {
            height: 50vh;
        }
        
        .hero-content h1 {
            font-size: 2rem;
        }
    }
</style>

<!-- Karuseli Hero -->
<div class="hero-carousel">
    <div class="hero-overlay"></div>
    
    <!-- Foto 1 -->
    <div class="carousel-item active" style="background-image: url('<?= BASE_URL ?>images/background.jpg');"></div>
    
    <!-- Foto 2 -->
    <div class="carousel-item" style="background-image: url('<?= BASE_URL ?>images/background1.jpg');"></div>
    
    <!-- Foto 3 -->
    <div class="carousel-item" style="background-image: url('<?= BASE_URL ?>images/background2.jpg');"></div>
    
    <!-- Foto 4 -->
    <div class="carousel-item" style="background-image: url('<?= BASE_URL ?>images/background3.jpg');"></div>
    
    <!-- Foto 5 -->
    <div class="carousel-item" style="background-image: url('<?= BASE_URL ?>images/background4.jpg');"></div>
    
    <!-- Përmbajtja e Hero -->
    <div class="hero-content">
        <h1 class="display-3 fw-bold mb-4">Mirësevini në Klubin e Robotikes</h1>
        <p class="lead mb-5">Zgjidhjet më të avancuara për ndriçimin solar</p>
        <a href="<?= BASE_URL ?>products.php" class="btn btn-light btn-lg px-5 py-3 fw-bold">Shiko Produktet</a>
    </div>
    
    <!-- Butonat e navigimit -->
    <div class="carousel-controls">
        <div class="carousel-indicator active" data-index="0"></div>
        <div class="carousel-indicator" data-index="1"></div>
        <div class="carousel-indicator" data-index="2"></div>
        <div class="carousel-indicator" data-index="3"></div>
        <div class="carousel-indicator" data-index="4"></div>
    </div>
</div>

<!-- Seksioni i Produkteve -->
<section id="products" class="py-5">
    <div class="container py-5">
    <h1 class="section-title">Produktet Tona</h1>
    
    <div class="row">
        <?php foreach($products as $product): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="product-card">
                    <img src="<?= BASE_URL ?>uploads/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-img">
                    <div class="product-body">
                        <h3 class="product-title"><?= htmlspecialchars($product['name']) ?></h3>
                        <p><?= nl2br(htmlspecialchars(mb_substr($product['description'], 0, 100) . '...')) ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="product-price"><?= $product['total_price'] ?> €</span>
                            <a href="product_details.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-custom">Detajet</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
        
        <div class="text-center mt-4">
            <a href="products.php" class="btn btn-outline-primary btn-lg">
                Shiko të gjitha produktet <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Seksioni i Përfitimeve -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title">Përfitimet e Sistemit Tonë</h2>
        
        <div class="row mt-5">
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-euro-sign fa-3x text-success"></i>
                    </div>
                    <h4>Kursim Deri në 80%</h4>
                    <p>Reduktoni shpenzimet e energjisë me sisteme solare të avancuara</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-leaf fa-3x text-primary"></i>
                    </div>
                    <h4>Mjedis i Pastër</h4>
                    <p>Zero emetime të CO2 dhe kontribut në mbrojtjen e mjedisit</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-bolt fa-3x text-warning"></i>
                    </div>
                    <h4>Energji e Vazhdueshme</h4>
                    <p>Autonomi deri në 72 orë me sistemet tona të baterive</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="section-title">Projektet Tona</h2>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?= BASE_URL ?>images/elbasan.jpg" class="card-img-top" alt="Projekti në Elbasan">
                    <div class="card-body">
                        <h5 class="card-title">Projekti në Elbasan</h5>
                        <p class="card-text">Instalim i sistemit solar për një familje në qytetin e Elbasanit.</p>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="<?= BASE_URL ?>projects.php" class="btn btn-custom">Shiko Detajet</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?= BASE_URL ?>images/tirane.jpg" class="card-img-top" alt="Projekti në Tiranë">
                    <div class="card-body">
                        <h5 class="card-title">Projekti në Tiranë</h5>
                        <p class="card-text">Sistem solar për një ndërtesë banimi në kryeqytet.</p>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="<?= BASE_URL ?>projects.php" class="btn btn-custom">Shiko Detajet</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?= BASE_URL ?>images/shkoder.jpg" class="card-img-top" alt="Projekti në Shkodër">
                    <div class="card-body">
                        <h5 class="card-title">Projekti në Shkodër</h5>
                        <p class="card-text">Implementim i sistemit solar për një biznes lokal në Shkodër.</p>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="<?= BASE_URL ?>projects.php" class="btn btn-custom">Shiko Detajet</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?= BASE_URL ?>projects.php" class="btn btn-outline-primary">Shiko të gjitha Projektet</a>
        </div>
    </div>
</section>

<script>
    // Funksioni për karuselin
    document.addEventListener('DOMContentLoaded', function() {
        const items = document.querySelectorAll('.carousel-item');
        const indicators = document.querySelectorAll('.carousel-indicator');
        let currentIndex = 0;
        let autoPlayInterval;
        
        // Funksioni për ndryshimin e slides
        function showSlide(index) {
            // Hiq klasën active nga të gjithë
            items.forEach(item => item.classList.remove('active'));
            indicators.forEach(indicator => indicator.classList.remove('active'));
            
            // Shto klasën active për slide-in e zgjedhur
            items[index].classList.add('active');
            indicators[index].classList.add('active');
            currentIndex = index;
        }
        
        // Funksioni për slide-in vijues
        function nextSlide() {
            const nextIndex = (currentIndex + 1) % items.length;
            showSlide(nextIndex);
        }
        
        // Shto event listener për butonat
        indicators.forEach(indicator => {
            indicator.addEventListener('click', function() {
                const index = parseInt(this.getAttribute('data-index'));
                showSlide(index);
                
                // Rifresko intervalin
                clearInterval(autoPlayInterval);
                startAutoPlay();
            });
        });
        
        // Nis autoplay
        function startAutoPlay() {
            autoPlayInterval = setInterval(nextSlide, 5000);
        }
        
        // Fillimisht shfaq slide-in e parë
        showSlide(0);
        
        // Nis autoplay
        startAutoPlay();
    });
</script>

<?php
require_once 'includes/footer.php';