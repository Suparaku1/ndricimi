<?php
require_once 'config.php';
require_once 'db.php';
require_once 'helpers.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

// Fill session nëse nuk është filluar
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$order_id = intval($_GET['id']);

// Kontrollo lejet
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$user_id = $_SESSION['user_id'] ?? null;

if (!$is_admin) {
    // Kontrollo nëse përdoruesi ka leje për këtë faturë
    $order = db_fetch("SELECT user_id FROM orders WHERE id = ?", [$order_id]);
    if (!$order || $order['user_id'] != $user_id) {
        die("Nuk keni leje për të parë këtë faturë!");
    }
}

// Merr të dhënat e faturës (duke përdorur adresën nga tabela orders)
$order = db_fetch("
    SELECT o.*, u.fullname, u.email, u.phone
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = ?
", [$order_id]);

if (!$order) {
    die("Porosia nuk u gjet!");
}

// Merr artikujt e porosisë (përdorim vetëm emrin nga produktet, çmimin e marrim nga order_items)
$order_items = db_fetch_all("
    SELECT oi.*, p.name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
", [$order_id]);

// Llogarit totalet
$subtotal = 0;
foreach ($order_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax_rate = 0.20; // TVSH 20%
$tax = $subtotal * $tax_rate;
$total = $subtotal + $tax;

// Formatimi i numrave
$subtotal_formatted = number_format($subtotal, 2);
$tax_formatted = number_format($tax, 2);
$total_formatted = number_format($total, 2);

// Gjeneroni numrin unik të faturës
$invoice_number = 'INV-' . date('Ymd') . '-' . str_pad($order_id, 5, '0', STR_PAD_LEFT);

// Emri i kompanisë
$company_name = "Sistemi Inteligjent i Ndricimit";
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatura <?= $invoice_number ?></title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/favicon-192.png">
    <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            border-bottom: 2px solid #1a73e8;
            padding-bottom: 20px;
        }
        
        .company-info {
            flex: 1;
        }
        
        .company-logo {
            max-width: 150px;
        }
        
        .invoice-title {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: #1a73e8;
            margin-bottom: 10px;
        }
        
        .invoice-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
        
        .invoice-section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #1a73e8;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }
        
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .invoice-table th {
            background-color: #1a73e8;
            color: white;
            text-align: left;
            padding: 12px 15px;
        }
        
        .invoice-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        .invoice-table tr:last-child td {
            border-bottom: none;
        }
        
        .total-row {
            font-weight: 700;
            background-color: #f0f7ff;
        }
        
        .signature-area {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            width: 45%;
            padding: 15px;
            border-top: 1px solid #ccc;
            text-align: center;
        }
        
        .print-btn {
            display: block;
            width: 200px;
            margin: 30px auto;
            padding: 12px;
            background: #00c853;
            color: white;
            text-align: center;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .print-btn:hover {
            background: #009624;
        }
        
        @media print {
            .print-btn {
                display: none;
            }
            
            body {
                background-color: white;
            }
            
            .invoice-container {
                box-shadow: none;
                margin: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <div class="company-info">
                <img src="<?= BASE_URL ?>images/logo.png" alt="Logo" class="company-logo">
                <h1><?= $company_name ?></h1>
                <p>Rr. "Nena Tereze", Nr. 1<br>
                Tirane, Albania<br>
                Tel: +355 4X XXX XXXX<br>
                Email: info@ndricimi-solar.al</p>
            </div>
            
            <div>
                <div class="invoice-title">FATURË</div>
                <div class="text-end">
                    <p><strong>Nr. Fature:</strong> <?= $invoice_number ?></p>
                    <p><strong>Data:</strong> <?= date('d.m.Y') ?></p>
                    <p><strong>Kodi software:</strong> ac299gx807</p>
                </div>
            </div>
        </div>
        
        <div class="invoice-meta">
            <div>
                <h5>BLERËSI</h5>
                <p><strong>Emri:</strong> <?= htmlspecialchars($order['fullname']) ?></p>
                <p><strong>Adresa:</strong> <?= htmlspecialchars($order['address']) ?></p>
                <p><strong>Qyteti:</strong> <?= htmlspecialchars($order['city']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                <p><strong>Tel:</strong> <?= htmlspecialchars($order['phone']) ?></p>
            </div>
            
            <div>
                <h5>SHITËSI</h5>
                <p><strong>Emri:</strong> <?= $company_name ?></p>
                <p><strong>Adresa:</strong> Rr. "Nena Tereze", Nr. 1</p>
                <p><strong>Qyteti:</strong> Tirane</p>
                <p><strong>NIPT:</strong> L12345678A</p>
            </div>
        </div>
        
        <div class="invoice-section">
            <h5 class="section-title">DETAJET E POROSISË</h5>
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Nr</th>
                        <th>Përshkrimi i Artikullit</th>
                        <th>Njësia</th>
                        <th>Sasia</th>
                        <th>Çmimi (€)</th>
                        <th>Vlera pa TVSH (€)</th>
                        <th>TVSH 20% (€)</th>
                        <th>Vlera me TVSH (€)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td>Copë</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($item['price'], 2) ?></td>
                        <td><?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                        <td><?= number_format($item['price'] * $item['quantity'] * $tax_rate, 2) ?></td>
                        <td><?= number_format($item['price'] * $item['quantity'] * (1 + $tax_rate), 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <tr class="total-row">
                        <td colspan="5" class="text-end"><strong>TOTALI:</strong></td>
                        <td><strong><?= $subtotal_formatted ?></strong></td>
                        <td><strong><?= $tax_formatted ?></strong></td>
                        <td><strong><?= $total_formatted ?></strong></td>
                    </tr>
                </tbody>
            </table>
            
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Metoda e Pagesës:</strong> <?= $order['payment_method'] ?></p>
                    <p><strong>Data e Pagesës:</strong> <?= $order['order_date'] ?></p>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded">
                        <p><strong>Afati i Pagesës:</strong> <?= date('d.m.Y', strtotime('+15 days')) ?></p>
                        <p><strong>Monedha:</strong> EUR</p>
                        <p><strong>Kursi i Këmbimit:</strong> 120.50</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="signature-area">
            <div class="signature-box">
                <p>Për Shitësin</p>
                <p>(Emër, Mbiemër, Nënshkrim)</p>
            </div>
            
            <div class="signature-box">
                <p>Për Blerësin</p>
                <p>(Emër, Mbiemër, Nënshkrim)</p>
            </div>
        </div>
        
        <div class="mt-4 text-center">
            <p><strong>V.S.Monetare</strong></p>
            <p>Dedecor<br>52706</p>
            <p><strong>Fatura është e lëshuar elektronikisht dhe nuk kërkon vulë</strong></p>
        </div>
    </div>
    
    <div class="print-btn" onclick="window.print()">
        <i class="fas fa-print me-2"></i>Printo Faturën
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>