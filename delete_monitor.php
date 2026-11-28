<?php
require_once 'db.php';

// Kontrollo nëse përdoruesi është admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: view_monitor.php');
    exit;
}

$id = (int)$_GET['id'];

// Fshi shtyllën nga databaza
db_query("DELETE FROM street_lights WHERE id = $id");

header('Location: view_monitor.php?deleted=1');
exit;
?>