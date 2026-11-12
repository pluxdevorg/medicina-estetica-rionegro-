<?php
/** @var array $testimonials */
$titles = [
    'MÉDICO, Corporación Universitaria Remington, Colombia',
    'ESPECIALISTA EN TERAPÉUTICAS ALTERNATIVAS Y FARMACOLOGÍA VEGETAL, Fundación Universitaria Juan N. Corpas, Colombia',
    'MÁSTER EN MEDICINA ESTÉTICA Y LONGEVIDAD, edición internacional; Universidad de Alcalá de Henares, España',
    'DIPLOMADO EN NUTRIOLOGÍA, Politécnico Jaime Isaza Cadavid; Colombia',
    'MÁSTER DE ACTUALIZACIÓN EN DERMATOLOGÍA CLÍNICA, Tech Universidad Tecnológica; México',
    'MÁSTER DE MICROBIOTA HUMANA, Tech Universidad Tecnológica; México',
    'GRAND MASTER DE DERMATOLOGÍA, Tech Universidad Tecnológica; México',
    'DIPLOMATURA EN MEDICINA ESTÉTICA Y ANTI-AGING, Instituto Pinto, Argentina',
    'International Certificate of Anti-aging & Aesthetic Medicine de la Academia Europea de Medicina Estética – EAAM, Bélgica',
    'ACREDITACIÓN UNIVERSITARIA DE COMPETENCIAS EN MEDICINA ESTÉTICA Y ANTI-AGING, Universidad J. F. Kennedy (UK), Argentina',
    'DIPLOMADO UNIVERSITARIO DE MEDICINA ESTÉTICA, Universidad del Tolima, Colombia',
    'MasterClass in Fillers Injection, Grecia',
    'DIPLOMADO DE MEDICINA FUNCIONAL, NATUROPATÍA Y KINESIOLOGÍA APLICADA, FUCS, Colombia',
    'DIPLOMADO DE NUTRIOLOGÍA FUNCIONAL Y ESTÉTICA, ACICME, Colombia',
    'Diplôme International de Médecine Anti-aging, Union Internationale de Médecine Esthétique UIME, Francia',
    'Diplôme International de Médecine Esthétique, Union Internationale de Médecine Esthétique UIME, Francia',
    'Curso de Sustentación en Tejidos Blandos, ACICME, Colombia',
    'Curso intensivo de Cirugía Dermatológica y Estética, SOARME, Argentina',
    'European Advanced Course in Aesthetic & Anti-Aging Medicine PIEU-EAAM, Pinto Institute, Bélgica',
    'Congreso de Dermatología para Médicos Generales en Atención Primaria, ASOCOLDERMA, Colombia',
    'Advance Course on Facial Aesthetics AMWC, Colombia',
    'Curso Superior de Medicina Estética, ACICME, Colombia',
];
$titles = array_map('__', $titles);
?>
<?php partial('page-hero', ['title' => __('Nosotros'), 'image' => '2025/10/nosotros-portada-1-scaled.jpg']); ?>

<!-- Nuestra historia -->
<section class="section">
  <div class="container story">
    <div class="reveal">
      <span class="eyebrow"><?= e(__('Desde 2018 en Rionegro')) ?></span>
      <h2><?= e(__('Nuestra Historia')) ?></h2>
      <p><?= e(__('Mi sueño nace hace 8 años en la ciudad de Rionegro, donde quisimos crear un espacio médico con tecnología médica avanzada, reconocida a nivel mundial y único en el oriente antioqueño, pues creemos en el potencial de nuestra región y quisimos traerle a nuestra gente los mejores tratamientos, productos y equipos; contamos con un amplio espacio creado para el bienestar y confort de nuestros pacientes, equipado siempre con la más alta calidad.')) ?></p>
      <div class="signature">
        <h4>Natalia Elejalde</h4>
        <p><?= e(__('Fundadora y directora médica')) ?></p>
      </div>
    </div>
    <div class="story-images reveal">
      <img src="<?= e(media('elementor/thumbs/nuestra-historia-dr-natalia-elejalde-r0g29xmu9ic27y70n1z1wrto2ncd312krvtb1e78xs.jpg')) ?>" alt="<?= e(__('Dra. Natalia Elejalde en su consultorio')) ?>" loading="lazy" width="836" height="1280">
      <img src="<?= e(media('elementor/thumbs/nuestra-historia-natalia-elejalde-r0g29ilf85rh26sv2vh0svmakhehnvevdtdjcytjpc.jpg')) ?>" alt="<?= e(__('Consultorio Medicina Estética Rionegro')) ?>" loading="lazy" width="836" height="1280">
    </div>
  </div>
