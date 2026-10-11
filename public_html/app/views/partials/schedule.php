<div class="schedule" style="background-image:url('<?= e(media('2019/04/image-31.jpg')) ?>')">
  <h3><?= e(__('Horario de atención')) ?></h3>
  <div class="schedule-row"><strong><?= e(__('Lunes a viernes:')) ?></strong><span><?= e(setting('hours_weekdays')) ?></span></div>
  <div class="schedule-row"><strong><?= e(__('Sábados:')) ?></strong><span><?= e(setting('hours_saturday')) ?></span></div>
  <div class="schedule-row"><strong><?= e(__('Domingos y festivos:')) ?></strong><span><?= e(setting_l('hours_sunday')) ?></span></div>
  <?php if ($note = setting_l('hours_note')): ?><p class="schedule-note"><?= e($note) ?></p><?php endif; ?>
</div>
