<?php
require __DIR__ . '/includes/bootstrap.php';

$activeNav = 'home';
$banners   = rows('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort, id');
$cats      = category_tree();
$featured  = rows(product_select() . ' WHERE p.is_active = 1 AND p.is_featured = 1 ORDER BY ' . PRICE_ORDER . ' LIMIT 8');
$deals     = rows(product_select() . ' WHERE p.is_active = 1 AND p.is_deal = 1 ORDER BY ' . PRICE_ORDER . ' LIMIT 8');
$brands    = rows('SELECT * FROM brands WHERE is_active = 1 ORDER BY sort, name');
$posts     = rows('SELECT * FROM posts WHERE is_published = 1 ORDER BY published_at DESC, id DESC LIMIT 3');
$dealEnd   = setting('deal_end');

// Ангилал бүрээр харуулах эгнээ (дэд ангилалтай үндсэн ангиллууд)
$rowsByCat = [];
foreach ($cats as $c) {
    $ids = category_ids((int) $c['id']);
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $items = rows(product_select() . " WHERE p.is_active = 1 AND p.category_id IN ($in) ORDER BY " . PRICE_ORDER . " LIMIT 10", $ids);
    if ($items) $rowsByCat[] = ['cat' => $c, 'items' => $items];
}

require __DIR__ . '/includes/header.php';
?>

<!-- ============ HERO СЛАЙДЕР ============ -->
<section class="hero">
  <div class="container hero-grid">
    <div class="slider" data-slider>
      <div class="slides">
        <?php foreach ($banners as $i => $b): ?>
          <div class="slide theme-<?= e($b['theme'] ?: 'light') ?> <?= $i === 0 ? 'is-active' : '' ?>">
            <div class="slide-text">
              <?php if ($b['eyebrow']): ?><span class="eyebrow"><?= e($b['eyebrow']) ?></span><?php endif; ?>
              <h1 class="<?= mb_strlen($b['title']) > 42 ? 'long' : '' ?>"><?= e($b['title']) ?></h1>
              <?php if ($b['subtitle']): ?><p><?= e($b['subtitle']) ?></p><?php endif; ?>
              <?php if ($b['link']): ?><a class="btn btn-primary" href="<?= e(preg_match('~^https?://~', $b['link']) ? $b['link'] : url($b['link'])) ?>"><?= e($b['button_text'] ?: 'Дэлгэрэнгүй') ?> <?= icon('chev-r', 'sm') ?></a><?php endif; ?>
            </div>
            <div class="slide-img"><img src="<?= img($b['image']) ?>" alt="<?= e($b['title']) ?>" <?= $i ? 'loading="lazy"' : 'fetchpriority="high"' ?>></div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (count($banners) > 1): ?>
        <button class="sl-arrow prev" data-prev aria-label="Өмнөх"><?= icon('chev-l') ?></button>
        <button class="sl-arrow next" data-next aria-label="Дараах"><?= icon('chev-r') ?></button>
        <div class="dots"><?php foreach ($banners as $i => $b): ?><button class="<?= $i === 0 ? 'is-active' : '' ?>" data-dot="<?= $i ?>" aria-label="Слайд <?= $i + 1 ?>"></button><?php endforeach; ?></div>
      <?php endif; ?>
    </div>

    <div class="hero-side">
      <a class="side-card side-solar" href="<?= url('products.php', ['cat' => 'solar-systems']) ?>">
        <span class="eyebrow"><?= icon('sun', 'sm') ?> Нарны систем</span>
        <b>Цахилгааны төлбөрөө бууруул</b>
        <span class="link">Систем сонгох <?= icon('chev-r', 'sm') ?></span>
        <img src="<?= url('assets/uploads/jinko-panel.webp') ?>" alt="" loading="lazy">
      </a>
      <a class="side-card side-heat" href="<?= url('products.php', ['cat' => 'heat-pumps']) ?>">
        <span class="eyebrow"><?= icon('heat', 'sm') ?> Дулааны насос</span>
        <b>Цахилгаан зарцуулалт 3 хүртэл дахин бага</b>
        <span class="link">Насос сонгох <?= icon('chev-r', 'sm') ?></span>
        <img src="<?= url('assets/uploads/eco-aw-80-2.webp') ?>" alt="" loading="lazy">
      </a>
    </div>
  </div>