</section>

<!-- Ambiente + barras -->
<section class="section section-crema">
  <div class="container two-col">
    <div class="reveal">
      <h3><?= e(__('Un ambiente cálido, humano y con un equipo de profesionales siempre dispuesto a hacerte vivir la mejor experiencia.')) ?></h3>
      <a class="btn mt-2" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= e(__('Contáctanos')) ?></a>
    </div>
    <div class="progress-list reveal" data-progress>
      <?php foreach (['Atmósfera', 'Profesionalismo', 'Equipamiento', 'Productos', 'Calidad'] as $label): ?>
        <div class="progress-item">
          <div class="row"><span><?= e(__($label)) ?></span><span>99%</span></div>
          <div class="progress-bar"><span data-width="99"></span></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php partial('gallery', ['noBand' => true]); ?>

<?php partial('service-icons'); ?>

<!-- Lo más recomendado -->
<section class="section section-crema">
  <div class="container">
    <div class="section-head reveal">
      <h2><?= e(__('¿Qué Ofrecemos?')) ?></h2>
      <p><?= e(__('En nuestra clínica, combinamos ciencia, arte y tecnología para ayudarte a resaltar tu belleza natural.')) ?></p>
    </div>
    <div class="two-col">
      <img class="reveal" src="<?= e(media('2024/02/nuestro-recomendado-para-ti-1024x832.jpg')) ?>" alt="<?= e(__('Lo más recomendado para ti')) ?>" loading="lazy" width="1024" height="832" style="border-radius:var(--radio)">
      <div class="reveal">
        <h3><?= e(__('Lo Más Recomendado')) ?></h3>
        <p><?= e(__('Nuestra elección selectiva sobre lo más recomendado para tu bienestar.')) ?></p>
        <ul class="check-list">
          <?php foreach (['Tratamiento de acné', 'Endyeyes', 'Tratamiento despigmentante', 'Cristal ice lipo', 'Endyscar', 'Hidrolipólisis'] as $item): ?>
            <li><?= icon('check') ?><?= e(__($item)) ?></li>
          <?php endforeach; ?>
        </ul>
        <div class="btn-row">
          <a class="btn" href="<?= e(url('/servicios-medicina-estetica-rionegro/')) ?>"><?= e(__('Nuestros Servicios')) ?></a>
          <a class="link-arrow" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= e(__('Contáctanos')) ?> <?= icon('arrow-right') ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contadores -->
<section class="section-sm section">
  <div class="container counters" data-counters>
    <?php foreach ([['icon-13-110x110.png', '+', 2700, 'Pacientes Atendidos'], ['icon-14-110x110.png', '', 6000, 'Casos Realizados'], ['icon-15-110x110.png', '+', 10, 'Años de Experiencia'], ['icon-16-110x110.png', '+', 100, 'Servicios']] as [$img, $prefix, $num, $label]): ?>
      <div class="counter reveal">
        <img src="<?= e(media('2019/04/' . $img)) ?>" alt="" loading="lazy" width="64" height="64">
        <div class="num"><?= $prefix ?><span data-count-to="<?= $num ?>"><?= $num ?></span></div>
        <div class="label"><?= e(__($label)) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Fundadora -->
<section class="section section-rosa">
  <div class="container founder">
    <div class="founder-photo reveal">
      <img src="<?= e(media('elementor/thumbs/nuestra-fundadora-y-directora-medica-1-scaled-rcz3xr7jmzzrv2fu86j8njg3y45o7d60lmiz1xa4h4.jpg')) ?>" alt="<?= e(__('Dra. Natalia Elejalde, fundadora y directora médica')) ?>" loading="lazy" width="700" height="900">
    </div>
    <div class="reveal">
      <span class="eyebrow"><?= e(__('Nuestra fundadora y directora médica')) ?></span>
      <h2><?= e(__('Dra. Natalia Elejalde')) ?></h2>
      <div class="divider-line"></div>
      <p><?= e(__('Es una mujer amigable, familiar, creativa, empoderada y emprendedora, que desde pequeña tuvo vocación de servicio: jugaba a ser Doctora, la apasionaba lo complejo del cuerpo humano y la inquietaba aprender sobre su funcionamiento; siempre le ha encantado leer, colorear y pintar; ama la adrenalina por lo que ha practicado deportes extremos como torrentismo, trekking, buceo y paracaidismo. Siempre se ha inclinado por el cuidado de la piel, los tratamientos naturales y la armonía energética del cuerpo, lo que la llevó a inclinarse por sus diferentes especialidades.')) ?></p>
      <ul class="founder-values">
        <?php foreach ([['heart', 'Escuchar antes de tratar'], ['sparkle', 'Resultados que respetan tus rasgos'], ['check-circle', 'Decisiones basadas en evidencia científica']] as [$ico, $value]): ?>
          <li><?= icon($ico) ?><?= e(__($value)) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- Trayectoria -->
