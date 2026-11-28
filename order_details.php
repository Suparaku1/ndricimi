<?php
session_start();
require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$order_id = (int)$_GET['id'];
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Merr porosinë
$order = db_fetch("SELECT * FROM orders WHERE id = ?", [$order_id]);

if (!$order) {
    header('Location: index.php');
    exit;
}

// Kontrollo aksesin (admin ose përdoruesi që bëri porosinë)
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$is_owner = $user_id && ($order['user_id'] === $user_id);

if (!$is_admin && !$is_owner) {
    header('Location: index.php');
    exit;
}

// Merr artikujt e porosisë
$order_items = db_fetch_all("SELECT oi.*, p.name, p.image 
                             FROM order_items oi 
                             JOIN products p ON oi.product_id = p.id 
                             WHERE oi.order_id = ?", [$order_id]);

// Merr përdoruesin
$user = db_fetch("SELECT * FROM users WHERE id = ?", [$order['user_id']]);
?>

<div class="container py-5">
    <h1 class="mb-4">Detajet e Porosisë #<?= $order['id'] ?></h1>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h2>Detajet e Klientit</h2>
                </div>
                <div class="card-body">
                    <p><strong>Emri i Plotë:</strong> <?= htmlspecialchars($order['full_name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                    <p><strong>Telefoni:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                    <p><strong>Adresa:</strong> <?= htmlspecialchars($order['address']) ?></p>
                    <p><strong>Qyteti:</strong> <?= htmlspecialchars($order['city']) ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h2>Detajet e Porosisë</h2>
                </div>
                <div class="card-body">
                    <p><strong>ID e Porosisë:</strong> <?= $order['id'] ?></p>
                    <p><strong>Data e Porosisë:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                    <p><strong>Metoda e Pagesës:</strong> <?= $order['payment_method'] === 'card' ? 'Kartë Krediti' : 'Para në Dorë' ?></p>
                    <p><strong>Statusi:</strong> 
                        <span class="badge bg-<?= 
                            $order['status'] === 'delivered' ? 'success' : 
                            ($order['status'] === 'shipped' ? 'info' : 
                            ($order['status'] === 'processing' ? 'warning' : 'secondary')) ?>">
                            <?= 
                            $order['status'] === 'delivered' ? 'Dërguar' : 
                            ($order['status'] === 'shipped' ? 'Në transport' : 
                            ($order['status'] === 'processing' ? 'Në përpunim' : 'Në pritje')) ?>
                        </span>
                    </p>
                    <p><strong>Transporti:</strong> <?= number_format($order['shipping_cost'], 2) ?> €</p>
                    <p><strong>Totali:</strong> <?= number_format($order['total_price'], 2) ?> €</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h2>Artikujt e Porosisë</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produkti</th>
                            <th>Çmimi</th>
                            <th>Sasia</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= BASE_URL ?>uploads/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>" width="60" class="me-3">
                                        <div><?= htmlspecialchars($item['name']) ?></div>
                                    </div>
                                </td>
                                <td><?= number_format($item['price'], 2) ?> €</td>
                                <td><?= $item['quantity'] ?></td>
                                <td><?= number_format($item['price'] * $item['quantity'], 2) ?> €</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Transporti:</strong></td>
                            <td><strong><?= number_format($order['shipping_cost'], 2) ?> €</strong></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Totali:</strong></td>
                            <td><strong><?= number_format($order['total_price'], 2) ?> €</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <div class="text-end">
        <?php if ($is_admin): ?>
            <a href="admin_orders.php" class="btn btn-outline-primary">Kthehu te Porositë</a>
        <?php else: ?>
            <a href="user.php" class="btn btn-outline-primary">Kthehu te Llogaria Ime</a>
        <?php endif; ?>
    </div>
</div>

<?php
require_once 'includes/footer.php';