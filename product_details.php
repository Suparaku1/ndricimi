<?php
require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$product_id = intval($_GET['id']);
$product = db_fetch("SELECT * FROM products WHERE id = ?", [$product_id]);

if (!$product) {
    header('Location: products.php');
    exit;
}

$is_logged_in = isset($_SESSION['user_id']);
$is_admin = $is_logged_in && $_SESSION['role'] === 'admin';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-6 mb-4">
            <img src="<?= BASE_URL ?>uploads/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid rounded">
        </div>
        <div class="col-md-6">
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <p class="text-muted mb-4">Kategoria: <?= PRODUCT_CATEGORIES[$product['category']] ?></p>
            <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            
            <h3 class="mt-5 mb-4">Specifikimet Teknike</h3>
            <table class="specs-table">
                <tr>
                    <th>Komponenti</th>
                    <th>Specifikimet</th>
                    <th>Çmimi</th>
                </tr>
                <tr>
                    <td>Panel Diellor</td>
                    <td><?= htmlspecialchars($product['solar_panel_power']) ?></td>
                    <td><?= $product['solar_panel_price'] ?> €</td>
                </tr>
                <tr>
                    <td>Dritë LED</td>
                    <td><?= htmlspecialchars($product['led_power']) ?></td>
                    <td><?= $product['led_price'] ?> €</td>
                </tr>
                <tr>
                    <td>Bateri LiFePO4 12V</td>
                    <td>Kapacitet i lartë, jetëgjatë</td>
                    <td><?= $product['battery_price'] ?> €</td>
                </tr>
                <tr>
                    <td>Sensor dritës dhe lëvizjeje</td>
                    <td>Automatik, me detektim inteligjent</td>
                    <td><?= $product['sensor_price'] ?> €</td>
                </tr>
                <tr>
                    <td>Mikrokontrollues</td>
                    <td>ESP32/Arduino</td>
                    <td><?= $product['controller_price'] ?> €</td>
                </tr>
                <tr>
                    <td>Struktura & Instalimi</td>
                    <td>Materiale rezistente, montim profesional</td>
                    <td><?= $product['installation_price'] ?> €</td>
                </tr>
                <tr class="total-row">
                    <td colspan="2"><strong>Çmimi Total</strong></td>
                    <td><strong><?= $product['total_price'] ?> €</strong></td>
                </tr>
            </table>

            <div class="mt-5">
                <?php if ($is_admin): ?>
                    <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-primary me-2">Edito Produktin</a>
                <?php elseif ($is_logged_in): ?>
                    <a href="add_to_cart.php?id=<?= $product['id'] ?>" class="btn btn-custom me-2">Shto në Shportë</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-custom me-2">Kyçu për të blerë</a>
                <?php endif; ?>
                <a href="products.php" class="btn btn-outline-primary">Kthehu te Produktet</a>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';