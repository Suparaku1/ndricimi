<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';

if (!defined('BASE_URL')) {
    die("Gabim: BASE_URL nuk është definuar!");
}

ob_start();
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?></title>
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
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
            background-color: #f5f7fa;
        }
        
        /* Header */
        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.25rem;
        }
        
        .navbar-nav .nav-link {
            color: var(--dark);
            font-weight: 500;
            padding: 8px 15px;
            transition: all 0.3s;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--primary);
        }
        
        .btn-custom {
            background: var(--accent);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 4px;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .btn-custom:hover {
            background: #009624;
            color: white;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1950&q=80') center/cover no-repeat;
            color: white;
            padding: 120px 0 100px;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        /* Product Card */
        .product-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
        }
        
        .product-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .product-body {
            padding: 20px;
        }
        
        .product-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin: 15px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--accent);
        }
        
        /* Footer */
        .footer {
            background: var(--dark);
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer h5 {
            font-weight: 600;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer h5:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--accent);
        }
        
        .footer-links a {
            color: #ddd;
            display: block;
            margin-bottom: 10px;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: var(--accent);
        }
        
        .copyright {
            border-top: 1px solid #444;
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
            font-size: 0.9rem;
            color: #aaa;
        }
        
        /* Product Details */
        .specs-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .specs-table th, 
        .specs-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .specs-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        .specs-table tr:last-child td {
            border-bottom: none;
        }
        
        .specs-table tr.total-row {
            background-color: #f0f7ff;
            font-weight: 700;
        }

        .card-header {
            background-color: #1a73e8;
            color: white;
        }

        .stat-card {
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .print-only {
            display: none;
        }

        @media print {
            .no-print {
                display: none;
            }
            .print-only {
                display: block;
            }
            body {
                background-color: white;
                font-size: 12pt;
            }
            .card {
                border: none;
                box-shadow: none;
            }
        
        /* Admin Panel */
        .admin-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .admin-card .card-header {
            background: var(--primary);
            color: white;
            padding: 15px 20px;
            font-weight: 600;
        }
        
        .admin-card .card-body {
            padding: 20px;
        }
        
        /* Stile për faqet e reja */
        .creator-info {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .creator-info h6 {
            font-size: 1.1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        
        .team-member {
            transition: transform 0.3s;
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .team-member:hover {
            transform: translateY(-5px);
        }
        
        .team-photo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 2.5rem;
            margin: 0 auto 15px;
        }
        
        .contact-info {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .about-content {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        /* Stilizim për ikonën e shportës */
        .cart-icon {
            position: relative;
            display: inline-block;
            margin-left: 15px;
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--accent);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
        }

         .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: none;
            padding: 10px 0;
        }
        
        .dropdown-item {
            padding: 8px 20px;
            transition: all 0.2s;
        }
        
        .dropdown-item:hover {
            background-color: #e9f7ef;
            color: var(--accent);
        }
        
        .dropdown-toggle::after {
            vertical-align: middle;
            margin-left: 5px;
        }
        
        .navbar-nav > li {
            margin: 0 5px;
        }

        /* projects.php stile */
        .project-stats {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            font-size: 0.9rem;
        }

        .project-stats span {
            color: #666;
        }

        .project-stats strong {
            color: #1a73e8;
        }

        .card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 12px;
             overflow: hidden;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .btn-custom {
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-custom:hover {
            background: linear-gradient(135deg, #0d47a1, #1a73e8);
            color: white;
            transform: scale(1.05);
        }

    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="<?= BASE_URL ?>images/logo.png" alt="Logo" height="40">
            Sistemi i Ndriçimit Solar
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>">Kryefaqa</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>projects.php">Projektet</a></li>
                
                <!-- Dropdown për Tender/Financim -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="tenderDropdown" role="button" data-bs-toggle="dropdown">
                        Kerkese per Tender
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="tenderDropdown">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>finance.php">Financim</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>government.php">Për Qeveritë</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>eu_funds.php">Fondet Europiane</a></li>
                    </ul>
                </li>
                
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>products.php">Produktet</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>about.php">Rreth Nesh</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>contact.php">Kontakto</a></li>
                
                <!-- Dropdown për Hyrje/Regjistrim -->
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['role'] === 'admin'): ?>
                        <!-- Dropdown për Admin Panel -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                                Admin Panel
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>admin_products.php">
                                    <i class="fas fa-plus-circle me-2"></i> Shto Produkt
                                </a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>add_monitor.php">
                                    <i class="fas fa-plus-circle me-2"></i> Shto Shtylle per Monitorim
                                </a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>admin.php">
                                    <i class="fas fa-tachometer-alt me-2"></i> Paneli Administratorit
                                </a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>admin_orders.php">
                                    <i class="fas fa-shopping-bag me-2"></i> Porositë
                                </a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>admin_finance.php">
                                    <i class="fas fa-chart-line me-2"></i> Financat
                                </a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>admin_messages.php">
                                    <i class="fas fa-envelope me-2"></i> Njoftimet
                                </a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>monitorimi.php">
                                    <i class="fas fa-envelope me-2"></i> Monitorimi
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>user.php">Llogaria Ime</a></li>
                    <?php endif; ?>
                    
                    <!-- Shporta e blerjeve -->
                    <li class="nav-item">
                        <a class="nav-link cart-icon" href="<?= BASE_URL ?>cart.php">
                            <i class="fas fa-shopping-cart"></i>
                            <?php
                            $cart_count = 0;
                            if (isset($_SESSION['user_id'])) {
                                $user_id = $_SESSION['user_id'];
                                $cart = db_fetch("SELECT * FROM carts WHERE user_id = ? ORDER BY created_at DESC LIMIT 1", [$user_id]);
                                if ($cart) {
                                    $result = db_fetch("SELECT SUM(quantity) AS total FROM cart_items WHERE cart_id = ?", [$cart['id']]);
                                    $cart_count = $result['total'] ?? 0;
                                }
                            }
                            ?>
                            <?php if ($cart_count > 0): ?>
                                <span class="cart-count"><?= $cart_count ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>logout.php">Çkyçu</a></li>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown">
                            Hyr
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="loginDropdown">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>login.php">Kyçu</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>register.php">Regjistrohu</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>regjistro_admin.php">Regjistrohu si Admin</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>