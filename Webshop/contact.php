<?php
$pageTitle = 'Contact | Modelcarshop';
$contactEmail = getenv('CONTACT_EMAIL');
$formValues = [
    'name' => '',
    'email' => '',
    'subject' => '',
    'message' => '',
];
$formError = '';
$formSent = false;
$escape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formValues as $field => $value) {
        $postedValue = $_POST[$field] ?? '';
        $formValues[$field] = is_string($postedValue) ? trim($postedValue) : '';
    }

    $validName = $formValues['name'] !== '' && strlen($formValues['name']) <= 120;
    $validEmail = filter_var($formValues['email'], FILTER_VALIDATE_EMAIL) !== false;
    $validSubject = strlen($formValues['subject']) <= 160;
    $validMessage = $formValues['message'] !== '' && strlen($formValues['message']) <= 5000;

    if (!$validName || !$validEmail || !$validSubject || !$validMessage) {
        $formError = 'Check your details and make sure your message is no longer than 5,000 characters.';
    } elseif (!$contactEmail || filter_var($contactEmail, FILTER_VALIDATE_EMAIL) === false) {
        $formError = 'The contact form is not configured yet. Please try again later.';
    } else {
        $subject = $formValues['subject'] !== ''
            ? preg_replace('/[\r\n]+/', ' ', $formValues['subject'])
            : 'New contact form message';
        $body = "Name: {$formValues['name']}\n"
            . "Email: {$formValues['email']}\n\n"
            . "Message:\n{$formValues['message']}";

        if (mail($contactEmail, $subject, $body, 'Reply-To: ' . $formValues['email'])) {
            $formSent = true;
            $formValues = array_fill_keys(array_keys($formValues), '');
        } else {
            $formError = 'We could not send your message right now. Please try again later.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<main>
    <section class="contact-hero">
        <p class="eyebrow">WE'RE HERE TO HELP</p>
        <h1>Let's talk <span>cars.</span></h1>
        <p>Have a question about a model, your collection, or the shop? Send us a message and we'll be happy to help.</p>
    </section>

    <section class="contact-layout" aria-label="Contact Modelcarshop">
        <div class="contact-intro">
            <p class="eyebrow">GET IN TOUCH</p>
            <h2>Every great collection starts with a conversation.</h2>
            <p>Whether you need a hand choosing your next model or have a question about an order, tell us what you need.</p>

            <div class="contact-points">
                <article class="contact-point">
                    <span class="contact-point-number">01</span>
                    <div>
                        <h3>Model questions</h3>
                        <p>Ask us about a car, its scale, or the details that make it special.</p>
                    </div>
                </article>
                <article class="contact-point">
                    <span class="contact-point-number">02</span>
                    <div>
                        <h3>Order support</h3>
                        <p>Need help with an order? Include any useful details in your message.</p>
                    </div>
                </article>
                <article class="contact-point">
                    <span class="contact-point-number">03</span>
                    <div>
                        <h3>Something else?</h3>
                        <p>We'd love to hear your feedback, ideas, and questions.</p>
                    </div>
                </article>
            </div>

            <a class="contact-store-link" href="store.php">Explore the collection <span aria-hidden="true">→</span></a>
        </div>

        <form class="contact-form" action="contact.php" method="post">
            <div class="contact-form-heading">
                <p class="eyebrow">DROP US A LINE</p>
                <h2>Send a message</h2>
                <p>Fill in the details below and let us know how we can help.</p>
            </div>

            <?php if ($formSent): ?>
                <div class="contact-form-status" role="status">
                    <strong>Message sent successfully</strong>
                    <p>Thanks for reaching out. We'll be in touch soon.</p>
                </div>
            <?php elseif ($formError !== ''): ?>
                <div class="contact-form-status contact-form-error" role="alert">
                    <strong>Message was not sent</strong>
                    <p><?= $escape($formError) ?></p>
                </div>
            <?php endif; ?>

            <div class="contact-form-row">
                <div class="contact-field">
                    <label for="contact-name">Your name</label>
                    <input id="contact-name" name="name" type="text" autocomplete="name" maxlength="120" placeholder="Jane Smith" value="<?= $escape($formValues['name']) ?>" required>
                </div>
                <div class="contact-field">
                    <label for="contact-email">Email address</label>
                    <input id="contact-email" name="email" type="email" autocomplete="email" placeholder="jane@example.com" value="<?= $escape($formValues['email']) ?>" required>
                </div>
            </div>

            <div class="contact-field">
                <label for="contact-subject">Subject <span>(optional)</span></label>
                <input id="contact-subject" name="subject" type="text" maxlength="160" placeholder="What can we help with?" value="<?= $escape($formValues['subject']) ?>">
            </div>

            <div class="contact-field">
                <label for="contact-message">Your message</label>
                <textarea id="contact-message" name="message" rows="6" maxlength="5000" placeholder="Tell us a little more..." required><?= $escape($formValues['message']) ?></textarea>
            </div>

            <button class="button contact-submit" type="submit">Send message <span aria-hidden="true">→</span></button>
            <p class="contact-form-note">Please don't include sensitive personal or payment information.</p>
        </form>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>