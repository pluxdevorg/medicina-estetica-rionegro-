<?php
/**
 * Mapa corporal interactivo: visor 360° con zonas, tratamientos por zona y "Mi plan".
 * @var array $zones       14 zonas con sus tratamientos y paquetes (ver BodyMap)
 * @var bool  $shopEnabled tienda activa (muestra paquetes y botón de compra)
 * @var array $meta
 */
$zones = $zones ?? [];
$shopEnabled = !empty($shopEnabled);

// El layout se renderiza después de esta vista: así le pedimos el CSS y el JS de esta página
$GLOBALS['page_assets'] = ['styles' => ['css/bodymap.css'], 'scripts' => ['js/bodymap.js']];

$viewLabels = [
    'front' => __('Vista frontal'),
    'side' => __('Vista lateral'),
    'back' => __('Vista posterior'),
];

// Nombre de la zona: un solo texto si es igual para ambos sexos; dos si cambia (el CSS muestra el que toca)
$zoneName = function (array $zone): string {
    $f = (string) ($zone['name']['mujer'] ?? $zone['name']['hombre'] ?? '');
    $m = (string) ($zone['name']['hombre'] ?? $f);
    if ($f === $m) {
        return '<span data-name="all">' . e($f) . '</span>';
    }
    return '<span data-name="mujer">' . e($f) . '</span><span data-name="hombre">' . e($m) . '</span>';
};

// Leyenda agrupada por región del cuerpo
$zonesById = [];
foreach ($zones as $z) { $zonesById[(int) $z['id']] = $z; }
$legendGroups = [
    ['title' => __('Cuello y torso'), 'ids' => [1, 2, 3, 6, 7]],
    ['title' => __('Cintura y caderas'), 'ids' => [8, 4, 5, 9, 12, 14]],
    ['title' => __('Piernas'), 'ids' => [10, 13, 11]],
];

// Textos de la interfaz para bodymap.js
$i18n = [
    'sex' => ['mujer' => __('Mujer'), 'hombre' => __('Hombre')],
    'zoneAdd' => __('Agregar zona a mi plan'),
    'zoneRemove' => __('Quitar zona de mi plan'),
    'interestOff' => __('Me interesa'),
    'interestOn' => __('Me interesa ✓'),
    'zoneOne' => __('{n} zona'),
    'zoneMany' => __('{n} zonas'),
    'treatOne' => __('{n} tratamiento'),
    'treatMany' => __('{n} tratamientos'),
    'removeZone' => __('Quitar {nombre} del plan'),
    'removeTreat' => __('Quitar {nombre}'),
    'buy' => __('Comprar paquetes ({n})'),
    'buyError' => __('No se pudieron agregar los paquetes. Intenta de nuevo.'),
    'waGreeting' => __('Hola, quiero agendar una valoración. Mi plan ({sexo}):'),
    'waZoneOnly' => __('(valoración de la zona)'),
];
?>
<?php
// Banner compacto con los tres pasos (reemplaza la foto de fondo y el bloque de texto que empujaba el mapa hacia abajo)
$steps = [
    ['rotate', __('Gira el modelo'), __('Vista 360°')],
    ['target', __('Toca una zona'), __('{n} zonas del cuerpo', ['n' => count($zones)])],
    ['heart', __('Arma tu plan'), __('Envíalo por WhatsApp')],
];
$stepIcons = [
    'rotate' => '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M23 4v6h-6"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></g></svg>',
    'target' => '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></g></svg>',
];
?>
<section class="page-hero bm-hero">
  <div class="container">
    <div class="bmh-copy">
      <nav class="breadcrumbs" aria-label="<?= e(__('Ruta de navegación')) ?>">
        <a href="<?= e(url('/')) ?>"><?= e(__('Inicio')) ?></a><span>/</span><?= e(__('Mapa corporal interactivo')) ?>
      </nav>
      <h1><?= e(__('Mapa corporal interactivo')) ?></h1>
      <p class="bmh-sub"><?= e(__('Explora tu cuerpo en 360°, elige las zonas que quieres mejorar y descubre los tratamientos indicados para cada una.')) ?></p>
    </div>
    <ol class="bmh-steps" aria-label="<?= e(__('Cómo funciona')) ?>">
      <?php foreach ($steps as $i => [$ico, $title, $hint]): ?>
        <li>
          <span class="bmh-ico"><?= $stepIcons[$ico] ?? icon($ico) ?><span class="bmh-n" aria-hidden="true"><?= $i + 1 ?></span></span>
          <span class="bmh-text"><strong><?= e($title) ?></strong><small><?= e($hint) ?></small></span>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
  <?php partial('wave'); ?>
