<?php
$pageTitle = $pageTitle ?? 'Modelcarshop';
require_once __DIR__ . '/cart.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="Images/Icon.png">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <div class="header">
        <a class="logo" href="index.php">
            <img src="Images/Logo.png" alt="Modelcarshop logo">
        </a>
        <nav class="navigation" aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a href="store.php">Store</a>
            <a href="contact.php">Contact</a>
            <a href="cart.php">Cart (<?= webshop_cart_count() ?>)</a>
            <a href="login.php">Login</a>
        </nav>
    </div>
