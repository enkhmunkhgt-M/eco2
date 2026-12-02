<?php
/**
 * Админ хуудас бүрийн эхэнд дуудагдана: нэвтэрсэн эсэхийг шалгана.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
require dirname(__DIR__) . '/includes/schema.php';
require __DIR__ . '/_layout.php';

header('X-Frame-Options: SAMEORIGIN');
header('X-Robots-Tag: noindex, nofollow');

function admin(): ?array
{
    if (empty($_SESSION['admin_id'])) return null;
    static $a = null;
    return $a ??= row('SELECT id, username FROM admins WHERE id = ?', [$_SESSION['admin_id']]);
}

if (!defined('ADMIN_PUBLIC') && !admin()) {
    redirect(url('admin/login.php'));
}

/** POST хүсэлт бүрт CSRF шалгана */
if ($_SERVER['REQUEST_METHOD'] === 'POST') csrf_check();

function inquiry_status(string $s): string
{
    return ['new' => 'Шинэ', 'progress' => 'Холбогдож байна', 'done' => 'Шийдвэрлэсэн', 'cancel' => 'Цуцалсан'][$s] ?? $s;
}

/** Зургийн файлыг өөр газар ашиглаагүй бол устгана */
function remove_upload_if_unused(?string $path): void
{
    if (!$path) return;
    $uses = (int) val('SELECT COUNT(*) FROM product_images WHERE path = ?', [$path])
        + (int) val('SELECT COUNT(*) FROM categories WHERE image = ?', [$path])
        + (int) val('SELECT COUNT(*) FROM brands WHERE logo = ?', [$path])
        + (int) val('SELECT COUNT(*) FROM banners WHERE image = ?', [$path])
        + (int) val('SELECT COUNT(*) FROM posts WHERE cover = ?', [$path]);
    if ($uses === 0) remove_upload($path);
}
