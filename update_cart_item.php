<?php
session_start();
require_once 'db.php';
require_once 'helpers.php';

// Kontrollo nëse përdoruesi është kyçur
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Kontrollo nëse janë dërguar të dhënat e nevojshme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'], $_POST['quantity']) && is_numeric($_POST['item_id']) && is_numeric($_POST['quantity'])) {
    $item_id = (int)$_POST['item_id'];
    $quantity = (int)$_POST['quantity'];
    
    // Merr artikullin e shportës
    $cart_item = db_fetch("SELECT * FROM cart_items WHERE id = ?", [$item_id]);
    
    if ($cart_item) {
        // Përditëso sasinë
        db_query("UPDATE cart_items SET quantity = ? WHERE id = ?", [$quantity, $item_id]);
        $_SESSION['success'] = 'Shporta u përditësua!';
    } else {
        $_SESSION['error'] = 'Artikulli nuk u gjet!';
    }
}

header('Location: cart.php');
exit;