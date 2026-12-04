<?php
$pageTitle = 'Modelcarshop';
require __DIR__ . '/includes/header.php';
?>

    <main>
        <section class="hero">
            <div class="hero-content">
                <p class="eyebrow">COLLECT YOUR PASSION</p>
                <h1>Small cars.<br><span>Big character.</span></h1>
                <p class="hero-text">Discover a carefully selected collection of model cars for collectors, enthusiasts and anyone who loves great design.</p>
                <a class="button" href="store.php">Explore the collection <span aria-hidden="true">→</span></a>
            </div>
            <div class="hero-badge" aria-hidden="true">
                <span>EST.</span>
                <strong>MC</strong>
                <span>MODEL CAR SHOP</span>
            </div>
        </section>

        <section class="content-section brands-section">
            <div class="section-heading">
                <p class="eyebrow">OUR SELECTION</p>
                <h2>Brands worth collecting</h2>
                <p>We have a wide range of trusted brands available for every kind of collector.</p>
            </div>
            <a class="brand-image" href="Images/Brands.jpg">
                <img src="Images/Brands.jpg" alt="Brands available in our webshop">
                <span>View all brands <span aria-hidden="true">↗</span></span>
            </a>
        </section>

        <section class="content-section scale-section">
            <div class="section-heading">
                <p class="eyebrow">FIND YOUR FIT</p>
                <h2>Choose your scale</h2>
                <p>From detailed showpieces to pocket-sized icons, find the scale that suits your collection.</p>
            </div>
            <ul class="scale-list">
                <li><span>01</span><strong>1:18</strong><small>Detailed display model</small></li>
                <li><span>02</span><strong>1:24</strong><small>Classic choice</small></li>
                <li><span>03</span><strong>1:32</strong><small>Easy to collect</small></li>
                <li><span>04</span><strong>1:43</strong><small>Collector favourite</small></li>
                <li><span>05</span><strong>1:64</strong><small>Pocket size</small></li>
            </ul>
        </section>
    </main>

<?php require __DIR__ . '/includes/footer.php'; ?>