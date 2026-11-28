<?php
require_once 'db.php';
require_once 'includes/header.php';
require_once 'helpers.php';

$products = db_fetch_all("SELECT * FROM products");
?>

<div class="container py-5">
    <h1 class="section-title">Produktet Tona</h1>
    
    <div class="row">
        <?php foreach($products as $product): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="product-card">
                    <img src="<?= BASE_URL ?>uploads/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-img">
                    <div class="product-body">
                        <h3 class="product-title"><?= htmlspecialchars($product['name']) ?></h3>
                        <p><?= nl2br(htmlspecialchars(mb_substr($product['description'], 0, 100) . '...')) ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="product-price"><?= $product['total_price'] ?> €</span>
                            <a href="product_details.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-custom">Detajet</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
require_once 'includes/footer.php';