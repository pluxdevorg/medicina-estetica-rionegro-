<?php /** Banners "Para Ella" / "Para Él" */ ?>
<section class="split-banners <?= e($class ?? '') ?>">
  <div class="split-banner is-ella<?= SiteImages::cls('inicio_ella') ?>" style="background-image:url('<?= e(SiteImages::url('inicio_ella')) ?>')"<?= SiteImages::attr('inicio_ella') ?>>
    <div class="label"><?= __('Para<br>Ella') ?><small><?= e(__('Ver servicios →')) ?></small></div>
    <a href="<?= e(url('/servicios-para-ella-medicina-estetica-rionegro/')) ?>" aria-label="<?= e(__('Servicios para ella')) ?>"></a>
  </div>
  <div class="split-banner is-el<?= SiteImages::cls('inicio_el') ?>" style="background-image:url('<?= e(SiteImages::url('inicio_el')) ?>')"<?= SiteImages::attr('inicio_el') ?>>
    <div class="label"><?= __('Para<br>Él') ?><small><?= e(__('Ver servicios →')) ?></small></div>
    <a href="<?= e(url('/servicios-para-el-medicina-estetica-rionegro/')) ?>" aria-label="<?= e(__('Servicios para él')) ?>"></a>
  </div>
</section>
