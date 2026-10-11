<?php partial('page-hero', ['title' => __('Página no encontrada'), 'variant' => 'morado', 'small' => true]); ?>
<section class="section">
  <div class="container container-sm text-center">
    <h2><?= e(__('Ups, esta página no existe')) ?></h2>
    <p><?= e(__('Es posible que el enlace haya cambiado. Puedes buscar lo que necesitas o volver al inicio.')) ?></p>
    <form class="search-form" action="<?= e(url('/buscar/')) ?>" method="get" role="search" style="max-width:560px;margin:30px auto">
      <label class="sr-only" for="q404"><?= e(__('Buscar')) ?></label>
      <input id="q404" type="search" name="q" placeholder="<?= e(__('¿Qué tratamiento buscas?')) ?>">
      <button class="btn" type="submit"><?= icon('search') ?> <?= e(__('Buscar')) ?></button>
    </form>
    <div class="btn-row" style="justify-content:center">
      <a class="btn" href="<?= e(url('/')) ?>"><?= e(__('Ir al inicio')) ?></a>
      <a class="link-arrow" href="<?= e(url('/servicios-medicina-estetica-rionegro/')) ?>"><?= e(__('Ver servicios')) ?> <?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>
