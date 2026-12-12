<?php
require 'includes/bootstrap.php';
require_customer();

$title = 'Track a Job';
$r = null;
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $q = db()->prepare('SELECT * FROM bookings WHERE reference_code=? AND customer_id=?');
    $q->execute([
        strtoupper(trim($_POST['reference'] ?? '')),
        $_SESSION['customer_id'],
    ]);
    $r = $q->fetch();

    if (!$r) {
        $err = 'No request found for that reference in your account. Open My Requests to see your bookings.';
    }
}

require 'includes/header.php';
?>

<section class="pagehero">
    <span class="eyebrow">PROJECT UPDATES</span>
    <h1>Track your <em>painting job.</em></h1>
    <p>Enter the reference code from your booking confirmation.</p>
</section>

<section class="section narrow">
    <div class="formbox">
        <h2>Find your request</h2>

        <?php if ($err): ?>
            <div class="alert error"><?= e($err) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(token()) ?>">
            <label>
                Tracking reference
                <input required name="reference" placeholder="BC-XXXXXXXX">
            </label>
            <button class="btn">Check status →</button>
        </form>
        <p><a href="dashboard.php">View all my requests</a></p>
    </div>

    <?php if ($r): ?>
        <div class="formbox result">
            <span class="eyebrow">REQUEST STATUS</span>
            <h2><?= e($r['service']) ?></h2>
            <p>Reference: <b><?= e($r['reference_code']) ?></b></p>
            <div class="pill"><?= e(status_label($r['status'])) ?></div>
            <p>Preferred date: <?= e($r['preferred_date'] ?: 'Not specified') ?></p>
            <h3>
                Quotation:
                <?= $r['quote_amount'] !== null
                    ? 'XCD ' . number_format((float) $r['quote_amount'], 2)
                    : 'Not yet provided' ?>
            </h3>
            <p><?= nl2br(e($r['quote_notes'] ?? '')) ?></p>
        </div>
    <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
