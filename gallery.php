<?php $pageTitle='Event Gallery | Binti Events'; $currentPage='gallery'; require __DIR__.'/includes/header.php'; ?>
<main class="inner-page">
  <section class="page-hero"><p class="eyebrow">A LITTLE INSPIRATION</p><h1>Event Gallery</h1><p>Real celebrations, thoughtful details and beautiful setups.</p></section>
  <section class="section gallery-grid">
    <?php $photos=[
      ['photo-1464366400600-7168b8af9bc3','Outdoor reception'],
      ['photo-1519167758481-83f550bb49b3','Elegant table setting'],
      ['photo-1600210492486-724fe5c67fb0','Lounge styling'],
      ['photo-1519225421980-715cb0215aed','Wedding tablescape'],
      ['photo-1507504031003-b417219a0fde','Floral centrepiece'],
      ['photo-1478146896981-b80fe463b330','Celebration setup'],
      ['photo-1507504031003-b417219a0fde','Table styling'],
      ['photo-1464366400600-7168b8af9bc3','Garden celebration'],
      ['photo-1519167758481-83f550bb49b3','Reception details']
    ]; foreach($photos as $photo): ?>
      <button class="gallery-item" type="button" data-lightbox="https://images.unsplash.com/<?= $photo[0] ?>?auto=format&fit=crop&w=1600&q=90" aria-label="Enlarge <?= htmlspecialchars($photo[1]) ?>"><img src="https://images.unsplash.com/<?= $photo[0] ?>?auto=format&fit=crop&w=700&q=80" alt="<?= htmlspecialchars($photo[1]) ?>" loading="lazy"></button>
    <?php endforeach; ?>
  </section>
</main>
<div class="lightbox" hidden><button class="lightbox-close" aria-label="Close image">×</button><img src="" alt="Enlarged event photograph"></div>
<?php require __DIR__.'/includes/footer.php'; ?>