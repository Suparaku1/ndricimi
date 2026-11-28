<?php
session_start();
require_once 'db.php';
require_once 'helpers.php';

// Kontrollo nëse përdoruesi është kyçur
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Kontrollo nëse është vendosur ID e artikullit
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: cart.php');
    exit;
}

$item_id = (int)$_GET['id'];

// Fshi artikullin
db_query("DELETE FROM cart_items WHERE id = ?", [$item_id]);

$_SESSION['success'] = 'Produkti u hoq nga shporta!';
header('Location: cart.php');
exit;