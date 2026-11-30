<?php
require_once 'config.php';
require_once 'db.php';
require_once 'helpers.php';
require_once 'mail_functions.php';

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

    notify_admin("Kërkesë për Konsulencë: $program", ['Emri' => $fullname, 'Organizata' => $organization, 'Email' => $email, 'Programi' => $program, 'Mesazhi' => $message_content], $email, $fullname);

    // Ridrejto përsëri në faqe
    $_SESSION['success'] = "Kërkesa juaj për konsulencë u dërgua me sukses!";
    header("Location: eu_funds.php");
    exit();
}