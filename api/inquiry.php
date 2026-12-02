<?php
/**
 * Сагснаас ирсэн үнийн саналын хүсэлтийг хадгална (JSON).
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

function out(array $d, int $code = 200): never
{
    http_response_code($code);
    echo json_encode($d, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(['ok' => false, 'error' => 'POST шаардлагатай'], 405);

$in = json_decode(file_get_contents('php://input'), true) ?: [];
start_session();
if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($in['csrf'] ?? ''))) out(['ok' => false, 'error' => 'Хуудсаа шинэчлээд дахин оролдоно уу.'], 419);
if (!empty($in['website'])) out(['ok' => true, 'id' => 0]); // spam

// Хэт олон удаа илгээхээс хамгаалах (1 минутад 3)
$_SESSION['inq_times'] = array_filter($_SESSION['inq_times'] ?? [], fn($t) => $t > time() - 60);
if (count($_SESSION['inq_times']) >= 3) out(['ok' => false, 'error' => 'Түр хүлээгээд дахин оролдоно уу.'], 429);

$name  = trim((string) ($in['name'] ?? ''));
$phone = trim((string) ($in['phone'] ?? ''));
$email = trim((string) ($in['email'] ?? ''));
$msg   = trim((string) ($in['message'] ?? ''));
if (mb_strlen($name) < 2) out(['ok' => false, 'error' => 'Нэрээ оруулна уу.'], 422);
if (!preg_match('~^[0-9+\-\s]{8,}$~', $phone)) out(['ok' => false, 'error' => 'Утасны дугаараа зөв оруулна уу.'], 422);
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) out(['ok' => false, 'error' => 'Имэйл хаяг буруу байна.'], 422);

// Сагсны бүтээгдэхүүнийг өгөгдлийн сангаас дахин шалгана (үнийг клиентээс авахгүй)
$items = [];
$total = 0;
foreach (array_slice((array) ($in['items'] ?? []), 0, 50) as $it) {
    $p = row('SELECT id, name, price FROM products WHERE id = ? AND is_active = 1', [(int) ($it['id'] ?? 0)]);
    if (!$p) continue;
    $qty = max(1, min(999, (int) ($it['qty'] ?? 1)));
    $items[] = ['id' => (int) $p['id'], 'name' => $p['name'], 'qty' => $qty, 'price' => $p['price'] ? (int) $p['price'] : null];
    $total += ((int) $p['price']) * $qty;
}
if (!$items) out(['ok' => false, 'error' => 'Сагс хоосон байна.'], 422);

$id = insert('inquiries', [
    'type' => 'quote', 'name' => mb_substr($name, 0, 120), 'phone' => mb_substr($phone, 0, 40), 'email' => mb_substr($email, 0, 160),
    'message' => mb_substr($msg, 0, 5000), 'items' => json_encode($items, JSON_UNESCAPED_UNICODE), 'total' => $total,
    'status' => 'new', 'ip' => $_SERVER['REMOTE_ADDR'] ?? '', 'created_at' => date('Y-m-d H:i:s'),
]);
$_SESSION['inq_times'][] = time();

$lines = implode("\n", array_map(fn($i) => "- {$i['name']} × {$i['qty']}", $items));
notify_admin("Үнийн саналын хүсэлт #$id: $name", "Нэр: $name\nУтас: $phone\nИмэйл: $email\n\n$lines\n\nТайлбар: $msg");

out(['ok' => true, 'id' => $id]);
