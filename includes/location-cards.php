<div class="location-grid">
  <?php foreach ($site['locations'] as $i => $location): ?>
    <article class="location-card">
      <span class="location-card__index">0<?= $i + 1 ?> / LOCATION</span>
      <h3><?= htmlspecialchars($location['name'], ENT_QUOTES, 'UTF-8') ?></h3>
      <p class="location-card__format"><?= htmlspecialchars($location['format'], ENT_QUOTES, 'UTF-8') ?></p>
      <p class="location-card__address"><?= htmlspecialchars($location['address'], ENT_QUOTES, 'UTF-8') ?></p>
      <div class="location-card__actions"><a class="button button--gold" href="<?= htmlspecialchars($location['book'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Book on District <span aria-hidden="true">↗</span></a><a class="button button--outline" href="<?= htmlspecialchars($location['bookmyshow'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Book on BookMyShow <span aria-hidden="true">↗</span></a><a class="text-link text-link--small" href="<?= htmlspecialchars($location['map'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Get directions <span aria-hidden="true">↗</span></a></div>
    </article>
  <?php endforeach; ?>
</div>
