<?php
session_start();

// Përfshij skedarët e nevojshëm
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once 'helpers.php';

if (!defined('BASE_URL') || !defined('SITE_NAME')) {
    die("Gabim: Konfigurimi i nevojshëm nuk është definuar!");
}

?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rreth Nesh - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/favicon-192.png">
    <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
    <style>
        :root {
            --primary: #1a73e8;
            --secondary: #0d47a1;
            --accent: #00c853;
            --dark: #212529;
            --light: #f8f9fa;
        }
        
        /* Stilizime të reja për faqen Rreth Nesh */
        .about-hero {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1950&q=80') center/cover no-repeat;
            color: white;
            padding: 120px 0 100px;
            text-align: center;
        }
        
        .about-hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .about-hero p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        .mission-section {
            padding: 100px 0;
            background-color: #f9f9f9;
        }
        
        .mission-content {
            display: flex;
            align-items: center;
            gap: 50px;
        }
        
        .mission-text {
            flex: 1;
        }
        
        .mission-image {
            flex: 1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .mission-image img {
            width: 100%;
            height: auto;
            transition: transform 0.5s ease;
        }
        
        .mission-image:hover img {
            transform: scale(1.05);
        }
        
        .values-section {
            padding: 100px 0;
            background-color: #fff;
        }
        
        .value-card {
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
            background: white;
        }
        
        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .value-icon {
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
        
        .team-section {
            padding: 100px 0;
            background-color: #f9f9f9;
        }
        
        .team-member {
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: white;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .team-member:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .team-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            border: 5px solid var(--primary);
        }
        
        .timeline-section {
            padding: 100px 0;
            background-color: #fff;
        }
        
        .timeline {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .timeline::after {
            content: '';
            position: absolute;
            width: 6px;
            background-color: var(--primary);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -3px;
        }
        
        .timeline-item {
            padding: 10px 40px;
            position: relative;
            width: 50%;
            box-sizing: border-box;
        }
        
        .timeline-item:nth-child(odd) {
            left: 0;
        }
        
        .timeline-item:nth-child(even) {
            left: 50%;
        }
        
        .timeline-content {
            padding: 20px 30px;
            background-color: white;
            position: relative;
            border-radius: 6px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            width: 25px;
            height: 25px;
            background-color: white;
            border: 4px solid var(--primary);
            top: 15px;
            border-radius: 50%;
            z-index: 1;
        }
        
        .timeline-item:nth-child(odd)::after {
            right: -13px;
        }
        
        .timeline-item:nth-child(even)::after {
            left: -13px;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
            padding-bottom: 20px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--accent);
        }
        
        .counter-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }
        
        .counter-item {
            text-align: center;
            padding: 20px;
        }
        
        .counter-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        @media screen and (max-width: 768px) {
            .mission-content {
                flex-direction: column;
            }
            
            .timeline::after {
                left: 31px;
            }
            
            .timeline-item {
                width: 100%;
                padding-left: 70px;
                padding-right: 25px;
            }
            
            .timeline-item:nth-child(even) {
                left: 0;
            }
            
            .timeline-item:nth-child(odd)::after,
            .timeline-item:nth-child(even)::after {
                left: 18px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="about-hero" style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?= BASE_URL ?>images/background4.jpg');">
        <div class="container">
            <h1>Rreth Nesh</h1>
            <p class="lead">Pionierë në teknologjinë e ndriçimit solar në Shqipëri</p>
        </div>
    </section>

    <section class="mission-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-title">Misioni dhe Vizioni Ynë</h2>
                </div>
            </div>
            
            <div class="mission-content">
                <div class="mission-text">
                    <h3>Misioni ynë</h3>
                    <p>Misioni ynë është të transformojmë mënyrën si komunitetet ndriçohen gjatë natës, duke ofruar zgjidhje të qëndrueshme dhe ekonomike të bazuara në energjinë diellore. Ne synojmë të reduktojmë ndjeshëm ndotjen dhe konsumin e energjisë duke përdorur teknologjinë më të avancuar në fushën e ndriçimit solar.</p>
                    
                    <h3 class="mt-5">Vizioni ynë</h3>
                    <p>Vizioni ynë është të bëhemi lider në tregun e ndriçimit solar në rajon, duke ofruar produkte dhe shërbime cilësore që ndryshojnë jetën e njerëzve dhe kontribuojnë në mbrojtjen e mjedisit. Ne duam që çdo rrugë në Shqipëri të ndriçohet me energji të pastër dhe të ripërtëritshme.</p>
                    
                    <div class="mt-5">
                        <a href="contact.php" class="btn btn-custom btn-lg">Na Kontaktoni</a>
                    </div>
                </div>
                
                <div class="mission-image">
                    <img src="<?= BASE_URL ?>images/background.jpg" alt="Sistemi i ndriçimit solar">
                </div>
            </div>
        </div>
    </section>

    <section class="counter-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="counter-item">
                        <div class="counter-number" data-count="250">0</div>
                        <div class="counter-label">Projekte të Përfunduara</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="counter-item">
                        <div class="counter-number" data-count="1200">0</div>
                        <div class="counter-label">Sisteme të Instaluara</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="counter-item">
                        <div class="counter-number" data-count="15">0</div>
                        <div class="counter-label">Vite Përvojë</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="counter-item">
                        <div class="counter-number" data-count="98">0</div>
                        <div class="counter-label">Klientë të Kënaqur</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="values-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-title">Vlerat Tona Themelore</h2>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3>Qëndrueshmëria</h3>
                        <p>Ne besojmë në fuqinë e energjisë së pastër dhe në ndikimin pozitiv që ajo ka në mjedis. Çdo produkt që ofrojmë është i dizajnuar për të minimizuar ndikimin në mjedis.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h3>Innovacion</h3>
                        <p>Rrjedhimisht ndjekim zhvillimet në fushën e teknologjisë solare dhe përdorim zgjidhjet më të avancuara për të ofruar produkte me efikasitet maksimal.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3>Besueshmëria</h3>
                        <p>Produktet tona janë të dizajnuara për të qëndruar në kushtet më të vështira dhe ofrojnë performancë të pandërprerë për vite me radhë.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="team-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-title">Ekipi Jonë</h2>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-md-4 mb-4">
                    <div class="team-member">
                        <img src="images/EsmeraldSuparaku.jpg" alt="Esmerald Suparaku" class="team-photo">
                        <h3>Esmerald Suparaku</h3>
                        <p>Inxhinier Elektronike</p>
                        <p>Inxhinier i Elektronike me më shumë se 15 vjet përvojë në sistemet solare, robotike dhe IoT.</p>
                        <div class="mt-3">
                            <a href="tel:+355692710558" class="btn btn-sm btn-outline-primary"><i class="fab fa-phone"></i></a>
                            <a href="mailto:elektroniksuparaku@gmail.com" class="btn btn-sm btn-outline-primary"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="team-member">
                        <img src="images/SilvanaKasemi.jpg" alt="Silvana Kasemi" class="team-photo">
                        <h3>Silvana Kasemi</h3>
                        <p>Krijuese e projektit</p>
                        <p>Pjesë e ekipit të Klubit të Robotikës.</p>
                        <div class="mt-3">
                                                        <a href="mailto:silvanakasemi@gmail.com" class="btn btn-sm btn-outline-primary"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="team-member">
                        <img src="images/JuljanKasapi.jpg" alt="Juljan Kasapi" class="team-photo">
                        <h3>Juljan Kasapi</h3>
                        <p>Menaxher Projekti</p>
                        <p>Ekspert në tregjet e energjisë së ripërtëritshme dhe zhvillime të qëndrueshme.</p>
                        <div class="mt-3">
                            <a href="https://al.linkedin.com/in/juljankasapi" class="btn btn-sm btn-outline-primary"><i class="fab fa-linkedin"></i></a>
                            <a href="mailto:juljan.kasapi@gmail.com" class="btn btn-sm btn-outline-primary"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="timeline-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-title">Rruga Jonë</h2>
                </div>
            </div>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>2008 - Themelohet Kompania</h3>
                        <p>U themeluam si një startup i vogël me qëllimin e transformimit të tregut të energjisë në Shqipëri.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>2010 - Projekti i Parë i Madh</h3>
                        <p>Realizuam projektin e parë të ndriçimit solar për një komunë rurale në Shqipërinë e Veriut.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>2014 - Zgjerimi në Tregun Rajonal</h3>
                        <p>Filluam operacionet tona në Kosovë dhe Maqedoninë e Veriut, duke sjellë zgjidhjet tona në rajon.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>2018 - Partneritet me Kompani Ndërkombëtare</h3>
                        <p>Bëhemi partner zyrtar i disa kompanive gjermane të paneleve solare, duke përmirësuar ofertën tonë.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>2023 - Platforma Online</h3>
                        <p>Hapja e platformës sonë online për të lehtësuar blerjet dhe ndarjen e informacionit me klientët.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="counter-section">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto text-center">
                    <h2 class="mb-4">Gati për të filluar projektin tuaj të ndriçimit solar?</h2>
                    <p class="lead mb-4">Na kontaktoni sot për një konsultim falas dhe një plan personalizuar për nevojat tuaja.</p>
                    <a href="contact.php" class="btn btn-light btn-lg">Kërko Një Konsultim</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Shtoni në fund të about.php para fundit -->
<section class="testimonials py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Dëshmi nga Partnerët Tanë</h2>
                <p class="lead">Çfarë thonë bashkitë me të cilat kemi bashkëpunuar</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="testimonial-card p-4">
                    <div class="quote mb-3">
                        <i class="fas fa-quote-left fa-2x text-primary"></i>
                    </div>
                    <p class="mb-4">"Implementimi i sistemeve të ndriçimit solar nga <?= SITE_NAME ?> ka transformuar qendrën e qytetit tonë. Kursimet janë të dukshme dhe banorët janë shumë të kënaqur me cilësinë e ndriçimit."</p>
                    <div class="author d-flex align-items-center">
                        <img src="<?= BASE_URL ?>images/GledianLlatja.jpg" alt="Kryetari i Elbasanit" class="rounded-circle me-3" width="60">
                        <div>
                            <h5 class="mb-0">Gledian Llatja</h5>
                            <p class="mb-0"><small>Kryetar i Bashkisë së Elbasanit</small></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="testimonial-card p-4">
                    <div class="quote mb-3">
                        <i class="fas fa-quote-left fa-2x text-primary"></i>
                    </div>
                    <p class="mb-4">"Projekti në Shkodër ishte një sukses i madh. Sistemet e ndriçimit solar funksionojnë shkëlqyeshëm dhe kanë bërë që shkolla jonë të bëhet një model për qëndrueshmërinë."</p>
                    <div class="author d-flex align-items-center">
                        <img src="<?= BASE_URL ?>images/BenetBeci.jpg" alt="Drejtori i Shkollës" class="rounded-circle me-3" width="60">
                        <div>
                            <h5 class="mb-0">Benet Beci</h5>
                            <p class="mb-0"><small>Kryetar i Bashkisë së Shkodër</small></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="testimonial-card p-4">
                    <div class="quote mb-3">
                        <i class="fas fa-quote-left fa-2x text-primary"></i>
                    </div>
                    <p class="mb-4">"Bashkëpunimi me <?= SITE_NAME ?> për projektin e ndriçimit në Parkun e Madh ka qenë jashtëzakonisht profesional. Sistemet janë me cilësi të lartë dhe kanë kaluar pritshmëritë tona."</p>
                    <div class="author d-flex align-items-center">
                        <img src="<?= BASE_URL ?>images/AnuelaRistani.jpg" alt="Zv. Kryetari i Tiranës" class="rounded-circle me-3" width="60">
                        <div>
                            <h5 class="mb-0">Anuela Ristani</h5>
                            <p class="mb-0"><small>Nënkryetarja e Bashkisë së Tiranë</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Animimi i numrave të counters
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.counter-number');
            const speed = 200;
            
            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute('data-count');
                    const count = +counter.innerText;
                    
                    const increment = target / speed;
                    
                    if (count < target) {
                        counter.innerText = Math.ceil(count + increment);
                        setTimeout(updateCount, 1);
                    } else {
                        counter.innerText = target;
                    }
                };
                
                updateCount();
            });
        });
    </script>
</body>
</html>