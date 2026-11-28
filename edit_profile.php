<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'db.php';
require_once 'helpers.php';

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Merr të dhënat aktuale të përdoruesit
$user = db_fetch("SELECT * FROM users WHERE id = ?", [$user_id]);

// Përpunimi i formës së përditësimit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Kontrollo fushat e detyrueshme
    if (empty($fullname) || empty($email) || empty($phone)) {
        $error = 'Emri, emaili dhe telefoni janë të detyrueshëm!';
    } 
    // Kontrollo nëse emaili është i zënë nga një tjetër përdorues
    elseif ($email !== $user['email']) {
        $existing_user = db_fetch("SELECT * FROM users WHERE email = ?", [$email]);
        if ($existing_user) {
            $error = 'Ky email është i zënë!';
        }
    }
    
    // Nëse nuk ka gabime, përditëso të dhënat
    if (empty($error)) {
        $update_data = [$fullname, $email, $phone, $user_id];
        $password_updated = false;
        
        // Përditëso fjalëkalimin nëse u dhanë të gjitha fushat
        if (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {
            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                $error = 'Për të ndryshuar fjalëkalimin, duhet të plotësoni të tre fushat!';
            } elseif (!password_verify($current_password, $user['password'])) {
                $error = 'Fjalëkalimi aktual është i gabuar!';
            } elseif ($new_password !== $confirm_password) {
                $error = 'Fjalëkalimet e rinj nuk përputhen!';
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_data = [$fullname, $email, $phone, $hashed_password, $user_id];
                $password_updated = true;
            }
        }
        
        if (empty($error)) {
            if ($password_updated) {
                $result = db_query(
                    "UPDATE users SET fullname = ?, email = ?, phone = ?, password = ? WHERE id = ?",
                    $update_data
                );
            } else {
                $result = db_query(
                    "UPDATE users SET fullname = ?, email = ?, phone = ? WHERE id = ?",
                    $update_data
                );
            }
            
            if ($result->rowCount() > 0) {
                $success = 'Profili u përditësua me sukses!';
                
                // Përditëso sesionin
                $_SESSION['fullname'] = $fullname;
                $_SESSION['email'] = $email;
                
                // Rifresko të dhënat e përdoruesit
                $user = db_fetch("SELECT * FROM users WHERE id = ?", [$user_id]);
            } else {
                $error = 'Nuk u bë ndryshim në të dhëna.';
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Ndrysho Profilin</h3>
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
                            <input type="text" class="form-control" id="fullname" name="fullname" 
                                   value="<?= htmlspecialchars($user['fullname']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Adresa</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Numri i Telefonit</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?= htmlspecialchars($user['phone']) ?>" required>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h4>Ndrysho Fjalëkalimin</h4>
                        <p class="text-muted">Lëreni bosh nëse nuk dëshironi të ndryshoni fjalëkalimin</p>
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Fjalëkalimi Aktual</label>
                            <input type="password" class="form-control" id="current_password" name="current_password">
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Fjalëkalimi i Ri</label>
                            <input type="password" class="form-control" id="new_password" name="new_password">
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmo Fjalëkalimin e Ri</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-custom">Ruaj Ndryshimet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';