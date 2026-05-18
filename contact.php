<?php include __DIR__ . '/includes/header.php'; ?>
<section class="container">
    <h1>Contact SkNexora</h1>
    <p>Please use the form below to get in touch with our corporate team.</p>
    <form action="/contact.php" method="post" class="contact-form">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" required>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required>
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>