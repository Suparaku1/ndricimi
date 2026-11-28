<?php
require_once 'config.php';
require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';
?>

<style>
    .government-hero {
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                   url('<?= BASE_URL ?>images/background3.jpg') center/cover no-repeat;
        color: white;
        padding: 120px 0 80px;
        text-align: center;
    }
    
    .benefits-section {
        padding: 80px 0;
        background-color: #f9f9f9;
    }
    
    .benefit-card {
        text-align: center;
        padding: 30px;
        border-radius: 10px;
        transition: all 0.3s ease;
        height: 100%;
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .benefit-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    .benefit-icon {
        width: 80px;
        height: 80px;
        background: var(--accent);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 2rem;
    }
    
    .tender-card {
        border-left: 4px solid var(--primary);
        padding: 20px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }
    
    .tender-card:hover {
        background-color: #f0f8ff;
        transform: translateX(10px);
    }
</style>

<section class="government-hero">
    <div class="container">
        <h1>Zgjidhje për Qeveritë Lokale</h1>
        <p class="lead">Sisteme të avancuara të ndriçimit solar për bashkitë dhe institucionet publike</p>
    </div>
</section>

<section class="benefits-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-12 text-center">
                <h2 class="section-title">Përfitimet për Bashkitë</h2>
                <p class="lead">Pse të zgjidhni sistemet tona të ndriçimit solar</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-euro-sign"></i>
                    </div>
                    <h3>Kursime Financiare</h3>
                    <p>Reduktoni deri në 70% kostot e energjisë dhe mirëmbajtjes me sistemet tona solare.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Qëndrueshmëri</h3>
                    <p>Kontribuoni në reduktimin e emetimeve të karbonit dhe në mbrojtjen e mjedisit.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3>Besueshmëri</h3>
                    <p>Sisteme me garanci 5+ vjeçare dhe funksionim të pandërprerë në çdo kusht.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h2 class="mb-4">Tenderat Aktive</h2>
                
                <div class="tender-card">
                    <h3>Ndriçimi i Rrugëve në Qendrën e Elbasanit</h3>
                    <p><strong>Data e Skadimit:</strong> 15 Tetor 2023</p>
                    <p><strong>Vlera e Tenderit:</strong> 350,000 €</p>
                    <a href="#" class="btn btn-sm btn-outline-primary mt-2">Shkarko Dokumentacionin</a>
                </div>
                
                <div class="tender-card">
                    <h3>Modernizimi i Ndriçimit në Parkun e Tiranës</h3>
                    <p><strong>Data e Skadimit:</strong> 30 Nëntor 2023</p>
                    <p><strong>Vlera e Tenderit:</strong> 200,000 €</p>
                    <a href="#" class="btn btn-sm btn-outline-primary mt-2">Shkarko Dokumentacionin</a>
                </div>
                
                <div class="tender-card">
                    <h3>Sistemi i Ndriçimit Solar për Shkollat e Shkodrës</h3>
                    <p><strong>Data e Skadimit:</strong> 10 Dhjetor 2023</p>
                    <p><strong>Vlera e Tenderit:</strong> 180,000 €</p>
                    <a href="#" class="btn btn-sm btn-outline-primary mt-2">Shkarko Dokumentacionin</a>
                </div>
            </div>
            
            <div class="col-lg-6">
                <h2 class="mb-4">Aplikoni për Partneritet</h2>
                <div class="card">
                    <div class="card-body">
                        <p>Jeni përfaqësues i një bashkie dhe dëshironi të implementoni sisteme moderne të ndriçimit solar?</p>
                        
                        <form action="submit_partnership.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Emri i Plotë</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Bashkia</label>
                                <input type="text" class="form-control" name="municipality" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Telefoni</label>
                                <input type="tel" class="form-control" name="phone" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Përshkrimi i Projektit</label>
                                <textarea class="form-control" name="project_description" rows="4" required></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Ngarkoni Dokumentet (PDF, DOC)</label>
                                <input type="file" class="form-control" name="documents">
                            </div>
                            
                            <button type="submit" class="btn btn-custom">Dërgo Aplikacionin</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Bashkëpunimet Tona me Bashkitë</h2>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-3 col-6 text-center mb-4">
                <img src="<?= BASE_URL ?>images/elbasan.jpg" alt="Bashkia Elbasan" class="img-fluid" style="max-height: 80px;">
                <h5 class="section-title">Bashkia Elbasan</h5>
            </div>
            <div class="col-md-3 col-6 text-center mb-4">
                <img src="<?= BASE_URL ?>images/tirane.jpg" alt="Bashkia Tiranë" class="img-fluid" style="max-height: 80px;">
                <h5 class="section-title">Bashkia Tiranë</h5>
            </div>
            <div class="col-md-3 col-6 text-center mb-4">
                <img src="<?= BASE_URL ?>images/shkoder.jpg" alt="Bashkia Shkodër" class="img-fluid" style="max-height: 80px;">
                <h5 class="section-title">Bashkia Shkodër</h5>
            </div>
            <div class="col-md-3 col-6 text-center mb-4">
                <img src="<?= BASE_URL ?>images/durres.jpg" alt="Bashkia Durrës" class="img-fluid" style="max-height: 80px;">
                <h5 class="section-title">Bashkia Durrës</h5>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';