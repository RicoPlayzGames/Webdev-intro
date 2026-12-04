<?php
require __DIR__ . '/includes/cart.php';
$pdo = require __DIR__ . '/includes/database.php';
$formValues = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'address' => '',
    'address2' => '',
    'postal_code' => '',
    'city' => '',
    'country' => '',
    'notes' => '',
];
$formError = '';
$orderReference = $_SESSION['checkout_success'] ?? '';
unset($_SESSION['checkout_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formValues as $field => $default) {
        $postedValue = $_POST[$field] ?? '';
        $formValues[$field] = is_string($postedValue) ? trim($postedValue) : '';
    }

    $validLengths = strlen($formValues['name']) <= 120
        && strlen($formValues['email']) <= 254
        && strlen($formValues['phone']) <= 40
        && strlen($formValues['address']) <= 200
        && strlen($formValues['address2']) <= 200
        && strlen($formValues['postal_code']) <= 20
        && strlen($formValues['city']) <= 100
        && strlen($formValues['country']) <= 100
        && strlen($formValues['notes']) <= 1000;
    $validRequiredFields = $formValues['name'] !== ''
        && filter_var($formValues['email'], FILTER_VALIDATE_EMAIL) !== false
        && $formValues['address'] !== ''
        && $formValues['postal_code'] !== ''
        && $formValues['city'] !== ''
        && $formValues['country'] !== '';

    if (!webshop_cart_token_is_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        $formError = 'Your session expired. Refresh the page and try again.';
    } elseif (!$validLengths || !$validRequiredFields) {
        $formError = 'Check that all required fields are filled in and within their character limits.';
    } elseif ($_SESSION['cart'] === []) {
        $formError = 'Your cart is empty. Add a model before checking out.';
    } else {
        $items = webshop_cart_products($pdo);
        $total = array_sum(array_column($items, 'subtotal'));
        $contactEmail = getenv('CONTACT_EMAIL');

        if ($items === []) {
            $formError = 'The items in your cart are no longer available. Please review your cart.';
        } elseif (!$contactEmail || filter_var($contactEmail, FILTER_VALIDATE_EMAIL) === false) {
            $formError = 'Checkout is not configured yet. Please try again later.';
        } else {
            $orderReference = strtoupper(bin2hex(random_bytes(4)));
            $subject = 'Modelcarshop order ' . $orderReference;
            $body = "New order: {$orderReference}\n\n"
                . "Customer: {$formValues['name']}\n"
                . "Email: {$formValues['email']}\n"
                . "Phone: {$formValues['phone']}\n"
                . "Delivery address:\n{$formValues['address']}\n";
            if ($formValues['address2'] !== '') {
                $body .= $formValues['address2'] . "\n";
            }
            $body .= "{$formValues['postal_code']} {$formValues['city']}\n"
                . "{$formValues['country']}\n\n"
                . "Items:\n";

            foreach ($items as $item) {
                $body .= "{$item['quantity']} x {$item['name']} — $"
                    . number_format($item['subtotal'], 2, '.', ',') . "\n";
            }

            $body .= "\nSubtotal: $" . number_format($total, 2, '.', ',') . "\n";
            if ($formValues['notes'] !== '') {
                $body .= "\nCustomer note:\n{$formValues['notes']}\n";
            }

            if (mail($contactEmail, $subject, $body, 'Reply-To: ' . $formValues['email'])) {
                $_SESSION['cart'] = [];
                $_SESSION['checkout_success'] = $orderReference;
                header('Location: checkout.php');
                exit;
            }

            $formError = 'We could not submit your order right now. Your cart is saved; please try again later.';
            $orderReference = '';
        }
    }
}

$items = webshop_cart_products($pdo);
$total = array_sum(array_column($items, 'subtotal'));
$pageTitle = 'Checkout | Modelcarshop';
require __DIR__ . '/includes/header.php';
?>

