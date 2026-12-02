<?php
/**
 * Энгийн хүснэгтүүдийн (ангилал, брэнд, баннер, нийтлэл, хуудас) нийтлэг засварлагч.
 * Хүснэгт бүрийн талбаруудыг доорх $resources массивт тодорхойлсон.
 * Шинэ талбар нэмэх бол: өгөгдлийн санд багана нэмээд энд мөр нэмэхэд хангалттай.
 */
require __DIR__ . '/_init.php';

$parentOptions = function () {
    $o = ['' => '— (Үндсэн ангилал)'];
    foreach (rows('SELECT id, name FROM categories WHERE parent_id IS NULL ORDER BY sort, name') as $c) $o[$c['id']] = $c['name'];
    return $o;
};
$formatHelp = 'Хоосон мөрөөр догол мөр тусгаарлана. ## Гарчиг, - жагсаалт, **тод** ашиглаж болно.';

$resources = [
    'categories' => [
        'title' => 'Ангилал', 'one' => 'ангилал', 'order' => 'COALESCE(parent_id, id), parent_id IS NOT NULL, sort, name',
        'list' => ['image' => 'Зураг', 'name' => 'Нэр', 'parent_id' => 'Эцэг ангилал', 'sort' => 'Эрэмбэ', 'is_active' => 'Төлөв'],
        'fields' => [
            'name' => ['Нэр', 'text', 'required' => true],
            'slug' => ['Холбоосны нэр (slug)', 'slug'],
            'parent_id' => ['Эцэг ангилал', 'select', 'options' => $parentOptions],
            'description' => ['Тайлбар', 'textarea'],
            'image' => ['Зураг (дүрс)', 'image'],
            'sort' => ['Эрэмбэ', 'number'],
            'is_active' => ['Идэвхтэй', 'checkbox'],
        ],
        'view' => fn($r) => url('products.php', ['cat' => $r['slug']]),
    ],
    'brands' => [
        'title' => 'Брэнд', 'one' => 'брэнд', 'order' => 'sort, name',
        'list' => ['logo' => 'Лого', 'name' => 'Нэр', 'sort' => 'Эрэмбэ', 'is_active' => 'Төлөв'],
        'fields' => [
            'name' => ['Нэр', 'text', 'required' => true],
            'slug' => ['Холбоосны нэр (slug)', 'slug'],
            'logo' => ['Лого (PNG, WEBP, JPG)', 'image'],
            'description' => ['Тайлбар', 'textarea'],
            'sort' => ['Эрэмбэ', 'number'],
            'is_active' => ['Идэвхтэй', 'checkbox'],
        ],
        'view' => fn($r) => url('products.php', ['brand' => $r['slug']]),
    ],
    'banners' => [
        'title' => 'Нүүрний баннер (слайдер)', 'one' => 'баннер', 'order' => 'sort, id',
        'list' => ['image' => 'Зураг', 'title' => 'Гарчиг', 'theme' => 'Өнгө', 'sort' => 'Эрэмбэ', 'is_active' => 'Төлөв'],
        'fields' => [
            'eyebrow' => ['Жижиг дээд бичиг', 'text', 'help' => 'жишээ: GoodWe × Jinko Solar'],
            'title' => ['Гарчиг', 'text', 'required' => true],
            'subtitle' => ['Дэд текст', 'textarea'],
            'button_text' => ['Товчны бичиг', 'text', 'help' => 'жишээ: Дэлгэрэнгүй'],
            'link' => ['Товчны холбоос', 'text', 'help' => 'Сайтын хуудас (жишээ: products.php?cat=heat-pumps) эсвэл https://… хаяг'],
            'image' => ['Зураг', 'image', 'help' => 'Ар талгүй (тунгалаг) PNG/WEBP хамгийн гоё харагдана'],
            'theme' => ['Арын өнгө', 'select', 'options' => ['light' => 'Цайвар', 'dark' => 'Бараан', 'green' => 'Ногоон']],
            'sort' => ['Эрэмбэ', 'number'],
            'is_active' => ['Идэвхтэй', 'checkbox'],
        ],
    ],
    'posts' => [
        'title' => 'Зөвлөгөө, мэдээ', 'one' => 'нийтлэл', 'order' => 'published_at DESC, id DESC',
        'list' => ['cover' => 'Зураг', 'title' => 'Гарчиг', 'published_at' => 'Огноо', 'is_published' => 'Төлөв'],
        'fields' => [
            'title' => ['Гарчиг', 'text', 'required' => true],
            'slug' => ['Холбоосны нэр (slug)', 'slug'],
            'cover' => ['Нүүр зураг', 'image'],
            'excerpt' => ['Товч агуулга', 'textarea'],
            'body' => ['Агуулга', 'textarea-lg', 'help' => $formatHelp],
            'published_at' => ['Нийтэлсэн огноо', 'datetime'],
            'is_published' => ['Нийтлэгдсэн', 'checkbox'],
        ],
        'view' => fn($r) => url('post.php', ['slug' => $r['slug']]),
    ],
    'pages' => [
        'title' => 'Мэдээллийн хуудас', 'one' => 'хуудас', 'order' => 'sort, id',
        'list' => ['title' => 'Гарчиг', 'slug' => 'Холбоос', 'show_in_footer' => 'Footer-т'],
        'fields' => [
            'title' => ['Гарчиг', 'text', 'required' => true],
            'slug' => ['Холбоосны нэр (slug)', 'slug'],
            'body' => ['Агуулга', 'textarea-lg', 'help' => $formatHelp],
            'show_in_footer' => ['Сайтын доод хэсэгт (footer) харуулах', 'checkbox'],
            'sort' => ['Эрэмбэ', 'number'],
        ],
        'view' => fn($r) => url('page.php', ['slug' => $r['slug']]),
    ],
];