</section>

<section class="section bm-section">
  <div class="container">
    <div class="bm-root" data-bodymap data-sexo="mujer"
         data-frames="<?= e(asset('bodymap/frames')) ?>"
         data-whatsapp="<?= e(whatsapp_number()) ?>"
         data-shop="<?= $shopEnabled ? '1' : '0' ?>"
         data-cart-url="<?= e(url('/carrito/agregar/')) ?>"
         data-cart-page="<?= e(url('/carrito/')) ?>">
      <script type="application/json" data-bodymap-i18n><?= json_encode($i18n, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

      <div class="bm-app">
        <!-- Visor 360° -->
        <div class="bm-stage-col">
          <div class="bm-sex" role="group" aria-label="<?= e(__('Elige el modelo')) ?>">
            <button type="button" class="is-active" data-bm-sex="mujer" aria-pressed="true"><?= e(__('Mujer')) ?></button>
            <button type="button" data-bm-sex="hombre" aria-pressed="false"><?= e(__('Hombre')) ?></button>
          </div>
          <div class="bm-stage">
            <div class="bm-visor" data-bm="visor" tabindex="0" role="group"
                 aria-label="<?= e(__('Modelo del cuerpo en 360°. Arrastra o usa las flechas izquierda y derecha para girarlo.')) ?>">
              <canvas data-bm="canvas" aria-hidden="true"></canvas>
              <svg data-bm="layer" viewBox="0 0 540 960" preserveAspectRatio="none" aria-hidden="true"></svg>
              <div class="bm-tip" data-bm="tip" aria-hidden="true"><span class="bm-tip-num"></span><span class="bm-tip-name"></span></div>
              <span class="bm-hint" aria-hidden="true"><?= e(__('Arrastra para girar')) ?></span>
              <div class="bm-progress" aria-hidden="true"><i data-bm="progress"></i></div>
            </div>
            <div class="bm-controls">
              <button type="button" data-bm-go="0"><?= e(__('Frente')) ?></button>
              <button type="button" data-bm-go="90"><?= e(__('Lado')) ?></button>
              <button type="button" data-bm-go="180"><?= e(__('Espalda')) ?></button>
              <button type="button" data-bm="auto" aria-pressed="false"><?= e(__('Girar')) ?></button>
            </div>
          </div>
        </div>

        <!-- Leyenda de zonas + panel de la zona elegida -->
        <div class="bm-main-col">
          <h2 class="bm-col-title"><?= e(__('Zonas del cuerpo')) ?></h2>
          <ul class="bm-legend" data-bm="legend">
            <?php foreach ($legendGroups as $group): ?>
              <li class="bm-legend-group">
                <span class="bm-legend-group-title"><?= e($group['title']) ?></span>
                <ul>
                  <?php foreach ($group['ids'] as $zid0): if (!isset($zonesById[$zid0])) { continue; } $z = $zonesById[$zid0]; ?>
                    <li<?= !empty($z['only']) ? ' data-only="' . e($z['only']) . '"' : '' ?>>
                      <button type="button" data-bm-zone-btn="<?= (int) $z['id'] ?>" aria-pressed="false">
                        <span class="bm-num"><?= (int) $z['id'] ?></span>
                        <span class="bm-legend-name"><?= $zoneName($z) ?></span>
                        <?= icon('chevron-down', 'bm-chevron') ?>
                        <?= icon('check', 'bm-check') ?>
                      </button>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </li>
            <?php endforeach; ?>
          </ul>

          <div class="bm-panel" data-bm="zones" aria-live="polite">
            <div class="bm-zone-empty" data-bm="zone-empty">
              <?= icon('sparkle') ?>
              <p><?= e(__('Toca un punto del modelo o una zona de la lista para ver los tratamientos indicados.')) ?></p>
            </div>

            <?php foreach ($zones as $z): ?>
              <?php
              $zid = (int) $z['id'];
              $treatments = $z['treatments'] ?? [];
              $zoneWaName = (string) ($z['name']['mujer'] ?? $z['name']['hombre'] ?? '');
              $zoneView = $z['view'] ?? 'front';
              ?>
              <article class="bm-zone" data-zone="<?= $zid ?>" data-view="<?= e($zoneView) ?>" hidden>
                <header class="bm-zone-head">
                  <span class="bm-num bm-num-lg"><?= $zid ?></span>
                  <div>
                    <h3 class="bm-zone-title"><?= $zoneName($z) ?></h3>
                    <span class="bm-zone-view"><?= e($viewLabels[$zoneView] ?? $viewLabels['front']) ?></span>
                  </div>
                </header>

                <?php if (!$treatments): ?>
                  <div class="bm-zone-none">
                    <p><?= e(__('Esta zona se define en la consulta. Cuéntanos qué te gustaría mejorar y la Dra. Natalia te recomendará el mejor plan.')) ?></p>
                    <a class="btn btn-sm btn-whatsapp" href="<?= e(whatsapp_link(__('Hola, quiero agendar una valoración para la zona: {zona}.', ['zona' => $zoneWaName]))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Agenda tu valoración')) ?></a>
                  </div>
                <?php endif; ?>

                <div class="bm-treats">
                  <?php foreach ($treatments as $t): ?>
                    <?php
                    $tid = (int) $t['id'];
                    $products = $shopEnabled ? ($t['products'] ?? []) : [];
                    // Paquete que se agrega al carrito desde "Mi plan": el primero disponible del tratamiento
                    $buyId = 0;
                    foreach ($products as $p) {
                        if (!empty($p['available']) && !empty($p['direct']) && ($p['type'] ?? '') === 'servicio') { $buyId = (int) $p['id']; break; }
                    }
                    ?>
                    <div class="bm-treat" data-treat="<?= $tid ?>" data-title="<?= e($t['title']) ?>"
                         data-women="<?= !empty($t['for_women']) ? '1' : '0' ?>" data-men="<?= !empty($t['for_men']) ? '1' : '0' ?>"
                         data-buy="<?= $buyId ?>">
                      <div class="bm-treat-top">
                        <?php if (!empty($t['image'])): ?>
                          <img class="bm-treat-img" src="<?= e($t['image']) ?>" alt="" loading="lazy" width="72" height="72">
                        <?php endif; ?>
                        <div class="bm-treat-text">
                          <h4><?= e($t['title']) ?></h4>
                          <?php if (!empty($t['excerpt'])): ?><p><?= e($t['excerpt']) ?></p><?php endif; ?>
                        </div>
                      </div>
                      <div class="bm-treat-actions">
                        <?php if (!empty($t['url'])): ?>
                          <a class="link-arrow" href="<?= e($t['url']) ?>"><?= e(__('Ver tratamiento')) ?> <?= icon('arrow-right') ?></a>
                        <?php endif; ?>
                        <button type="button" class="bm-interest" data-bm-interest="<?= $tid ?>" data-zone-id="<?= $zid ?>" aria-pressed="false">
                          <span class="bm-interest-box" aria-hidden="true"><?= icon('check') ?></span>
                          <span data-bm-label><?= e(__('Me interesa')) ?></span>
                        </button>
                      </div>

                      <?php if ($products): ?>
                        <div class="bm-packs">
                          <?php foreach ($products as $p): ?>
                            <div class="bm-pack <?= empty($p['available']) ? 'is-out' : '' ?>">
                              <?php if (!empty($p['image'])): ?>
                                <img src="<?= e($p['image']) ?>" alt="" loading="lazy" width="56" height="56">
                              <?php endif; ?>
                              <div class="bm-pack-info">
                                <span class="bm-pack-type"><?= icon(($p['type'] ?? '') === 'servicio' ? 'gift' : 'bag') ?> <?= e(($p['type'] ?? '') === 'servicio' ? (!empty($p['sessions']) ? __('Servicio') : __('Paquete')) : __('Producto')) ?></span>
                                <a href="<?= e($p['url']) ?>"><?= e($p['name']) ?></a>
                                <span class="price">
                                  <span class="now"><?= e($p['price'] === null ? __('Consultar valor') : (!empty($p['from']) ? __('Desde {monto}', ['monto' => money($p['price'])]) : money($p['price']))) ?></span>
                                  <?php if ($p['price'] !== null && !empty($p['compare_price']) && $p['compare_price'] > $p['price']): ?><span class="before"><?= money($p['compare_price']) ?></span><?php endif; ?>
                                </span>
                              </div>
                              <?php if (!empty($p['valuation'])): ?>
                                <a class="btn btn-sm btn-outline" href="<?= e(Variants::valuationLink($p['name'])) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Agendar valoración')) ?></a>
                              <?php elseif (empty($p['direct'])): ?>
                                <a class="btn btn-sm btn-outline" href="<?= e($p['url']) ?>"><?= e(__('Ver opciones')) ?></a>
                              <?php else: ?>
                              <form class="bm-pack-form" action="<?= e(url('/carrito/agregar/')) ?>" method="post" data-add-to-cart>
                                <?= csrf_field() ?>
                                <input type="hidden" name="producto" value="<?= (int) $p['id'] ?>">
                                <input type="hidden" name="cantidad" value="1">
                                <?php if (!empty($p['available'])): ?>
                                  <button class="btn btn-sm" type="submit"><?= icon('bag') ?> <?= e(__('Agregar al carrito')) ?></button>
                                <?php else: ?>
                                  <button class="btn btn-sm" type="button" disabled><?= e(__('Agotado')) ?></button>
                                <?php endif; ?>
                              </form>
                              <?php endif; ?>
                            </div>
                          <?php endforeach; ?>
                        </div>
                      <?php else: ?>
                        <p class="bm-treat-note">
                          <?= icon('calendar') ?>
                          <span><?= e(__('Agenda tu valoración')) ?> ·
                            <a href="<?= e(whatsapp_link(__('Hola, quiero agendar una valoración para {tratamiento} ({zona}).', ['tratamiento' => $t['title'], 'zona' => $zoneWaName]))) ?>" target="_blank" rel="noopener"><?= e(__('escríbenos por WhatsApp')) ?></a></span>
                        </p>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                </div>

                <footer class="bm-zone-foot">
                  <button type="button" class="btn bm-zone-toggle" data-bm-toggle-zone="<?= $zid ?>" aria-pressed="false">
                    <?= icon('plus', 'bm-ico-add') ?><?= icon('close', 'bm-ico-remove') ?> <span data-bm-label><?= e(__('Agregar zona a mi plan')) ?></span>
                  </button>
                </footer>
              </article>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Mi plan: tarjeta fija en escritorio, barra inferior con hoja desplegable en móvil -->
        <aside class="bm-plan" data-bm="plan" aria-label="<?= e(__('Mi plan')) ?>">
          <button type="button" class="bm-plan-toggle" data-bm="plan-toggle" aria-expanded="false" aria-controls="bm-plan-body">
            <?= icon('heart') ?>
            <span><?= e(__('Mi plan')) ?></span>
            <span class="bm-badge" data-bm="plan-badge">0</span>
            <?= icon('chevron-down', 'bm-chev') ?>
          </button>
          <div class="bm-plan-body" id="bm-plan-body">
            <h3 class="bm-plan-title"><?= e(__('Mi plan')) ?></h3>
            <p class="bm-plan-count" data-bm="plan-count"></p>
            <p class="bm-plan-empty" data-bm="plan-empty"><?= e(__('Aún no has elegido zonas. Selecciónalas en el modelo y agrégalas a tu plan.')) ?></p>
            <ul class="bm-plan-list" data-bm="plan-list"></ul>
            <div class="bm-plan-actions" data-bm="plan-actions" hidden>
              <a class="btn btn-whatsapp btn-block" data-bm="plan-wa" href="#" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Solicitar valoración por WhatsApp')) ?></a>
              <?php if ($shopEnabled): ?>
                <button type="button" class="btn btn-morado btn-block" data-bm="plan-buy" hidden><?= icon('bag') ?> <span data-bm="plan-buy-label"><?= e(__('Comprar paquetes ({n})', ['n' => 0])) ?></span></button>
              <?php endif; ?>
              <button type="button" class="bm-link" data-bm="plan-clear"><?= icon('trash') ?> <?= e(__('Limpiar plan')) ?></button>
              <p class="bm-plan-note"><?= e(__('La valoración médica define el tratamiento final.')) ?></p>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </div>
</section>

<!-- Confianza -->
<section class="section section-crema bm-trust-section">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(__('Acompañamiento médico')) ?></span>
      <h2><?= e(__('Tu plan, de la mano de la doctora')) ?></h2>
      <p><?= e(__('Este mapa es una guía para que llegues con ideas claras. En la valoración, la Dra. Natalia Elejalde examina tu caso y define el tratamiento final y el número de sesiones.')) ?></p>
    </div>
    <ul class="bm-trust">
      <li class="reveal"><?= icon('shield') ?><div><strong><?= e(__('Valoración médica incluida')) ?></strong><span><?= e(__('Evaluamos tu cuerpo y tus objetivos antes de recomendar cualquier procedimiento.')) ?></span></div></li>
      <li class="reveal"><?= icon('whatsapp') ?><div><strong><?= e(__('Agenda por WhatsApp')) ?></strong><span><?= e(__('Envíanos tu plan y te respondemos con horarios disponibles.')) ?></span></div></li>
      <li class="reveal"><?= icon('sparkle') ?><div><strong><?= e(__('Plan a tu medida')) ?></strong><span><?= e(__('Combina varias zonas y tratamientos en un solo protocolo.')) ?></span></div></li>
    </ul>
  </div>
</section>
