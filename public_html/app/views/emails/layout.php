<?php /** @var string $subject @var string $content */ ?>
<!DOCTYPE html>
<html lang="<?= is_en() ? 'en' : 'es' ?>">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title><?= e($subject) ?></title></head>
<body style="margin:0;padding:0;background:#fcf6f4;font-family:Arial,Helvetica,sans-serif;color:#715675">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fcf6f4;padding:30px 12px">
    <tr><td align="center">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden">
        <tr><td style="background:#541f5c;padding:26px 30px;text-align:center">
          <img src="<?= e(absolute_url(asset('img/logo.png'))) ?>" alt="<?= e(__('Dra. Natalia Elejalde')) ?>" width="150" style="display:inline-block;background:#fff;border-radius:10px;padding:6px">
        </td></tr>
        <tr><td style="padding:34px 30px;font-size:15px;line-height:1.6">
          <?= $content ?>
        </td></tr>
        <tr><td style="background:#fdeef3;padding:22px 30px;font-size:12.5px;line-height:1.6;color:#715675;text-align:center">
          <strong style="color:#541f5c"><?= e(__('Medicina Estética Rionegro · Dra. Natalia Elejalde')) ?></strong><br>
          <?= e(setting_l('address')) ?>, <?= e(setting('city')) ?><br>
          <?= e(__('WhatsApp')) ?> <a href="<?= e(whatsapp_link()) ?>" style="color:#e782a0"><?= e(setting('phone')) ?></a> ·
          <a href="<?= e(absolute_url('/')) ?>" style="color:#e782a0"><?= e(__('medicinaesteticarionegro.com')) ?></a>
        </td></tr>
      </table>
    </td></tr>
  </table>
</body>
</html>
