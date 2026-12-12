<?php
$title = $title ?? 'Home';
$prefix = !empty($adminArea) ? '../' : '';
?><!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Painting services and quote requests in Grenada">
        <meta name="theme-color" content="#102b4e">
        <title><?= e($title) ?> | <?= e(SITE_NAME) ?></title>
        <link rel="stylesheet" href="<?= $prefix ?>assets/css/style.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap"
            rel="stylesheet"
        >
    </head>
    <body>
        <a class="skip-link" href="#main">Skip to content</a>
        <header>
            <div class="nav wrap">
                <a
                    class="logo"
                    href="<?= $prefix ?><?= !empty($adminArea) ? 'admin/index.php' : 'index.php' ?>"
                >
                    <b>B</b>
                    <span>
                        <?= e(SITE_NAME) ?>
                        <small>PAINTING & HOME CARE</small>
                    </span>
                </a>
                <button class="toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
                <nav aria-label="Main navigation">
                    <?php if (!empty($adminArea)): ?>
                        <a href="index.php">Dashboard</a>
                        <a href="../index.php">Customer site</a>
                        <a class="navbtn" href="logout.php">Sign out</a>
                    <?php elseif (customer()): ?>
                        <a href="index.php">Home</a>
                        <a href="services.php">Services</a>
                        <a href="booking.php">Request a quote</a>
                        <a href="dashboard.php">My requests</a>
                        <a href="contact.php">Contact</a>
                        <a class="navbtn" href="logout.php">Sign out</a>
                    <?php else: ?>
                        <a href="login.php">Sign in</a>
                        <a class="navbtn" href="register.php">Create account</a>
                    <?php endif; ?>
                </nav>
            </div>
        </header>
        <main id="main" class="wrap">
            <?php showflash(); ?>
