<?php
require 'includes/bootstrap.php';
require_customer();

$q = db()->prepare('SELECT * FROM customers WHERE id=?');
$q->execute([$_SESSION['customer_id']]);
$profile = $q->fetch();

if (!$profile) {
    $_SESSION = [];
    header('Location: login.php');
    exit;
}

$q = db()->prepare('SELECT * FROM bookings WHERE customer_id=? ORDER BY created_at DESC');
$q->execute([$profile['id']]);
$rows = $q->fetchAll();
$title = 'My Painting Requests';
require 'includes/header.php';
?>

<section class="dashhero customerhero">
    <span class="eyebrow light">CUSTOMER PORTAL</span>
    <h1>Welcome, <?= e($profile['name']) ?>.</h1>
    <p>Review your painting requests, quotations and project progress.</p>
    <a class="btn white" href="booking.php">Request another quote +</a>
</section>

<section class="section">
    <div class="sectionhead">
        <div>
            <span class="eyebrow">YOUR ACCOUNT</span>
            <h2>My requests</h2>
        </div>
        <a class="plain" href="logout.php">Sign out</a>
    </div>

    <?php if (!$rows): ?>
        <div class="formbox empty">
            <h3>No requests yet</h3>
            <p>When you request a painting quote, it will appear here.</p>
            <a class="btn" href="booking.php">Start a request →</a>
        </div>
    <?php else: ?>
        <div class="request-list">
            <?php foreach ($rows as $r): ?>
                <article class="request-card">
                    <div class="request-top">
                        <div>
                            <span class="eyebrow">REFERENCE <?= e($r['reference_code']) ?></span>
                            <h3><?= e($r['service']) ?></h3>
                            <small>
                                Submitted <?= e(date('M j, Y', strtotime($r['created_at']))) ?>
                            </small>
                        </div>
                        <span class="pill"><?= e(status_label($r['status'])) ?></span>
                    </div>

                    <p><?= e($r['address']) ?></p>

                    <?php if ($r['quote_amount'] !== null): ?>
                        <div class="quote-line">
                            <strong>Quotation: XCD <?= number_format((float) $r['quote_amount'], 2) ?></strong>
                            <p><?= nl2br(e($r['quote_notes'] ?? '')) ?></p>
                        </div>
                    <?php else: ?>
                        <p class="muted">Your quotation is being reviewed.</p>
                    <?php endif; ?>

                    <small>
                        Preferred date: <?= e($r['preferred_date'] ?: 'Flexible / not specified') ?>
                        · Last updated <?= e(date('M j, Y', strtotime($r['updated_at']))) ?>
                    </small>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
