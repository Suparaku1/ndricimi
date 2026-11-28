<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once 'db.php';
require_once 'helpers.php';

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

    // Upload imazhit
    $target_dir = UPLOAD_DIR;
    $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $filename = uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $filename;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $result = db_query(
            "INSERT INTO products (name, description, category, solar_panel_power, solar_panel_price, led_power, led_price, battery_price, sensor_price, controller_price, installation_price, total_price, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $name, $description, $category, $solar_panel_power, $solar_panel_price, 
                $led_power, $led_price, $battery_price, $sensor_price, $controller_price, 
                $installation_price, $total_price, $filename
            ]
        );

        if ($result->rowCount() > 0) {
            $_SESSION['success'] = 'Produkti u shtua me sukses!';
            header('Location: admin_products.php');
            exit;
        } else {
            $_SESSION['error'] = 'Gabim në shtimin e produktit.';
        }
    } else {
        $_SESSION['error'] = 'Gabim në ngarkimin e fotos.';
    }
}

header('Location: admin_products.php');
exit;