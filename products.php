<?php
/**
 * Бүтээгдэхүүний жагсаалт: ангилал, брэнд, хайлт, эрэмбэлэлт, хуудаслалт.
 * Жишээ: products.php?cat=heat-pumps&brand=goodheat&sort=price_asc&q=80
 */
require __DIR__ . '/includes/bootstrap.php';

$catSlug   = trim($_GET['cat'] ?? '');
$brandSlug = trim($_GET['brand'] ?? '');
$qText     = trim($_GET['q'] ?? '');
$sort      = $_GET['sort'] ?? 'default';
$page      = max(1, (int) ($_GET['page'] ?? 1));
$perPage   = 16;

$where  = ['p.is_active = 1'];
$params = [];
$cat = $brand = null;

if ($catSlug !== '') {
    $cat = row('SELECT * FROM categories WHERE slug = ? AND is_active = 1', [$catSlug]);
    if (!$cat) { http_response_code(404); }
    else {
        $ids = category_ids((int) $cat['id']);
        $where[] = 'p.category_id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')';
        $params = array_merge($params, $ids);
    }
}
if ($brandSlug !== '') {
    $brand = row('SELECT * FROM brands WHERE slug = ?', [$brandSlug]);
    if ($brand) { $where[] = 'p.brand_id = ?'; $params[] = $brand['id']; }
}
if ($qText !== '') {
    // Үг бүрийг нөхцөлгүйгээр нь хайна ("агаарын" → "агаар"), давхардсан үгийг нэг удаа
    $words = array_unique(array_filter(array_map('search_stem', preg_split('~[^\p{L}\p{N}]+~u', $qText))));
    foreach ($words as $word) {
        $where[] = 'p.search LIKE ?';
        $params[] = '% ' . $word . '%';   // үгийн эхнээс таарна ("80" → "180"-д таарахгүй)
    }
    // Хайсан хэллэг бүтнээрээ таарсан бүтээгдэхүүнийг эхэнд гаргана ("агаар агаар" ≈ "агаар-агаар")
    $stems = array_values(array_filter(array_map('search_stem', preg_split('~[^\p{L}\p{N}]+~u', $qText))));
    if (count($stems) > 1) {
        // эхний 2 үг дараалан, бусад нь араас нь: "% агаар агаар%дулаа%насос%"
        $phrase = '% ' . $stems[0] . ' ' . $stems[1] . '%' . implode('%', array_slice($stems, 2)) . (count($stems) > 2 ? '%' : '');
    }

}

$orderBy = match ($sort) {
    'price_asc'  => 'CASE WHEN p.price IS NULL THEN 1 ELSE 0 END, p.price ASC',
    'price_desc' => 'CASE WHEN p.price IS NULL THEN 1 ELSE 0 END, p.price DESC',
    'name'       => 'p.name ASC',
    'new'        => 'p.id DESC',
    default      => 'p.is_featured DESC, p.sort, p.id',
};
if (isset($phrase) && $sort === 'default') {
    $orderBy = "CASE WHEN p.search LIKE ? THEN 0 ELSE 1 END, " . $orderBy;
}

$whereSql = implode(' AND ', $where);
$total    = (int) val("SELECT COUNT(*) FROM products p WHERE $whereSql", $params);
$pages    = max(1, (int) ceil($total / $perPage));
$page     = min($page, $pages);
$offset   = ($page - 1) * $perPage;
$orderParams = (isset($phrase) && $sort === 'default') ? [$phrase] : [];
$items    = rows(product_select() . " WHERE $whereSql ORDER BY $orderBy LIMIT $perPage OFFSET $offset", array_merge($params, $orderParams));

// Хажуугийн шүүлтүүрт брэндүүд (тухайн ангилалд байгаа)
$brandWhere = $cat ? 'WHERE b.id IN (SELECT brand_id FROM products WHERE is_active = 1 AND category_id IN (' . implode(',', category_ids((int) $cat['id'])) . '))' : '';
$brandList  = rows("SELECT b.* FROM brands b $brandWhere ORDER BY b.sort, b.name");

// Гарчиг
$title = $cat['name'] ?? ($brand['name'] ?? ($qText !== '' ? '"' . $qText . '" хайлтын үр дүн' : 'Бүх бүтээгдэхүүн'));
if ($cat && $brand) $title = $cat['name'] . ' — ' . $brand['name'];
$pageTitle = $title;
$pageDesc  = $cat['description'] ?? ($brand['description'] ?? null);
$activeNav = $cat ? ($cat['parent_id'] ? (string) val('SELECT slug FROM categories WHERE id = ?', [$cat['parent_id']]) : $cat['slug']) : '';

