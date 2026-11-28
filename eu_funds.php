<?php
require_once 'config.php';
require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';
?>

<style>
    .funds-hero {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                   url('<?= BASE_URL ?>images/background1.jpg') center/cover no-repeat;
        color: white;
        padding: 120px 0 80px;
        text-align: center;
    }
    
    .fund-card {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 30px;
        margin-bottom: 30px;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .fund-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .fund-icon {
        font-size: 3rem;
        color: var(--primary);
        margin-bottom: 20px;
    }
    
    .document-list {
        list-style: none;
        padding: 0;
    }
    
    .document-list li {
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }
    
    .document-list li:last-child {
        border-bottom: none;
    }
</style>

<section class="funds-hero">
    <div class="container">
        <h1>Fondet Europiane për Projekte Solare</h1>
        <p class="lead">Informacione dhe dokumentacione për aplikimin në programet e BE-së</p>
    </div>
</section>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="mb-4">Programet e Disponueshme</h2>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="fund-card">
                        <div class="fund-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3>Dokumenti zyrtar per aplikim dhe plani Biznesit</h3>
                        <p>Program për edukim, trajnim, rinorë dhe sport në Evropë</p>
                        <ul>
                            <li>Projekte edukative për energjinë solare</li>
                            <li>Bursa për trajnime profesionale</li>
                            <li>Shkëmbime ndërkombëtare</li>
                        </ul>
                        <a href="documents/Projekti Sistemi Inteligjent i Ndriçimit.docx" class="btn btn-outline-primary mt-3">Mësoni Më Shumë</a>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="fund-card">
                        <div class="fund-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h3>Fondi Amerikan i Zhvillimit</h3>
                        <p>Programi kornizë për kërkim dhe inovacion</p>
                        <ul>
                            <li>Financim për inovacion në teknologji solare</li>
                            <li>Projekte kërkimore të përbashkëta</li>
                            <li>Partneritete ndërkombëtare</li>
                        </ul>
                        <a href="documents/PROPOZIM PROJEKTI PËR AADF.docx" class="btn btn-outline-primary mt-3">Mësoni Më Shumë</a>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="fund-card">
                        <div class="fund-icon">
                            <i class="fas fa-city"></i>
                        </div>
                        <h3>Konkursi nga Shkolla Austriake Peter Mahringer</h3>
                        <p>Financim për projekte infrastrukture në bashkitë</p>
                        <ul>
                            <li>Ndriçimi publik me energji të ripërtëritshme</li>
                            <li>Projekte të qëndrueshme në qytete</li>
                            <li>Rritja e efikasitetit energjetik</li>
                        </ul>
                        <a href="documents/Propozim SHKOLLA AUSTRIAKE.docx" class="btn btn-outline-primary mt-3">Mësoni Më Shumë</a>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="fund-card">
                        <div class="fund-icon">
                            <i class="fas fa-hand-holding-water"></i>
                        </div>
                        <h3>Konkursi per ICT Awards</h3>
                        <p>Mbështetje për projekte mjedisore dhe klimatike</p>
                        <ul>
                            <li>Reduktimi i emetimeve të karbonit</li>
                            <li>Energjia e pastër në zonat urbane</li>
                            <li>Adaptimi ndaj ndryshimeve klimatike</li>
                        </ul>
                        <a href="documents/Aplikim në ICT Awards Albania 2025.docx" class="btn btn-outline-primary mt-3">Mësoni Më Shumë</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Dokumentacion i Gatshëm</h5>
                    <p>Shkarkoni modele të gatshme për aplikimin në fondet europiane</p>
                    
                    <ul class="document-list">
                        <li>
                            <a href="documents/Si të aplikoni për fondet e Erasmus.docx"><i class="fas fa-file-pdf me-2 text-danger"></i> 
                            Model Aplikimi Erasmus+</a>
                        </li>
                        <li>
                            <a href="documents/Inovacionet Revolucionare në Teknologjinë Solare.docx"><i class="fas fa-file-alt me-2 text-info"></i> 
                            Udhëzues për Aplikimin në Horizon Europe</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Kërko Konsulencë</h5>
                    <p>Ne ofrojmë shërbime konsulence për aplikimin në fondet europiane</p>
                    
                    <form method="POST" action="submit_consultation.php">
    <div class="mb-3">
        <label class="form-label">Emri i Plotë</label>
        <input type="text" class="form-control" name="fullname" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Organizata</label>
        <input type="text" class="form-control" name="organization">
    </div>
    
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Programi i Interesuar</label>
        <select class="form-select" name="program" required>
            <option>Erasmus+</option>
            <option>Horizon Europe</option>
            <option>Instrumenti i Bashkëfinancimit</option>
            <option>Fondi i Qëndrueshmërisë</option>
        </select>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Mesazhi</label>
        <textarea class="form-control" name="message" rows="4" required></textarea>
    </div>
    
    <button type="submit" class="btn btn-custom">Kërko Konsulencë</button>
</form>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Projektet tona të financuara nga BE-ja</h2>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?= BASE_URL ?>images/erasmus.png" class="card-img-top" alt="Projekti Erasmus+">
                    <div class="card-body">
                        <h5 class="card-title">Edukimi për Energjinë Solare</h5>
                        <p>Projekt edukativ me shkollën Peter Mahringer në Shkodër, financuar nga Erasmus+.</p>
                        <a href="documents/Si të aplikoni për fondet e Erasmus.docx" class="btn btn-sm btn-outline-primary">Shiko Rast Studimi</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?= BASE_URL ?>images/horizon.jpg" class="card-img-top" alt="Projekti Horizon">
                    <div class="card-body">
                        <h5 class="card-title">Inovacione në Teknologjinë Solare</h5>
                        <p>Projekt kërkimor për panelet solare të efikasuara, financuar nga Horizon Europe.</p>
                        <a href="documents/Inovacionet Revolucionare në Teknologjinë Solare.docx" class="btn btn-sm btn-outline-primary">Shiko Rast Studimi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';