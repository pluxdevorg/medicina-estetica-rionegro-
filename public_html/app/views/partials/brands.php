<?php
// Marcas y tecnologías con las que trabaja el consultorio
$brands = [
    ['YVOIRE', 'elementor/thumbs/yvore-rdl8kc96l0pyz0x4ynzgq1rhzdvrlwr1xsn30gslae.png'],
    ['Deleo', 'elementor/thumbs/deleo-rdl8kbbce6ooneyi45ku5k01e00ee7nblnzlj6tzk8.png'],
    ['GlobalTee', 'elementor/thumbs/globaltee-rdl8ke4uk7spjdoafjvjkvhv5lq1srnf4m1mt8ev2k.png'],
    ['DEKA', 'elementor/thumbs/deka-rdl8ke4uwhur26axnjos6l504zc4o0eag4zorlioxu.webp'],
    ['Sinclair', 'elementor/thumbs/sinclair-rdl8k9fnw4qiw1yaeujpno6a4vox88belkrw5sijik.webp'],
    ['Asterasys', 'elementor/thumbs/asterasys-rdl8k9fo2pjwk9kpf9vip0mj8ek1c4033bmzs23vuk.webp'],
];
?>
<section class="brands" aria-label="<?= e(__('Marcas aliadas')) ?>">
  <div class="container">
    <div class="brands-row">
      <?php foreach ($brands as [$name, $img]): ?>
        <img src="<?= e(media($img)) ?>" alt="<?= e($name) ?>" loading="lazy" width="150" height="46">
      <?php endforeach; ?>
    </div>
  </div>
</section>
