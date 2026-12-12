<?php
require 'includes/bootstrap.php';
require_customer();

$title = 'Painting Services';
require 'includes/header.php';

$services = [
    'Interior painting' => 'Walls, ceilings, bedrooms, kitchens and living spaces.',
    'Exterior painting' => 'Exterior walls, boundary walls and outdoor surfaces.',
    'Doors, gates & fences' => 'A fresh finish for doors, gates, railings and fences.',
    'Commercial painting' => 'Painting for offices, shops and rental properties.',
    'Surface preparation' => 'Discuss patching, sanding, scraping and preparation.',
    'Repainting & touch-ups' => 'Refresh faded paint, cover scuffs or touch up areas.',
];
?>

<section class="pagehero">
    <label>OUR SERVICES</label>
    <h1>Good work starts with the <em>right finish.</em></h1>
    <p>Painting solutions for homes, rental properties and businesses across Grenada.</p>
</section>

<section class="section">
    <div class="cards servicecards">
        <?php foreach ($services as $service => $description): ?>
            <article>
                <div class="number">PAINTING SERVICE</div>
                <h3><?= e($service) ?></h3>
                <p><?= e($description) ?></p>
                <a href="booking.php?service=<?= urlencode($service) ?>">Request this service →</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