$r = $_GET['r'] ?? '';
if (!isset($resources[$r])) redirect('index.php');
$res = $resources[$r];
$a = $_GET['a'] ?? 'list';
$id = (int) ($_GET['id'] ?? 0);
$self = 'crud.php?r=' . $r;
$item = $id ? row("SELECT * FROM $r WHERE id = ?", [$id]) : null;

/* ---------- Устгах ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete' && $item) {
    if ($r === 'categories') {
        if (val('SELECT COUNT(*) FROM categories WHERE parent_id = ?', [$id])) { flash('Дэд ангилалтай ангиллыг устгах боломжгүй. Эхлээд дэд ангиллуудыг устгана уу.', 'err'); redirect($self); }
        q('UPDATE products SET category_id = NULL WHERE category_id = ?', [$id]);
    }
    if ($r === 'brands') q('UPDATE products SET brand_id = NULL WHERE brand_id = ?', [$id]);
    delete_row($r, $id);
    foreach ($res['fields'] as $k => $f) if ($f[1] === 'image') remove_upload_if_unused($item[$k] ?? null);
    flash(ucfirst($res['one']) . ' устгагдлаа.');
    redirect($self);
}

/* ---------- Хадгалах ---------- */
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    $data = [];
    $oldImages = [];
    foreach ($res['fields'] as $k => $f) {
        $type = $f[1];
        $val = $_POST[$k] ?? null;
        switch ($type) {
            case 'checkbox': $data[$k] = isset($_POST[$k]) ? 1 : 0; break;
            case 'number': $data[$k] = (int) $val; break;
            case 'select': $data[$k] = ($val === '' || $val === null) ? null : $val; break;
            case 'datetime': $data[$k] = $val ? date('Y-m-d H:i:s', strtotime($val)) : date('Y-m-d H:i:s'); break;
            case 'slug': break; // доор
            case 'image':
                if (!empty($_POST[$k . '_remove'])) { $data[$k] = null; $oldImages[] = $item[$k] ?? null; }
                try {
                    if (!empty($_FILES[$k]) && ($path = save_upload($_FILES[$k]))) { $data[$k] = $path; $oldImages[] = $item[$k] ?? null; }
                } catch (RuntimeException $ex) { $errors[] = $ex->getMessage(); }
                break;
            default: $data[$k] = trim((string) $val);
        }
        if (!empty($f['required']) && trim((string) ($data[$k] ?? '')) === '') $errors[] = $f[0] . ' заавал бөглөнө.';
    }
    if (isset($res['fields']['slug'])) {
        $src = trim($_POST['slug'] ?? '') ?: ($data['name'] ?? $data['title'] ?? '');
        $data['slug'] = unique_slug($r, slugify($src), $id);
    }
    if ($r === 'categories' && $id && (int) ($data['parent_id'] ?? 0) === $id) $data['parent_id'] = null;
    if ($r === 'posts' && !$item) $data['created_at'] = date('Y-m-d H:i:s');

    if (!$errors) {
        if ($item) update($r, $data, $id); else $id = insert($r, $data);
        foreach ($oldImages as $old) remove_upload_if_unused($old);
        if ($r === 'categories' || $r === 'brands') {
            foreach (rows('SELECT * FROM products') as $pp) q('UPDATE products SET search = ? WHERE id = ?', [product_search_text($pp), $pp['id']]);
        }
        flash('Хадгалагдлаа.');
        redirect($self);
    }
    $item = array_merge($item ?? [], $data);
    $a = 'edit';
}

