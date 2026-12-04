<?php
require __DIR__ . '/includes/bootstrap.php';

$p = row(product_select() . ' WHERE p.slug = ? AND p.is_active = 1', [$_GET['slug'] ?? '']);
if (!$p) {
    http_response_code(404);
    $pageTitle = 'Олдсонгүй';
    require __DIR__ . '/includes/header.php';
    echo '<div class="container empty"><h3>Бүтээгдэхүүн олдсонгүй</h3><a class="btn btn-primary" href="' . url('products.php') . '">Бүх бүтээгдэхүүн</a></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

q('UPDATE products SET views = views + 1 WHERE id = ?', [$p['id']]);
$images  = rows('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort, id', [$p['id']]);
$specs   = parse_specs($p['specs']);
$related = rows(product_select() . ' WHERE p.is_active = 1 AND p.category_id = ? AND p.id <> ? ORDER BY ' . PRICE_ORDER . ' LIMIT 8', [$p['category_id'], $p['id']]);
$cat     = row('SELECT * FROM categories WHERE id = ?', [$p['category_id']]);
$parent  = $cat && $cat['parent_id'] ? row('SELECT * FROM categories WHERE id = ?', [$cat['parent_id']]) : null;
$pct     = discount_pct($p);

$pageTitle = $p['name'];
$pageDesc  = excerpt($p['short_desc'] ?: $p['description'], 160);
$ogImage   = $images[0]['path'] ?? null;
$activeNav = $parent['slug'] ?? ($cat['slug'] ?? '');
$cartData  = ['id' => (int) $p['id'], 'name' => $p['name'], 'slug' => $p['slug'], 'img' => product_image($p), 'price' => $p['price'] ? (int) $p['price'] : null];
$phone     = setting('phone', '+976 7588-0202');

require __DIR__ . '/includes/header.php';
?>
<div class="container">
  <nav class="crumbs pd-crumbs">
    <a href="<?= url() ?>">Нүүр</a>
    <?php if ($parent): ?><span>/</span><a href="<?= url('products.php', ['cat' => $parent['slug']]) ?>"><?= e($parent['name']) ?></a><?php endif; ?>
    <?php if ($cat): ?><span>/</span><a href="<?= url('products.php', ['cat' => $cat['slug']]) ?>"><?= e($cat['name']) ?></a><?php endif; ?>
    <span>/</span><b><?= e($p['name']) ?></b>
  </nav>

  <div class="pd">
    <div class="gallery" data-gallery>
      <div class="g-main">
        <?php if ($pct): ?><span class="badge badge-sale">-<?= $pct ?>%</span><?php endif; ?>
        <img src="<?= img($images[0]['path'] ?? null) ?>" alt="<?= e($p['name']) ?>" data-g-main>
      </div>
      <?php if (count($images) > 1): ?>
        <div class="g-thumbs">
          <?php foreach ($images as $i => $im): ?>
            <button class="<?= $i === 0 ? 'on' : '' ?>" data-g-thumb="<?= img($im['path']) ?>" aria-label="Зураг <?= $i + 1 ?>"><img src="<?= img($im['path']) ?>" alt="" loading="lazy"></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="pd-info">
      <?php if ($p['brand_name']): ?><a class="pd-brand" href="<?= url('products.php', ['brand' => $p['brand_slug']]) ?>"><?= e($p['brand_name']) ?></a><?php endif; ?>
      <h1><?= e($p['name']) ?></h1>
      <?php if ($p['sku']): ?><div class="muted small">Код: <?= e($p['sku']) ?></div><?php endif; ?>
      <?php if ($p['short_desc']): ?><p class="pd-short"><?= e($p['short_desc']) ?></p><?php endif; ?>

      <?php if ($specs): ?>
        <ul class="pd-keyspecs">
          <?php foreach (array_slice($specs, 0, 4) as [$k, $v]): ?><li><span><?= e($k) ?></span><b><?= e($v) ?></b></li><?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <div class="pd-buy">
        <div class="pd-price">
          <?php if ($p['price']): ?>
            <b><?= money($p['price']) ?></b>
            <?php if ($pct): ?><s><?= money($p['old_price']) ?></s><span class="badge badge-sale">-<?= $pct ?>%</span><?php endif; ?>
            <?php if ($p['price_note']): ?><small><?= e($p['price_note']) ?></small><?php endif; ?>
          <?php else: ?>
            <span class="price-ask lg">Үнийн санал авах</span>
            <small>Суурилуулалт, тохиргооноос хамаарч үнэ өөрчлөгдөнө.</small>
          <?php endif; ?>
        </div>
        <div class="pd-actions">
          <div class="qty" data-qty>
            <button type="button" data-qty-minus aria-label="Хасах"><?= icon('minus') ?></button>
            <input type="number" value="1" min="1" max="999" aria-label="Тоо ширхэг" data-qty-input>
            <button type="button" data-qty-plus aria-label="Нэмэх"><?= icon('plus') ?></button>
          </div>
          <button class="btn btn-primary btn-lg" data-add-cart='<?= e(json_encode($cartData, JSON_UNESCAPED_UNICODE)) ?>' data-with-qty>
            <?= icon('cart') ?> <?= $p['price'] ? 'Сагсанд нэмэх' : 'Үнийн санал авах' ?>
          </button>
        </div>
        <a class="pd-call" href="tel:<?= e(preg_replace('~[^0-9+]~', '', $phone)) ?>"><?= icon('phone') ?> Шууд залгах: <b><?= e($phone) ?></b></a>
      </div>

      <ul class="pd-perks">
        <li><?= icon('tool') ?> Мэргэжлийн суурилуулалт</li>
        <li><?= icon('shield') ?> Үйлдвэрлэгчийн албан ёсны баталгаа</li>
        <li><?= icon('chat') ?> Тооцоо, зөвлөгөө үнэгүй</li>
      </ul>
    </div>
  </div>

  <div class="tabs" data-tabs>
    <div class="tab-btns">
      <button class="on" data-tab="desc">Тайлбар</button>
      <?php if ($specs): ?><button data-tab="specs">Техникийн үзүүлэлт</button><?php endif; ?>
      <button data-tab="service">Суурилуулалт, баталгаа</button>
    </div>
    <div class="tab-pane on prose" data-pane="desc">
      <?= render_text($p['description']) ?: '<p class="muted">Тайлбар удахгүй нэмэгдэнэ.</p>' ?>
    </div>
    <?php if ($specs): ?>
    <div class="tab-pane" data-pane="specs">
      <table class="spec-table"><tbody>
        <?php foreach ($specs as [$k, $v]): ?><tr><th><?= e($k) ?></th><td><?= e($v) ?></td></tr><?php endforeach; ?>
      </tbody></table>
    </div>
    <?php endif; ?>
    <div class="tab-pane prose" data-pane="service">
      <?= render_text(setting('service_text', "Бүх тоног төхөөрөмжийг манай мэргэжлийн инженерүүд суурилуулж, тохируулж, ашиглалтад хүлээлгэн өгнө.\n\nБаталгаат хугацаа, нөхцөлийн талаар дэлгэрэнгүйг манай борлуулалтын менежерээс лавлана уу.")) ?>
    </div>
  </div>

  <?php if ($related): ?>
  <section class="section">
    <div class="sec-head"><h2>Төстэй бүтээгдэхүүн</h2></div>
    <div class="rail" data-rail>
      <button class="rail-btn prev" data-rail-prev aria-label="Өмнөх"><?= icon('chev-l') ?></button>
      <div class="rail-track"><?php foreach ($related as $p) include __DIR__ . '/includes/product-card.php'; ?></div>
      <button class="rail-btn next" data-rail-next aria-label="Дараах"><?= icon('chev-r') ?></button>
    </div>
  </section>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
