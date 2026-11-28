<?php
session_start();
require_once 'db.php';
require_once 'helpers.php';

$error = '';
$success = '';

// Kontrollo nëse përdoruesi ka të drejtë të krijojë admin
$is_admin_registration = isset($_SESSION['admin_registration']) && $_SESSION['admin_registration'] === true;

// MOS E FSHI SESIONIN KËTU!

// Kontrollo nëse përdoruesi i kyçur është admin
$is_admin_user = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Përcakto rolin bazuar në kontekst
    $role = 'user';
    if ($is_admin_registration) {
        $role = 'admin';
    } elseif ($is_admin_user && isset($_POST['role']) && $_POST['role'] === 'admin') {
        $role = 'admin';
    }

    if (empty($fullname) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        $error = 'Të gjitha fushat duhet të plotësohen!';
    } elseif ($password !== $confirm_password) {
        $error = 'Fjalëkalimet nuk përputhen!';
    } else {
        $user = db_fetch("SELECT * FROM users WHERE email = ?", [$email]);
        if ($user) {
            $error = 'Ky email është i zënë!';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $result = db_query(
                "INSERT INTO users (fullname, email, phone, password, role) VALUES (?, ?, ?, ?, ?)",
                [$fullname, $email, $phone, $hashed_password, $role]
            );
            
            if ($result->rowCount() > 0) {
                $success = 'Llogaria u krijua me sukses!';
                
                // Fshi sesionin vetëm për admin regjistrim pas suksesit
                if ($is_admin_registration) {
                    unset($_SESSION['admin_registration']);
                    $success .= ' Tani mund të kyçeni si administrator.';
                    header('Refresh: 3; url=login.php');
                } elseif ($is_admin_user) {
                    header('Location: admin.php');
                    exit;
                } else {
                    $success .= ' Tani mund të kyçeni.';
                }
            } else {
                $error = 'Gabim në regjistrim. Ju lutem provoni përsëri.';
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">
                        <?= $is_admin_registration ? 'Regjistro Administrator' : ($is_admin_user ? 'Krijo Llogari të Re' : 'Regjistrohu') ?>
                    </h3>
                </div>
                <div class="card-body">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <?php if($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="fullname" class="form-label">Emri i Plotë</label>
                            <input type="text" class="form-control" id="fullname" name="fullname" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Adresa</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Numri i Telefonit</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required>
                        </div>
                        
                        <?php if($is_admin_user): ?>
                            <div class="mb-3">
                                <label for="role" class="form-label">Roli</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="user">Përdorues</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                        <?php elseif($is_admin_registration): ?>
                            <input type="hidden" name="role" value="admin">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Fjalëkalimi</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmo Fjalëkalimin</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-custom">
                                <?= $is_admin_registration ? 'Regjistro Administratorin' : ($is_admin_user ? 'Krijo Llogarinë' : 'Regjistrohu') ?>
                            </button>
                        </div>
                    </form>
                    
                    <?php if(!$is_admin_registration && !$is_admin_user): ?>
                        <div class="mt-3 text-center">
                            <p>Keni tashmë llogari? <a href="login.php">Kyçuni këtu</a></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Fshi sesionin vetëm nëse ka gabime dhe është admin regjistrim
if ($is_admin_registration && $error) {
    unset($_SESSION['admin_registration']);
}

require_once 'includes/footer.php';