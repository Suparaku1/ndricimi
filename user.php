<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';

$user_id = $_SESSION['user_id'];

// Merr porositë e përdoruesit aktual
$orders = db_fetch_all("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC", [$user_id]);

// Merr detajet e përdoruesit
$user = db_fetch("SELECT * FROM users WHERE id = ?", [$user_id]);
?>

<div class="container py-5">
    <h1 class="mb-4">Llogaria Ime</h1>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h2>Detajet e Llogarisë</h2>
                </div>
                <div class="card-body">
                    <p><strong>Emri i Plotë:</strong> <?= htmlspecialchars($user['fullname']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                    <p><strong>Telefoni:</strong> <?= htmlspecialchars($user['phone']) ?></p>
                    <a href="edit_profile.php" class="btn btn-custom">Edito Profilin</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h2>Porositë e Mia</h2>
                </div>
                <div class="card-body">
                    <?php if (empty($orders)): ?>
                        <p>Nuk keni asnjë porosi.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Data</th>
                                        <th>Totali</th>
                                        <th>Statusi</th>
                                        <th>Veprimet</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><?= $order['id'] ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                            <td><?= number_format($order['total_price'], 2) ?> €</td>
                                            <td>
                                                <span class="badge bg-<?= 
                                                    $order['status'] === 'completed' ? 'success' : 
                                                    ($order['status'] === 'shipped' ? 'info' : 
                                                    ($order['status'] === 'processing' ? 'warning' : 'secondary')) ?>">
                                                    <?= 
                                                    $order['status'] === 'completed' ? 'Përfunduar' : 
                                                    ($order['status'] === 'shipped' ? 'Në transport' : 
                                                    ($order['status'] === 'processing' ? 'Në përpunim' : 'Në pritje')) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-primary">Shiko</a>
                                                <?php if ($order['status'] === 'completed'): ?>
                                                    <button class="btn btn-sm btn-info" onclick="printInvoice(<?= $order['id'] ?>)">
                                                        <i class="fas fa-print"></i> Fatura
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printInvoice(orderId) {
    window.open('<?= BASE_URL ?>invoice.php?id=' + orderId, '_blank');
}
</script>

<?php
require_once 'includes/footer.php';