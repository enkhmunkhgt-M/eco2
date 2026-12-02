<?php
/** Сайтын ерөнхий тохиргоо: холбоо барих мэдээлэл, сошиал, SEO, онцгой санал */
require __DIR__ . '/_init.php';

$groups = [
    'Компанийн мэдээлэл' => [
        'site_name' => ['Сайтын нэр', 'text'],
        'tagline' => ['Уриа (browser tab-д харагдана)', 'text'],
        'company_name' => ['Компанийн албан ёсны нэр (footer)', 'text'],
        'footer_text' => ['Footer-ийн товч танилцуулга', 'textarea'],
    ],
    'Холбоо барих' => [
        'phone' => ['Утас', 'text'],
        'email' => ['Имэйл', 'text'],
        'address' => ['Хаяг', 'textarea'],
        'hours' => ['Ажлын цаг', 'text'],
        'map_query' => ['Газрын зургийн хайлт (Google Maps)', 'text', 'жишээ: JJ Tower Ulaanbaatar'],
        'notify_email' => ['Шинэ хүсэлтийн мэдэгдэл хүлээн авах имэйл', 'text', 'Хоосон бол имэйл илгээхгүй. Хостинг mail() дэмжих шаардлагатай.'],
    ],
    'Сошиал сүлжээ' => [
        'facebook' => ['Facebook хаяг', 'text', 'https://www.facebook.com/…'],
        'instagram' => ['Instagram хаяг', 'text'],
        'youtube' => ['YouTube хаяг', 'text'],
    ],
    'Нүүр хуудас' => [
        'why_title' => ['"Яагаад бид" гарчиг', 'text'],
        'why_text' => ['"Яагаад бид" текст', 'textarea'],
    ],
    'Онцгой санал' => [
        'deal_end' => ['Дуусах хугацаа (тоолуур)', 'datetime', 'Хоосон эсвэл өнгөрсөн огноо бол тоолуур харагдахгүй'],
        'deal_text' => ['Онцгой саналын хуудасны тайлбар', 'textarea'],
    ],
    'Бүтээгдэхүүний хуудас' => [
        'service_text' => ['"Суурилуулалт, баталгаа" табын текст', 'textarea-lg'],
    ],
    'SEO (хайлтын систем)' => [
        'meta_description' => ['Сайтын тайлбар (Google-д харагдана)', 'textarea'],
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($groups as $fields) {
        foreach ($fields as $k => $f) {
            $v = trim((string) ($_POST[$k] ?? ''));
            if ($f[1] === 'datetime' && $v !== '') $v = date('Y-m-d H:i', strtotime($v));
            save_setting($k, $v);
        }
    }
    flash('Тохиргоо хадгалагдлаа.');
    redirect('settings.php');
}

admin_head('Тохиргоо', 'settings');
?>
<form method="post" class="settings">
  <?= csrf_field() ?>
  <?php foreach ($groups as $g => $fields): ?>
    <section class="panel form-narrow">
      <h3><?= e($g) ?></h3>
      <?php foreach ($fields as $k => $f): $val = setting($k); $help = isset($f[2]) ? '<small>— ' . e($f[2]) . '</small>' : ''; ?>
        <label class="f"><?= e($f[0]) ?> <?= $help ?>
          <?php if ($f[1] === 'textarea'): ?><textarea name="<?= $k ?>" rows="3"><?= e($val) ?></textarea>
          <?php elseif ($f[1] === 'textarea-lg'): ?><textarea name="<?= $k ?>" rows="8"><?= e($val) ?></textarea>
          <?php elseif ($f[1] === 'datetime'): ?><input type="datetime-local" name="<?= $k ?>" value="<?= $val ? e(date('Y-m-d\TH:i', strtotime($val))) : '' ?>">
          <?php else: ?><input name="<?= $k ?>" value="<?= e($val) ?>"><?php endif; ?>
        </label>
      <?php endforeach; ?>
    </section>
  <?php endforeach; ?>
  <div class="sticky-save"><button class="btn">💾 Бүх тохиргоог хадгалах</button></div>
</form>
<?php admin_foot(); ?>
