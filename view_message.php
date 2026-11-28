<?php
require_once 'config.php';
require_once 'db.php';
require_once 'helpers.php';
require_once 'mail_functions.php';

// Kontrollo nëse është admin
require_admin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin_messages.php");
    exit();
}

$id = intval($_GET['id']);
$message = db_fetch("SELECT * FROM messages WHERE id = ?", [$id]);

if (!$message) {
    header("Location: admin_messages.php");
    exit();
}

// Shëno mesazhin si të lexuar
if (!$message['is_read']) {
    db_query("UPDATE messages SET is_read = 1 WHERE id = ?", [$id]);
}

// Merr të gjitha përgjigjet për këtë mesazh
$replies = db_fetch_all("
    SELECT mr.*, u.fullname AS admin_name 
    FROM message_replies mr
    JOIN users u ON mr.admin_id = u.id
    WHERE mr.message_id = ?
    ORDER BY mr.created_at ASC
", [$id]);

// Procesimi i përgjigjes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reply_subject = $_POST['subject'] ?? '';
    $reply_message = $_POST['message'] ?? '';
    $admin_id = $_SESSION['user_id']; // ID e adminit të loguar
    
    // Valido dhe dërgo email
    if (!empty($reply_subject) && !empty($reply_message)) {
        $to_email = $message['email'];
        $to_name = $message['fullname'];
        
        // Përdor funksionin për dërgimin e email-it
        $mail_sent = send_custom_email($to_email, $to_name, $reply_subject, $reply_message);
        
        if ($mail_sent) {
            // Ruaj përgjigjen në databazë
            db_query("
                INSERT INTO message_replies (message_id, admin_id, subject, message)
                VALUES (?, ?, ?, ?)
            ", [$id, $admin_id, $reply_subject, $reply_message]);
            
            // Shëno mesazhin si "i është kthyer përgjigje"
            db_query("UPDATE messages SET is_replied = 1 WHERE id = ?", [$id]);
            
            $_SESSION['success'] = "Përgjigja u dërgua me sukses!";
            header("Location: view_message.php?id=$id");
            exit();
        } else {
            $_SESSION['error'] = "Gabim në dërgimin e email-it.";
        }
    } else {
        $_SESSION['error'] = "Ju lutemi plotësoni të gjitha fushat.";
    }
}

$page_title = "Shiko Mesazhin";
include_once 'includes/header.php';
?>

<div class="container py-5">
    <h1 class="mb-4">Shiko Mesazhin</h1>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $_SESSION['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <!-- Mesazhi origjinal -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">Mesazhi origjinal</h3>
                <span class="badge bg-light text-dark">
                    <?= date('d/m/Y H:i', strtotime($message['created_at'])) ?>
                </span>
            </div>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <strong>Derguesi:</strong> <?= htmlspecialchars($message['fullname']) ?>
            </div>
            <div class="mb-3">
                <strong>Email:</strong> <?= htmlspecialchars($message['email']) ?>
            </div>
            <div class="mb-3">
                <strong>Subjekti:</strong> <?= htmlspecialchars($message['subject']) ?>
            </div>
            <div class="mb-3">
                <strong>Tipi:</strong>
                <?php 
                $types = [
                    'partneritet' => 'Partneritet',
                    'konsulence' => 'Konsulencë',
                    'konsultim' => 'Konsultim'
                ];
                echo $types[$message['type']] ?? $message['type'];
                ?>
            </div>
            <div class="mb-3">
                <strong>Statusi:</strong>
                <?php if ($message['is_replied']): ?>
                    <span class="badge bg-info">i është kthyer përgjigje</span>
                <?php elseif ($message['is_read']): ?>
                    <span class="badge bg-success">E lexuar</span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark">E re</span>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <strong>Mesazhi:</strong>
                <p class="p-3 bg-light rounded"><?= nl2br(htmlspecialchars($message['message'])) ?></p>
            </div>
        </div>
    </div>
    
    <!-- Historia e komunikimit -->
    <?php if (!empty($replies)): ?>
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h3 class="mb-0">Historia e komunikimit</h3>
        </div>
        <div class="card-body">
            <?php foreach ($replies as $reply): ?>
                <div class="card mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Përgjigje nga:</strong> <?= htmlspecialchars($reply['admin_name']) ?>
                        </div>
                        <span class="text-muted">
                            <?= date('d/m/Y H:i', strtotime($reply['created_at'])) ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <strong>Subjekti:</strong> <?= htmlspecialchars($reply['subject']) ?>
                        </div>
                        <div>
                            <strong>Përmbajtja:</strong>
                            <p class="p-3 bg-white border rounded"><?= nl2br(htmlspecialchars($reply['message'])) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Forma për përgjigje -->
    <div class="card">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Dërgo Përgjigje</h3>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label for="subject" class="form-label">Subjekti</label>
                    <input type="text" class="form-control" id="subject" name="subject" 
                           value="Re: <?= htmlspecialchars($message['subject']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Mesazhi</label>
                    <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane me-1"></i> Dërgo
                </button>
            </form>
        </div>
    </div>
</div>

<?php
include_once 'includes/footer.php';