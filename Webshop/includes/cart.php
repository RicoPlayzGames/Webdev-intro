<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['cart_csrf_token'])) {
    $_SESSION['cart_csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function webshop_cart_escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function webshop_cart_count()
{
    return array_sum(array_map('intval', $_SESSION['cart']));
}

function webshop_cart_token_is_valid($token)
{
    return is_string($token)
        && hash_equals($_SESSION['cart_csrf_token'], $token);
}

function webshop_cart_products(PDO $pdo)
{
    $cart = $_SESSION['cart'];
    if ($cart === []) {
        return [];
    }

    $slugs = array_keys($cart);
    $placeholders = implode(', ', array_fill(0, count($slugs), '?'));
    $statement = $pdo->prepare(
        'SELECT slug, name, price, image_path, image_alt FROM products WHERE slug IN (' . $placeholders . ')'
    );
    $statement->execute($slugs);
    $products = [];

    foreach ($statement->fetchAll() as $product) {
        $quantity = max(1, min(99, (int) ($cart[$product['slug']] ?? 1)));
        $product['quantity'] = $quantity;
        $product['subtotal'] = (float) $product['price'] * $quantity;
        $products[] = $product;
    }

    return $products;
}
