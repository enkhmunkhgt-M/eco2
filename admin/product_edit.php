<?php
/**
 * Бүтээгдэхүүн нэмэх / засах / хуулбарлах / устгах + зургийн цомог.
 */
require __DIR__ . '/_init.php';

$id = (int) ($_GET['id'] ?? 0);
$p  = $id ? row('SELECT * FROM products WHERE id = ?', [$id]) : null;
if ($id && !$p) { flash('Бүтээгдэхүүн олдсонгүй', 'err'); redirect('products.php'); }

/* ---------- Устгах ---------- */
if ($p && ($_POST['action'] ?? '') === 'delete') {
    $imgs = rows('SELECT path FROM product_images WHERE product_id = ?', [$id]);
    q('DELETE FROM product_images WHERE product_id = ?', [$id]);
    delete_row('products', $id);
    foreach ($imgs as $im) remove_upload_if_unused($im['path']);
    flash('Бүтээгдэхүүн устгагдлаа.');
    redirect('products.php');
}

/* ---------- Хуулбарлах ---------- */
if ($p && ($_POST['action'] ?? '') === 'duplicate') {
    $copy = $p;
    unset($copy['id']);
    $copy['name'] .= ' (хуулбар)';
    $copy['slug'] = unique_slug('products', $p['slug'] . '-copy');
    $copy['is_active'] = 0;
    $copy['views'] = 0;
    $copy['created_at'] = $copy['updated_at'] = date('Y-m-d H:i:s');
    $newId = insert('products', $copy);
    foreach (rows('SELECT path, sort FROM product_images WHERE product_id = ?', [$id]) as $im) {
        insert('product_images', ['product_id' => $newId, 'path' => $im['path'], 'sort' => $im['sort']]);
    }
    flash('Хуулбар үүслээ. Нэр, үзүүлэлтийг засаад "Идэвхтэй" болгоно уу.');
    redirect('product_edit.php?id=' . $newId);
}

