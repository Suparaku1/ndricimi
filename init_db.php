<?php
// Importon sistemi_ndricimit.sql nëse baza është bosh (ekzekutohet në start).
require_once __DIR__ . '/config.php';
$dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
$pdo = null;
for ($i = 0; $i < 40 && !$pdo; $i++) {
    try { $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]); }
    catch (Throwable $e) { fwrite(STDERR, "waiting for db: " . $e->getMessage() . "\n"); sleep(3); }
}
if (!$pdo) { fwrite(STDERR, "db unavailable\n"); exit(0); }
if (!$pdo->query("SHOW TABLES LIKE 'users'")->fetch()) {
    $pdo->exec(file_get_contents(__DIR__ . '/sistemi_ndricimit.sql'));
    echo "Database imported\n";
} else echo "Database already initialised\n";

// Migrim: Gentjan Bicaku -> Silvana Kasemi (databaza ekzistuese)
$pdo->exec("UPDATE users SET fullname='Silvana Kasemi', email='silvanakasemi@gmail.com', phone='0692543076' WHERE email='gentjan.bicaku@gmail.com'");
$pdo->exec("UPDATE users SET fullname='Elida Mesi' WHERE fullname='Juljan Kasapi'");
$pdo->exec("UPDATE blog_posts SET author='Elida Mesi' WHERE author='Juljan Kasapi'");
