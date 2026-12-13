<?php
require 'includes/bootstrap.php';

if (customer()) {
    header('Location: dashboard.php');
    exit;
}

$title = 'Create Customer Account';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $pw = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (
        strlen($name) < 2
        || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($pw) < 10
        || $pw !== $confirm
    ) {
        $err = 'Enter your name and a valid email. Passwords must match and be at least 10 characters.';
    } else {
        try {
            $q = db()->prepare('INSERT INTO customers(name,email,phone,password_hash) VALUES(?,?,?,?)');
            $q->execute([$name, $email, $phone, password_hash($pw, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION = [
                'customer_id' => (int) db()->lastInsertId(),
                'customer_name' => $name,
                'csrf' => bin2hex(random_bytes(32)),
            ];
            header('Location: dashboard.php');
            exit;
       } catch (PDOException $ex) {
    error_log(
        'BlueCoat registration database error: '
        . $ex->getCode()
        . ' - '
        . $ex->getMessage()
    );

    $err = $ex->getCode() === '23000'
        ? 'An account already exists for that email address.'
        : 'Unable to create the account. Please try again.';
}
    }
}

require 'includes/header.php';
?>

<section class="section narrow">
    <div class="formbox authbox">
        <span class="eyebrow">CUSTOMER REGISTRATION</span>
        <h1>Create your <em>account.</em></h1>
        <p>Your account keeps your painting requests, quotations and progress updates together.</p>

        <?php if ($err): ?>
            <div class="alert error"><?= e($err) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(token()) ?>">
            <label>
                Full name
                <input
                    name="name"
                    autocomplete="name"
                    required
                    value="<?= e($_POST['name'] ?? '') ?>"
                >
            </label>
            <label>
                Email address
                <input
                    type="email"
                    name="email"
                    autocomplete="email"
                    required
                    value="<?= e($_POST['email'] ?? '') ?>"
                >
            </label>
            <label>
                Phone / WhatsApp
                <input name="phone" autocomplete="tel">
            </label>
            <label>
                Password (at least 10 characters)
                <input
                    type="password"
                    name="password"
                    minlength="10"
                    autocomplete="new-password"
                    required
                >
            </label>
            <label>
                Confirm password
                <input
                    type="password"
                    name="confirm"
                    minlength="10"
                    autocomplete="new-password"
                    required
                >
            </label>
            <button class="btn" type="submit">Create account →</button>
        </form>

        <p>Already registered? <a href="login.php">Sign in</a>.</p>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
