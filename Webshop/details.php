<?php
$productSlug = isset($_GET['slug']) && is_string($_GET['slug']) ? $_GET['slug'] : '';
require __DIR__ . '/includes/product-detail.php';