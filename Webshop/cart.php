<?php
require __DIR__ . '/includes/cart.php';
$pdo = require __DIR__ . '/includes/database.php';
$cartMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!webshop_cart_token_is_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        $cartMessage = 'Your session expired. Refresh the page and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'add') {
            $slug = $_POST['slug'] ?? '';
            $quantityValue = $_POST['quantity'] ?? '1';
            $quantity = is_string($quantityValue)
                ? filter_var($quantityValue, FILTER_VALIDATE_INT)
                : false;

            if (!is_string($slug) || $quantity === false || $quantity < 1 || $quantity > 99) {
                http_response_code(400);
                $cartMessage = 'Choose a valid product quantity between 1 and 99.';
            } else {
                $statement = $pdo->prepare('SELECT slug FROM products WHERE slug = :slug');
                $statement->execute(['slug' => $slug]);

                if ($statement->fetchColumn() === false) {
                    http_response_code(404);
                    $cartMessage = 'That model could not be found.';
                } else {
                    $currentQuantity = (int) ($_SESSION['cart'][$slug] ?? 0);
                    $_SESSION['cart'][$slug] = min(99, $currentQuantity + $quantity);
                    header('Location: cart.php?added=1');
                    exit;
                }
            }
        } elseif ($action === 'update') {
            $quantities = $_POST['quantity'] ?? [];
            if (!is_array($quantities)) {
                http_response_code(400);
                $cartMessage = 'The cart update was not valid.';
            } else {
                $updatedQuantities = [];
                foreach ($_SESSION['cart'] as $slug => $currentQuantity) {
                    if (!array_key_exists($slug, $quantities)) {
                        continue;
                    }

                    $quantity = is_string($quantities[$slug])
                        ? filter_var($quantities[$slug], FILTER_VALIDATE_INT)
                        : false;
                    if ($quantity === false || $quantity < 1 || $quantity > 99) {
                        http_response_code(400);
                        $cartMessage = 'Each quantity must be between 1 and 99.';
                        break;
                    }

                    $updatedQuantities[$slug] = $quantity;
                }

                if ($cartMessage === '') {
                    foreach ($updatedQuantities as $slug => $quantity) {
                        $_SESSION['cart'][$slug] = $quantity;
                    }
                    header('Location: cart.php?updated=1');
                    exit;
                }
            }
        } elseif ($action === 'remove') {
            $slug = $_POST['slug'] ?? '';
            if (!is_string($slug) || !array_key_exists($slug, $_SESSION['cart'])) {
                http_response_code(400);
                $cartMessage = 'That item is not in your cart.';
            } else {
                unset($_SESSION['cart'][$slug]);
                header('Location: cart.php?removed=1');
                exit;
            }
        } else {
            http_response_code(400);
            $cartMessage = 'That cart action is not supported.';
        }
    }
}

$items = webshop_cart_products($pdo);
$total = array_sum(array_column($items, 'subtotal'));
$pageTitle = 'Your cart | Modelcarshop';
require __DIR__ . '/includes/header.php';
?>

<main class="cart-page">
    <div class="cart-heading">
        <p class="eyebrow">YOUR COLLECTION</p>
        <h1>Your cart</h1>
        <p>Review your models before you head to checkout.</p>
    </div>

    <?php if ($cartMessage !== ''): ?>
        <p class="cart-notice cart-error" role="alert"><?= webshop_cart_escape($cartMessage) ?></p>
    <?php elseif (isset($_GET['added'])): ?>
        <p class="cart-notice" role="status">Added to your cart.</p>
    <?php elseif (isset($_GET['updated'])): ?>
        <p class="cart-notice" role="status">Your cart has been updated.</p>
    <?php elseif (isset($_GET['removed'])): ?>
        <p class="cart-notice" role="status">The item has been removed.</p>
    <?php endif; ?>

    <?php if ($items === []): ?>
        <section class="cart-empty">
            <h2>Your cart is waiting for its first model.</h2>
            <p>Browse the collection and add a car to get started.</p>
            <a class="button" href="store.php">Explore the collection <span aria-hidden="true">→</span></a>
        </section>
    <?php else: ?>
        <div class="cart-content">
            <form class="cart-items" action="cart.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= webshop_cart_escape($_SESSION['cart_csrf_token']) ?>">
                <input type="hidden" name="action" value="update">
                <?php foreach ($items as $item): ?>
                    <article class="cart-item">
                        <img src="<?= webshop_cart_escape($item['image_path']) ?>" alt="<?= webshop_cart_escape($item['image_alt']) ?>">
                        <div class="cart-item-info">
                            <h2><?= webshop_cart_escape($item['name']) ?></h2>
                            <p>$<?= number_format((float) $item['price'], 2, '.', ',') ?> each</p>
                            <label for="quantity-<?= webshop_cart_escape($item['slug']) ?>">Quantity</label>
                            <input id="quantity-<?= webshop_cart_escape($item['slug']) ?>" name="quantity[<?= webshop_cart_escape($item['slug']) ?>]" type="number" min="1" max="99" value="<?= (int) $item['quantity'] ?>">
                        </div>
                        <div class="cart-item-total">
                            <strong>$<?= number_format($item['subtotal'], 2, '.', ',') ?></strong>
                            <button class="cart-remove" type="submit" form="remove-<?= webshop_cart_escape($item['slug']) ?>">Remove</button>
                        </div>
                    </article>
                <?php endforeach; ?>
                <button class="cart-update" type="submit">Update cart</button>
            </form>

            <?php foreach ($items as $item): ?>
                <form id="remove-<?= webshop_cart_escape($item['slug']) ?>" action="cart.php" method="post" hidden>
                    <input type="hidden" name="csrf_token" value="<?= webshop_cart_escape($_SESSION['cart_csrf_token']) ?>">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="slug" value="<?= webshop_cart_escape($item['slug']) ?>">
                </form>
            <?php endforeach; ?>

            <aside class="cart-summary">
                <p class="eyebrow">ORDER SUMMARY</p>
                <h2>Subtotal <strong>$<?= number_format($total, 2, '.', ',') ?></strong></h2>
                <p>Shipping and any applicable taxes will be confirmed with your order.</p>
                <a class="button" href="checkout.php">Continue to checkout <span aria-hidden="true">→</span></a>
                <a class="cart-continue" href="store.php">Continue shopping</a>
            </aside>
        </div>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
