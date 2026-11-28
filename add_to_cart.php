<?php
session_start();
require_once 'db.php';
require_once 'helpers.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$product_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Kontrollo nëse produkti ekziston
$product = db_fetch("SELECT * FROM products WHERE id = ?", [$product_id]);
if (!$product) {
    $_SESSION['error'] = 'Produkti nuk u gjet!';
    header('Location: products.php');
    exit;
}

// Gjej ose krijo shportën aktive për përdoruesin
$cart = db_fetch("SELECT * FROM carts WHERE user_id = ? ORDER BY created_at DESC LIMIT 1", [$user_id]);

if (!$cart) {
    // Krijo shportë të re
    db_query("INSERT INTO carts (user_id) VALUES (?)", [$user_id]);
    $cart_id = db_last_insert_id();
} else {
    $cart_id = $cart['id'];
}

// Kontrollo nëse produkti është tashmë në shportë
$cart_item = db_fetch("SELECT * FROM cart_items WHERE cart_id = ? AND product_id = ?", [$cart_id, $product_id]);

if ($cart_item) {
    // Përditëso sasinë
    db_query("UPDATE cart_items SET quantity = quantity + 1 WHERE id = ?", [$cart_item['id']]);
} else {
    // Shto produktin në shportë
    db_query("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, 1)", [$cart_id, $product_id]);
}

$_SESSION['success'] = 'Produkti u shtua në shportë!';
header('Location: cart.php');
exit;