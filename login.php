<?php
require 'includes/bootstrap.php';
if (customer()) {
    header('Location: dashboard.php');
    exit;
}

if (admin_logged_in()) {
    header('Location: admin/index.php');
    exit;
}

$title = 'Sign in';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $q = db()->prepare('SELECT id,password_hash FROM admins WHERE email=?');
    $q->execute([$email]);
    $a = $q->fetch();

    if ($a && password_verify($password, $a['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION = ['admin_id' => $a['id'], 'csrf' => bin2hex(random_bytes(32))];
        header('Location: admin/index.php');
        exit;
    }

    $q = db()->prepare('SELECT id,name,password_hash FROM customers WHERE email=?');
    $q->execute([$email]);
    $c = $q->fetch();

    if ($c && password_verify($password, $c['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION = [
            'customer_id' => $c['id'],
            'customer_name' => $c['name'],
            'csrf' => bin2hex(random_bytes(32)),
        ];
        header('Location: dashboard.php');
        exit;
    }

    $err = 'Email or password was not recognised.';
}

require 'includes/header.php';
?>

<section class="section narrow">
    <div class="formbox authbox">
        <span class="eyebrow">CUSTOMER & OWNER ACCESS</span>
        <h1>Welcome <em>back.</em></h1>
        <p>Sign in to request painting work, check your quotation or manage the business.</p>

        <?php if ($err): ?>
            <div class="alert error"><?= e($err) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(token()) ?>">
            <label>
                Email address
                <input type="email" name="email" autocomplete="username" required>
            </label>
            <label>
                Password
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <button class="btn" type="submit">Sign in →</button>
        </form>

        <p>New customer? <a href="register.php">Create an account</a>.</p>
        <small>Business administrator: use the owner account created during setup.</small>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
