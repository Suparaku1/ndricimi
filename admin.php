<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';

// Merr të gjithë përdoruesit
$users = db_fetch_all("SELECT * FROM users");

// Merr të gjitha porositë
$orders = db_fetch_all("SELECT o.*, u.fullname AS user_name 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        ORDER BY o.created_at DESC");
?>

<div class="container py-5">
    <h1 class="mb-4">Paneli i Administratorit</h1>
    
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h2>Përdoruesit</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Emri</th>
                            <th>Email</th>
                            <th>Roli</th>
                            <th>Veprimet</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><?= htmlspecialchars($user['fullname']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= $user['role'] ?></td>
                                <td>
                                    <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-primary">Edito</a>
                                    <a href="delete_user.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('A jeni i sigurt?')">Fshi</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h2>Porositë</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Klienti</th>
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
                                <td><?= htmlspecialchars($order['user_name']) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                <td><?= number_format($order['total_price'], 2) ?> €</td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $order['status'] === 'delivered' ? 'success' : 
                                        ($order['status'] === 'shipped' ? 'info' : 
                                        ($order['status'] === 'processing' ? 'warning' : 'secondary')) ?>">
                                        <?= 
                                        $order['status'] === 'delivered' ? 'Dërguar' : 
                                        ($order['status'] === 'shipped' ? 'Në transport' : 
                                        ($order['status'] === 'processing' ? 'Në përpunim' : 'Në pritje')) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-primary">Shiko</a>
                                    <a href="update_order_status.php?id=<?= $order['id'] ?>&status=processing" class="btn btn-sm btn-warning">Në Përpunim</a>
                                    <a href="update_order_status.php?id=<?= $order['id'] ?>&status=shipped" class="btn btn-sm btn-info">Dërgo</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';