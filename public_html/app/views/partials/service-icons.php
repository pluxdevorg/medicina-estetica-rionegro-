<?php
// Las 6 áreas de servicio con íconos (sección "Nuestros Servicios").
// El título va en dos líneas separadas por "|" (en inglés: "Facial|Treatments").
$areas = [
    [__('Tratamientos|Faciales'), __('somos expertos en manejo de rosácea (rojez facial), acné, manchas, cicatrices de acné y cicatrices queloides.'), 'elementor/thumbs/1-rdchr6al1d6tcbox7nwzpu4dswq8b1n7tn1fx8dbh8.png', 'faciales'],
    [__('Tratamientos|Corporales'), __('somos expertos en tratamientos corporales de moldeamiento y reducción, protocolos para celulitis, flacidez, estrías y fibrosis; manejo de sobrepeso y obesidad.'), 'elementor/thumbs/2-1-rdchwzwldf5r9d8g7oisnv869u12zjrcygipxxqixo.png', 'corporales'],
    [__('Retiro de|Lesiones'), __('contamos con la mejor tecnología que puede ser usada en todo tipo de pacientes, para retirar verrugas, lunares, fibromas, entre otros.'), 'elementor/thumbs/3-1-rdchwy0wzr36m5b6inpjivp932ack5jwa77qzdtba4.png', 'laser'],
    [__('Tratamientos|Capilares'), __('somos expertos en tratamientos de prevención y de la caída del cabello, así como fortalecimiento de la fibra capilar.'), 'elementor/thumbs/4-1-rdchww58m30lyxdwtmwadw6bwajm4rcflxws0tw3mk.png', 'capilares'],
    [__('Tratamiento|Antiedad'), __('somos expertos en inyectables con ácido hialurónico, toxina botulínica, estimuladores de colágeno, hidratantes para la piel.'), 'elementor/thumbs/5-1-rdchwu9k8ey1bpgn4m318wnepisvpd4yxolt29yvz0.png', 'piel'],
    [__('Tratamiento|Postparto'), __('somos expertos en rehabilitación del piso pélvico, tratamiento de estrías rojas y blancas, tratamiento de cicatriz de cesárea y recuperación rápida del peso saludable.'), 'elementor/thumbs/6-1-rdchwsdvuqvgohjdfl9s3x4hir259yxi9fau3q1obg.png', 'intimo'],
];
?>
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <h2><?= e(__('Nuestros Servicios')) ?></h2>
      <p><?= e($intro ?? __('Explora nuestros servicios de excelencia para realzar tu belleza y bienestar. Descubre una experiencia única con nuestra exclusiva gama de tratamientos.')) ?></p>
    </div>
    <div class="service-icons">
      <?php foreach ($areas as [$titleLines, $text, $img, $cat]): [$l1, $l2] = array_pad(explode('|', $titleLines, 2), 2, ''); ?>
        <div class="service-icon reveal">
          <a href="<?= e(url('/servicios-medicina-estetica-rionegro/?categoria=' . $cat)) ?>#portafolio">
            <img src="<?= e(media($img)) ?>" alt="" loading="lazy" width="120" height="120">
            <h3><span><?= e($l1) ?></span><span><?= e($l2) ?></span></h3>
          </a>
          <p><?= e($text) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
