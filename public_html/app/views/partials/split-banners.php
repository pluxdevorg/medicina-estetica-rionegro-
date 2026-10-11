<?php /** Banners "Para Ella" / "Para Él" */ ?>
<section class="split-banners <?= e($class ?? '') ?>">
  <div class="split-banner is-ella" style="background-image:url('<?= e(media('2025/10/ELLA.png')) ?>')">
    <div class="label"><?= __('Para<br>Ella') ?><small><?= e(__('Ver servicios →')) ?></small></div>
    <a href="<?= e(url('/servicios-para-ella-medicina-estetica-rionegro/')) ?>" aria-label="<?= e(__('Servicios para ella')) ?>"></a>
  </div>
  <div class="split-banner is-el" style="background-image:url('<?= e(media('2025/10/EL.png')) ?>')">
    <div class="label"><?= __('Para<br>ÉL') ?><small><?= e(__('Ver servicios →')) ?></small></div>
    <a href="<?= e(url('/servicios-para-el-medicina-estetica-rionegro/')) ?>" aria-label="<?= e(__('Servicios para él')) ?>"></a>
  </div>
</section>
