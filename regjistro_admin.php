<?php
session_start();
require_once 'db.php';
require_once 'helpers.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = trim($_POST['password'] ?? '');
    
    $expected = getenv('ADMIN_REGISTER_PASSWORD');
    if ($expected && hash_equals($expected, $password)) {
        $_SESSION['admin_registration'] = true;
        header('Location: register.php');
        exit;
    } else {
        $error = 'Fjalëkalimi është i gabuar!';
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Regjistro Administrator</h3>
                </div>
                <div class="card-body">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="password" class="form-label">Fut Fjalëkalimin</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <small class="form-text text-muted">Fjalëkalimi për të vazhduar me regjistrimin e administratorit</small>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-custom">Vazhdo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';