<?php
/**
 * Portafolio de servicios (todos / para ella / para él).
 * @var ?string $audience
 * @var array $treatments
 * @var array $categories
 * @var ?array $category
 * @var string $q
 * @var string $pageTitle
 * @var string $gridTitle
 * @var string $heroImage
 */
$basePath = request_path();
?>
<?php partial('page-hero', ['title' => $pageTitle, 'image' => $heroImage]); ?>

<?php if ($audience === null): ?>
  <?php partial('split-banners', ['class' => 'audience-switch']); ?>
<?php endif; ?>

<!-- Buscador -->
<section class="section section-sm">
  <div class="container">
    <div class="service-search reveal">
      <h2><?= e(__('Encuentra fácilmente el servicio que tanto buscas')) ?></h2>
      <form class="search-form" action="<?= e(url($basePath)) ?>#portafolio" method="get" role="search" data-live-search>
        <label class="sr-only" for="buscar-servicio"><?= e(__('Buscar servicio')) ?></label>
        <input id="buscar-servicio" type="search" name="q" value="<?= e($q) ?>" placeholder="<?= e(__('Ej: botox, manchas, depilación…')) ?>" autocomplete="off">
        <?php if ($category): ?><input type="hidden" name="categoria" value="<?= e($category['slug']) ?>"><?php endif; ?>
        <button class="btn" type="submit"><?= icon('search') ?> <?= e(__('Buscar')) ?></button>
      </form>
      <div class="chips" role="navigation" aria-label="<?= e(__('Filtrar por categoría')) ?>">
        <a class="chip <?= !$category ? 'is-active' : '' ?>" href="<?= e(url($basePath)) ?>#portafolio"><?= e(__('Todos')) ?></a>
        <?php foreach ($categories as $c): ?>
          <a class="chip <?= (int) ($category['id'] ?? 0) === (int) $c['id'] ? 'is-active' : '' ?>" href="<?= e(url($basePath . '?categoria=' . $c['slug'])) ?>#portafolio"><?= e(tr($c, 'name')) ?></a>
        <?php endforeach; ?>
      </div>
      <?php if ($audience !== null): ?>
        <div class="chips">
          <a class="chip" href="<?= e(url('/servicios-medicina-estetica-rionegro/')) ?>"><?= e(__('Ver todos los servicios')) ?></a>
          <a class="chip <?= $audience === 'ella' ? 'is-active' : '' ?>" href="<?= e(url('/servicios-para-ella-medicina-estetica-rionegro/')) ?>"><?= e(__('Para ella')) ?></a>
          <a class="chip <?= $audience === 'el' ? 'is-active' : '' ?>" href="<?= e(url('/servicios-para-el-medicina-estetica-rionegro/')) ?>"><?= e(__('Para él')) ?></a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Mapa corporal -->
<?php partial('bodymap-banner', ['sex' => $audience === 'el' ? 'hombre' : 'mujer']); ?>

<!-- Portafolio -->
<section class="section" id="portafolio" style="padding-top:20px">
  <div class="container">
    <div class="section-head reveal">
      <h2><?= e($category ? tr($category, 'name') : $gridTitle) ?></h2>
      <?php if ($category && tr($category, 'description')): ?><p><?= e(tr($category, 'description')) ?></p><?php endif; ?>
      <?php if ($q !== ''): ?><p><?= e(count($treatments) === 1 ? __('1 resultado para “{q}”', ['q' => $q]) : __('{n} resultados para “{q}”', ['n' => count($treatments), 'q' => $q])) ?> · <a href="<?= e(url($basePath)) ?>#portafolio"><?= e(__('Limpiar búsqueda')) ?></a></p><?php endif; ?>
    </div>
    <?php if ($treatments): ?>
      <div class="treatment-grid" data-search-grid>
        <?php foreach ($treatments as $t): ?>
          <?php partial('treatment-card', ['t' => $t]); ?>
        <?php endforeach; ?>
      </div>
      <div class="empty-state hidden" data-search-empty>
        <?= icon('search') ?>
        <h3><?= e(__('No encontramos ese tratamiento')) ?></h3>
        <p><?= e(__('Escríbenos y con gusto te orientamos sobre la mejor opción para ti.')) ?></p>
        <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Preguntar por WhatsApp')) ?></a>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <?= icon('search') ?>
        <h3><?= e(__('No encontramos tratamientos con esos criterios')) ?></h3>
        <p><?= e(__('Escríbenos y con gusto te orientamos sobre la mejor opción para ti.')) ?></p>
        <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Preguntar por WhatsApp')) ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php if ($audience === null): ?>
