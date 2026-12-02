<?php
/**
 * Үнийн саналын сагс. Сагсны агуулга хөтөчийн localStorage-д хадгалагдана (бүртгэл шаардлагагүй),
 * илгээх үед api/inquiry.php руу явж, админ самбарын "Хүсэлтүүд" хэсэгт харагдана.
 */
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Үнийн саналын сагс';
$bodyClass = 'page-cart';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div class="container">
    <nav class="crumbs"><a href="<?= url() ?>">Нүүр</a><span>/</span><b>Сагс</b></nav>
    <h1>Үнийн саналын сагс</h1>
    <p class="lead">Сонгосон бүтээгдэхүүнээ шалгаад холбоо барих мэдээллээ үлдээгээрэй. Манай инженер танд тохирох эцсийн үнийн санал гаргаж өгнө.</p>
  </div>
</div>

<div class="container cart-page" data-cart-page data-endpoint="<?= url('api/inquiry.php') ?>" data-csrf="<?= csrf_token() ?>">
  <section class="cart-table">
    <div data-cart-page-list></div>
    <div class="empty" data-cart-empty hidden>
      <?= icon('cart') ?>
      <h3>Сагс хоосон байна</h3>
      <p>Бүтээгдэхүүн дээрх сагсны товчийг дарж нэмээрэй.</p>
      <a class="btn btn-primary" href="<?= url('products.php') ?>">Бүтээгдэхүүн үзэх</a>
    </div>
  </section>

  <aside class="form-card cart-form" data-cart-form>
    <h2>Холбоо барих мэдээлэл</h2>
    <div class="cart-sum" data-cart-sum></div>
    <form class="form" data-inquiry-form>
      <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <label>Нэр *<input name="name" required></label>
      <label>Утас *<input name="phone" type="tel" required placeholder="9911-2233"></label>
      <label>Имэйл<input name="email" type="email"></label>
      <label>Нэмэлт тайлбар<textarea name="message" rows="4" placeholder="Байршил, байшингийн талбай, суурилуулах хугацаа…"></textarea></label>
      <div class="flash flash-err" data-form-error hidden></div>
      <button class="btn btn-primary btn-lg btn-block" type="submit">Үнийн санал хүсэх</button>
      <p class="muted small">Таны мэдээллийг зөвхөн үнийн санал гаргахад ашиглана.</p>
    </form>
    <div class="success" data-cart-success hidden>
      <span class="success-ic"><?= icon('check') ?></span>
      <h2>Хүсэлт илгээгдлээ!</h2>
      <p>Хүсэлтийн дугаар: <b data-inquiry-id></b>. Манай ажилтан удахгүй тантай холбогдоно.</p>
      <a class="btn btn-primary" href="<?= url() ?>">Нүүр хуудас руу</a>
    </div>
  </aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