</section>

<!-- ============ АНГИЛАЛ ============ -->
<section class="section">
  <div class="container">
    <div class="sec-head">
      <h2>Ангиллаар сонгох</h2>
      <a class="more" href="<?= url('products.php') ?>">Бүх бүтээгдэхүүн <?= icon('chev-r', 'sm') ?></a>
    </div>
    <div class="cat-strip">
      <?php foreach ($cats as $c): foreach (array_merge([$c], $c['children']) as $cc): if (!$cc['image']) continue; ?>
        <a class="cat-tile reveal" href="<?= url('products.php', ['cat' => $cc['slug']]) ?>">
          <span class="cat-img"><img src="<?= img($cc['image']) ?>" alt="" loading="lazy"></span>
          <span class="cat-name"><?= e($cc['name']) ?></span>
        </a>
      <?php endforeach; endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ ОНЦГОЙ САНАЛ ============ -->
<?php if ($deals): ?>
<section class="section deals-sec">
  <div class="container">
    <div class="deals-box">
      <div class="sec-head">
        <h2><?= icon('fire') ?> Онцгой санал</h2>
        <?php if ($dealEnd && strtotime($dealEnd) > time()): ?>
          <div class="countdown" data-countdown="<?= e(date('c', strtotime($dealEnd))) ?>">
            <span>Дуусахад:</span><b data-d>00</b><i>өдөр</i><b data-h>00</b><i>цаг</i><b data-m>00</b><i>мин</i><b data-s>00</b><i>сек</i>
          </div>
        <?php endif; ?>
        <a class="more" href="<?= url('deals.php') ?>">Бүгдийг үзэх <?= icon('chev-r', 'sm') ?></a>
      </div>
      <div class="rail" data-rail>
        <button class="rail-btn prev" data-rail-prev aria-label="Өмнөх"><?= icon('chev-l') ?></button>
        <div class="rail-track">
          <?php foreach ($deals as $p) include __DIR__ . '/includes/product-card.php'; ?>
        </div>
        <button class="rail-btn next" data-rail-next aria-label="Дараах"><?= icon('chev-r') ?></button>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ ОНЦЛОХ БҮТЭЭГДЭХҮҮН ============ -->
<?php if ($featured): ?>
<section class="section">
  <div class="container">
    <div class="sec-head"><h2>Онцлох бүтээгдэхүүн</h2></div>
    <div class="grid">
      <?php foreach ($featured as $p) include __DIR__ . '/includes/product-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ ЯАГААД БИД ============ -->
<section class="section why">
  <div class="container why-grid">
    <div class="why-text reveal">
      <span class="eyebrow">Яагаад Eco2 гэж?</span>
      <h2><?= e(setting('why_title', 'Тооцоолол, суурилуулалт, засвар үйлчилгээ.')) ?></h2>
      <p><?= e(setting('why_text', 'Бид таны барилгын талбай, эрчим хүчний хэрэглээнд тулгуурлан тохирох систем сонгож, суурилуулж, дараа нь засвар үйлчилгээгээ хүртэл хариуцна.')) ?></p>
      <a class="btn btn-primary" href="<?= url('contact.php') ?>">Үнэгүй зөвлөгөө авах <?= icon('chev-r', 'sm') ?></a>
    </div>
    <div class="why-steps">
      <div class="step reveal"><span>01</span><b>Хэрэгцээг тодорхойлох</b><p>Талбай, хэрэглээ, төсвийг тань судална.</p></div>
      <div class="step reveal"><span>02</span><b>Систем санал болгох</b><p>Тохирох чадал, тоног төхөөрөмжийг сонгоно.</p></div>
      <div class="step reveal"><span>03</span><b>Суурилуулах</b><p>Мэргэжлийн баг богино хугацаанд угсарна.</p></div>
      <div class="step reveal"><span>04</span><b>Үйлчилгээ</b><p>Баталгаат хугацаанд засвар үйлчилгээ үзүүлнэ.</p></div>
    </div>
  </div>
