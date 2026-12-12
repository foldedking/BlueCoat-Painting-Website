<?php
require '../includes/bootstrap.php';
require_admin();

$title = 'Business Dashboard';
$adminArea = true;
$statuses = ['new_request', 'quoted', 'approved', 'in_progress', 'completed', 'declined'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'update_booking') {
        $st = $_POST['status'] ?? '';
        $amt = trim($_POST['amount'] ?? '');

        if (!in_array($st, $statuses, true) || ($amt !== '' && (!is_numeric($amt) || (float) $amt < 0))) {
            flash('Please choose a valid status and non-negative quotation.', 'error');
        } else {
            $q = db()->prepare(
                'UPDATE bookings SET status=?,quote_amount=?,quote_notes=? WHERE id=?'
            );
            $q->execute([
                $st,
                $amt === '' ? null : $amt,
                trim($_POST['notes'] ?? '') ?: null,
                $id,
            ]);
            flash('Booking updated.');
        }
    } elseif ($action === 'delete_booking') {
        $q = db()->prepare('SELECT photos FROM bookings WHERE id=?');
        $q->execute([$id]);
        $pics = json_decode($q->fetchColumn() ?: '[]', true) ?: [];

        foreach ($pics as $pic) {
            $path = UPLOAD_DIR . basename($pic);

            if (is_file($path)) {
                unlink($path);
            }
        }

        $q = db()->prepare('DELETE FROM bookings WHERE id=?');
        $q->execute([$id]);
        flash('Booking deleted.', 'success');
    } elseif ($action === 'delete_message') {
        $q = db()->prepare('DELETE FROM messages WHERE id=?');
        $q->execute([$id]);
        flash('Message deleted.');
    }

    header('Location: index.php');
    exit;
}

$rows = db()->query('SELECT * FROM bookings ORDER BY created_at DESC')->fetchAll();
$msgs = db()->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll();
$customers = (int) db()->query('SELECT COUNT(*) FROM customers')->fetchColumn();
$count = count($rows);
$new = count(array_filter($rows, fn($r) => $r['status'] === 'new_request'));
$active = count(array_filter(
    $rows,
    fn($r) => in_array($r['status'], ['approved', 'in_progress'])
));
$done = count(array_filter($rows, fn($r) => $r['status'] === 'completed'));

require '../includes/header.php';
?>

<section class="dashhero">
    <span class="eyebrow light">OWNER PORTAL</span>
    <h1>Business dashboard</h1>
    <p>Review enquiries, update job progress and manage quotations.</p>
    <a class="btn white" href="../index.php">View customer website ↗</a>
    <a class="plain light" href="logout.php">Sign out</a>
</section>

<section class="section">
    <div class="metrics">
        <div><small>Total requests</small><b><?= $count ?></b></div>
        <div><small>New requests</small><b><?= $new ?></b></div>
        <div><small>Active jobs</small><b><?= $active ?></b></div>
        <div><small>Customers</small><b><?= $customers ?></b></div>
    </div>

    <div class="sectionhead">
        <div>
            <span class="eyebrow">WORK MANAGEMENT</span>
            <h2>Booking requests</h2>
        </div>
        <span class="muted"><?= $done ?> completed</span>
    </div>

    <div class="tablewrap">
        <table>
            <thead>
                <tr>
                    <th>Customer / job</th>
                    <th>Preferred date</th>
                    <th>Photos</th>
                    <th>Update status & quotation</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <?php $pics = json_decode($r['photos'] ?? '[]', true) ?: []; ?>
                    <tr>
                        <td>
                            <b><?= e($r['customer_name']) ?></b>
                            <small><?= e($r['email']) ?> · <?= e($r['phone']) ?></small>
                            <small><?= e($r['service']) ?> / <?= e($r['address']) ?></small>
                            <small>Ref: <?= e($r['reference_code']) ?></small>
                            <details>
                                <summary>Description</summary>
                                <?= nl2br(e($r['description'])) ?>
                            </details>
                        </td>
                        <td><?= e($r['preferred_date'] ?: 'Flexible') ?></td>
                        <td>
                            <?php foreach ($pics as $pic): ?>
                                <a
                                    href="../uploads/<?= rawurlencode(basename($pic)) ?>"
                                    target="_blank"
                                    rel="noopener"
                                >View photo ↗</a><br>
                            <?php endforeach; ?>
                        </td>
                        <td>
                            <form method="post" class="admin-edit">
                                <input type="hidden" name="csrf" value="<?= e(token()) ?>">
                                <input type="hidden" name="action" value="update_booking">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <label>
                                    Status
                                    <select name="status">
                                        <?php foreach ($statuses as $s): ?>
                                            <option
                                                value="<?= $s ?>"
                                                <?= $r['status'] === $s ? 'selected' : '' ?>
                                            >
                                                <?= e(status_label($s)) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                                <label>
                                    Quotation (XCD)
                                    <input
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        name="amount"
                                        value="<?= e($r['quote_amount']) ?>"
                                    >
                                </label>
                                <label>
                                    Quotation notes
                                    <textarea name="notes" rows="2"><?= e($r['quote_notes']) ?></textarea>
                                </label>
                                <button class="btn small" type="submit">Save changes</button>
                            </form>
                        </td>
                        <td>
                            <form
                                method="post"
                                onsubmit="return confirm('Permanently delete this booking and its uploaded photos?')"
                            >
                                <input type="hidden" name="csrf" value="<?= e(token()) ?>">
                                <input type="hidden" name="action" value="delete_booking">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <button class="btn danger small" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$rows): ?>
                    <tr>
                        <td colspan="5">No bookings yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h2 class="mt">Contact messages</h2>
    <div class="cards messages">
        <?php foreach ($msgs as $m): ?>
            <article>
                <b><?= e($m['name']) ?></b>
                <small><?= e($m['email']) ?> · <?= e($m['phone']) ?></small>
                <p><?= nl2br(e($m['message'])) ?></p>
                <small><?= e($m['created_at']) ?></small>
                <form method="post" onsubmit="return confirm('Delete this message?')">
                    <input type="hidden" name="csrf" value="<?= e(token()) ?>">
                    <input type="hidden" name="action" value="delete_message">
                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                    <button class="btn danger small">Delete message</button>
                </form>
            </article>
        <?php endforeach; ?>
        <?php if (!$msgs): ?>
            <p>No messages yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php require '../includes/footer.php'; ?>
