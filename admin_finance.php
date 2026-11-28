<?php
// admin_finance.php
require_once 'config.php';
require_once 'db.php';
require_once 'helpers.php';

// Kontrollo statusin e sesionit
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kontrollo nëse është admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Marrja e parametrave të kërkimit
$search = $_GET['search'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$city = $_GET['city'] ?? '';

// Krijimi i kushteve të filtrave
$conditions = [];
$params = [];

if (!empty($search)) {
    $conditions[] = "(u.fullname LIKE ? OR p.name LIKE ? OR pr.title LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($start_date)) {
    $conditions[] = "o.created_at >= ?";
    $params[] = $start_date;
}

if (!empty($end_date)) {
    $conditions[] = "o.created_at <= ?";
    $params[] = $end_date . ' 23:59:59';
}

if (!empty($min_price) && is_numeric($min_price)) {
    $conditions[] = "o.total_price >= ?";
    $params[] = $min_price;
}

if (!empty($max_price) && is_numeric($max_price)) {
    $conditions[] = "o.total_price <= ?";
    $params[] = $max_price;
}

if (!empty($city)) {
    $conditions[] = "o.city = ?";
    $params[] = $city;
}

$where_clause = empty($conditions) ? '' : 'WHERE ' . implode(' AND ', $conditions);

// Merr të dhënat e filtruara
$report_data = db_fetch_all("
    SELECT 
        o.id AS order_id,
        o.created_at,
        o.total_price,
        o.city,
        u.fullname AS customer_name,
        u.email AS customer_email,
        u.phone AS customer_phone,
        p.name AS product_name,
        oi.quantity,
        oi.price AS unit_price,
        pr.title AS project_title
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    LEFT JOIN projects pr ON p.id = pr.id
    $where_clause
    ORDER BY o.created_at DESC
", $params);

// Merr listën e qyteteve për filter
$cities = db_fetch_all("SELECT DISTINCT city FROM orders");

// Përcakto llojin e diagramit
$chart_type = $_GET['chart_type'] ?? 'city';
$chart_titles = [
    'city' => 'Qytetit',
    'product' => 'Produkteve',
    'project' => 'Projekteve',
    'user' => 'Perdoruesve'
];
$chart_title = $chart_titles[$chart_type] ?? 'Qytetit';

$page_title = "Raportet Financiare";
include_once 'includes/header.php';
?>

<div class="container py-5">
    <h1 class="mb-4">Raportet Financiare</h1>
    
    <!-- Forma e Kërkimit të Avancuar -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Kërkim i Avancuar</h3>
        </div>
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Kërko (Emër, Produkt, Projekt):</label>
                    <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>">
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Nga data:</label>
                    <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>">
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Deri me datën:</label>
                    <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Qyteti:</label>
                    <select name="city" class="form-select">
                        <option value="">Të gjitha</option>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?= $c['city'] ?>" <?= $city === $c['city'] ? 'selected' : '' ?>>
                                <?= $c['city'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-1">
                    <label class="form-label">Min €:</label>
                    <input type="number" name="min_price" class="form-control" value="<?= $min_price ?>">
                </div>
                
                <div class="col-md-1">
                    <label class="form-label">Max €:</label>
                    <input type="number" name="max_price" class="form-control" value="<?= $max_price ?>">
                </div>
                
                <div class="col-md-12 text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Kërko
                    </button>
                    <a href="admin_finance.php" class="btn btn-secondary">Reset</a>
                    
                    <!-- Butoni për eksport në Excel -->
                    <button type="button" class="btn btn-success" onclick="exportToExcel()">
                        <i class="fas fa-file-excel me-1"></i> Eksporto në Excel
                    </button>
                    
                    <!-- Butoni për printim -->
                    <button type="button" class="btn btn-info" onclick="window.print()">
                        <i class="fas fa-print me-1"></i> Printo Raportin
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistikat -->
    <div class="row mb-4">
        <?php
        $total_sales = array_sum(array_column($report_data, 'total_price'));
        $total_orders = count($report_data);
        $total_products = array_sum(array_column($report_data, 'quantity'));
        ?>
        
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Shitjet Totale</h5>
                    <h2><?= number_format($total_sales, 2) ?> €</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Porositë</h5>
                    <h2><?= $total_orders ?></h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Produkte të Shitura</h5>
                    <h2><?= $total_products ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Seksionet paralel -->
    <div class="row mb-4">
        <!-- Shpërndarja e Shitjeve -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5>Shpërndarja e Shitjeve sipas <?= $chart_title ?></h5>
                    <div>
                        <select id="chart-type" class="form-select form-select-sm" onchange="updateChartType(this.value)">
                            <option value="city" <?= $chart_type === 'city' ? 'selected' : '' ?>>Sipas Qytetit</option>
                            <option value="product" <?= $chart_type === 'product' ? 'selected' : '' ?>>Sipas Produkteve</option>
                            <option value="project" <?= $chart_type === 'project' ? 'selected' : '' ?>>Sipas Projekteve</option>
                            <option value="user" <?= $chart_type === 'user' ? 'selected' : '' ?>>Sipas Perdoruesve</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="250"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Top 5 Produktet Më Të Shitura -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5>Top 5 Produktet Më Të Shitura</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php
                        // Merr 5 produktet më të shitura
                        $top_products = db_fetch_all("
                            SELECT p.id, p.name, p.image, p.total_price, SUM(oi.quantity) AS total_sold
                            FROM products p
                            JOIN order_items oi ON p.id = oi.product_id
                            GROUP BY p.id
                            ORDER BY total_sold DESC
                            LIMIT 5
                        ");
                        
                        if (empty($top_products)): ?>
                            <div class="col-12 text-center py-4">
                                <p class="text-muted">Nuk ka produkte të shitura akoma</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($top_products as $product): ?>
                                <div class="col-12 mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <img src="<?= BASE_URL ?>uploads/<?= $product['image'] ?>" 
                                                 alt="<?= htmlspecialchars($product['name']) ?>" 
                                                 class="img-thumbnail" 
                                                 style="width: 80px; height: 80px; object-fit: cover">
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1"><?= htmlspecialchars($product['name']) ?></h6>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-success fw-bold">
                                                    <?= number_format($product['total_price'], 2) ?> €
                                                </span>
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-shopping-cart me-1"></i> <?= $product['total_sold'] ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabela e Raportit -->
    <div class="card">
        <div class="card-header bg-light">
            <h3 class="mb-0">Raporti i Detajuar</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID Porosie</th>
                            <th>Data</th>
                            <th>Klienti</th>
                            <th>Qyteti</th>
                            <th>Produkti</th>
                            <th>Sasia</th>
                            <th>Çmimi Njësi</th>
                            <th>Totali</th>
                            <th>Projekti</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($report_data as $row): ?>
                        <tr>
                            <td><?= $row['order_id'] ?></td>
                            <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                            <td><?= $row['customer_name'] ?></td>
                            <td><?= $row['city'] ?></td>
                            <td><?= $row['product_name'] ?></td>
                            <td><?= $row['quantity'] ?></td>
                            <td><?= number_format($row['unit_price'], 2) ?> €</td>
                            <td><?= number_format($row['total_price'], 2) ?> €</td>
                            <td><?= $row['project_title'] ?? 'N/A' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bibliotekat për diagramet dhe eksportin -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
    // Funksioni për eksport në Excel
    function exportToExcel() {
        // Krijo një libër pune Excel
        const wb = XLSX.utils.book_new();
        
        // Krijo një fletë të re
        const ws_data = [
            ['ID Porosie', 'Data', 'Klienti', 'Qyteti', 'Produkti', 'Sasia', 'Çmimi Njësi', 'Totali', 'Projekti']
        ];
        
        // Shto të dhënat nga tabela
        document.querySelectorAll('table tbody tr').forEach(row => {
            const rowData = [];
            row.querySelectorAll('td').forEach(cell => {
                rowData.push(cell.innerText);
            });
            ws_data.push(rowData);
        });
        
        const ws = XLSX.utils.aoa_to_sheet(ws_data);
        
        // Shto fletën në libër
        XLSX.utils.book_append_sheet(wb, ws, "Raporti");
        
        // Eksporto skedarin
        XLSX.writeFile(wb, "raporti_financiar.xlsx");
    }

    // Funksioni për ndryshimin e llojit të diagramit
    function updateChartType(chartType) {
        // Rifresko faqen me parametrin e ri
        const url = new URL(window.location.href);
        url.searchParams.set('chart_type', chartType);
        window.location.href = url.toString();
    }

    // Përgatitja e të dhënave për diagramin bazuar në llojin e zgjedhur
    const chartType = '<?= $chart_type ?>';
    let chartData = {};
    
    switch (chartType) {
        case 'city':
            <?php
            $cityData = [];
            foreach ($report_data as $row) {
                $city = $row['city'] ?: 'Pa qytet';
                if (!isset($cityData[$city])) {
                    $cityData[$city] = 0;
                }
                $cityData[$city] += $row['total_price'];
            }
            ?>
            chartData = {
                labels: <?= json_encode(array_keys($cityData)) ?>,
                values: <?= json_encode(array_values($cityData)) ?>,
                title: 'Qytetit'
            };
            break;
            
        case 'product':
            <?php
            $productData = [];
            foreach ($report_data as $row) {
                $product = $row['product_name'] ?: 'Produkt i panjohur';
                if (!isset($productData[$product])) {
                    $productData[$product] = 0;
                }
                $productData[$product] += $row['unit_price'] * $row['quantity'];
            }
            ?>
            chartData = {
                labels: <?= json_encode(array_keys($productData)) ?>,
                values: <?= json_encode(array_values($productData)) ?>,
                title: 'Produkteve'
            };
            break;
            
        case 'project':
            <?php
            $projectData = [];
            foreach ($report_data as $row) {
                $project = $row['project_title'] ?: 'Projekt i panjohur';
                if (!isset($projectData[$project])) {
                    $projectData[$project] = 0;
                }
                $projectData[$project] += $row['unit_price'] * $row['quantity'];
            }
            ?>
            chartData = {
                labels: <?= json_encode(array_keys($projectData)) ?>,
                values: <?= json_encode(array_values($projectData)) ?>,
                title: 'Projekteve'
            };
            break;
            
        case 'user':
            <?php
            $userData = [];
            foreach ($report_data as $row) {
                $user = $row['customer_name'] ?: 'Klient i panjohur';
                if (!isset($userData[$user])) {
                    $userData[$user] = 0;
                }
                $userData[$user] += $row['total_price'];
            }
            ?>
            chartData = {
                labels: <?= json_encode(array_keys($userData)) ?>,
                values: <?= json_encode(array_values($userData)) ?>,
                title: 'Perdoruesve'
            };
            break;
    }

    // Diagrami për shpërndarjen e shitjeve
    const salesChart = new Chart(
        document.getElementById('salesChart'),
        {
            type: 'pie',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: `Shitjet sipas ${chartData.title}`,
                    data: chartData.values,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)',
                        'rgba(199, 199, 199, 0.7)',
                        'rgba(83, 102, 255, 0.7)',
                        'rgba(40, 159, 64, 0.7)'
                    ]
                }]
            }
        }
    );
</script>

<?php
require_once 'includes/footer.php';