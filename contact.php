<?php
require 'includes/bootstrap.php';
require_customer();

$title = 'Contact';
$err = '';
$q = db()->prepare('SELECT name,email,phone FROM customers WHERE id=?');
$q->execute([$_SESSION['customer_id']]);
$profile = $q->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $n = trim($_POST['name'] ?? '');
    $em = trim($_POST['email'] ?? '');
    $m = trim($_POST['message'] ?? '');

    if (!$n || !filter_var($em, FILTER_VALIDATE_EMAIL) || strlen($m) < 5) {
        $err = 'Enter your name, valid email and a message of at least five characters.';
    } else {
        $q = db()->prepare('INSERT INTO messages(customer_id,name,email,phone,message) VALUES(?,?,?,?,?)');
        $q->execute([
            $_SESSION['customer_id'],
            $n,
            $em,
            trim($_POST['phone'] ?? ''),
            $m,
        ]);
        flash('Message sent. Thank you!');
        header('Location: contact.php');
        exit;
    }
}

require 'includes/header.php';
?>

<section class="pagehero">
    <span class="eyebrow">GET IN TOUCH</span>
    <h1>Let's have a <em>conversation.</em></h1>
    <p>Have a question about a project? Send a message.</p>
</section>

<section class="section narrow">
    <div class="formbox">
        <h2>Contact the painter</h2>

        <?php if ($err): ?>
            <div class="alert error"><?= e($err) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(token()) ?>">
            <label>
                Name
                <input required name="name" value="<?= e($_POST['name'] ?? $profile['name'] ?? '') ?>">
            </label>
            <label>
                Email
                <input
                    required
                    type="email"
                    name="email"
                    value="<?= e($_POST['email'] ?? $profile['email'] ?? '') ?>"
                >
            </label>
            <label>
                Phone (optional)
                <input name="phone" value="<?= e($_POST['phone'] ?? $profile['phone'] ?? '') ?>">
            </label>
            <label>
                Message
                <textarea required minlength="5" name="message" rows="5"><?= e($_POST['message'] ?? '') ?></textarea>
            </label>
            <button class="btn">Send message →</button>
        </form>

        <p>
            Phone: <?= e(SITE_PHONE) ?><br>
            Email: <?= e(SITE_EMAIL) ?><br>
            Serving Grenada
        </p>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
