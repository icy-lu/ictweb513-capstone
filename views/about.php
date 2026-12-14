<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container">
    <h2 class="section-title">About <?= e(SITE_NAME) ?></h2>
    <p>We have traded on Castlereagh Street in the Sydney CBD for more than ten years, grilling dry aged beef over open flame and pouring a short, carefully chosen wine list. The dining room seats 120 and the pass runs seven days a week.</p>
    <p>This website is the online side of the business: the menu is live from the database, orders go straight to the kitchen queue, and stock is updated by staff as dishes sell out.</p>

    <img class="about-photo" src="uploads/restaurant.jpg" alt="The dining room at <?= e(SITE_NAME) ?>, Castlereagh Street">

    <h3>Opening hours</h3>
    <p>Monday to Sunday, 11:00 – 22:00. Kitchen closes at 21:30.</p>

    <h3>Find us</h3>
    <div class="map-frame">
        <img src="uploads/map-sydney-cbd.jpg" alt="Street map of the Castlereagh Street block in the Sydney CBD">
    </div>
    <p class="muted">Castlereagh St, Sydney NSW 2000 — two minutes from Martin Place station.</p>
    <div class="map-actions">
        <a class="btn small" href="https://www.google.com/maps/search/?api=1&amp;query=Castlereagh+St,+Sydney+NSW+2000" target="_blank" rel="noopener">Open in Google Maps</a>
        <a class="btn small ghost" href="https://www.openstreetmap.org/?mlat=-33.8695&amp;mlon=151.2105#map=17/-33.8695/151.2105" target="_blank" rel="noopener">Open in OpenStreetMap</a>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