<main class="checkout-page">
    <div class="checkout-heading">
        <p class="eyebrow">ALMOST YOURS</p>
        <?php if ($orderReference !== ''): ?>
            <h1>Order received.</h1>
            <p>Thanks for your order. We have sent it to the shop and will be in touch using the email address you provided.</p>
        <?php else: ?>
            <h1>Checkout</h1>
            <p>Enter your delivery details to place your order.</p>
        <?php endif; ?>
    </div>

    <?php if ($orderReference !== ''): ?>
        <section class="checkout-success" role="status">
            <p class="eyebrow">ORDER REFERENCE</p>
            <h2>Order placed successfully</h2>
            <strong><?= webshop_cart_escape($orderReference) ?></strong>
            <p>Your order has been submitted. No payment has been taken.</p>
            <a class="button" href="store.php">Back to the store <span aria-hidden="true">→</span></a>
        </section>
    <?php elseif ($items === []): ?>
        <section class="cart-empty">
            <h2>Your cart is empty.</h2>
            <p>Add a model to your cart before checking out.</p>
            <a class="button" href="store.php">Explore the collection <span aria-hidden="true">→</span></a>
        </section>
    <?php else: ?>
        <?php if ($formError !== ''): ?>
            <div class="cart-notice cart-error" role="alert">
                <strong>Order was not placed</strong>
                <p><?= webshop_cart_escape($formError) ?></p>
            </div>
        <?php endif; ?>

        <div class="checkout-layout">
            <form class="checkout-form" action="checkout.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= webshop_cart_escape($_SESSION['cart_csrf_token']) ?>">
                <section class="checkout-fields" aria-labelledby="delivery-heading">
                    <p class="eyebrow">DELIVERY DETAILS</p>
                    <h2 id="delivery-heading">Where should we send it?</h2>

                    <div class="checkout-field-grid">
                        <div class="checkout-field checkout-field-wide">
                            <label for="checkout-name">Full name</label>
                            <input id="checkout-name" name="name" type="text" autocomplete="name" maxlength="120" value="<?= webshop_cart_escape($formValues['name']) ?>" required>
                        </div>
                        <div class="checkout-field">
                            <label for="checkout-email">Email address</label>
                            <input id="checkout-email" name="email" type="email" autocomplete="email" maxlength="254" value="<?= webshop_cart_escape($formValues['email']) ?>" required>
                        </div>
                        <div class="checkout-field">
                            <label for="checkout-phone">Phone <span>(optional)</span></label>
                            <input id="checkout-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" value="<?= webshop_cart_escape($formValues['phone']) ?>">
                        </div>
                        <div class="checkout-field checkout-field-wide">
                            <label for="checkout-address">Street address</label>
                            <input id="checkout-address" name="address" type="text" autocomplete="street-address" maxlength="200" value="<?= webshop_cart_escape($formValues['address']) ?>" required>
                        </div>
                        <div class="checkout-field checkout-field-wide">
                            <label for="checkout-address2">Apartment, suite, etc. <span>(optional)</span></label>
                            <input id="checkout-address2" name="address2" type="text" maxlength="200" value="<?= webshop_cart_escape($formValues['address2']) ?>">
                        </div>
                        <div class="checkout-field">
                            <label for="checkout-postal">Postal code</label>
                            <input id="checkout-postal" name="postal_code" type="text" autocomplete="postal-code" maxlength="20" value="<?= webshop_cart_escape($formValues['postal_code']) ?>" required>
                        </div>
                        <div class="checkout-field">
                            <label for="checkout-city">City</label>
                            <input id="checkout-city" name="city" type="text" autocomplete="address-level2" maxlength="100" value="<?= webshop_cart_escape($formValues['city']) ?>" required>
                        </div>
                        <div class="checkout-field checkout-field-wide">
                            <label for="checkout-country">Country</label>
                            <input id="checkout-country" name="country" type="text" autocomplete="country-name" maxlength="100" value="<?= webshop_cart_escape($formValues['country']) ?>" required>
                        </div>
                        <div class="checkout-field checkout-field-wide">
                            <label for="checkout-notes">Order notes <span>(optional)</span></label>
                            <textarea id="checkout-notes" name="notes" rows="4" maxlength="1000"><?= webshop_cart_escape($formValues['notes']) ?></textarea>
                        </div>
                    </div>
                </section>

                <p class="checkout-privacy-note">Your details will be used to process this order. Please don't include payment card information.</p>
                <button class="button checkout-submit" type="submit">Place order <span aria-hidden="true">→</span></button>
            </form>

            <aside class="cart-summary checkout-summary">
                <p class="eyebrow">YOUR ORDER</p>
                <h2>Order summary</h2>
                <?php foreach ($items as $item): ?>
                    <div class="checkout-summary-item">
                        <span><?= (int) $item['quantity'] ?> × <?= webshop_cart_escape($item['name']) ?></span>
                        <strong>$<?= number_format($item['subtotal'], 2, '.', ',') ?></strong>
                    </div>
                <?php endforeach; ?>
                <div class="checkout-summary-total">
                    <span>Subtotal</span>
                    <strong>$<?= number_format($total, 2, '.', ',') ?></strong>
                </div>
                <p>Shipping and any applicable taxes will be confirmed with your order.</p>
                <a class="cart-continue" href="cart.php">Edit cart</a>
            </aside>
        </div>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