<!-- Trabajamos para ti -->
<section class="section section-crema">
  <div class="container values">
    <div class="values-img reveal"><img src="<?= e(media('2025/01/LASER-DE-DIODO-DE-ALTA-POTENCIA-PARA-DEPILACION-RIONEGRO-scaled.jpg')) ?>" alt="<?= e(__('Tecnología láser en Medicina Estética Rionegro')) ?>" loading="lazy" width="2560" height="1711"></div>
    <div class="reveal" data-tabs>
      <h2><?= e(__('Trabajamos para ti')) ?></h2>
      <p><?= __('En nuestra empresa de medicina estética, combinamos <strong>confianza</strong>, <strong>innovación</strong> y <strong>empatía</strong> para ofrecer una experiencia transformadora y segura. Cada tratamiento es realizado por profesionales comprometidos con tu bienestar, utilizando tecnologías de vanguardia que garantizan resultados efectivos y naturales. Además, entendemos tus necesidades personales y te acompañamos con sensibilidad en cada paso, creando un ambiente cálido donde te sentirás escuchado, valorado y en buenas manos.') ?></p>
      <div class="tabs-nav" role="tablist">
        <button type="button" class="is-active" role="tab" data-tab="confianza"><?= e(__('Confianza')) ?></button>
        <button type="button" role="tab" data-tab="innovacion"><?= e(__('Innovación')) ?></button>
        <button type="button" role="tab" data-tab="empatia"><?= e(__('Empatía')) ?></button>
      </div>
      <div class="tab-panel is-active" data-panel="confianza" role="tabpanel">
        <h3><?= e(__('🤝 Confianza')) ?></h3>
        <p><?= e(__('En nuestra empresa, la confianza es el fundamento de cada relación con nuestros pacientes. Ofrecemos tratamientos seguros, éticos y personalizados, respaldados por profesionales altamente capacitados que priorizan el bienestar y la tranquilidad de quienes nos eligen.')) ?></p>
      </div>
      <div class="tab-panel" data-panel="innovacion" role="tabpanel">
        <h3><?= e(__('💡 Innovación')) ?></h3>
        <p><?= e(__('Nos mantenemos a la vanguardia de la medicina estética incorporando tecnologías de última generación y técnicas avanzadas que garantizan resultados eficaces, naturales y duraderos. Creemos en la evolución constante para ofrecer lo mejor en cada procedimiento.')) ?></p>
      </div>
      <div class="tab-panel" data-panel="empatia" role="tabpanel">
        <h3><?= e(__('💗 Empatía')) ?></h3>
        <p><?= e(__('Escuchamos con atención, comprendemos las necesidades individuales y acompañamos a cada paciente en su proceso de transformación con sensibilidad y respeto. Nuestra atención se basa en el cuidado humano, creando experiencias positivas y cercanas.')) ?></p>
      </div>
      <a class="btn mt-2" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= e(__('Contáctanos')) ?></a>
    </div>
  </div>
</section>

<?php partial('service-icons', ['intro' => __('En nuestra empresa de medicina estética, ofrecemos soluciones integrales diseñadas para resaltar tu belleza natural, mejorar tu bienestar y elevar tu confianza. Cada procedimiento está pensado para adaptarse a tus necesidades individuales, con un enfoque profesional, seguro y respaldado por tecnología avanzada.')]); ?>

<section class="section-sm section section-crema">
  <div class="container counters" data-counters>
    <?php foreach ([['icon-13-110x110.png', '+', 2700, __('Pacientes Atendidos')], ['icon-14-110x110.png', '', 6000, __('Casos Realizados')], ['icon-15-110x110.png', '+', 10, __('Años de Experiencia')], ['icon-16-110x110.png', '+', 100, __('Servicios')]] as [$img, $prefix, $num, $label]): ?>
      <div class="counter reveal">
        <img src="<?= e(media('2019/04/' . $img)) ?>" alt="" loading="lazy" width="64" height="64">
        <div class="num"><?= $prefix ?><span data-count-to="<?= $num ?>"><?= $num ?></span></div>
        <div class="label"><?= e($label) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php partial('contact-form', ['source' => $basePath]); ?>