<section class="section">
  <div class="container container-sm">
    <div class="section-head reveal">
      <h2><?= e(__('Mi historia en la medicina estética')) ?></h2>
      <p><?= e(__('Médica apasionada por la estética, la longevidad y la transformación integral del ser humano.')) ?></p>
    </div>
    <p class="reveal"><?= e(__('Desde que obtuvo su título como médico en 2016, la Dra. Natalia Elejalde emprendió un camino de formación continua con un propósito claro: entender el envejecimiento desde su raíz y ofrecer soluciones basadas en ciencia, belleza y bienestar integral.')) ?></p>
    <div class="timeline">
      <?php foreach ([
          ['💉', 'Enamorada de la Medicina Estética', 'Ese mismo año se sumergió en la medicina estética y antienvejecimiento, una pasión que la llevó a formarse con las mejores instituciones en Colombia, Argentina, España, Bélgica, Grecia y Corea. Cada año ha sido una nueva oportunidad para perfeccionar su técnica, profundizar en anatomía, conocer las últimas tecnologías y brindar un enfoque ético, humanista y altamente profesional.'],
          ['🌿', 'Más allá de lo estético: el cuerpo como un sistema integral', 'En 2018 comenzó un posgrado en Terapéuticas Alternativas, integrando saberes ancestrales y modernos sobre la medicina funcional, la fitoterapia, la microbiota y la longevidad. Este enfoque le ha permitido tratar no solo la piel, sino también el origen de los desequilibrios internos que impactan el envejecimiento.'],
          ['🌍', 'Formación internacional de élite', 'Ha participado en másteres y diplomados en Argentina, España, Bélgica, Corea del Sur y Grecia, donde ha perfeccionado su técnica en inyectología facial, manejo de fillers, armonización facial avanzada, dermatología clínica y medicina estética hormonal.'],
          ['🔬', 'Siempre en evolución', 'Hoy, sigue formándose en microbiota humana, dermatología avanzada y longevidad. En 2025 participó en la experiencia de inmersión científica de LG Chem en Seúl, Corea, donde profundizó en la técnica coreana de ácido hialurónico basada en anatomía lógica.'],
      ] as [$emoji, $title, $text]): ?>
        <div class="timeline-item reveal">
          <div class="dot" aria-hidden="true"><?= $emoji ?></div>
          <div><h4><?= e(__($title)) ?></h4><p><?= e(__($text)) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="accordion mt-4 reveal">
      <details open>
        <summary><?= e(__('Experiencia')) ?> <?= icon('plus') ?></summary>
        <div class="acc-body">
          <ul class="titles-list">
            <li><?= icon('check') ?><?= e(__('Se ha desempeñado como Speaker y entrenadora de la empresa Secret BiOn, en hilos de sustentación y colágeno.')) ?></li>
            <li><?= icon('check') ?><?= e(__('Ha trabajado como profesional independiente desde el año 2016, dando apertura a su Consultorio Dra. Natalia Elejalde Medicina Integral y Antienvejecimiento, en el municipio de Rionegro, en el mes de agosto del 2018.')) ?></li>
            <li><?= icon('check') ?><?= e(__('En el 2024 inicia como ponente internacional, en el IV Congreso Intercontinental de Medicina Antienvejecimiento y Estética Médica de la Sociedad Española de Medicina Antienvejecimiento y Longevidad (SEMAL).')) ?></li>
          </ul>
        </div>
      </details>
      <details>
        <summary><?= e(__('Títulos')) ?> <?= icon('plus') ?></summary>
        <div class="acc-body">
          <ul class="titles-list">
            <?php foreach ($titles as $t): ?><li><?= icon('check') ?><?= e($t) ?></li><?php endforeach; ?>
          </ul>
        </div>
      </details>
    </div>
  </div>
</section>

<?php partial('testimonials', ['testimonials' => $testimonials]); ?>
<?php partial('contact-form', ['source' => '/nosotros-medicina-estetica-rionegro/']); ?>
<?php partial('brands'); ?>
