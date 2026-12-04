<?php
$pdo = require __DIR__ . '/includes/database.php';
$products = $pdo->query('SELECT slug, name, manufacturer, car_brand, price, image_path, image_alt FROM products ORDER BY name')->fetchAll();
$modelBrands = array_values(array_unique(array_column($products, 'manufacturer')));
$carBrands = array_values(array_unique(array_column($products, 'car_brand')));
sort($modelBrands, SORT_NATURAL | SORT_FLAG_CASE);
sort($carBrands, SORT_NATURAL | SORT_FLAG_CASE);

$maximumPrice = 1;
foreach ($products as $product) {
    $maximumPrice = max($maximumPrice, (int) ceil((float) $product['price']));
}

$filterKey = static function ($value) {
    return strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $value), '-'));
};

$pageTitle = 'Store | Modelcarshop';
require __DIR__ . '/includes/header.php';
?>

    <main>
    <section class="store-hero">
        <div class="store-hero-content">
            <p class="eyebrow">SHOP THE COLLECTION</p>
            <h1>Model cars for collectors</h1>
            <p class="store-hero-text">Browse our selection of model cars from trusted brands, available in a variety of scales and styles.</p>
        </div>
    </section>

    <section class="store-layout" aria-label="Product collection">
        <aside class="store-filters">
            <div class="filter-heading">
                <p class="eyebrow">REFINE YOUR SEARCH</p>
                <h2>Find your model</h2>
            </div>

            <fieldset class="filter-group">
                <legend>Model brand</legend>
                <?php foreach ($modelBrands as $brand): ?>
                    <label><input type="checkbox" name="model-brand" value="<?= htmlspecialchars($filterKey($brand), ENT_QUOTES, 'UTF-8') ?>" checked> <span><?= htmlspecialchars($brand, ENT_QUOTES, 'UTF-8') ?></span></label>
                <?php endforeach; ?>
            </fieldset>

            <fieldset class="filter-group">
                <legend>Car brand</legend>
                <?php foreach ($carBrands as $brand): ?>
                    <label><input type="checkbox" name="car-brand" value="<?= htmlspecialchars($filterKey($brand), ENT_QUOTES, 'UTF-8') ?>" checked> <span><?= htmlspecialchars($brand, ENT_QUOTES, 'UTF-8') ?></span></label>
                <?php endforeach; ?>
            </fieldset>

            <div class="filter-group price-filter">
                <label for="price-range">Maximum price <strong>$<output id="price-value"><?= number_format($maximumPrice) ?></output></strong></label>
                <input id="price-range" type="range" min="0" max="<?= $maximumPrice ?>" value="<?= $maximumPrice ?>" step="1">
                <div class="range-labels"><span>$0</span><span>$<?= number_format($maximumPrice) ?></span></div>
            </div>

            <button class="clear-filters" type="button" id="clear-filters">Reset filters</button>
        </aside>

        <div class="store-results">
            <div class="results-heading">
                <p><strong id="result-count"><?= count($products) ?></strong> models available</p>
                <span>Curated for collectors</span>
            </div>
            <div class="store-items">
                <?php foreach ($products as $product): ?>
                    <?php
                    $manufacturerKey = $filterKey($product['manufacturer']);
                    $carBrandKey = $filterKey($product['car_brand']);
                    $detailsUrl = 'details.php?slug=' . rawurlencode($product['slug']);
                    ?>
                    <article class="store-item" data-model-brand="<?= htmlspecialchars($manufacturerKey, ENT_QUOTES, 'UTF-8') ?>" data-car-brand="<?= htmlspecialchars($carBrandKey, ENT_QUOTES, 'UTF-8') ?>" data-price="<?= htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8') ?>">
                        <a class="store-item-image" href="<?= htmlspecialchars($detailsUrl, ENT_QUOTES, 'UTF-8') ?>" aria-label="View <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?> details">
                            <img src="<?= htmlspecialchars($product['image_path'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($product['image_alt'], ENT_QUOTES, 'UTF-8') ?>">
                        </a>
                        <div class="item-info">
                            <p class="item-brand"><?= htmlspecialchars($product['manufacturer'], ENT_QUOTES, 'UTF-8') ?> <span>•</span> <?= htmlspecialchars($product['car_brand'], ENT_QUOTES, 'UTF-8') ?></p>
                            <h3><a href="<?= htmlspecialchars($detailsUrl, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></a></h3>
                            <p class="price">$<?= number_format((float) $product['price'], 2, '.', ',') ?></p>
                            <a class="button" href="<?= htmlspecialchars($detailsUrl, ENT_QUOTES, 'UTF-8') ?>">View details</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="no-results" id="no-results" hidden>No models match those filters. Try broadening your search.</p>
        </div>
    </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>