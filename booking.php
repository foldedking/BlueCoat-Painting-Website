<?php
require 'includes/bootstrap.php';
require_customer();

$title = 'Request a Painting Quote';
$err = '';
$services = [
    'Interior painting',
    'Exterior painting',
    'Doors, gates & fences',
    'Commercial painting',
    'Surface preparation',
    'Repainting & touch-ups',
    'Other',
];

$q = db()->prepare('SELECT name,email,phone FROM customers WHERE id=?');
$q->execute([$_SESSION['customer_id']]);
$customerProfile = $q->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $n = trim($_POST['name'] ?? '');
    $em = strtolower(trim($_POST['email'] ?? ''));
    $ph = trim($_POST['phone'] ?? '');
    $ad = trim($_POST['address'] ?? '');
    $sv = trim($_POST['service'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $date = $_POST['date'] ?? '';

    if (
        !$n
        || !filter_var($em, FILTER_VALIDATE_EMAIL)
        || !$ph
        || !$ad
        || !in_array($sv, $services, true)
        || strlen($desc) < 10
    ) {
        $err = 'Please complete all required fields and describe the work in at least 10 characters.';
    } elseif (
        $date
        && ($date < date('Y-m-d') || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date))
    ) {
        $err = 'Choose a valid future preferred date.';
    } else {
        $pics = photos($_FILES['photos'] ?? []);
        $ref = 'BC-' . strtoupper(bin2hex(random_bytes(4)));
        $q = db()->prepare(
            'INSERT INTO bookings(customer_id,reference_code,customer_name,email,phone,address,service,project_size,description,preferred_date,photos) VALUES(?,?,?,?,?,?,?,?,?,?,?)'
        );
        $q->execute([
            $_SESSION['customer_id'],
            $ref,
            $n,
            $em,
            $ph,
            $ad,
            $sv,
            trim($_POST['size'] ?? ''),
            $desc,
            $date ?: null,
            json_encode($pics),
        ]);
        $_SESSION['last_ref'] = $ref;
        header('Location: booking-success.php');
        exit;
    }
}

require 'includes/header.php';
?>

<section class="pagehero">
    <span class="eyebrow">LET'S PLAN YOUR PROJECT</span>
    <h1>Request a <em>painting quote.</em></h1>
    <p>Your request is not confirmed until the painter reviews and approves it.</p>
</section>

<section class="section narrow">
    <div class="formbox">
        <h2>Tell us what needs a fresh coat.</h2>

        <?php if ($err): ?>
            <div class="alert error"><?= e($err) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" id="bookingForm">
            <input type="hidden" name="csrf" value="<?= e(token()) ?>">
            <div class="fields">
                <label>
                    Full name *
                    <input
                        required
                        name="name"
                        autocomplete="name"
                        value="<?= e($_POST['name'] ?? $customerProfile['name'] ?? '') ?>"
                    >
                </label>
                <label>
                    Email *
                    <input
                        required
                        type="email"
                        name="email"
                        autocomplete="email"
                        value="<?= e($_POST['email'] ?? $customerProfile['email'] ?? '') ?>"
                    >
                </label>
                <label>
                    Phone / WhatsApp *
                    <input
                        required
                        name="phone"
                        autocomplete="tel"
                        value="<?= e($_POST['phone'] ?? $customerProfile['phone'] ?? '') ?>"
                    >
                </label>
                <label>
                    Property address / area *
                    <input
                        required
                        name="address"
                        placeholder="Town, parish or area"
                        value="<?= e($_POST['address'] ?? '') ?>"
                    >
                </label>
                <label>
                    Service *
                    <select name="service" required>
                        <option value="">Choose a service</option>
                        <?php foreach ($services as $s): ?>
                            <option
                                value="<?= e($s) ?>"
                                <?= ($_POST['service'] ?? ($_GET['service'] ?? '')) === $s ? 'selected' : '' ?>
                            >
                                <?= e($s) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Project size
                    <select name="size">
                        <option>Not sure yet</option>
                        <option>One room</option>
                        <option>Several rooms</option>
                        <option>Entire house</option>
                        <option>Small exterior area</option>
                        <option>Entire exterior</option>
                        <option>Commercial property</option>
                    </select>
                </label>
                <label>
                    Preferred start date
                    <input
                        type="date"
                        name="date"
                        min="<?= date('Y-m-d') ?>"
                        value="<?= e($_POST['date'] ?? '') ?>"
                    >
                </label>
                <label>
                    Upload photos
                    <input
                        type="file"
                        name="photos[]"
                        multiple
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <small>Up to 5 JPG, PNG or WebP photos; maximum 5 MB each.</small>
                    <span class="file-feedback" aria-live="polite"></span>
                </label>
                <label class="full">
                    Describe the work needed *
                    <textarea
                        name="description"
                        required
                        minlength="10"
                        rows="5"
                        placeholder="Which rooms or areas? Current condition? Colours or finish preferences?"
                    ><?= e($_POST['description'] ?? '') ?></textarea>
                </label>
            </div>
            <button class="btn" type="submit">Send booking request →</button>
            <small>
                Preferred date is a request only. The painter will contact you to confirm
                availability and pricing.
            </small>
        </form>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
