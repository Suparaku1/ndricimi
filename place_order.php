<?php
session_start();
require_once 'db.php';
require_once 'mail_functions.php'; // Përfshi funksionet e mail-it
require_once 'helpers.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_id = $_POST['cart_id'];
$full_name = $_POST['full_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$city = $_POST['city'];
$payment_method = $_POST['payment_method'];
$shipping_cost = $_POST['shipping_cost'];
$total_price = $_POST['total_price'];

// Merr artikujt e shportës
$cart_items = db_fetch_all("SELECT ci.product_id, ci.quantity, p.total_price 
                           FROM cart_items ci 
                           JOIN products p ON ci.product_id = p.id 
                           WHERE ci.cart_id = ?", [$cart_id]);

if (empty($cart_items)) {
    $_SESSION['error'] = 'Shporta juaj është bosh!';
    header('Location: cart.php');
    exit;
}

// Krijo porosinë
db_query("INSERT INTO orders (user_id, full_name, email, phone, address, city, payment_method, shipping_cost, total_price) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)", 
          [$user_id, $full_name, $email, $phone, $address, $city, $payment_method, $shipping_cost, $total_price]);

$order_id = db_last_insert_id();

// Shto artikujt e porosisë
foreach ($cart_items as $item) {
    db_query("INSERT INTO order_items (order_id, product_id, quantity, price) 
              VALUES (?, ?, ?, ?)", 
              [$order_id, $item['product_id'], $item['quantity'], $item['total_price']]);
}

// Merr të dhënat e porosisë për email
$order = db_fetch("SELECT * FROM orders WHERE id = ?", [$order_id]);
$order_items = db_fetch_all("SELECT oi.*, p.name 
                             FROM order_items oi 
                             JOIN products p ON oi.product_id = p.id 
                             WHERE oi.order_id = ?", [$order_id]);

// Dërgo email-in e porosisë
if (send_order_email($order, $order_items)) {
    $_SESSION['email_sent'] = true;
} else {
    $_SESSION['email_error'] = "Dërgimi i email-it dështoi, por porosia u regjistrua me sukses!";
}

// Fshi shportën dhe artikujt e saj
db_query("DELETE FROM cart_items WHERE cart_id = ?", [$cart_id]);
db_query("DELETE FROM carts WHERE id = ?", [$cart_id]);

// Përcjell përdoruesin në faqen e falenderimit
header("Location: order_success.php?id=$order_id");
exit;