</section>

<!-- ============ АНГИЛАЛ БҮРИЙН ЭГНЭЭ ============ -->
<?php foreach ($rowsByCat as $r): $c = $r['cat']; ?>
<section class="section">
  <div class="container">
    <div class="sec-head">
      <h2><?= e($c['name']) ?></h2>
      <div class="chips hide-sm">
        <?php foreach ($c['children'] as $ch): ?><a class="chip" href="<?= url('products.php', ['cat' => $ch['slug']]) ?>"><?= e($ch['name']) ?></a><?php endforeach; ?>
      </div>
      <a class="more" href="<?= url('products.php', ['cat' => $c['slug']]) ?>">Бүгд <?= icon('chev-r', 'sm') ?></a>
    </div>
    <div class="rail" data-rail>
      <button class="rail-btn prev" data-rail-prev aria-label="Өмнөх"><?= icon('chev-l') ?></button>
      <div class="rail-track">
        <?php foreach ($r['items'] as $p) include __DIR__ . '/includes/product-card.php'; ?>
      </div>
      <button class="rail-btn next" data-rail-next aria-label="Дараах"><?= icon('chev-r') ?></button>
    </div>
  </div>
</section>
<?php endforeach; ?>

<!-- ============ БРЭНД ============ -->
<?php if ($brands): ?>
<section class="section">
  <div class="container">
    <div class="sec-head"><h2>Албан ёсны брэндүүд</h2><a class="more" href="<?= url('brands.php') ?>">Бүх брэнд <?= icon('chev-r', 'sm') ?></a></div>
    <div class="brand-row">
      <?php foreach ($brands as $b): ?>
        <a class="brand-tile reveal" href="<?= url('products.php', ['brand' => $b['slug']]) ?>">
          <?php if ($b['logo']): ?><img src="<?= img($b['logo']) ?>" alt="<?= e($b['name']) ?>" loading="lazy"><?php else: ?><span class="brand-word"><?= e($b['name']) ?></span><?php endif; ?>
          <small><?= (int) val('SELECT COUNT(*) FROM products WHERE brand_id = ? AND is_active = 1', [$b['id']]) ?> бүтээгдэхүүн</small>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ БЛОГ ============ -->
<?php if ($posts): ?>
<section class="section">
  <div class="container">
    <div class="sec-head"><h2>Зөвлөгөө, мэдээ</h2><a class="more" href="<?= url('blog.php') ?>">Бүгд <?= icon('chev-r', 'sm') ?></a></div>
    <div class="post-grid">
      <?php foreach ($posts as $post) include __DIR__ . '/includes/post-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ CTA ============ -->
<section class="section">
  <div class="container">
    <div class="cta reveal">
      <div>
        <h2>Таны байшинд аль систем тохирох вэ?</h2>
        <p>Талбай, хэрэглээгээ хэлээд үнэгүй тооцоо аваарай. Манай инженер 1 ажлын өдрийн дотор холбогдоно.</p>
      </div>
      <div class="cta-actions">
        <a class="btn btn-light" href="tel:<?= e(preg_replace('~[^0-9+]~', '', setting('phone', '+976 7588-0202'))) ?>"><?= icon('phone') ?> <?= e(setting('phone', '+976 7588-0202')) ?></a>
        <a class="btn btn-primary" href="<?= url('contact.php') ?>">Хүсэлт илгээх</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
