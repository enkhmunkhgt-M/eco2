<?php
require __DIR__ . '/_init.php';

// Бөөнөөр үйлдэл: идэвхжүүлэх, нуух, устгах
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ids'])) {
    $ids = array_map('intval', (array) $_POST['ids']);
    $action = $_POST['bulk'] ?? '';
    foreach ($ids as $id) {
        if ($action === 'show') update('products', ['is_active' => 1], $id);
        elseif ($action === 'hide') update('products', ['is_active' => 0], $id);
        elseif ($action === 'delete') {
            $imgs = rows('SELECT path FROM product_images WHERE product_id = ?', [$id]);
            q('DELETE FROM product_images WHERE product_id = ?', [$id]);
            delete_row('products', $id);
            foreach ($imgs as $im) remove_upload_if_unused($im['path']);
        }
    }
    flash(count($ids) . ' бүтээгдэхүүнд үйлдэл хийгдлээ.');
    redirect($_SERVER['REQUEST_URI']);
}

$qText = trim($_GET['q'] ?? '');
$catId = (int) ($_GET['cat'] ?? 0);
$where = ['1=1'];
$params = [];
if ($qText !== '') { $where[] = 'p.search LIKE ?'; $params[] = '% ' . search_stem($qText) . '%'; }
if ($catId) {
    $ids = category_ids($catId);
    $where[] = 'p.category_id IN (' . implode(',', $ids) . ')';
}
$items = rows(product_select() . ' WHERE ' . implode(' AND ', $where) . ' ORDER BY p.sort, p.id', $params);
$cats = rows('SELECT * FROM categories ORDER BY sort, name');

admin_head('Бүтээгдэхүүн', 'products');
?>
<div class="bar">
  <form class="filter" method="get">
    <input name="q" value="<?= e($qText) ?>" placeholder="Нэрээр хайх…">
    <select name="cat" onchange="this.form.submit()">
      <option value="">Бүх ангилал</option>
      <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $catId == $c['id'] ? 'selected' : '' ?>><?= $c['parent_id'] ? '— ' : '' ?><?= e($c['name']) ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-ghost">Хайх</button>
  </form>
  <a class="btn" href="product_edit.php">＋ Шинэ бүтээгдэхүүн</a>
</div>

<form method="post" class="panel">
  <?= csrf_field() ?>
  <div class="bulk">
    <label><input type="checkbox" data-check-all> Бүгдийг сонгох</label>
    <select name="bulk"><option value="">Сонгосныг…</option><option value="show">Идэвхжүүлэх</option><option value="hide">Нуух</option><option value="delete">Устгах</option></select>
    <button class="btn btn-ghost btn-sm" data-confirm="Сонгосон бүтээгдэхүүнд үйлдэл хийх үү?">Хэрэгжүүлэх</button>
    <span class="muted"><?= count($items) ?> бүтээгдэхүүн</span>
  </div>
  <div class="tbl-wrap">
  <table class="tbl list">
    <thead><tr><th></th><th></th><th>Нэр</th><th>Ангилал</th><th>Үнэ</th><th>Төлөв</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($items as $p): ?>
      <tr class="<?= $p['is_active'] ? '' : 'off' ?>">
        <td><input type="checkbox" name="ids[]" value="<?= $p['id'] ?>"></td>
        <td><img class="thumb" src="<?= product_image($p) ?>" alt=""></td>
        <td><a href="product_edit.php?id=<?= $p['id'] ?>"><b><?= e($p['name']) ?></b></a><br><span class="muted"><?= e($p['brand_name'] ?? '') ?></span>
          <?php if ($p['is_featured']): ?><span class="tag">Онцлох</span><?php endif; ?>
          <?php if ($p['is_deal']): ?><span class="tag tag-hot">Онцгой санал</span><?php endif; ?></td>
        <td><?= e($p['category_name'] ?? '—') ?></td>
        <td class="num"><?= $p['price'] ? money($p['price']) : '<span class="muted">Үнийн санал</span>' ?></td>
        <td><?= $p['is_active'] ? '<span class="st st-done">Идэвхтэй</span>' : '<span class="st st-cancel">Нуусан</span>' ?></td>
        <td class="actions">
          <a href="product_edit.php?id=<?= $p['id'] ?>">Засах</a>
          <a href="<?= url('product.php', ['slug' => $p['slug']]) ?>" target="_blank">Үзэх</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</form>
<?php admin_foot(); ?>
