<section id="top" class="page-hero" style="--page-image:url('<?= htmlspecialchars($pageHeroImage ?? 'assets/images/hero-auditorium.jpg', ENT_QUOTES, 'UTF-8') ?>')">
  <div class="page-hero__shade"></div>
  <div class="container page-hero__content"><p class="eyebrow"><span class="eyebrow__line"></span><?= htmlspecialchars($pageHeroEyebrow ?? 'US Cinemas', ENT_QUOTES, 'UTF-8') ?></p><h1><?= $pageHeroTitle ?? 'US Cinemas' ?></h1><?php if (!empty($pageHeroText)): ?><p><?= htmlspecialchars($pageHeroText, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?></div>
</section>
