<?php
/** Сайтаас ирсэн хүсэлтүүд (үнийн санал, холбоо барих) болон мэдээ авагчид */
require __DIR__ . '/_init.php';

$statuses = ['new' => 'Шинэ', 'progress' => 'Холбогдож байна', 'done' => 'Шийдвэрлэсэн', 'cancel' => 'Цуцалсан'];

// Мэдээ авагчдыг CSV болгож татах
if (($_GET['export'] ?? '') === 'subscribers') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="subscribers-' . date('Ymd') . '.csv"');
    echo "\xEF\xBB\xBF" . "email,date\n";
    foreach (rows('SELECT * FROM subscribers ORDER BY id DESC') as $s) echo $s['email'] . ',' . $s['created_at'] . "\n";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $act = $_POST['action'] ?? '';
    if ($act === 'update' && $id) {
        $st = array_key_exists($_POST['status'] ?? '', $statuses) ? $_POST['status'] : 'new';
        update('inquiries', ['status' => $st, 'note' => trim($_POST['note'] ?? '')], $id);
        flash('Хадгалагдлаа.');
        redirect('inquiries.php?id=' . $id);
    }
    if ($act === 'delete' && $id) { delete_row('inquiries', $id); flash('Устгагдлаа.'); redirect('inquiries.php'); }
    if ($act === 'unsub' && $id) { delete_row('subscribers', $id); flash('Хасагдлаа.'); redirect('inquiries.php?tab=subscribers'); }
}

