## Color Palette

**60%: #0B1F44** – Primary  
Main background and large elements.

**30%: #2A5298** – Secondary  
Accents, shapes, sections and details.

**10%: #FFAB00** – Accent  
Highlight buttons, CTAs and key elements.

### Additional Colors

- **Near Black:** #121212
- **Charcoal:** #181818
- **Slate:** #252525
- **Light Blue:** #4A90E2
- **Accent Glow:** #FFC107
- **Highlight:** #FFFFFF

## Shared page layout

Every PHP page loads the shared header and footer from `includes/`. Set `$pageTitle` before loading the header when a page needs its own title:

```php
<?php
$pageTitle = 'Store | Modelcarshop';
require __DIR__ . '/includes/header.php';
?>

<!-- Page content goes here. -->

<?php require __DIR__ . '/includes/footer.php'; ?>
```

## Database setup

The shop uses MySQL/MariaDB through PDO. Import `includes/database.sql` with phpMyAdmin or the MySQL command line; it creates the `modelautoshop` database, the `products` and `users` tables, and the sample products. Make sure PHP's `pdo_mysql` extension is enabled.

Configure these environment variables for the PHP web server:

- `DB_HOST` (optional; defaults to `mysql_db` for the Docker setup)
- `DB_NAME` (optional; defaults to `modelautoshop`)
- `DB_USER` (required)
- `DB_PASSWORD` (required; may be empty for a local database account)
- `CONTACT_EMAIL` (required to receive contact messages and submitted orders; PHP's `mail()` must also be configured)

The store, product detail, and cart pages load product data using `includes/database.php`. The cart is stored in the PHP session. Checkout emails order details to `CONTACT_EMAIL`; no online payment is processed. The `users` table is ready for account data, but login and registration are not connected to it yet.