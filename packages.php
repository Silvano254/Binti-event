<?php $pageTitle='Event Packages | Binti Events'; $currentPage='packages'; require __DIR__.'/includes/header.php'; ?>
<main class="inner-page">
  <section class="page-hero"><p class="eyebrow">THOUGHTFULLY CURATED</p><h1>Our Event Packages</h1><p>Choose a beautifully styled table setting for your celebration.</p></section>

  <?php
  $basicPackage = [
    'name'=>'The Basic Package',
    'price'=>'KSh 1,550 per table of 8 guests',
    'image'=>'https://images.pexels.com/photos/26594093/pexels-photo-26594093/free-photo-of-table-in-yard-set-for-wedding-reception.jpeg?auto=compress&cs=tinysrgb&w=900',
    'imageAlt'=>'Outdoor wedding table with white chairs and floral decor',
    'description'=>'Affordable elegance, beautifully presented.',
    'inclusions'=>[
      '1 round or rectangular table seating 8 guests',
      'White, cream, navy or black table linen',
      '1 decorative table runner',
      '8 white chairs with spandex covers',
      '8 matching chair tie-backs with decorative buckles'
    ],
    'note'=>'Floral centrepieces, crockery, cutlery, glassware and additional styling are available at an extra cost.'
  ];
  $standardPackages = [
    [
      'name'=>'Olive Green & Dark Brown – Standard Package',
      'price'=>'KSh 2,750 per table of 8 guests',
      'image'=>'https://images.pexels.com/photos/41416192/pexels-photo-41416192/free-photo-of-elegant-wedding-reception-with-floral-centerpieces.jpeg?auto=compress&cs=tinysrgb&w=900',
      'imageAlt'=>'Wedding reception tables with green accents and floral centerpieces',
      'description'=>'Elevated dining. Beautifully styled. Effortlessly elegant.',
      'inclusions'=>['Round table seating 8 guests','Olive green table linen','Ivory table runner','8 dark-brown resin chairs with white cushions','Gold-beaded glass charger plates','White dinner plates','Olive green napkins with gold napkin rings','Clear water goblets','Gold cutlery (1 knife, 1 fork and 1 spoon per setting)','Floral centrepiece in a vase']
    ],
    [
      'name'=>'Dusty Blush & Gold – Standard Package',
      'price'=>'Enquire for pricing',
      'image'=>'https://images.pexels.com/photos/36568668/pexels-photo-36568668/free-photo-of-elegant-wedding-table-setting-with-floral-centerpiece.jpeg?auto=compress&cs=tinysrgb&w=900',
      'imageAlt'=>'Pastel floral table setting with gold cutlery',
      'description'=>'Soft dusty blush paired with warm gold details.',
      'inclusions'=>['Round table seating 8 guests','Dusty blush table linen with ivory runner','8 gold Chiavari chairs with cushioned seats','Gold-beaded glass charger plates','White dinner plates','Dusty blush napkins with gold napkin rings','Clear crystal water goblets','Gold cutlery (knife, fork and spoon per setting)','Large floral centrepiece']
    ],
    [
      'name'=>'Royal Blue Standard Package',
      'price'=>'Starting from KSh 2,500 per table of 8',
      'image'=>'https://images.pexels.com/photos/13694894/pexels-photo-13694894.jpeg?auto=compress&cs=tinysrgb&w=900',
      'imageAlt'=>'Outdoor wedding table with blue and white flowers and blue napkins',
      'description'=>'A rich blue setting finished with graceful florals and gold accents.',
      'inclusions'=>['Rectangular or round guest table','Royal blue table linen','Ivory table runner with draped ends','8 white Chiavari chairs with cushions','8 gold charger plates','8 white dinner plates','8 royal blue napkins with gold rings','8 gold water goblets','8 gold cutlery sets (fork, knife and spoon)','Floral swag centrepiece with white and blue flowers and greenery']
    ],
    [
      'name'=>'Plum & Ivory – Standard Package',
      'price'=>'Starting from KSh 2,500 per table of 8',
      'image'=>'https://images.pexels.com/photos/34542756/pexels-photo-34542756/free-photo-of-elegant-table-setting-with-purple-napkins-for-event.jpeg?auto=compress&cs=tinysrgb&w=900',
      'imageAlt'=>'Round event tables styled with purple accents',
      'description'=>'Deep plum tones softened with ivory, champagne and floral detail.',
      'inclusions'=>['Round guest table with plum linen','8 ivory Chiavari chairs with seat cushions','Champagne table runner','8 gold charger plates','8 white dinner plates','8 plum napkins with decorative napkin rings','8 clear crystal water goblets','8 silver cutlery sets (dinner fork, spoon and knife)','Floral centrepiece in a decorative glass vase']
    ],
    [
      'name'=>'Powder Blue Garden Collection',
      'price'=>'Enquire for pricing',
      'image'=>'https://images.pexels.com/photos/13591979/pexels-photo-13591979.jpeg?auto=compress&cs=tinysrgb&w=900',
      'imageAlt'=>'Outdoor dining table with blue-tinted glassware and floral centerpiece',
      'description'=>'An elegant outdoor dining setup for birthdays, intimate celebrations and garden events.',
      'inclusions'=>['Chocolate-brown resin chairs with cream cushions','Powder-blue table linen','Woven charger plates','White dinner plates','Matching napkins with decorative rings','Clear crystal water goblets','Gold cutlery','Fresh floral centrepiece in a decorative glass vase']
    ],
    [
      'name'=>'Plum & Blush Elegance',
      'price'=>'Enquire for pricing',
      'image'=>'https://images.pexels.com/photos/1721931/pexels-photo-1721931.jpeg?auto=compress&cs=tinysrgb&w=900',
      'imageAlt'=>'Outdoor dining setup with pink florals, glassware and candles',
      'description'=>'A romantic plum setting with flexible accents to suit your event.',
      'inclusions'=>['Rectangular table dressed in plum linen','8 white Chiavari chairs with white cushions','Premium gold charger plates (woven or beaded glass also available)','Plum or champagne napkins with napkin rings','Choice of clear or gold goblets','Choice of gold or silver cutlery (1 fork, 1 knife and 1 spoon per setting)','Floral centrepiece in a decorative gold or clear glass vase'],
      'note'=>'Styling recommendation: plum napkins with gold rings, clear goblets and a gold vase with ivory and burgundy flowers.'
    ],
    [
      'name'=>'Black & Champagne Elegance',
      'price'=>'Enquire for pricing',
      'image'=>'https://images.pexels.com/photos/37827340/pexels-photo-37827340/free-photo-of-elegant-black-and-white-wedding-table-setup.jpeg?auto=compress&cs=tinysrgb&w=900',
      'imageAlt'=>'Black and white wedding table setting with folded napkins and glassware',
      'description'=>'A dramatic, polished look accented with gold and champagne details.',
      'inclusions'=>['Gold table runner','8 gold Chiavari chairs','Premium gold charger plates (woven or beaded glass also available)','Napkins with decorative napkin rings','Choice of clear or gold goblets','Choice of gold or silver cutlery (knife, fork and spoon per guest)','Floral centrepiece in a decorative gold or clear glass vase'],
      'note'=>'Alternative chair options: white Chiavari or chocolate-brown chairs.'
    ],
    [
      'name'=>'Sage & Ivory Elegance',
      'price'=>'Enquire for pricing',
      'image'=>'https://images.pexels.com/photos/29051691/pexels-photo-29051691/free-photo-of-elegant-green-table-setting-with-stylish-decor.jpeg?auto=compress&cs=tinysrgb&w=900',
      'imageAlt'=>'Elegant green table setting with coordinated dinnerware',
      'description'=>'Fresh sage linen, ivory seating and delicate blush accents.',
      'inclusions'=>['Round table dressed in sage green linen','8 ivory resin chairs','Premium gold charger plates','Blush pink napkins with gold napkin rings','Clear crystal goblets','Gold cutlery (1 fork, 1 knife and 1 spoon per guest)','Floral centrepiece in a gold glass vase'],
      'note'=>'Alternative options: woven, beaded glass or gold charger plates; gold or clear goblets; gold or silver cutlery; and a gold or clear glass centrepiece vase.'
    ]
  ];
  ?>

  <section class="section full-package-grid">
    <div class="package-grid basic-package-grid">
      <article class="package-card basic-package-card">
        <img src="<?= htmlspecialchars($basicPackage['image']) ?>" alt="<?= htmlspecialchars($basicPackage['imageAlt']) ?>" loading="lazy">
        <div class="package-content">
          <p class="package-kicker">Simple, beautiful essentials</p>
          <h3><?= htmlspecialchars($basicPackage['name']) ?></h3>
          <p class="package-price"><?= htmlspecialchars($basicPackage['price']) ?></p>
          <p><?= htmlspecialchars($basicPackage['description']) ?></p>
          <p><strong>Each table setup includes:</strong></p>
          <ul class="package-inclusions"><?php foreach($basicPackage['inclusions'] as $inclusion): ?><li><?= htmlspecialchars($inclusion) ?></li><?php endforeach; ?></ul>
          <p class="package-note"><strong>Optional extras:</strong> <?= htmlspecialchars($basicPackage['note']) ?></p>
          <a class="button button-primary" href="booking.php?package=<?= urlencode($basicPackage['name']) ?>">Enquire About This Package →</a>
        </div>
      </article>
    </div>
  </section>

  <section class="standard-packages-section">
    <div class="package-section-heading"><p class="eyebrow">A TABLE STYLE FOR EVERY CELEBRATION</p><h2>Standard Table Packages</h2><p>Each option is individually styled and includes its own tableware and finishing touches.</p></div>
    <div class="section package-grid full-package-grid standard-package-grid">
      <?php foreach($standardPackages as $package): ?>
        <article class="package-card standard-package-card">
          <img src="<?= htmlspecialchars($package['image']) ?>" alt="<?= htmlspecialchars($package['imageAlt']) ?>" loading="lazy">
          <div class="package-content">
            <p class="package-kicker">Standard table styling</p>
            <h3><?= htmlspecialchars($package['name']) ?></h3>
            <p class="package-price"><?= htmlspecialchars($package['price']) ?></p>
            <p><?= htmlspecialchars($package['description']) ?></p>
            <p><strong>Package inclusions:</strong></p>
            <ul class="package-inclusions"><?php foreach($package['inclusions'] as $inclusion): ?><li><?= htmlspecialchars($inclusion) ?></li><?php endforeach; ?></ul>
            <?php if(!empty($package['note'])): ?><p class="package-note"><?= htmlspecialchars($package['note']) ?></p><?php endif; ?>
            <a class="button button-primary" href="booking.php?package=<?= urlencode($package['name']) ?>">Enquire About This Package →</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section centered-cta"><h2>Not sure which package is right?</h2><p>Tell us about your celebration and we'll help you find the right fit.</p><a class="button button-primary" href="booking.php">Start Your Booking Request →</a></section>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>