/* ---------- Нэг хүсэлтийн дэлгэрэнгүй ---------- */
if (!empty($_GET['id'])) {
    $q = row('SELECT * FROM inquiries WHERE id = ?', [(int) $_GET['id']]);
    if (!$q) redirect('inquiries.php');
    if ($q['status'] === 'new') { update('inquiries', ['status' => 'progress'], (int) $q['id']); $q['status'] = 'progress'; }
    $items = json_decode((string) $q['items'], true) ?: [];
    admin_head('Хүсэлт #' . $q['id'], 'inquiries');
    ?>
    <div class="bar"><a href="inquiries.php">← Бүх хүсэлт</a></div>
    <div class="edit-grid">
      <div class="panel">
        <h3><?= $q['type'] === 'quote' ? 'Үнийн саналын хүсэлт' : 'Холбоо барих хүсэлт' ?></h3>
        <table class="tbl kv">
          <tr><th>Нэр</th><td><?= e($q['name']) ?></td></tr>
          <tr><th>Утас</th><td><a href="tel:<?= e($q['phone']) ?>"><b><?= e($q['phone']) ?></b></a></td></tr>
          <tr><th>Имэйл</th><td><?= $q['email'] ? '<a href="mailto:' . e($q['email']) . '">' . e($q['email']) . '</a>' : '—' ?></td></tr>
          <tr><th>Огноо</th><td><?= e($q['created_at']) ?></td></tr>
          <tr><th>Мессеж</th><td><?= nl2br(e($q['message'] ?: '—')) ?></td></tr>
        </table>
        <?php if ($items): ?>
          <h3>Сонгосон бүтээгдэхүүн</h3>
          <table class="tbl">
            <thead><tr><th>Бүтээгдэхүүн</th><th>Тоо</th><th>Нэгж үнэ</th><th>Дүн</th></tr></thead>
            <?php foreach ($items as $it): ?>
              <tr><td><a href="product_edit.php?id=<?= (int) $it['id'] ?>"><?= e($it['name']) ?></a></td><td><?= (int) $it['qty'] ?></td>
                <td><?= $it['price'] ? money($it['price']) : '<span class="muted">Үнийн санал</span>' ?></td>
                <td><?= $it['price'] ? money($it['price'] * $it['qty']) : '—' ?></td></tr>
            <?php endforeach; ?>
            <?php if ($q['total']): ?><tr><th colspan="3">Нийт (үнэтэй бараа)</th><th><?= money($q['total']) ?></th></tr><?php endif; ?>
          </table>
        <?php endif; ?>
      </div>
      <div class="side-col">
        <form method="post" class="panel">
          <?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= $q['id'] ?>">
          <h3>Төлөв</h3>
          <label class="f"><select name="status"><?php foreach ($statuses as $k => $l): ?><option value="<?= $k ?>" <?= $q['status'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
          <label class="f">Дотоод тэмдэглэл<textarea name="note" rows="5" placeholder="Жишээ: 12/03-нд залгасан, үзлэг товлосон"><?= e($q['note']) ?></textarea></label>
          <button class="btn btn-block">Хадгалах</button>
        </form>
        <form method="post" class="panel"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $q['id'] ?>">
          <button class="btn btn-danger btn-block" data-confirm="Хүсэлтийг устгах уу?">Устгах</button></form>
      </div>
    </div>
    <?php
    admin_foot();
    exit;
}

/* ---------- Жагсаалт ---------- */
$tab = $_GET['tab'] ?? 'inquiries';
admin_head('Хүсэлтүүд', 'inquiries');
?>
<div class="tabs-a">
  <a class="<?= $tab === 'inquiries' ? 'on' : '' ?>" href="inquiries.php">Хүсэлтүүд</a>
  <a class="<?= $tab === 'subscribers' ? 'on' : '' ?>" href="inquiries.php?tab=subscribers">Мэдээ авагчид (<?= (int) val('SELECT COUNT(*) FROM subscribers') ?>)</a>
</div>
<?php if ($tab === 'subscribers'):
    $subs = rows('SELECT * FROM subscribers ORDER BY id DESC'); ?>
  <div class="bar"><span class="muted"><?= count($subs) ?> имэйл</span><a class="btn btn-ghost" href="inquiries.php?export=subscribers">⬇ CSV татах</a></div>
  <div class="panel tbl-wrap"><table class="tbl list">
    <thead><tr><th>Имэйл</th><th>Огноо</th><th></th></tr></thead>
    <?php foreach ($subs as $s): ?>
      <tr><td><?= e($s['email']) ?></td><td class="muted"><?= e($s['created_at']) ?></td>
        <td class="actions"><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="unsub"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="linkbtn" data-confirm="Хасах уу?">Хасах</button></form></td></tr>
    <?php endforeach; ?>
  </table></div>
<?php else:
    $status = $_GET['status'] ?? '';
    $list = $status && isset($statuses[$status]) ? rows('SELECT * FROM inquiries WHERE status = ? ORDER BY id DESC', [$status]) : rows('SELECT * FROM inquiries ORDER BY id DESC LIMIT 500'); ?>
  <div class="bar">
    <div class="chips-a">
      <a class="<?= !$status ? 'on' : '' ?>" href="inquiries.php">Бүгд</a>
      <?php foreach ($statuses as $k => $l): ?><a class="<?= $status === $k ? 'on' : '' ?>" href="inquiries.php?status=<?= $k ?>"><?= $l ?> (<?= (int) val('SELECT COUNT(*) FROM inquiries WHERE status = ?', [$k]) ?>)</a><?php endforeach; ?>
    </div>
  </div>
  <div class="panel tbl-wrap">
    <?php if (!$list): ?><p class="muted">Хүсэлт алга.</p><?php endif; ?>
    <table class="tbl list">
      <thead><tr><th>#</th><th>Нэр, утас</th><th>Төрөл</th><th>Агуулга</th><th>Төлөв</th><th>Огноо</th></tr></thead>
      <?php foreach ($list as $q): $its = json_decode((string) $q['items'], true) ?: []; ?>
        <tr class="<?= $q['status'] === 'new' ? 'new' : '' ?>">
          <td><a href="?id=<?= $q['id'] ?>">#<?= $q['id'] ?></a></td>
          <td><a href="?id=<?= $q['id'] ?>"><b><?= e($q['name']) ?></b></a><br><span class="muted"><?= e($q['phone']) ?></span></td>
          <td><?= $q['type'] === 'quote' ? 'Үнийн санал' : 'Холбоо барих' ?></td>
          <td class="muted"><?= $its ? e(count($its) . ' бүтээгдэхүүн: ' . excerpt(implode(', ', array_column($its, 'name')), 70)) : e(excerpt($q['message'], 70)) ?></td>
          <td><span class="st st-<?= e($q['status']) ?>"><?= e($statuses[$q['status']] ?? $q['status']) ?></span></td>
          <td class="muted"><?= e(date('Y.m.d H:i', strtotime($q['created_at']))) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
<?php endif; ?>
<?php admin_foot(); ?>
