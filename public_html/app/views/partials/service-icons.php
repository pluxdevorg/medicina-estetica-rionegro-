<?php
// Las 6 áreas de servicio con íconos (sección "Nuestros Servicios").
// El título va en dos líneas separadas por "|" (en inglés: "Facial|Treatments").
$areas = [
    [__('Tratamientos|Faciales'), __('Somos expertos en manejo de rosácea (rojez facial), acné, manchas, cicatrices de acné y cicatrices queloides.'), 'servicio_icono_1', 'faciales'],
    [__('Tratamientos|Corporales'), __('Somos expertos en tratamientos corporales de moldeamiento y reducción, protocolos para celulitis, flacidez, estrías y fibrosis; manejo de sobrepeso y obesidad.'), 'servicio_icono_2', 'corporales'],
    [__('Retiro de|Lesiones'), __('Contamos con la mejor tecnología que puede ser usada en todo tipo de pacientes, para retirar verrugas, lunares, fibromas, entre otros.'), 'servicio_icono_3', 'laser'],
    [__('Tratamientos|Capilares'), __('Somos expertos en tratamientos de prevención y de la caída del cabello, así como fortalecimiento de la fibra capilar.'), 'servicio_icono_4', 'capilares'],
    [__('Tratamiento|Antiedad'), __('Somos expertos en inyectables con ácido hialurónico, toxina botulínica, estimuladores de colágeno, hidratantes para la piel.'), 'servicio_icono_5', 'piel'],
    [__('Tratamiento|Postparto'), __('Somos expertos en rehabilitación del piso pélvico, tratamiento de estrías rojas y blancas, tratamiento de cicatriz de cesárea y recuperación rápida del peso saludable.'), 'servicio_icono_6', 'intimo'],
];
?>
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <h2><?= e(__('Nuestros Servicios')) ?></h2>
      <p><?= e($intro ?? __('Explora nuestros servicios de excelencia para realzar tu belleza y bienestar. Descubre una experiencia única con nuestra exclusiva gama de tratamientos.')) ?></p>
    </div>
    <div class="service-icons">
      <?php foreach ($areas as [$titleLines, $text, $slot, $cat]): [$l1, $l2] = array_pad(explode('|', $titleLines, 2), 2, ''); ?>
        <div class="service-icon reveal">
          <a href="<?= e(url('/servicios-medicina-estetica-rionegro/?categoria=' . $cat)) ?>#portafolio">
            <img src="<?= e(SiteImages::url($slot)) ?>"<?= SiteImages::attr($slot) ?> alt="" loading="lazy" width="120" height="120">
            <h3><span><?= e($l1) ?></span><span><?= e($l2) ?></span></h3>
          </a>
          <p><?= e($text) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
