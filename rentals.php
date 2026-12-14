<?php $pageTitle='Hire | Binti Events'; $currentPage='rentals'; require __DIR__.'/includes/header.php'; ?>
<main class="inner-page">
  <section class="page-hero"><p class="eyebrow">THE DETAILS MAKE THE EVENT</p><h1>Explore Our Hire Menu</h1><p>Find tables, seating, tableware, décor and structures for a beautifully coordinated celebration.</p></section>
  <section class="section rental-page-grid">
    <?php $items=[
      ['Table Setting Packages','photo-1519225421980-715cb0215aed','Basic Package; Standard Package'],
      ['Chairs & Seating','photo-1503602642458-232111445657','White Chiavari Chairs; Gold Chiavari Chairs; Ivory Resin Chairs; Chocolate Brown Chairs; Dressed Plastic Seats; French Louis Chairs; Wooden Cross Back; Lounge Seating – White Leather 5-Seater'],
      ['Tables & Linen','photo-1519167758481-83f550bb49b3','Round Tables; Rectangular Tables; Cocktail Tables'],
      ['Tablecloths','photo-1519167758481-83f550bb49b3','White; Ivory; Champagne; Dusty Blush; Sage Green; Olive Green; Burgundy; Powder Blue; Navy Blue; Terracotta; Black; Plum; Royal Blue'],
      ['Table Runners','photo-1519225421980-715cb0215aed','White; Ivory; Gold; Silver; Navy Blue; Emerald Green; Powder Blue'],
      ['Tents & Structures','photo-1478827387698-1527781a4887','Stretch Tents; Cheese Tents; Clear Tents; Bline Tent; Traditional High Peak Tents'],
      ['Décor & Centrepieces','photo-1507504031003-b417219a0fde','Floral Centrepieces; Table Runners; Napkins & Napkin Rings; Decorative Accessories; Backdrops & Styling; LED Candles'],
      ['Crockery, Cutlery & Glassware','photo-1519225421980-715cb0215aed','Charger Plates – Gold, Clear Glass, Woven; Dinner Plates – White Side Plate & Dinner Plate; Cutlery – Silver or Gold Fork, Knife & Spoon Set; Water Goblets – Clear, Gold, Green, Red; Glassware'],
      ['Cocktail & Bar Furniture','photo-1497366754035-f200968a6e72','Cocktail Tables; Bar Counters'],
      ['Dance Floor','photo-1519167758481-83f550bb49b3','Dance floor hire available for weddings, parties and corporate events.']
    ]; foreach($items as $item): ?>
      <article class="rental-card rental-large"><img src="https://images.unsplash.com/<?= $item[1] ?>?auto=format&fit=crop&w=800&q=85" alt="<?= htmlspecialchars($item[0]) ?>" loading="lazy"><div><h2><?= htmlspecialchars($item[0]) ?></h2><?php if($item[0] === 'Dance Floor'): ?><p><?= htmlspecialchars($item[2]) ?></p><?php else: ?><ul class="hire-details"><?php foreach(explode('; ', $item[2]) as $detail): ?><li><?= htmlspecialchars($detail) ?></li><?php endforeach; ?></ul><?php endif; ?><a href="booking.php?interest=rental&category=<?= urlencode($item[0]) ?>">Enquire →</a></div></article>
    <?php endforeach; ?>
  </section>
  <section class="section centered-cta"><h2>Looking for something specific?</h2><p>Send us your requirements and we'll help you plan the details.</p><a class="button button-primary" href="booking.php">Make an Enquiry →</a></section>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>