/* ---------- Харагдац ---------- */
if ($a === 'edit') {
    admin_head(($item ? 'Засах: ' : 'Шинэ ') . $res['one'], $r);
    foreach ($errors as $er) echo '<div class="flash flash-err">' . e($er) . '</div>';
    ?>
    <div class="bar"><a href="<?= $self ?>">← <?= e($res['title']) ?></a>
      <?php if (!empty($item['id'])): ?>
        <div class="row-actions">
          <?php if (isset($res['view'])): ?><a class="btn btn-ghost btn-sm" target="_blank" href="<?= e(($res['view'])($item)) ?>">Сайт дээр үзэх ↗</a><?php endif; ?>
          <form method="post" action="<?= $self ?>&id=<?= $item['id'] ?>"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><button class="btn btn-danger btn-sm" data-confirm="Устгах уу?">Устгах</button></form>
        </div>
      <?php endif; ?>
    </div>
    <form method="post" enctype="multipart/form-data" class="panel form-narrow">
      <?= csrf_field() ?><input type="hidden" name="action" value="save">
      <?php foreach ($res['fields'] as $k => $f):
        [$label, $type] = $f;
        $val = $item[$k] ?? ($type === 'checkbox' ? 1 : '');
        $help = !empty($f['help']) ? '<small>— ' . e($f['help']) . '</small>' : '';
        switch ($type):
          case 'checkbox': ?>
            <label class="check"><input type="checkbox" name="<?= $k ?>" <?= $val ? 'checked' : '' ?>> <?= e($label) ?></label>
          <?php break; case 'textarea': ?>
            <label class="f"><?= e($label) ?> <?= $help ?><textarea name="<?= $k ?>" rows="3"><?= e($val) ?></textarea></label>
          <?php break; case 'textarea-lg': ?>
            <label class="f"><?= e($label) ?> <?= $help ?><textarea name="<?= $k ?>" rows="16"><?= e($val) ?></textarea></label>
          <?php break; case 'select': $opts = is_callable($f['options']) ? ($f['options'])() : $f['options']; ?>
            <label class="f"><?= e($label) ?> <?= $help ?><select name="<?= $k ?>">
              <?php foreach ($opts as $ov => $ol): if ($r === 'categories' && $ov == ($item['id'] ?? -1)) continue; ?>
                <option value="<?= e($ov) ?>" <?= (string) $ov === (string) $val ? 'selected' : '' ?>><?= e($ol) ?></option>
              <?php endforeach; ?></select></label>
          <?php break; case 'image': ?>
            <div class="f"><?= e($label) ?> <?= $help ?>
              <?php if ($val): ?><div class="img-current"><img src="<?= img($val) ?>" alt=""><label class="del"><input type="checkbox" name="<?= $k ?>_remove" value="1"> Зургийг хасах</label></div><?php endif; ?>
              <label class="upload">＋ <?= $val ? 'Зураг солих' : 'Зураг сонгох' ?><input type="file" name="<?= $k ?>" accept="image/*" data-preview></label>
              <div class="preview" data-preview-box></div>
            </div>
          <?php break; case 'datetime': ?>
            <label class="f"><?= e($label) ?><input type="datetime-local" name="<?= $k ?>" value="<?= $val ? e(date('Y-m-d\TH:i', strtotime($val))) : date('Y-m-d\TH:i') ?>"></label>
          <?php break; case 'slug': ?>
            <label class="f"><?= e($label) ?> <small>— хоосон үлдээвэл гарчгаас автоматаар үүснэ</small><input name="<?= $k ?>" value="<?= e($val) ?>"></label>
          <?php break; default: ?>
            <label class="f"><?= e($label) ?> <?= $help ?><input type="<?= $type === 'number' ? 'number' : 'text' ?>" name="<?= $k ?>" value="<?= e($val) ?>"></label>
        <?php endswitch; endforeach; ?>
      <button class="btn">💾 Хадгалах</button>
    </form>
    <?php
    admin_foot();
    exit;
}

$items = rows("SELECT * FROM $r ORDER BY {$res['order']}");
$catNames = $r === 'categories' ? array_column(rows('SELECT id, name FROM categories'), 'name', 'id') : [];
admin_head($res['title'], $r);
?>
<div class="bar"><span class="muted"><?= count($items) ?> <?= e($res['one']) ?></span><a class="btn" href="<?= $self ?>&a=edit">＋ Шинэ <?= e($res['one']) ?></a></div>
<div class="panel tbl-wrap">
  <table class="tbl list">
    <thead><tr><?php foreach ($res['list'] as $l): ?><th><?= e($l) ?></th><?php endforeach; ?><th></th></tr></thead>
    <tbody>
    <?php foreach ($items as $it): ?>
      <tr class="<?= (isset($it['is_active']) && !$it['is_active']) || (isset($it['is_published']) && !$it['is_published']) ? 'off' : '' ?>">
        <?php foreach ($res['list'] as $k => $l): $val = $it[$k] ?? ''; ?>
          <td><?php
            if (in_array($k, ['image', 'logo', 'cover'])) echo $val ? '<img class="thumb" src="' . img($val) . '" alt="">' : '—';
            elseif (in_array($k, ['is_active', 'is_published', 'show_in_footer'])) echo $val ? '<span class="st st-done">Тийм</span>' : '<span class="st st-cancel">Үгүй</span>';
            elseif ($k === 'parent_id') echo $val ? e($catNames[$val] ?? '') : '<span class="muted">Үндсэн</span>';
            elseif (in_array($k, ['name', 'title'])) echo '<a href="' . $self . '&a=edit&id=' . $it['id'] . '"><b>' . ($r === 'categories' && $it['parent_id'] ? '— ' : '') . e($val) . '</b></a>';
            elseif ($k === 'published_at') echo e($val ? date('Y.m.d', strtotime($val)) : '');
            else echo e($val);
          ?></td>
        <?php endforeach; ?>
        <td class="actions"><a href="<?= $self ?>&a=edit&id=<?= $it['id'] ?>">Засах</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php admin_foot(); ?>
