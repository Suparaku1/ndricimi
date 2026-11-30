<?php
require_once 'config.php';
require_once 'db.php';
require_once 'helpers.php';
require_once 'mail_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['name'];
    $municipality = $_POST['municipality'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $project_description = $_POST['project_description'];

    // Ruaj në databazë
    db_query("
        INSERT INTO messages (fullname, email, subject, message, type)
        VALUES (?, ?, ?, ?, 'partneritet')
    ", [$fullname, $email, "Aplikim për Partneritet: $municipality", $project_description]);

    $last_id = db_last_insert_id();
    notify_admin("Aplikim për Partneritet: $municipality", ['Emri' => $fullname, 'Bashkia' => $municipality, 'Email' => $email, 'Telefoni' => $phone, 'Përshkrimi' => $project_description], $email, $fullname);

    // Ruaj dokumentet në server nëse janë ngarkuar
    if (($_FILES['documents']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/uploads/partneritet/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = basename($_FILES['documents']['name']);
        $target_file = $upload_dir . uniqid() . '_' . $file_name;
        
        if (move_uploaded_file($_FILES['documents']['tmp_name'], $target_file)) {
            // Ruaj referencën e dokumentit në databazë
            db_query("UPDATE messages SET attachment = ? WHERE id = ?", [$target_file, $last_id]);
        }
    }

    $_SESSION['success'] = "Aplikimi për partneritet u dërgua me sukses!";
    header("Location: government.php");
    exit();
}