<?php
/**
 * Funksione ndihmëse për projektin
 */

/**
 * Shfaq një mesazh të suksesit
 */
function display_success($message) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            ' . htmlspecialchars($message) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

/**
 * Shfaq një mesazh gabimi
 */
function display_error($message) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            ' . htmlspecialchars($message) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

/**
 * Kthen datën në formatin shqip
 */
function format_date_shqip($date_string) {
    $date = new DateTime($date_string);
    $months = [
        'Janar', 'Shkurt', 'Mars', 'Prill', 'Maj', 'Qershor',
        'Korrik', 'Gusht', 'Shtator', 'Tetor', 'Nëntor', 'Dhjetor'
    ];
    
    return $date->format('d') . ' ' . $months[$date->format('n') - 1] . ' ' . $date->format('Y');
}

/**
 * Validon një email
 */
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Gjeneron një fjalëkalim të rastësishëm
 */
function generate_random_password($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
    $password = '';
    $chars_length = strlen($chars) - 1;
    
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[rand(0, $chars_length)];
    }
    
    return $password;
}

/**
 * Kontrollon nëse përdoruesi është admin
 */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Kontrollon nëse përdoruesi është i kyçur
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Ridrejton në faqen e kyçjes nëse përdoruesi nuk është i kyçur
 */
function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit();
    }
}

/**
 * Ridrejton në faqen e adminit nëse përdoruesi nuk është admin
 */
function require_admin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: login.php");
        exit();
    }
}

/**
 * Formatton një shumë parash në formatin europian
 */
function format_euro($amount) {
    return number_format($amount, 2, ',', '.') . ' €';
}

/**
 * Llogarit TVSH-në për një shumë
 */
function calculate_tax($amount, $tax_rate = 0.20) {
    return $amount * $tax_rate;
}

/**
 * Kthen emrin e plotë të përdoruesit
 */
function get_full_name($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT fullname FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    return $user ? $user['fullname'] : '';
}

/**
 * Kthen numrin e artikujve në shportë për përdoruesin aktual
 */
function get_cart_count() {
    if (!isset($_SESSION['user_id'])) {
        return 0;
    }
    
    $user_id = $_SESSION['user_id'];
    $cart = db_fetch("SELECT * FROM carts WHERE user_id = ? AND status = 'active'", [$user_id]);
    
    if (!$cart) {
        return 0;
    }
    
    $result = db_fetch("SELECT SUM(quantity) AS total FROM cart_items WHERE cart_id = ?", [$cart['id']]);
    return $result['total'] ?? 0;
}

/**
 * Konverton minutat në formatin orë:minuta
 */
function minutes_to_hours($minutes) {
    $hours = floor($minutes / 60);
    $min = $minutes % 60;
    return sprintf("%02d:%02d", $hours, $min);
}

/**
 * Kthen një emër të rastësishëm për fajllat e ngarkuara
 */
function generate_unique_filename($extension) {
    return uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
}

/**
 * Validon një numër telefoni shqiptar
 */
function validate_albanian_phone($phone) {
    return preg_match('/^\+3556[7-9][0-9]{7}$/', $phone) || 
           preg_match('/^06[7-9][0-9]{7}$/', $phone);
}

/**
 * Kthen versionin e fundit të projektit
 */
function get_project_version() {
    return '1.2.0';
}

/**
 * Kontrollon nëse një varg është URL valid
 */
function is_valid_url($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Kthen datën e skadimit të një promo kodi
 */
function get_promo_expiry_date($days = 30) {
    return date('Y-m-d', strtotime("+$days days"));
}

/**
 * Llogarit përqindjen e zbritjes
 */
function calculate_discount_percentage($original_price, $discounted_price) {
    if ($original_price <= 0) return 0;
    return round((($original_price - $discounted_price) / $original_price) * 100);
}

/**
 * Kontrollon nëse një produkt është në ofertë
 */
function is_product_on_sale($product_id) {
    // Këtu mund të implementohet logjika e ofertave
    return false;
}

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}