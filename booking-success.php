<?php
require 'includes/bootstrap.php';
require_customer();

$title = 'Request received';
require 'includes/header.php';
?>

<section class="section narrow center">
    <span class="eyebrow">REQUEST RECEIVED</span>
    <h1>Thanks! Your request is <em>in.</em></h1>
    <p>
        The painter will review your details and contact you. Your preferred
        date is not confirmed until approved.
    </p>

    <?php if (!empty($_SESSION['last_ref'])): ?>
        <div class="reference">
            <small>YOUR TRACKING REFERENCE</small>
            <strong><?= e($_SESSION['last_ref']) ?></strong>
            <p>Save this code to refer to your request.</p>
        </div>
        <?php unset($_SESSION['last_ref']); ?>
    <?php endif; ?>

    <a class="btn" href="dashboard.php">View my requests →</a>
</section>

<?php require 'includes/footer.php'; ?>
