<?php
session_start();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
$pageTitle='Book Your Event | Binti Events'; $currentPage='booking';
$selectedPackage=$_GET['package'] ?? ''; $selectedCategory=$_GET['category'] ?? '';
require __DIR__.'/includes/header.php';
?>
<main class="inner-page">
  <section class="page-hero"><p class="eyebrow">LET'S PLAN SOMETHING BEAUTIFUL</p><h1>Tell Us About Your Event</h1><p>Share a few details and our team will get back to you to discuss availability and the next steps.</p></section>
  <section class="booking-layout section">
    <aside class="booking-aside"><h2>Let's make it memorable.</h2><p>Whether you're planning a wedding, birthday, shower or corporate gathering, tell us what you have in mind.</p><div class="aside-note"><strong>What happens next?</strong><p>We'll review your enquiry, check availability and contact you with the details. Your request is not a confirmed reservation.</p></div><p><strong>Phone / WhatsApp</strong><br><a href="tel:+254728307327">0728 307 327</a></p><p><strong>Email</strong><br>hello@bintievents.co.ke</p><p><strong>Location</strong><br>Nairobi, Kenya</p></aside>
    <form class="booking-form" action="api/submit-booking.php" method="post">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <div class="form-section"><h2>01. Your Details</h2><div class="form-grid">
        <label>Full name *<input name="name" required maxlength="100" autocomplete="name" placeholder="Your full name"></label>
        <label>Phone number *<input name="phone" required maxlength="30" autocomplete="tel" placeholder="+254 7XX XXX XXX"></label>
        <label class="span-2">Email address *<input type="email" name="email" required maxlength="190" autocomplete="email" placeholder="you@example.com"></label>
      </div></div>
      <div class="form-section"><h2>02. Your Event</h2><div class="form-grid">
        <label>Event type *<select name="event_type" required><option value="">Select event type</option><option>Wedding</option><option>Birthday</option><option>Baby shower</option><option>Bridal shower</option><option>Corporate event</option><option>Private celebration</option><option>Other</option></select></label>
        <label>Event date *<input type="date" name="event_date" required min="<?= (new DateTimeImmutable('tomorrow'))->format('Y-m-d') ?>"></label>
        <label>Estimated guests<input type="number" name="guests" min="1" max="10000" placeholder="e.g. 100"></label>
        <label>Event location *<input name="location" required maxlength="180" placeholder="Venue, area or town"></label>
      </div></div>
      <div class="form-section"><h2>03. What Would You Like?</h2><div class="form-grid">
        <label>Package<select name="package"><option value="">No package selected</option><?php foreach(['The Basic Package','Olive Green & Dark Brown – Standard Package','Dusty Blush & Gold – Standard Package','Royal Blue Standard Package','Plum & Ivory – Standard Package','Powder Blue Garden Collection','Plum & Blush Elegance','Black & Champagne Elegance','Sage & Ivory Elegance'] as $p): ?><option <?= $selectedPackage===$p?'selected':'' ?>><?= htmlspecialchars($p) ?></option><?php endforeach; ?></select></label>
        <label>Rental category<select name="rental_category"><option value="">Select if applicable</option><?php foreach(['Chairs & Seating','Tables & Linen','Crockery & Tableware','Lounge Furniture','Cocktail Furniture','Tents & Structures'] as $c): ?><option <?= $selectedCategory===$c?'selected':'' ?>><?= htmlspecialchars($c) ?></option><?php endforeach; ?></select></label>
        <label class="span-2">Additional rentals and quantities<textarea name="rentals" rows="3" maxlength="1500" placeholder="Tell us what you need and the quantities, if known."></textarea></label>
        <label class="span-2">Preferred colours or styling<textarea name="styling" rows="2" maxlength="800" placeholder="Describe your preferred colours, theme or look."></textarea></label>
        <label class="span-2">Anything else we should know?<textarea name="message" rows="3" maxlength="2000" placeholder="Additional details about your event..."></textarea></label>
      </div></div>
      <label class="consent"><input type="checkbox" name="consent" value="yes" required> I agree to the <a href="privacy.php" target="_blank" rel="noopener">Privacy Notice</a> and to Binti Events using these details to respond to my enquiry.</label>
      <div class="form-honeypot" aria-hidden="true"><label>Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
      <button class="button button-primary submit-button" type="submit">Send Booking Request <span>→</span></button>
      <p class="form-footnote">No payment is taken on this website. Our team will contact you to confirm availability and discuss pricing.</p>
      <div class="form-message" role="status" aria-live="polite"></div>
    </form>
  </section>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>