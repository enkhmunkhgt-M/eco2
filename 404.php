<?php
require __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
$pageTitle = 'Хуудас олдсонгүй';
require __DIR__ . '/includes/header.php';
?>
<div class="container empty big404">
  <b>404</b>
  <h3>Уучлаарай, хуудас олдсонгүй</h3>
  <p>Хаяг буруу эсвэл хуудас устгагдсан байж магадгүй.</p>
  <a class="btn btn-primary" href="<?= url() ?>">Нүүр хуудас</a>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
