<?php
require_once 'config.php';
require_once 'db.php';
require_once 'helpers.php';

// Kontrollo nëse është admin
require_admin();

// Procesimi i fshirjes së mesazhit
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    db_query("DELETE FROM messages WHERE id = ?", [$delete_id]);
    $_SESSION['success'] = "Mesazhi u fshi me sukses!";
    header("Location: admin_messages.php");
    exit();
}

// Merr të gjitha mesazhet
$messages = db_fetch_all("SELECT * FROM messages ORDER BY created_at DESC");

$page_title = "Menaxho Mesazhet";
include_once 'includes/header.php';
?>

<div class="container py-5">
    <h1 class="mb-4">Mesazhet</h1>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Lista e Mesazheve</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Derguesi</th>
                            <th>Email</th>
                            <th>Subjekti</th>
                            <th>Tipi</th>
                            <th>Data</th>
                            <th>Statusi</th>
                            <th>Veprimet</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td><?= htmlspecialchars($msg['fullname']) ?></td>
                            <td><?= htmlspecialchars($msg['email']) ?></td>
                            <td><?= htmlspecialchars($msg['subject']) ?></td>
                            <td>
                                <?php 
                                $types = [
                                    'partneritet' => 'Partneritet',
                                    'konsulence' => 'Konsulencë',
                                    'konsultim' => 'Konsultim'
                                ];
                                echo $types[$msg['type']] ?? $msg['type'];
                                ?>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?></td>
                            <td>
                                <?php if ($msg['is_replied']): ?>
                                    <span class="badge bg-info">i është kthyer përgjigje</span>
                                <?php elseif ($msg['is_read']): ?>
                                    <span class="badge bg-success">E lexuar</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">E re</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="view_message.php?id=<?= $msg['id'] ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Shiko
                                </a>
                                <a href="admin_messages.php?delete_id=<?= $msg['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('A jeni i sigurt që dëshironi të fshini këtë mesazh?')">
                                    <i class="fas fa-trash-alt"></i> Fshije
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
include_once 'includes/footer.php';