// Талх (breadcrumb)
$crumbs = [];
if ($cat && $cat['parent_id']) {
    $parent = row('SELECT * FROM categories WHERE id = ?', [$cat['parent_id']]);
    if ($parent) $crumbs[] = [$parent['name'], url('products.php', ['cat' => $parent['slug']])];
}

function qs(array $change): string
{
    $q = array_merge($_GET, $change);
    unset($q['page']);
    if (isset($change['page'])) $q['page'] = $change['page'];
    return url('products.php', array_filter($q, fn($v) => $v !== '' && $v !== null));
}

require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div class="container">
    <nav class="crumbs"><a href="<?= url() ?>">Нүүр</a><?php foreach ($crumbs as [$n, $u]): ?><span>/</span><a href="<?= $u ?>"><?= e($n) ?></a><?php endforeach; ?><span>/</span><b><?= e($title) ?></b></nav>
    <h1><?= e($title) ?></h1>
    <?php if (!empty($cat['description'])): ?><p class="lead"><?= e($cat['description']) ?></p><?php endif; ?>
  </div>
</div>

<div class="container shop">
  <aside class="filters" id="filters">
    <div class="filters-head"><b>Шүүлтүүр</b><button class="icon-btn" data-close-filters aria-label="Хаах"><?= icon('close') ?></button></div>
    <div class="f-block">
      <h4>Ангилал</h4>
      <a class="<?= !$cat ? 'on' : '' ?>" href="<?= qs(['cat' => '']) ?>">Бүх ангилал</a>
      <?php foreach (category_tree() as $c): ?>
        <a class="<?= ($cat && $cat['id'] == $c['id']) ? 'on' : '' ?>" href="<?= qs(['cat' => $c['slug']]) ?>"><?= e($c['name']) ?></a>
        <?php foreach ($c['children'] as $ch): ?>
          <a class="sub <?= ($cat && $cat['id'] == $ch['id']) ? 'on' : '' ?>" href="<?= qs(['cat' => $ch['slug']]) ?>"><?= e($ch['name']) ?></a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>
    <?php if ($brandList): ?>
    <div class="f-block">
      <h4>Брэнд</h4>
      <a class="<?= !$brand ? 'on' : '' ?>" href="<?= qs(['brand' => '']) ?>">Бүх брэнд</a>
      <?php foreach ($brandList as $b): ?>
        <a class="<?= ($brand && $brand['id'] == $b['id']) ? 'on' : '' ?>" href="<?= qs(['brand' => $b['slug']]) ?>"><?= e($b['name']) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="f-help">
      <?= icon('chat') ?>
      <b>Сонголтоо хийж чадахгүй байна уу?</b>
      <p>Манай инженерээс үнэгүй зөвлөгөө аваарай.</p>
      <a class="btn btn-primary btn-sm" href="<?= url('contact.php') ?>">Зөвлөгөө авах</a>
    </div>
  </aside>

  <section class="shop-main">
    <div class="toolbar">
      <button class="btn btn-ghost btn-sm show-filters" data-open-filters><?= icon('grid', 'sm') ?> Шүүлтүүр</button>
      <span class="muted"><?= $total ?> бүтээгдэхүүн</span>
      <form method="get" class="sort">
        <?php foreach (['cat' => $catSlug, 'brand' => $brandSlug, 'q' => $qText] as $k => $v): if ($v !== ''): ?><input type="hidden" name="<?= $k ?>" value="<?= e($v) ?>"><?php endif; endforeach; ?>
        <label for="sort">Эрэмбэ:</label>
        <select id="sort" name="sort" onchange="this.form.submit()">
          <?php foreach (['default' => 'Санал болгох', 'new' => 'Шинэ', 'name' => 'Нэрээр', 'price_asc' => 'Үнэ: багаас их', 'price_desc' => 'Үнэ: ихээс бага'] as $k => $v): ?>
            <option value="<?= $k ?>" <?= $sort === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>

    <?php if ($items): ?>
      <div class="grid grid-shop">
        <?php foreach ($items as $p) include __DIR__ . '/includes/product-card.php'; ?>
      </div>
      <?php if ($pages > 1): ?>
        <nav class="pager">
          <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a class="<?= $i === $page ? 'on' : '' ?>" href="<?= qs(['page' => $i]) ?>"><?= $i ?></a>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    <?php else: ?>
      <div class="empty">
        <?= icon('search') ?>
        <h3>Бүтээгдэхүүн олдсонгүй</h3>
        <p>Өөр түлхүүр үгээр хайх эсвэл шүүлтүүрээ цэвэрлэнэ үү.</p>
        <a class="btn btn-primary" href="<?= url('products.php') ?>">Бүх бүтээгдэхүүн</a>
      </div>
    <?php endif; ?>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
