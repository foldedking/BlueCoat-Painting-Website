<?php
require 'includes/bootstrap.php';
require_customer();

$title = 'Professional Painting in Grenada';
require 'includes/header.php';
?>

<section class="hero">
    <div>
        <label>YOUR LOCAL PAINTING TEAM · GRENADA</label>
        <h1>Give your space a <em>fresh start.</em></h1>
        <p>
            From a single room to a complete exterior refresh, get careful preparation,
            clean workmanship and a finish you'll be proud of.
        </p>
        <a class="btn" href="booking.php">Request a free estimate →</a>
        <a class="plain" href="services.php">Explore services ↗</a>
        <p class="trust">✓ Personal service &nbsp; ✓ Clear estimates &nbsp; ✓ Proudly serving Grenada</p>
    </div>
    <img
        src="https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=1100&q=85"
        alt="Painter applying fresh paint to an interior wall"
    >
</section>

<section class="section">
    <label>WHAT WE CAN DO</label>
    <h2>Painting that makes your place feel new.</h2>
    <div class="cards">
        <article>
            <img
                src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=700&q=80"
                alt="Fresh interior"
            >
            <h3>Interior painting</h3>
            <p>Refresh bedrooms, living rooms, kitchens and more.</p>
        </article>
        <article>
            <img
                src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=700&q=80"
                alt="Home exterior"
            >
            <h3>Exterior painting</h3>
            <p>Give your home or building a fresh new look.</p>
        </article>
        <article>
            <img
                src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=700&q=80"
                alt="Interior finish"
            >
            <h3>Doors, fences & more</h3>
            <p>Bring new life to gates, doors, trim and fences.</p>
        </article>
    </div>
</section>

<section class="band">
    <div>
        <label>HOW IT WORKS</label>
        <h2>Your project, made straightforward.</h2>
        <p>
            Tell us what you have in mind. We'll review the details, discuss an estimate
            and confirm a schedule with you.
        </p>
    </div>
    <ol>
        <li>Describe the job and upload photos.</li>
        <li>We'll review your request and follow up.</li>
        <li>Your appointment is confirmed after approval.</li>
    </ol>
</section>

<section class="cta">
    <h2>Let's talk about your next project.</h2>
    <a class="btn" href="booking.php">Get a quote →</a>
</section>

<?php require 'includes/footer.php'; ?>
