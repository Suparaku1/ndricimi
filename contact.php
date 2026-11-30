<?php
require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';
require_once 'mail_functions.php';

// Procesimi i formës së kontaktit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Në një sistem real, këtu do të dërgohej email ose ruhej në bazën e të dhënave
    $success = true; // Simulim suksesi

    // Shtoni këtë pjesë për të ruajtur mesazhin në databazë
    $fullname = $_POST['first_name'] . ' ' . $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $application = $_POST['application'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $comments = $_POST['comments'] ?? '';

    // Krijo mesazhin e plotë
    $message_content = "Emri: $fullname\n";
    $message_content .= "Email: $email\n";
    $message_content .= "Telefoni: $phone\n";
    $message_content .= "Aplikacioni: $application\n";
    $message_content .= "Qyteti: $city\n";
    $message_content .= "Shteti: $state\n\n";
    $message_content .= "Komentet:\n$comments";

    // Ruaj në databazë
    db_query("
        INSERT INTO messages (fullname, email, subject, message, type)
        VALUES (?, ?, ?, ?, 'konsultim')
    ", [$fullname, $email, "Konsultim Profesional: $application", $message_content]);

    notify_admin("Konsultim i ri: $application", ['Emri' => $fullname, 'Email' => $email, 'Telefoni' => $phone, 'Aplikacioni' => $application, 'Qyteti' => $city, 'Shteti' => $state, 'Komentet' => $comments], $email, $fullname);
}
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="section-title">Konsultim Profesional</h1>
            <p class="text-center mb-5">Plotësoni detajet e projektit tuaj dhe një ekspert i ndriçimit do t'ju kontaktojë brenda 24 orëve.</p>
            
            <?php if (isset($success) && $success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Faleminderit për mesazhin! Një ekspert do t'ju kontaktojë së shpejti.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <div class="contact-info bg-primary text-white p-4 rounded mb-4">
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-phone-alt fa-2x me-3"></i>
                    <div>
                        <h5 class="mb-0">Na telefononi</h5>
                        <p class="mb-0">+355 69 27 10 558</p>
                    </div>
                </div>
                <p class="mb-0">Keni pyetje? Ne jemi këtu për t'ju ndihmuar.</p>
            </div>
            
            <form id="contact-form" method="POST" class="bg-white p-4 rounded shadow-sm">
                <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                        <label for="first_name" class="form-label">Emri*</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="last_name" class="form-label">Mbiemri*</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" required>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email*</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Telefoni*</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="application" class="form-label">Aplikacioni*</label>
                    <select class="form-select" id="application" name="application" required>
                        <option value="">Zgjidhni një aplikacion</option>
                        <option value="pathway">Ndriçim Rrugësh & Parkesh</option>
                        <option value="street">Ndriçim Rrugësh</option>
                        <option value="park">Ndriçim Parkesh</option>
                        <option value="garden">Ndriçim Kopshtesh</option>
                        <option value="commercial">Ndriçim Komercial</option>
                        <option value="other">Tjetër</option>
                    </select>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                        <label for="city" class="form-label">Qyteti i Instalimit*</label>
                        <input type="text" class="form-control" id="city" name="city" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="state" class="form-label">Shteti i Instalimit*</label>
                        <select class="form-select" id="state" name="state" required>
                            <option value="Albania">Shqipëri</option>
                            <option value="Kosovo">Kosovë</option>
                            <option value="North Macedonia">Maqedonia e Veriut</option>
                            <option value="Montenegro">Mali i Zi</option>
                            <option value="other">Tjetër</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="comments" class="form-label">Komentet (Opsionale)</label>
                    <textarea class="form-control" id="comments" name="comments" rows="4"></textarea>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-custom btn-lg">Dërgo Kerkesën</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';