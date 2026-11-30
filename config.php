<?php
// Kontrollo nëse konstantet janë përcaktuar më parë
if (!defined('DB_HOST')) {
    // Konfigurimi i bazës së të dhënave
    define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
    define('DB_PORT', getenv('DB_PORT') ?: '3306');
    define('DB_USER', getenv('DB_USER') ?: 'root');
    define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
    define('DB_NAME', getenv('DB_NAME') ?: 'sistemi_ndricimit');
}

if (!defined('SITE_NAME')) {
    // Emri i faqes
    define('SITE_NAME', 'Klubi i Robotikes');
}

if (!defined('BASE_URL')) {
    // URL bazë
    $base_url = getenv('BASE_URL') ?: '/';
    if (substr($base_url, -1) !== '/') {
        $base_url .= '/';
    }
    define('BASE_URL', $base_url);
}

if (!defined('PRODUCT_CATEGORIES')) {
    // Kategoritë e produkteve
    define('PRODUCT_CATEGORIES', [
        'small' => 'Shtëpi & Kopshte',
        'medium' => 'Hotele & Biznese',
        'large' => 'Qytete & Bashki'
    ]);
}

if (!defined('UPLOAD_DIR')) {
    // Direktoria për upload
    define('UPLOAD_DIR', __DIR__ . '/uploads/');
}

// Konfigurimi i SMTP për dërgimin e email-eve
define('ADMIN_EMAIL', getenv('ADMIN_EMAIL') ?: 'elektroniksuparaku@gmail.com');
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', getenv('SMTP_USER') ?: 'sistemindricimit@gmail.com');
define('SMTP_PASS', getenv('SMTP_PASS') ?: ''); // App password
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');

// Zëvendëso db_functions.php me db.php
require_once __DIR__ . '/db.php';