/* ---------- Хадгалах ---------- */
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    $num = fn($v) => ($v = preg_replace('~[^0-9]~', '', (string) $v)) === '' ? null : (int) $v;
    $data = [
        'name'        => trim($_POST['name'] ?? ''),
        'category_id' => (int) ($_POST['category_id'] ?? 0) ?: null,
        'brand_id'    => (int) ($_POST['brand_id'] ?? 0) ?: null,
        'sku'         => trim($_POST['sku'] ?? ''),
        'short_desc'  => trim($_POST['short_desc'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'specs'       => trim($_POST['specs'] ?? ''),
        'price'       => $num($_POST['price'] ?? ''),
        'old_price'   => $num($_POST['old_price'] ?? ''),
        'price_note'  => trim($_POST['price_note'] ?? ''),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'is_deal'     => isset($_POST['is_deal']) ? 1 : 0,
        'is_active'   => isset($_POST['is_active']) ? 1 : 0,
        'sort'        => (int) ($_POST['sort'] ?? 0),
        'updated_at'  => date('Y-m-d H:i:s'),
    ];
    if ($data['name'] === '') $errors[] = 'Нэр заавал оруулна.';
    $slugIn = trim($_POST['slug'] ?? '');
    $data['slug'] = unique_slug('products', slugify($slugIn !== '' ? $slugIn : $data['name']), $id);
    $data['search'] = product_search_text($data);

    if (!$errors) {
        if ($p) update('products', $data, $id);
        else { $data['created_at'] = $data['updated_at']; $id = insert('products', $data); }

        // Одоо байгаа зургийн дараалал, устгах
        foreach ((array) ($_POST['img_sort'] ?? []) as $imgId => $s) {
            q('UPDATE product_images SET sort = ? WHERE id = ? AND product_id = ?', [(int) $s, (int) $imgId, $id]);
        }
        foreach ((array) ($_POST['img_delete'] ?? []) as $imgId) {
            $im = row('SELECT * FROM product_images WHERE id = ? AND product_id = ?', [(int) $imgId, $id]);
            if ($im) { delete_row('product_images', (int) $im['id']); remove_upload_if_unused($im['path']); }
        }
        // Шинэ зураг
        $max = (int) val('SELECT COALESCE(MAX(sort), -1) FROM product_images WHERE product_id = ?', [$id]);
        if (!empty($_FILES['images'])) {
            foreach (files_array($_FILES['images']) as $f) {
                try {
                    if ($path = save_upload($f)) insert('product_images', ['product_id' => $id, 'path' => $path, 'sort' => ++$max]);
                } catch (RuntimeException $ex) { flash($f['name'] . ': ' . $ex->getMessage(), 'err'); }
            }
        }
        flash('Хадгалагдлаа.');
        redirect('product_edit.php?id=' . $id);
    }
    $p = array_merge($p ?? [], $data, ['slug' => $slugIn]);
}

$images = $id ? rows('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort, id', [$id]) : [];
$cats   = rows('SELECT * FROM categories ORDER BY sort, name');
$brands = rows('SELECT * FROM brands ORDER BY sort, name');
$v = fn($k, $d = '') => e($p[$k] ?? $d);

admin_head($id ? 'Бүтээгдэхүүн засах' : 'Шинэ бүтээгдэхүүн', 'products');
foreach ($errors as $er) echo '<div class="flash flash-err">' . e($er) . '</div>';
?>
<div class="bar">
  <a href="products.php">← Бүх бүтээгдэхүүн</a>
  <?php if ($id): ?>
    <div class="row-actions">
      <a class="btn btn-ghost btn-sm" target="_blank" href="<?= url('product.php', ['slug' => $p['slug']]) ?>">Сайт дээр үзэх ↗</a>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="duplicate"><button class="btn btn-ghost btn-sm">Хуулбарлах</button></form>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><button class="btn btn-danger btn-sm" data-confirm="Энэ бүтээгдэхүүнийг бүр мөсөн устгах уу?">Устгах</button></form>
    </div>
  <?php endif; ?>
</div>

<form method="post" enctype="multipart/form-data" class="edit-grid">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="save">
  <div class="panel">
    <label class="f">Нэр *<input name="name" required value="<?= $v('name') ?>" data-slug-source></label>
    <label class="f">Холбоосны нэр (slug) <small>— хоосон үлдээвэл нэрээс автоматаар үүснэ</small><input name="slug" value="<?= $v('slug') ?>" data-slug-target placeholder="жишээ: goodheat-80m2"></label>
    <div class="row2">
      <label class="f">Ангилал<select name="category_id"><option value="">—</option>
        <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= ($p['category_id'] ?? 0) == $c['id'] ? 'selected' : '' ?>><?= $c['parent_id'] ? '— ' : '' ?><?= e($c['name']) ?></option><?php endforeach; ?>
      </select></label>
      <label class="f">Брэнд<select name="brand_id"><option value="">—</option>
        <?php foreach ($brands as $b): ?><option value="<?= $b['id'] ?>" <?= ($p['brand_id'] ?? 0) == $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option><?php endforeach; ?>
      </select></label>
    </div>
    <label class="f">Товч тайлбар <small>— жагсаалт, хайлтын системд харагдана</small><textarea name="short_desc" rows="2"><?= $v('short_desc') ?></textarea></label>
    <label class="f">Дэлгэрэнгүй тайлбар
      <small>— Хоосон мөрөөр догол мөр тусгаарлана. <code>## Гарчиг</code>, <code>- жагсаалт</code>, <code>**тод**</code> ашиглаж болно.</small>
      <textarea name="description" rows="12"><?= $v('description') ?></textarea></label>
    <label class="f">Техникийн үзүүлэлт
      <small>— Мөр бүрт <code>Нэр | Утга</code> гэж бичнэ. Эхний 4 мөр бүтээгдэхүүний хуудасны дээд хэсэгт гарна.</small>
      <textarea name="specs" rows="8" class="mono" placeholder="Чадал | 12 кВт&#10;Фаз | Гурван фаз"><?= $v('specs') ?></textarea></label>
  </div>

  <div class="side-col">
    <div class="panel">
      <h3>Төлөв</h3>
      <label class="check"><input type="checkbox" name="is_active" <?= ($p['is_active'] ?? 1) ? 'checked' : '' ?>> Сайт дээр харагдана</label>
      <label class="check"><input type="checkbox" name="is_featured" <?= !empty($p['is_featured']) ? 'checked' : '' ?>> Нүүрэнд "Онцлох"-д гаргах</label>
      <label class="check"><input type="checkbox" name="is_deal" <?= !empty($p['is_deal']) ? 'checked' : '' ?>> "Онцгой санал"-д гаргах</label>
      <label class="f">Эрэмбэ <small>— бага тоо эхэнд</small><input type="number" name="sort" value="<?= $v('sort', '0') ?>"></label>
      <button class="btn btn-block">💾 Хадгалах</button>
    </div>
    <div class="panel">
      <h3>Үнэ</h3>
      <label class="f">Үнэ (₮) <small>— хоосон бол "Үнийн санал авах"</small><input name="price" inputmode="numeric" value="<?= $p['price'] ?? '' ?>" placeholder="жишээ: 12500000"></label>
      <label class="f">Хуучин үнэ (₮) <small>— хямдралын % автоматаар гарна</small><input name="old_price" inputmode="numeric" value="<?= $p['old_price'] ?? '' ?>"></label>
      <label class="f">Үнийн тэмдэглэл<input name="price_note" value="<?= $v('price_note') ?>" placeholder="жишээ: суурилуулалт орсон"></label>
      <label class="f">Барааны код (SKU)<input name="sku" value="<?= $v('sku') ?>"></label>
    </div>
    <div class="panel">
      <h3>Зураг</h3>
      <p class="muted small">Эхний (дараалал хамгийн бага) зураг үндсэн зураг болно.</p>
      <div class="img-list">
        <?php foreach ($images as $im): ?>
          <div class="img-item">
            <img src="<?= img($im['path']) ?>" alt="">
            <input type="number" name="img_sort[<?= $im['id'] ?>]" value="<?= (int) $im['sort'] ?>" title="Дараалал">
            <label class="del"><input type="checkbox" name="img_delete[]" value="<?= $im['id'] ?>"> Устгах</label>
          </div>
        <?php endforeach; ?>
      </div>
      <label class="upload">＋ Зураг нэмэх (олныг зэрэг сонгож болно)
        <input type="file" name="images[]" accept="image/*" multiple data-preview>
      </label>
      <div class="preview" data-preview-box></div>
    </div>
  </div>
</form>
<?php admin_foot(); ?>
