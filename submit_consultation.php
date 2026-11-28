<?php
require_once 'config.php';
require_once 'db.php';
require_once 'helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $organization = $_POST['organization'] ?? '';
    $email = $_POST['email'];
    $program = $_POST['program'];
    $message_content = $_POST['message'];

    // Ruaj në databazë
    db_query("
        INSERT INTO messages (fullname, email, subject, message, type)
        VALUES (?, ?, ?, ?, 'konsulence')
    ", [$fullname, $email, "Kërkesë për Konsulencë: $program", $message_content]);

    // Ridrejto përsëri në faqe
    $_SESSION['success'] = "Kërkesa juaj për konsulencë u dërgua me sukses!";
    header("Location: eu_funds.php");
    exit();
}