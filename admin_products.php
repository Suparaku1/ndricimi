<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';

// Marr të gjitha produktet
$products = db_fetch_all("SELECT * FROM products ORDER BY created_at DESC");
?>

<div class="container py-5">
    <h1 class="mb-4">Menaxho Produktet</h1>

    <!-- Forma për shtimin e produktit -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Shto Produkt të Ri</h2>
        </div>
        <div class="card-body">
            <form action="add_product.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="name" class="form-label">Emri i Produktit</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Përshkrimi</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="category" class="form-label">Kategoria</label>
                    <select class="form-select" id="category" name="category" required>
                        <option value="small">Shtëpi & Kopshte</option>
                        <option value="medium">Hotele & Biznese</option>
                        <option value="large">Qytete & Bashki</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="solar_panel_power" class="form-label">Panel Diellor - Fuqia (W)</label>
                        <input type="text" class="form-control" id="solar_panel_power" name="solar_panel_power" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="solar_panel_price" class="form-label">Panel Diellor - Çmimi (€)</label>
                        <input type="number" step="0.01" class="form-control" id="solar_panel_price" name="solar_panel_price" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="led_power" class="form-label">Dritë LED - Fuqia (W)</label>
                        <input type="text" class="form-control" id="led_power" name="led_power" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="led_price" class="form-label">Dritë LED - Çmimi (€)</label>
                        <input type="number" step="0.01" class="form-control" id="led_price" name="led_price" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="battery_price" class="form-label">Bateri LiFePO4 12V - Çmimi (€)</label>
                        <input type="number" step="0.01" class="form-control" id="battery_price" name="battery_price" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sensor_price" class="form-label">Sensor dritës dhe lëvizjeje - Çmimi (€)</label>
                        <input type="number" step="0.01" class="form-control" id="sensor_price" name="sensor_price" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="controller_price" class="form-label">Mikrokontrollues (ESP32/Arduino) - Çmimi (€)</label>
                        <input type="number" step="0.01" class="form-control" id="controller_price" name="controller_price" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="installation_price" class="form-label">Struktura mbajtëse + instalimi - Çmimi (€)</label>
                        <input type="number" step="0.01" class="form-control" id="installation_price" name="installation_price" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Foto e Produktit</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-custom">Shto Produktin</button>
            </form>
        </div>
    </div>

    <!-- Lista e produkteve ekzistuese -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Produktet Ekzistuese</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Emri</th>
                            <th>Kategoria</th>
                            <th>Çmimi Total</th>
                            <th>Veprimet</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $product): ?>
                            <tr>
                                <td><?= $product['id'] ?></td>
                                <td><?= htmlspecialchars($product['name']) ?></td>
                                <td><?= PRODUCT_CATEGORIES[$product['category']] ?></td>
                                <td><?= $product['total_price'] ?> €</td>
                                <td>
                                    <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-primary">Edito</a>
                                    <a href="delete_product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('A jeni i sigurt?')">Fshi</a>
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