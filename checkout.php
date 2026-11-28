<?php
session_start();
require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user = db_fetch("SELECT * FROM users WHERE id = ?", [$user_id]);
$cart = db_fetch("SELECT * FROM carts WHERE user_id = ? ORDER BY created_at DESC LIMIT 1", [$user_id]);

if (!$cart) {
    header('Location: cart.php');
    exit;
}

$cart_id = $cart['id'];
$cart_items = db_fetch_all("SELECT ci.*, p.name, p.total_price 
                           FROM cart_items ci 
                           JOIN products p ON ci.product_id = p.id 
                           WHERE ci.cart_id = ?", [$cart_id]);

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

$total_price = 0;
foreach ($cart_items as $item) {
    $total_price += $item['total_price'] * $item['quantity'];
}

$shipping_cost = 4.00;
$grand_total = $total_price + $shipping_cost;
?>

<div class="container py-5">
    <h1 class="section-title">Pagesa</h1>
    
    <div class="row">
        <div class="col-md-7">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h2>Detajet e Klientit</h2>
                </div>
                <div class="card-body">
                    <form id="checkout-form" method="POST" action="place_order.php">
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Emri i Plotë*</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" value="<?= htmlspecialchars($user['fullname']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email*</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Telefoni*</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Adresa e Plotë*</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                            <small class="form-text text-muted">Qyteti, Zona, Lagjia, Rruga, Numri i Ndërtesës</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="city" class="form-label">Shteti*</label>
                            <input type="text" class="form-control" id="city" name="city" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Metoda e Pagesës*</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash" checked>
                                <label class="form-check-label" for="cash">
                                    Pagesa në dorëzim (me postë)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="card" value="card">
                                <label class="form-check-label" for="card">
                                    Pagesa me Kartë Krediti
                                </label>
                            </div>
                        </div>
                        
                        <!-- Forma e fshehur për pagesën me kartë -->
                        <div id="card-payment" class="bg-light p-4 rounded mb-4" style="display: none;">
                            <h5>Detajet e Kartës</h5>
                            <div class="mb-3">
                                <label for="card_number" class="form-label">Numri i Kartës*</label>
                                <input type="text" class="form-control" id="card_number" name="card_number" placeholder="1234 5678 9012 3456">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="expiry" class="form-label">Skadimi*</label>
                                    <input type="text" class="form-control" id="expiry" name="expiry" placeholder="MM/YY">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cvv" class="form-label">CVV*</label>
                                    <input type="text" class="form-control" id="cvv" name="cvv" placeholder="123">
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="cart_id" value="<?= $cart_id ?>">
                        <input type="hidden" name="total_price" value="<?= $grand_total ?>">
                        <input type="hidden" name="shipping_cost" value="<?= $shipping_cost ?>">
                        
                        <button type="submit" class="btn btn-custom btn-lg w-100">Konfirmo Porosinë</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h2>Përmbledhje e Porosisë</h2>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Nëntotali:</span>
                        <span><?= number_format($total_price, 2) ?> €</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Transporti:</span>
                        <span><?= number_format($shipping_cost, 2) ?> €</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Totali:</span>
                        <span><?= number_format($grand_total, 2) ?> €</span>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="mb-3">Produktet:</h5>
                    <ul class="list-group">
                        <?php foreach ($cart_items as $item): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?= htmlspecialchars($item['name']) ?>
                                <span class="badge bg-primary rounded-pill"><?= $item['quantity'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
        const cardPayment = document.getElementById('card-payment');
        
        paymentMethods.forEach(method => {
            method.addEventListener('change', function() {
                if (this.value === 'card') {
                    cardPayment.style.display = 'block';
                    // Bëj fushat e detajuara të detyrueshme
                    document.getElementById('card_number').required = true;
                    document.getElementById('expiry').required = true;
                    document.getElementById('cvv').required = true;
                } else {
                    cardPayment.style.display = 'none';
                    document.getElementById('card_number').required = false;
                    document.getElementById('expiry').required = false;
                    document.getElementById('cvv').required = false;
                }
            });
        });
    });
</script>

<?php
require_once 'includes/footer.php';
?>