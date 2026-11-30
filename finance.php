<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kërkesë për Bashkëpunim - Sistemi i Ndriçimit Rrugor Inteligjent</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/favicon-192.png">
    <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css">
    <style>
        :root {
            --primary: #1a73e8;
            --secondary: #0d47a1;
            --accent: #00c853;
            --dark: #212529;
            --light: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            background-color: #f9fbfd;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><polygon fill="rgba(255,255,255,0.05)" points="0,100 100,0 100,100"/></svg>');
            background-size: cover;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            overflow: hidden;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .feature-icon {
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
        
        .cost-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        
        .cost-table th, .cost-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        
        .cost-table th {
            background-color: var(--primary);
            color: white;
        }
        
        .cost-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        
        .cost-table tr:hover {
            background-color: #e9ecef;
        }
        
        .collab-form {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 40px;
        }
        
        .btn-custom {
            background: var(--accent);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
        }
        
        .btn-custom:hover {
            background: #009624;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,200,83,0.3);
        }
        
        .benefit-list {
            list-style-type: none;
            padding-left: 0;
        }
        
        .benefit-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .benefit-list li:last-child {
            border-bottom: none;
        }
        
        .benefit-list li i {
            color: var(--accent);
            margin-right: 10px;
        }
        
        @media screen and (max-width: 768px) {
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
        
        .component-card {
            text-align: center;
            padding: 30px 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
            background: white;
        }
        
        .component-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .component-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Hero Seksioni -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right">
                    <h1 class="display-3 fw-bold mb-4">Sistemi Inteligjent i Ndriçimit Rrugor me LED dhe Panele Diellore</h1>
                    <p class="lead mb-5">Një zgjidhje revolucionare për ndriçim të qëndrueshëm dhe efikas në rrugët e qyteteve dhe fshatrave</p>
                    <a href="#collab-form" class="btn btn-light btn-lg px-5 py-3 fw-bold">Kërko Bashkëpunim</a>
                </div>
                <div class="col-lg-4 text-center" data-aos="fade-left">
                    <img src="images/finance1.jpg" alt="Sistemi i Ndriçimit" class="img-fluid rounded-4 shadow" style="max-height: 300px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Karakteristikat Kryesore -->
    <section class="py-5">
        <div class="container py-5">
            <h2 class="section-title">Karakteristikat Kryesore</h2>
            <div class="row g-4">
                <div class="col-md-6" data-aos="fade-up">
                    <div class="feature-card p-5 h-100">
                        <div class="feature-icon">
                            <i class="fas fa-solar-panel"></i>
                        </div>
                        <h3 class="text-center mb-3">Furnizimi me energji nga panele diellore</h3>
                        <p>Çdo shtyllë ndriçimi ka një panel diellor të integruar që mbledh energjinë gjatë ditës dhe e ruan atë në bateri të integruara. Përdorimi i baterive me efikasitet të lartë (LiFePO4) për ruajtjen e energjisë për përdorim gjatë natës.</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card p-5 h-100">
                        <div class="feature-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <h3 class="text-center mb-3">Sistem inteligjent për ndezje dhe fikje automatike</h3>
                        <p><strong>Sensorë të dritës (LDR)</strong> për të ndezur dritat kur bie errësira dhe për t'i fikur në mëngjes. <strong>Sensorë lëvizjeje (PIR ose radar)</strong> për të rritur ndriçimin kur zbulohet prania e njerëzve ose automjeteve dhe për ta ulur atë kur rruga është bosh (kursim energjie).</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Komponentët Kryesorë -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <h2 class="section-title">Komponentët Kryesorë të Sistemit</h2>
            <div class="row g-4">
                <div class="col-md-3" data-aos="fade-up">
                    <div class="component-card">
                        <div class="component-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>LED me efikasitet të lartë</h4>
                        <p>Për konsum të ulët dhe ndriçim të fuqishëm</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="component-card">
                        <div class="component-icon">
                            <i class="fas fa-sun"></i>
                        </div>
                        <h4>Panele diellore monokristaline</h4>
                        <p>Për mbledhje maksimale të energjisë</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="component-card">
                        <div class="component-icon">
                            <i class="fas fa-battery-full"></i>
                        </div>
                        <h4>Bateri të qëndrueshme</h4>
                        <p>Me jetëgjatësi të lartë (LiFePO4)</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="component-card">
                        <div class="component-icon">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <h4>Mikrokontrollues</h4>
                        <p>(Arduino, ESP32 ose Raspberry Pi) për menaxhim inteligjent</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Përfitimet -->
    <section class="py-5">
        <div class="container py-5">
            <h2 class="section-title">Përfitimet e Projektit</h2>
            <div class="row">
                <div class="col-lg-6" data-aos="fade-right">
                    <img src="images/finance.jpg" alt="Përfitimet" class="img-fluid rounded-4 shadow">
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <ul class="benefit-list mt-4 mt-lg-0">
                        <li>
                            <i class="fas fa-check-circle fa-2x"></i>
                            <div>
                                <h4>Kursim energjie</h4>
                                <p>Eliminon nevojën për rrjet elektrik dhe optimizon konsumin përmes sensorëve inteligjentë.</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle fa-2x"></i>
                            <div>
                                <h4>Ekologjik</h4>
                                <p>Funksionon me energji diellore, duke reduktuar ndotjen e karbonit.</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle fa-2x"></i>
                            <div>
                                <h4>Jetëgjatësi më e madhe</h4>
                                <p>LED dhe panelet diellore kanë një jetëgjatësi më të gjatë sesa ndriçimi tradicional.</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle fa-2x"></i>
                            <div>
                                <h4>Mirëmbajtje e ulët</h4>
                                <p>Me monitorim inteligjent dhe bateri të qëndrueshme, kërkon më pak ndërhyrje manuale.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Skema e Funksionimit -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <h2 class="section-title">Skema e Funksionimit të Sistemit</h2>
            <div class="timeline">
                <div class="timeline-item" data-aos="fade-right">
                    <div class="timeline-content">
                        <h4><i class="fas fa-sun me-2"></i> Gjatë ditës</h4>
                        <p>Panelet diellore mbledhin energji dhe e ruajnë atë në bateri. Regulatori MPPT siguron që bateria të mos ngarkohet më shumë se kapaciteti i saj.</p>
                    </div>
                </div>
                <div class="timeline-item" data-aos="fade-left">
                    <div class="timeline-content">
                        <h4><i class="fas fa-sunset me-2"></i> Në perëndim të diellit</h4>
                        <p>Sensori i dritës detekton uljen e ndriçimit natyror dhe aktivizon dritat LED.</p>
                    </div>
                </div>
                <div class="timeline-item" data-aos="fade-right">
                    <div class="timeline-content">
                        <h4><i class="fas fa-moon me-2"></i> Gjatë natës</h4>
                        <p>Sensori i lëvizjes aktivizohet kur një makinë ose këmbësor afrohet, duke rritur fuqinë e ndriçimit. Nëse nuk ka lëvizje për disa sekonda/minuta, dritat ulen në një nivel më ekonomik.</p>
                    </div>
                </div>
                <div class="timeline-item" data-aos="fade-left">
                    <div class="timeline-content">
                        <h4><i class="fas fa-sunrise me-2"></i> Në agim</h4>
                        <p>Sensori i dritës detekton rritjen e ndriçimit natyror dhe fik automatikisht dritat LED. Sistemi rifillon ciklin duke karikuar bateritë për përdorimin e ardhshëm.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kosto e Parashikuar -->
    <section class="py-5">
        <div class="container py-5">
            <h2 class="section-title">Kosto e Parashikuar për Njësi</h2>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <table class="cost-table" data-aos="zoom-in">
                        <thead>
                            <tr>
                                <th>Pajisja</th>
                                <th>Kosto (€)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Panel diellor 150W</td>
                                <td>200</td>
                            </tr>
                            <tr>
                                <td>Dritë LED 50W</td>
                                <td>100</td>
                            </tr>
                            <tr>
                                <td>Bateri LiFePO4 12V</td>
                                <td>300</td>
                            </tr>
                            <tr>
                                <td>Sensor dritës dhe lëvizjeje</td>
                                <td>50</td>
                            </tr>
                            <tr>
                                <td>Mikrokontrollues (ESP32/Arduino)</td>
                                <td>50</td>
                            </tr>
                            <tr>
                                <td>Struktura mbajtëse + instalimi</td>
                                <td>200</td>
                            </tr>
                            <tr class="fw-bold">
                                <td>Totali për një shtyllë</td>
                                <td>900 €</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="text-center mt-5" data-aos="fade-up">
                        <p class="lead fw-bold">"Ky sistem i ndriçimit rrugor është një zgjidhje inovative dhe efiçiente, që kombinon teknologjinë diellore me inteligjencën artificiale, për të garantuar një ndriçim të sigurt dhe ekonomik në rrugët urbane dhe rurale."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Forma për Bashkëpunim -->
    <section id="collab-form" class="py-5 bg-light">
        <div class="container py-5">
            <h2 class="section-title">Kërko Bashkëpunim</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="collab-form" data-aos="flip-up">
                        <h3 class="text-center mb-4">Jeni të interesuar për këtë projekt?</h3>
                        <p class="text-center mb-5">Plotësoni formën më poshtë dhe ne do t'ju kontaktojmë për detajet e bashkëpunimit.</p>
                        
                        <form>
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label for="name" class="form-label">Emri i plotë</label>
                                    <input type="text" class="form-control form-control-lg" id="name" placeholder="Shenoni emrin tuaj të plotë">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control form-control-lg" id="email" placeholder="shembull@email.com">
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label for="phone" class="form-label">Telefoni</label>
                                    <input type="tel" class="form-control form-control-lg" id="phone" placeholder="+355 67 123 4567">
                                </div>
                                <div class="col-md-6">
                                    <label for="organization" class="form-label">Organizata/Komuna</label>
                                    <input type="text" class="form-control form-control-lg" id="organization" placeholder="Emri i organizatës/komunës">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="message" class="form-label">Mesazhi</label>
                                <textarea class="form-control form-control-lg" id="message" rows="4" placeholder="Përshkruani interesin tuaj për bashkëpunim..."></textarea>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="btn-custom">Dërgo kërkesën</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-5 bg-dark text-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h3 class="mb-4">Sistemi Inteligjent i Ndriçimit Rrugor</h3>
                    <p>Zgjidhje inovative për ndriçim të qëndrueshëm dhe efikas në rrugët e qyteteve dhe fshatrave.</p>
                </div>
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h3 class="mb-4">Kontakt</h3>
                    <p><i class="fas fa-envelope me-2"></i> elektroniksuparaku@gmail.com</p>
                    <p><i class="fas fa-phone me-2"></i> +355 69 271 0558</p>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Rr. ZOGU 1, ELBASAN, Shqiperi</p>
                </div>
                <div class="col-lg-4">
                    <h3 class="mb-4">Ndiqni ne</h3>
                    <div class="d-flex gap-3">
                        <a href="https://www.facebook.com/shkolleprofesionale/?locale=sq_AL" class="text-white fs-4"><i class="fab fa-facebook"></i></a>
                        <a href="https://x.com/shkollasceka?lang=en" class="text-white fs-4"><i class="fab fa-twitter"></i></a>
                        <a href="https://al.linkedin.com/company/shkollasceka" class="text-white fs-4"><i class="fab fa-linkedin"></i></a>
                        <a href="https://www.instagram.com/shkollaprofesionale.elbasan" class="text-white fs-4"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-5">
            <div class="text-center">
                <p>&copy; 2025 Sistemi i Ndriçimit Rrugor Inteligjent. Të gjitha të drejtat e rezervuara.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        // Inicializimi i animacioneve
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-in-out'
        });
        
        // Butoni për të kthyer në krye
        const scrollToTopBtn = document.createElement('button');
        scrollToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
        scrollToTopBtn.classList.add('btn', 'btn-primary', 'btn-lg', 'rounded-circle', 'p-3', 'position-fixed', 'bottom-0', 'end-0', 'm-3');
        scrollToTopBtn.style.zIndex = '1000';
        scrollToTopBtn.onclick = () => window.scrollTo({top: 0, behavior: 'smooth'});
        document.body.appendChild(scrollToTopBtn);
        
        // Shfaqja e butonit kur lëvizim poshtë
        window.addEventListener('scroll', () => {
            if (window.scrollY > 500) {
                scrollToTopBtn.style.opacity = '1';
                scrollToTopBtn.style.visibility = 'visible';
            } else {
                scrollToTopBtn.style.opacity = '0';
                scrollToTopBtn.style.visibility = 'hidden';
            }
        });
    </script>
</body>
</html>
