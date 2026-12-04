<?php
$pdo = require __DIR__ . '/database.php';
$statement = $pdo->prepare('SELECT * FROM products WHERE slug = :slug');
$statement->execute(['slug' => $productSlug]);
$product = $statement->fetch();

if ($product === false) {
    http_response_code(404);
    $pageTitle = 'Product not found | Modelcarshop';
    require __DIR__ . '/header.php';
    ?>
    <main class="product-detail">
        <h1>Product not found</h1>
        <p>This model is not in our collection.</p>
        <a class="button" href="store.php">Back to the store</a>
    </main>
    <?php
    require __DIR__ . '/footer.php';
    return;
}

$escape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$pageTitle = $product['name'] . ' | Modelcarshop';
require __DIR__ . '/header.php';

$specifications = [
    'Manufacturer' => $product['manufacturer'],
    'Car' => $product['car_model'],
];

if ($product['finish'] !== null && $product['finish'] !== '') {
    $specifications['Finish'] = $product['finish'];
}

if ($product['product_level'] !== null && $product['product_level'] !== '') {
    $specifications['Level'] = $product['product_level'];
}

$specifications['Scale'] = $product['scale'];
?>
<main class="product-detail">
    <p class="breadcrumb"><a href="store.php">Store</a> / <?= $escape($product['car_brand']) ?> / <?= $escape($product['manufacturer']) ?></p>
    <section class="product-detail-grid">
        <div class="product-gallery">
            <img src="<?= $escape($product['image_path']) ?>" alt="<?= $escape($product['image_alt']) ?>">
        </div>
        <div class="product-summary">
            <p class="eyebrow"><?= $escape($product['manufacturer']) ?></p>
            <h1><?= $escape($product['name']) ?></h1>
            <p class="price">$<?= number_format((float) $product['price'], 2, '.', ',') ?></p>
            <p class="product-description"><?= $escape($product['description']) ?></p>
            <div class="product-specs">
                <?php foreach ($specifications as $label => $value): ?>
                    <div><span><?= $escape($label) ?></span><strong><?= $escape($value) ?></strong></div>
                <?php endforeach; ?>
            </div>
            <form class="product-actions" action="cart.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= webshop_cart_escape($_SESSION['cart_csrf_token']) ?>">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="slug" value="<?= $escape($product['slug']) ?>">
                <div class="quantity">
                    <button type="button" data-quantity="minus" aria-label="Decrease quantity">−</button>
                    <input type="number" name="quantity" value="1" min="1" max="99" aria-label="Quantity">
                    <button type="button" data-quantity="plus" aria-label="Increase quantity">+</button>
                </div>
                <button class="button" type="submit"><?= $escape($product['action_label']) ?></button>
            </form>
            <p class="stock" data-stock><?= $escape($product['stock_status']) ?></p>
        </div>
    </section>
</main>
<?php require __DIR__ . '/footer.php'; ?>
