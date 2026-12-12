</main>
<footer>
    <div class="wrap foot">
        <div>
            <a class="logo light" href="<?= !empty($adminArea) ? '../index.php' : 'index.php' ?>">
                <b>B</b>
                <span>
                    <?= e(SITE_NAME) ?>
                    <small>PAINTING & HOME CARE</small>
                </span>
            </a>
            <p>Careful preparation, quality workmanship and a finish you'll feel good coming home to.</p>
        </div>
        <div>
            <b>Explore</b>
            <?php if (customer()): ?>
                <a href="services.php">Services</a>
                <a href="booking.php">Request a quote</a>
                <a href="dashboard.php">My requests</a>
            <?php else: ?>
                <a href="login.php">Sign in</a>
                <a href="register.php">Create account</a>
            <?php endif; ?>
        </div>
        <div>
            <b>Contact</b>
            <p>
                <?= e(SITE_PHONE) ?><br>
                <?= e(SITE_EMAIL) ?><br>
                Serving Grenada
            </p>
        </div>
    </div>
    <div class="wrap copyright">
        © <?= date('Y') ?> <?= e(SITE_NAME) ?> · Website project
    </div>
</footer>
<script src="<?= !empty($adminArea) ? '../' : '' ?>assets/js/main.js" defer></script>
</body>
</html>
