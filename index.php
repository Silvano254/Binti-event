<?php
$pageTitle = 'Binti Events | Affordable Luxury for Every Celebration';
$currentPage = 'home';
require __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero">
    <div class="hero-copy">
      <p class="eyebrow">EVENT STYLING &amp; COMPLETE RENTALS <span></span></p>
      <h1>Affordable Luxury<br>for <em>Every</em> Celebration</h1>
      <p class="hero-description">Beautifully curated packages and event rentals to design unforgettable birthdays, weddings, baby showers, corporate events and more.</p>
      <div class="hero-actions">
        <a class="button button-primary" href="booking.php?interest=package">Book a Package Now <span>→</span></a>
        <a class="button button-outline" href="rentals.php"><span class="button-icon">▤</span> Explore Event Rentals</a>
      </div>
    </div>
    <div class="hero-image" role="img" aria-label="Elegant outdoor event table with blue and white flowers"></div>
  </section>

  <section class="benefits" id="about" aria-label="Our service highlights">
    <div><span class="benefit-icon">◇</span><span>Curated &amp;<br>Stylish Setups</span></div>
    <div><span class="benefit-icon">▤</span><span>Complete Event Rentals<br>(Chairs to Tableware)</span></div>
    <div><span class="benefit-icon">❧</span><span>Beautiful<br>Colour Palettes</span></div>
    <div><span class="benefit-icon">♧</span><span>Delivery, Setup<br>&amp; Breakdown</span></div>
    <div><span class="benefit-icon">♙</span><span>For All Your<br>Special Occasions</span></div>
  </section>

  <section class="section packages-section">
    <div class="section-heading"><span></span><div><h2>Our Event Packages</h2><p>Two beautifully curated packages to suit your celebration and budget.</p></div><span></span></div>
    <div class="package-grid">
      <article class="package-card basic-package-card">
        <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=900&q=85" alt="The Basic Package table setup for eight guests" loading="lazy">
        <div class="package-content"><p class="package-kicker">THE BASIC PACKAGE</p><h3>KSh 1,550 <small>per table of 8 guests</small></h3><p>Affordable elegance, beautifully presented.</p>
          <ul class="package-inclusions">
            <li>1 round or rectangular table seating 8 guests</li>
            <li>White, cream, navy or black table linen</li>
            <li>1 decorative table runner</li>
            <li>8 white chairs with spandex covers</li>
            <li>8 matching chair tie-backs with decorative buckles</li>
          </ul>
          <p class="package-note"><strong>Optional extras:</strong> Floral centrepieces, crockery, cutlery, glassware and additional styling at an extra cost.</p>
          <a class="button button-primary" href="booking.php?package=The%20Basic%20Package">Choose This Package <span>→</span></a>
        </div>
      </article>
      <article class="package-card basic-package-card">
        <img src="https://images.unsplash.com/photo-1507504031003-b417219a0fde?auto=format&fit=crop&w=900&q=85" alt="Olive green and dark brown standard event table" loading="lazy">
        <div class="package-content"><p class="package-kicker">OLIVE GREEN &amp; DARK BROWN – STANDARD PACKAGE</p><h3>KSh 2,750 <small>per table of 8 guests</small></h3><p>Elevated dining. Beautifully styled. Effortlessly elegant.</p>
          <ul class="package-inclusions">
            <li>Round table seating 8 guests</li>
            <li>Olive green table linen</li>
            <li>Ivory table runner</li>
            <li>8 dark-brown resin chairs with white cushions</li>
            <li>Gold-beaded glass charger plates</li>
            <li>White dinner plates</li>
            <li>Olive green napkins with gold napkin rings</li>
            <li>Clear water goblets</li>
            <li>Gold cutlery (1 knife, 1 fork and 1 spoon per setting)</li>
            <li>Floral centrepiece in a vase</li>
          </ul>
          <a class="button button-primary" href="booking.php?package=Olive%20Green%20%26%20Dark%20Brown%20%E2%80%93%20Standard%20Package">Choose This Package <span>→</span></a>
        </div>
      </article>
    </div>
  </section>

  <section class="section rentals-section">
    <div class="section-heading"><span></span><div><h2>Explore Our Event Rentals</h2><p>Hire everything you need for a complete and stylish event.</p></div><span></span></div>
    <div class="rental-strip">
      <?php
      $rentalCards = [
        ['Chairs & Seating','photo-1503602642458-232111445657'],
        ['Tables & Linen','photo-1519167758481-83f550bb49b3'],
        ['Crockery & Tableware','photo-1519225421980-715cb0215aed'],
        ['Lounge Furniture','photo-1600210492486-724fe5c67fb0'],
        ['Cocktail Furniture','photo-1497366754035-f200968a6e72'],
        ['Tents & Structures','photo-1519167758481-83f550bb49b3']
      ];
      foreach ($rentalCards as $card): ?>
        <a class="rental-card" href="rentals.php"><img src="https://images.unsplash.com/<?= htmlspecialchars($card[1]) ?>?auto=format&fit=crop&w=500&q=80" alt="<?= htmlspecialchars($card[0]) ?>" loading="lazy"><strong><?= htmlspecialchars($card[0]) ?></strong></a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section gallery-preview">
    <div class="gallery-intro"><h2>Event Gallery</h2><p>Real events, beautiful setups and styling inspiration.</p><a class="button button-outline" href="gallery.php">View Gallery <span>→</span></a></div>
    <a href="gallery.php"><img src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=900&q=85" alt="Outdoor wedding reception" loading="lazy"></a>
    <a href="gallery.php"><img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=85" alt="Styled lounge arrangement" loading="lazy"></a>
    <a href="gallery.php"><img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=85" alt="Elegant event dining setup" loading="lazy"></a>
  </section>

  <section class="booking-steps section">
    <div class="section-heading"><span></span><div><h2>Book Your Event in 3 Simple Steps</h2></div><span></span></div>
    <div class="steps-grid">
      <div class="step"><b>1</b><div><h3>Choose a Package</h3><p>Select The Basic Package or the Olive Green &amp; Dark Brown Standard Package.</p></div></div>
      <div class="step"><b>2</b><div><h3>Personalise Your Look</h3><p>Pick your colour palette, seating and any add-ons.</p></div></div>
      <div class="step"><b>3</b><div><h3>Send Your Booking Request</h3><p>Share your event details. Our team will confirm availability and get back to you.</p></div></div>
      <a class="button button-primary step-button" href="booking.php">Book Now <span>→</span></a>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>