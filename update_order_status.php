<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once 'db.php';
require_once 'helpers.php';

if (!isset($_GET['id'], $_GET['status'])) {
    header('Location: admin_orders.php');
    exit;
}

$order_id = (int)$_GET['id'];
$status = $_GET['status'];

// Validoni statusin
$allowed_statuses = ['pending', 'processing', 'shipped', 'delivered'];
if (!in_array($status, $allowed_statuses)) {
    header('Location: admin_orders.php');
    exit;
}

// Përditëso statusin
db_query("UPDATE orders SET status = ? WHERE id = ?", [$status, $order_id]);

header("Location: order_details.php?id=$order_id");
exit;