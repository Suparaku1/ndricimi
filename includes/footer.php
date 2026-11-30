    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>Klubi i Robotikës</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Shkolla Teknike Elektrike " Gjergj Canco "</p>
                    <p><i class="fas fa-globe me-2"></i> <a href="https://gjergjcanco.edu.al/" target="_blank" rel="noopener">https://gjergjcanco.edu.al/</a></p>
                    <p><i class="fas fa-phone me-2"></i> 04 248 5858</p>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5>Krijuesit</h5>
                    <div class="creator-info mb-3">
                        <h6>Esmerald Suparaku</h6>
                        <p class="mb-0"><i class="fas fa-phone me-2"></i> +355 69 27 10 558</p>
                        <p class="mb-0"><i class="fas fa-envelope me-2"></i> elektroniksuparaku@gmail.com</p>
                    </div>
                    <div class="creator-info">
                        <h6>Silvana Kasemi</h6>
                        <p class="mb-0"><i class="fas fa-phone me-2"></i> +355 69 25 43 076</p>
                        <p class="mb-0"><i class="fas fa-envelope me-2"></i> silvanakasemi@gmail.com</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <h5>Lidhje të Shpejta</h5>
                    <div class="footer-links">
                        <a href="<?= BASE_URL ?>">Kryefaqa</a>
                        <a href="<?= BASE_URL ?>products.php">Produktet</a>
                        <a href="<?= BASE_URL ?>about.php">Rreth Nesh</a>
                        <a href="<?= BASE_URL ?>contact.php">Kontakto</a>
                    </div>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Të gjitha të drejtat e rezervuara.</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Inicializimi i tooltip-ave
            $('[data-bs-toggle="tooltip"]').tooltip();
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Validimi i fjalëkalimit
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            
            if (password && confirmPassword) {
                function validatePassword() {
                    if (password.value !== confirmPassword.value) {
                        confirmPassword.setCustomValidity("Fjalëkalimet nuk përputhen");
                    } else {
                        confirmPassword.setCustomValidity('');
                    }
                }
                
                password.onchange = validatePassword;
                confirmPassword.onkeyup = validatePassword;
            }
            
            // Validimi i formës së kontaktit
            const contactForm = document.getElementById('contact-form');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    const requiredFields = contactForm.querySelectorAll('[required]');
                    let valid = true;
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            valid = false;
                            field.classList.add('is-invalid');
                        } else {
                            field.classList.remove('is-invalid');
                        }
                    });
                    
                    if (!valid) {
                        e.preventDefault();
                        alert('Ju lutem plotësoni të gjitha fushat e detyrueshme!');
                    }
                });
            }
        });

        function printInvoice(orderId) {
    window.open('<?= BASE_URL ?>invoice.php?id=' + orderId, '_blank');
}
    function printInvoice(orderId) {
    window.open('<?= BASE_URL ?>invoice.php?id=' + orderId, '_blank');
}
    </script>
</body>
</html>
<?php
ob_end_flush();