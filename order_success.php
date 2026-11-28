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
$user_id = $_SESSION['user_id'];

// Merr porosinë
$order = db_fetch("SELECT * FROM orders WHERE id = ? AND user_id = ?", [$order_id, $user_id]);

if (!$order) {
    header('Location: index.php');
    exit;
}

// Merr artikujt e porosisë
$order_items = db_fetch_all("SELECT oi.*, p.name 
                             FROM order_items oi 
                             JOIN products p ON oi.product_id = p.id 
                             WHERE oi.order_id = ?", [$order_id]);
?>
<div class="container py-5">
    <div class="text-center">
        <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
        <h1 class="section-title">Faleminderit për Porosinë!</h1>
        <p class="lead">Porosia juaj u konfirmua me sukses. Detajet e porosisë tuaj janë më poshtë.</p>
        
        <?php if (isset($_SESSION['email_sent'])): ?>
            <div class="alert alert-success">
                Email-i u dërgua me sukses drejtuesit të projektit!
            </div>
            <?php unset($_SESSION['email_sent']); ?>
        <?php elseif (isset($_SESSION['email_error'])): ?>
            <div class="alert alert-warning">
                <?= $_SESSION['email_error'] ?>
            </div>
            <?php unset($_SESSION['email_error']); ?>
        <?php endif; ?>
        
        <div class="card mx-auto mt-4" style="max-width: 600px;">
            <div class="card-header bg-primary text-white">
                <h2>Detajet e Porosisë #<?= $order['id'] ?></h2>
            </div>
            <div class="card-body">
                <p><strong>Data:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                <p><strong>Klienti:</strong> <?= htmlspecialchars($order['full_name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                <p><strong>Telefoni:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                <p><strong>Adresa:</strong> <?= htmlspecialchars($order['address']) ?></p>
                <p><strong>Qyteti:</strong> <?= htmlspecialchars($order['city']) ?></p>
                <p><strong>Metoda e Pagesës:</strong> <?= $order['payment_method'] === 'card' ? 'Kartë Krediti' : 'Para në Dorë' ?></p>
                <p><strong>Transporti:</strong> <?= number_format($order['shipping_cost'], 2) ?> €</p>
                <p><strong>Totali:</strong> <?= number_format($order['total_price'], 2) ?> €</p>
                
                <h5 class="mt-4">Artikujt:</h5>
                <ul class="list-group">
                    <?php foreach ($order_items as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= htmlspecialchars($item['name']) ?>
                            <span><?= $item['quantity'] ?> x <?= number_format($item['price'], 2) ?> €</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="<?= BASE_URL ?>invoice.php?id=<?= $order_id ?>" class="btn btn-primary btn-lg me-2" target="_blank">
                <i class="fas fa-print me-2"></i>Printo Faturën
            </a>
            <a href="<?= BASE_URL ?>" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-home me-2"></i>Kthehu në Faqen Kryesore
            </a>
        </div>
    </div>
</div>
<?php
require_once 'includes/footer.php';