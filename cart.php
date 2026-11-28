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
$cart = db_fetch("SELECT * FROM carts WHERE user_id = ? ORDER BY created_at DESC LIMIT 1", [$user_id]);

$cart_items = [];
$total_price = 0;

if ($cart) {
    $cart_id = $cart['id'];
    $cart_items = db_fetch_all("SELECT ci.*, p.name, p.total_price, p.image 
                               FROM cart_items ci 
                               JOIN products p ON ci.product_id = p.id 
                               WHERE ci.cart_id = ?", [$cart_id]);
    
    foreach ($cart_items as $item) {
        $total_price += $item['total_price'] * $item['quantity'];
    }
}
?>

<div class="container py-5">
    <h1 class="section-title">Shporta Ime</h1>
    
    <?php if (empty($cart_items)): ?>
        <div class="alert alert-info">Shporta juaj është bosh.</div>
        <a href="products.php" class="btn btn-custom">Shiko Produktet</a>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produkti</th>
                        <th>Çmimi</th>
                        <th>Sasia</th>
                        <th>Total</th>
                        <th>Veprimet</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?= BASE_URL ?>uploads/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>" width="60" class="me-3">
                                    <div><?= htmlspecialchars($item['name']) ?></div>
                                </div>
                            </td>
                            <td><?= $item['total_price'] ?> €</td>
                            <td>
                                <form method="POST" action="update_cart_item.php" class="d-inline">
                                    <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                    <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" class="form-control" style="width: 80px;">
                                    <button type="submit" class="btn btn-sm btn-primary mt-1">Përditëso</button>
                                </form>
                            </td>
                            <td><?= $item['total_price'] * $item['quantity'] ?> €</td>
                            <td>
                                <a href="remove_from_cart.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-danger">Fshi</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Totali:</strong></td>
                        <td colspan="2"><strong><?= $total_price ?> €</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="text-end mt-4">
            <a href="checkout.php" class="btn btn-custom btn-lg">Vazhdo me Porosinë</a>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';