<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';
require_once 'config.php';
require_once 'helpers.php';

// Merr të dhënat e dërguara nga forma e checkout
$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$payment_method = $_POST['payment_method'] ?? '';
$notes = $_POST['notes'] ?? '';

// Validimi i të dhënave
$errors = [];

if (empty($full_name)) {
    $errors[] = "Emri i plotë është i detyrueshëm.";
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email-i është i pavlefshëm.";
}

if (empty($phone)) {
    $errors[] = "Telefoni është i detyrueshëm.";
}

if (empty($address)) {
    $errors[] = "Adresa është e detyrueshme.";
}

if (empty($city)) {
    $errors[] = "Qyteti është i detyrueshëm.";
}

if (empty($payment_method)) {
    $errors[] = "Zgjedhni metodën e pagesës.";
}

// Nëse ka gabime, ktheji përdoruesit
if (!empty($errors)) {
    $_SESSION['checkout_errors'] = $errors;
    header("Location: checkout.php");
    exit();
}

// Merr shportën aktive të përdoruesit
$user_id = $_SESSION['user_id'];
$cart = db_fetch("SELECT * FROM carts WHERE user_id = ? AND status = 'active'", [$user_id]);

if (!$cart) {
    $_SESSION['checkout_errors'] = ["Nuk keni asnjë artikull në shportë."];
    header("Location: cart.php");
    exit();
}

// Merr artikujt e shportës
$cart_items = db_fetch_all("SELECT * FROM cart_items WHERE cart_id = ?", [$cart['id']]);

if (empty($cart_items)) {
    $_SESSION['checkout_errors'] = ["Nuk keni asnjë artikull në shportë."];
    header("Location: cart.php");
    exit();
}

// Llogarit totalin
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$tax_rate = 0.20; // TVSH 20%
$tax = $subtotal * $tax_rate;
$total = $subtotal + $tax;

// Krijo porosinë
db_begin_transaction();

try {
    // Ruaj porosinë
    $order_id = db_insert('orders', [
        'user_id' => $user_id,
        'order_date' => date('Y-m-d H:i:s'),
        'total_price' => $total,
        'status' => 'processing',
        'payment_method' => $payment_method,
        'shipping_address' => $address,
        'shipping_city' => $city,
        'notes' => $notes
    ]);
    
    // Ruaj artikujt e porosisë
    foreach ($cart_items as $item) {
        db_insert('order_items', [
            'order_id' => $order_id,
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'price' => $item['price']
        ]);
    }
    
    // Krijo faturën
    $invoice_number = 'INV-' . date('Ymd') . '-' . str_pad($order_id, 5, '0', STR_PAD_LEFT);
    $issue_date = date('Y-m-d H:i:s');
    $due_date = date('Y-m-d', strtotime('+15 days'));
    
    db_insert('invoices', [
        'order_id' => $order_id,
        'invoice_number' => $invoice_number,
        'issue_date' => $issue_date,
        'due_date' => $due_date,
        'subtotal' => $subtotal,
        'tax_amount' => $tax,
        'total_amount' => $total,
        'status' => 'sent'
    ]);
    
    // Përditëso shportën si të kompletuar
    db_update('carts', $cart['id'], ['status' => 'completed']);
    
    db_commit();
    
    // Kthe në faqen e suksesit të porosisë
    $_SESSION['order_success'] = true;
    $_SESSION['order_id'] = $order_id;
    header("Location: order_success.php");
    exit();
    
} catch (Exception $e) {
    db_rollback();
    $_SESSION['checkout_errors'] = ["Gabim në procesimin e porosisë: " . $e->getMessage()];
    header("Location: checkout.php");
    exit();
}