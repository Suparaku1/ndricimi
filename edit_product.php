<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once 'db.php';
require_once 'helpers.php';

$error = '';
$success = '';

if (!isset($_GET['id'])) {
    header('Location: admin_products.php');
    exit;
}

$product_id = intval($_GET['id']);
$product = db_fetch("SELECT * FROM products WHERE id = ?", [$product_id]);

if (!$product) {
    header('Location: admin_products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $solar_panel_power = trim($_POST['solar_panel_power']);
    $solar_panel_price = floatval($_POST['solar_panel_price']);
    $led_power = trim($_POST['led_power']);
    $led_price = floatval($_POST['led_price']);
    $battery_price = floatval($_POST['battery_price']);
    $sensor_price = floatval($_POST['sensor_price']);
    $controller_price = floatval($_POST['controller_price']);
    $installation_price = floatval($_POST['installation_price']);
    $total_price = $solar_panel_price + $led_price + $battery_price + $sensor_price + $controller_price + $installation_price;

    $update_data = [
        $name, $description, $category, $solar_panel_power, $solar_panel_price, 
        $led_power, $led_price, $battery_price, $sensor_price, $controller_price, 
        $installation_price, $total_price, $product_id
    ];

    // Nëse është ngarkuar foto e re
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = UPLOAD_DIR;
        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $filename = uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Fshi fotot e vjetër
            if (file_exists(UPLOAD_DIR . $product['image'])) {
                unlink(UPLOAD_DIR . $product['image']);
            }

            // Shto filename në update
            array_unshift($update_data, $filename);
            $result = db_query(
                "UPDATE products SET image = ?, name = ?, description = ?, category = ?, solar_panel_power = ?, solar_panel_price = ?, led_power = ?, led_price = ?, battery_price = ?, sensor_price = ?, controller_price = ?, installation_price = ?, total_price = ? WHERE id = ?",
                $update_data
            );
        } else {
            $error = 'Gabim në ngarkimin e fotos.';
        }
    } else {
        // Përdor foton ekzistuese
        $result = db_query(
            "UPDATE products SET name = ?, description = ?, category = ?, solar_panel_power = ?, solar_panel_price = ?, led_power = ?, led_price = ?, battery_price = ?, sensor_price = ?, controller_price = ?, installation_price = ?, total_price = ? WHERE id = ?",
            $update_data
        );
    }

    if (isset($result) && $result->rowCount() > 0) {
        $success = 'Produkti u përditësua me sukses!';
        $product = db_fetch("SELECT * FROM products WHERE id = ?", [$product_id]); // Rifresko
    } else {
        $error = $error ?: 'Gabim në përditësimin e produktit.';
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <h1 class="mb-4">Edito Produktin</h1>
    
    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Emri i Produktit</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Përshkrimi</label>
            <textarea class="form-control" id="description" name="description" rows="3" required><?= htmlspecialchars($product['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Kategoria</label>
            <select class="form-select" id="category" name="category" required>
                <option value="small" <?= $product['category'] == 'small' ? 'selected' : '' ?>>Shtëpi & Kopshte</option>
                <option value="medium" <?= $product['category'] == 'medium' ? 'selected' : '' ?>>Hotele & Biznese</option>
                <option value="large" <?= $product['category'] == 'large' ? 'selected' : '' ?>>Qytete & Bashki</option>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="solar_panel_power" class="form-label">Panel Diellor - Fuqia (W)</label>
                <input type="text" class="form-control" id="solar_panel_power" name="solar_panel_power" value="<?= htmlspecialchars($product['solar_panel_power']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="solar_panel_price" class="form-label">Panel Diellor - Çmimi (€)</label>
                <input type="number" step="0.01" class="form-control" id="solar_panel_price" name="solar_panel_price" value="<?= $product['solar_panel_price'] ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="led_power" class="form-label">Dritë LED - Fuqia (W)</label>
                <input type="text" class="form-control" id="led_power" name="led_power" value="<?= htmlspecialchars($product['led_power']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="led_price" class="form-label">Dritë LED - Çmimi (€)</label>
                <input type="number" step="0.01" class="form-control" id="led_price" name="led_price" value="<?= $product['led_price'] ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="battery_price" class="form-label">Bateri LiFePO4 12V - Çmimi (€)</label>
                <input type="number" step="0.01" class="form-control" id="battery_price" name="battery_price" value="<?= $product['battery_price'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="sensor_price" class="form-label">Sensor dritës dhe lëvizjeje - Çmimi (€)</label>
                <input type="number" step="0.01" class="form-control" id="sensor_price" name="sensor_price" value="<?= $product['sensor_price'] ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="controller_price" class="form-label">Mikrokontrollues (ESP32/Arduino) - Çmimi (€)</label>
                <input type="number" step="0.01" class="form-control" id="controller_price" name="controller_price" value="<?= $product['controller_price'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="installation_price" class="form-label">Struktura mbajtëse + instalimi - Çmimi (€)</label>
                <input type="number" step="0.01" class="form-control" id="installation_price" name="installation_price" value="<?= $product['installation_price'] ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Foto e Produktit</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
            <small class="form-text text-muted">Lëreni bosh për të mbajtur fotot ekzistuese</small>
        </div>
        <div class="mb-3">
            <img src="<?= BASE_URL ?>uploads/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-thumbnail" style="max-width: 200px;">
        </div>
        <button type="submit" class="btn btn-custom">Përditëso Produktin</button>
    </form>
</div>

<?php
require_once 'includes/footer.php';