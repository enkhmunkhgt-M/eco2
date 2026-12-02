</main>

<?php $footerPages = rows('SELECT title, slug FROM pages WHERE show_in_footer = 1 ORDER BY sort, id'); ?>
<!-- Давуу талын мөр -->
<section class="perks">
  <div class="container perks-in">
    <div class="perk"><?= icon('tool') ?><div><b>Мэргэжлийн суурилуулалт</b><span>Туршлагатай инженерийн баг</span></div></div>
    <div class="perk"><?= icon('shield') ?><div><b>Албан ёсны баталгаа</b><span>Үйлдвэрлэгчийн баталгаат хугацаа</span></div></div>
    <div class="perk"><?= icon('chat') ?><div><b>Үнэгүй зөвлөгөө</b><span>Таны хэрэгцээнд тохирсон тооцоо</span></div></div>
    <div class="perk"><?= icon('leaf') ?><div><b>Ногоон эрчим хүч</b><span>Зардал ба утааг бууруулна</span></div></div>
  </div>
</section>

<footer class="footer">
  <div class="container footer-grid">
    <div class="f-about">
      <img src="<?= url('assets/img/logo-dark-bg.svg') ?>" alt="<?= e(setting('site_name', 'Eco2')) ?>" height="56">
      <p><?= e(setting('footer_text', 'Эрчим хүч хэмнэсэн, байгальд ээлтэй халаалтын тоног төхөөрөмж болон нарны эрчим хүчний цогц шийдлийг нийлүүлж, суурилуулна.')) ?></p>
      <form class="subscribe" method="post" action="<?= url('subscribe.php') ?>">
        <?= csrf_field() ?>
        <input type="email" name="email" required placeholder="Имэйл хаяг" aria-label="Имэйл">
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <button class="btn btn-primary">Мэдээ авах</button>
      </form>
    </div>
    <div>
      <h4>Ангилал</h4>
      <?php foreach (category_tree() as $c): ?><a href="<?= url('products.php', ['cat' => $c['slug']]) ?>"><?= e($c['name']) ?></a><?php endforeach; ?>
      <a href="<?= url('deals.php') ?>">Онцгой санал</a>
    </div>
    <div>
      <h4>Мэдээлэл</h4>
      <?php foreach ($footerPages as $pg): ?><a href="<?= url('page.php', ['slug' => $pg['slug']]) ?>"><?= e($pg['title']) ?></a><?php endforeach; ?>
      <a href="<?= url('blog.php') ?>">Зөвлөгөө, мэдээ</a>
    </div>
    <div class="f-contact">
      <h4>Холбоо барих</h4>
      <p><?= icon('pin') ?><span><?= e(setting('address', 'Улаанбаатар хот, Чингэлтэй дүүрэг, 1-р хороо, JJ Tower, 10 давхар')) ?></span></p>
      <p><?= icon('phone') ?><a href="tel:<?= e(preg_replace('~[^0-9+]~', '', setting('phone', '+976 7588-0202'))) ?>"><?= e(setting('phone', '+976 7588-0202')) ?></a></p>
      <p><?= icon('mail') ?><a href="mailto:<?= e(setting('email', 'contact@eco2.mn')) ?>"><?= e(setting('email', 'contact@eco2.mn')) ?></a></p>
      <p><?= icon('clock') ?><span><?= e(setting('hours', 'Даваа–Баасан 09:00–18:00')) ?></span></p>
      <div class="f-social">
        <?php if (setting('facebook')): ?><a href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('fb') ?></a><?php endif; ?>
        <?php if (setting('instagram')): ?><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('ig') ?></a><?php endif; ?>
        <?php if (setting('youtube')): ?><a href="<?= e(setting('youtube')) ?>" target="_blank" rel="noopener" aria-label="YouTube"><?= icon('yt') ?></a><?php endif; ?>
      </div>
    </div>
  </div>
  <div class="container f-bottom">
    <span>© <?= date('Y') ?> <?= e(setting('company_name', '"Эко Сквэр Энержи Дистрибюшнс" ХХК')) ?>. Бүх эрх хуулиар хамгаалагдсан.</span>
  </div>
</footer>

<button class="to-top" id="toTop" aria-label="Дээш буцах"><?= icon('arrow-up') ?></button>
<script src="<?= asset('js/app.js') ?>" defer></script>
</body>
</html>
