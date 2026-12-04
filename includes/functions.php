<?php
/**
 * Сайт даяар ашиглагдах туслах функцууд.
 */

/* ---------- Аюулгүй хэвлэх ---------- */
function e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* ---------- Хаяг (URL) ---------- */
function base_path(): string
{
    static $b = null;
    if ($b !== null) return $b;
    if (SITE_URL !== '') {
        $b = rtrim(parse_url(SITE_URL, PHP_URL_PATH) ?? '', '/');
        return $b;
    }
    $root = realpath(ROOT_DIR) ?: ROOT_DIR;
    $doc  = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $b = ($doc && str_starts_with($root, $doc)) ? str_replace('\\', '/', substr($root, strlen($doc))) : '';
    $b = rtrim($b, '/');
    return $b;
}

/** Сайтын доторх холбоос: url('product.php', ['slug'=>'x']) */
function url(string $path = '', array $query = []): string
{
    $u = base_path() . '/' . ltrim($path, '/');
    if ($query) $u .= '?' . http_build_query($query);
    return $u;
}

/** Бүтэн хаяг (sitemap, OG зэрэгт) */
function abs_url(string $path = '', array $query = []): string
{
    if (SITE_URL !== '') return rtrim(SITE_URL, '/') . '/' . ltrim(substr(url($path, $query), strlen(base_path())), '/');
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url($path, $query);
}

/** Зураг: хадгалсан замаас URL гаргах, байхгүй бол placeholder */
function img(?string $path): string
{
    if (!$path) return url('assets/img/placeholder.svg');
    if (preg_match('~^https?://~', $path)) return $path;
    return url($path);
}

function asset(string $p): string
{
    $file = ROOT_DIR . '/assets/' . $p;
    $v = is_file($file) ? filemtime($file) : 1;
    return url('assets/' . $p) . '?v=' . $v;
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

/* ---------- Тохиргоо (settings хүснэгт) ---------- */
function setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (rows('SELECT name, value FROM settings') as $r) $cache[$r['name']] = (string) $r['value'];
        } catch (Throwable $e) {
        }
    }
    return ($cache[$key] ?? '') !== '' ? $cache[$key] : $default;
}

function save_setting(string $key, string $value): void
{
    q('DELETE FROM settings WHERE name = ?', [$key]);
    q('INSERT INTO settings (name, value) VALUES (?, ?)', [$key, $value]);
}

/* ---------- Текст ---------- */
function slugify(string $text): string
{
    $map = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo', 'ж' => 'j', 'з' => 'z',
        'и' => 'i', 'й' => 'i', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'ө' => 'u', 'п' => 'p',
        'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ү' => 'u', 'ф' => 'f', 'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch',
        'ш' => 'sh', 'щ' => 'sh', 'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
    ];
    $text = mb_strtolower($text, 'UTF-8');
    $text = strtr($text, $map);
    $text = preg_replace('~[^a-z0-9]+~', '-', $text);
    return trim($text, '-') ?: 'item-' . substr(md5((string) microtime(true)), 0, 6);
}

/** Давхардахгүй slug үүсгэх */
function unique_slug(string $table, string $base, int $ignoreId = 0): string
{
    $slug = $base;
    $i = 2;
    while (val("SELECT COUNT(*) FROM $table WHERE slug = ? AND id <> ?", [$slug, $ignoreId])) {
        $slug = $base . '-' . $i++;
    }
    return $slug;
}

function excerpt(?string $text, int $len = 140): string
{
    $t = trim(preg_replace('~\s+~u', ' ', strip_tags((string) $text)));
    return mb_strlen($t) > $len ? mb_substr($t, 0, $len) . '…' : $t;
}

/**
 * Энгийн текстийг HTML болгох.
 *  - Хоосон мөрөөр догол мөр тусгаарлана
 *  - "## " гарчиг, "- " жагсаалт, **тод** дэмжинэ
 */
function render_text(?string $text): string
{
    $text = str_replace("\r\n", "\n", trim((string) $text));
    if ($text === '') return '';
    $out = '';
    foreach (preg_split("~\n{2,}~u", $text) as $block) {
        $lines = explode("\n", $block);
        if (str_starts_with($block, '## ')) {
            $out .= '<h2>' . inline_fmt(substr($lines[0], 3)) . '</h2>';
            $rest = implode("\n", array_slice($lines, 1));
            if (trim($rest) !== '') $out .= render_text($rest);
        } elseif (str_starts_with($block, '### ')) {
            $out .= '<h3>' . inline_fmt(substr($lines[0], 4)) . '</h3>';
            $rest = implode("\n", array_slice($lines, 1));
            if (trim($rest) !== '') $out .= render_text($rest);
        } elseif (preg_match('~^[-•] ~u', $block)) {
            $out .= '<ul>';
            foreach ($lines as $l) $out .= '<li>' . inline_fmt(preg_replace('~^[-•]\s*~u', '', $l)) . '</li>';
            $out .= '</ul>';
        } else {
            $out .= '<p>' . implode('<br>', array_map('inline_fmt', $lines)) . '</p>';
        }
    }
    return $out;
}

function inline_fmt(string $s): string
{
    $s = e($s);
    return preg_replace('~\*\*(.+?)\*\*~u', '<strong>$1</strong>', $s);
}

/** "Түлхүүр | Утга" мөрүүдийг массив болгох */
function parse_specs(?string $specs): array
{
    $out = [];
    foreach (preg_split('~\R~u', (string) $specs) as $line) {
        if (!str_contains($line, '|')) continue;
        [$k, $v] = array_map('trim', explode('|', $line, 2));
        if ($k !== '') $out[] = [$k, $v];
    }
    return $out;
}

/**
 * Хайлтын үгнээс монгол хэлний түгээмэл нөхцлийг хасна.
 * Жишээ: "агаарын" → "агаар", "насосны" → "насос", "бойлероос" → "бойлер"
 */
function search_stem(string $word): string
{
    $word = mb_strtolower(trim($word, " \t-.,"), 'UTF-8');
    $suffixes = ['уудын', 'үүдийн', 'нуудын', 'ийн', 'ын', 'ний', 'ны', 'ий', 'аас', 'ээс', 'оос', 'өөс', 'гаас', 'гээс',
        'тай', 'тэй', 'той', 'ууд', 'үүд', 'ыг', 'ийг', 'ныг', 'нд', 'д', 'т'];
    foreach ($suffixes as $suf) {
        if (mb_strlen($word) - mb_strlen($suf) >= 3 && str_ends_with($word, $suf)) {
            return mb_substr($word, 0, mb_strlen($word) - mb_strlen($suf));
        }
    }
    return $word;
}

/* ---------- Үнэ ---------- */
function money($amount): string
{
    return number_format((float) $amount, 0, '.', ',') . '₮';
}

function discount_pct(array $p): int
{
    if (empty($p['price']) || empty($p['old_price']) || $p['old_price'] <= $p['price']) return 0;
    return (int) round(100 - $p['price'] * 100 / $p['old_price']);
}

/* ---------- Session, CSRF, Flash ---------- */
function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name('eco2sess');
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        session_start();
    }
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_check(): void
{
    start_session();
    $t = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF'] ?? '');
    if (!hash_equals($_SESSION['csrf'] ?? '', (string) $t)) {
        http_response_code(419);
        exit('Хуудасны хугацаа дууссан байна. Буцаад дахин оролдоно уу.');
    }
}

function flash(string $msg, string $type = 'ok'): void
{
    start_session();
    $_SESSION['flash'][] = [$type, $msg];
}

function flashes(): string
{
    start_session();
    $h = '';
    foreach ($_SESSION['flash'] ?? [] as [$t, $m]) $h .= '<div class="flash flash-' . e($t) . '">' . e($m) . '</div>';
    unset($_SESSION['flash']);
    return $h;
}

/* ---------- Имэйл мэдэгдэл ---------- */
/** Админ руу имэйл илгээх (Тохиргоо → "Мэдэгдэл хүлээн авах имэйл" бөглөсөн бол) */
function notify_admin(string $subject, string $body): void
{
    $to = setting('notify_email');
    if (!$to || !filter_var($to, FILTER_VALIDATE_EMAIL) || !function_exists('mail')) return;
    $host = preg_replace('~^www\.~', '', $_SERVER['HTTP_HOST'] ?? 'eco2.mn');
    $headers = "From: Eco2 вебсайт <no-reply@$host>\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body . "\n\n— " . abs_url('admin/'), $headers);
}

/* ---------- Зураг хуулах (upload) ---------- */
/**
 * Upload хийсэн зургийг шалгаж assets/uploads/ руу хадгална.
 * Амжилттай бол хадгалсан замыг (жишээ: assets/uploads/2026-12-ab12cd.webp) буцаана.
 */
function save_upload(array $file, int $maxSide = 1600): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > 8 * 1024 * 1024) throw new RuntimeException('Зураг 8MB-аас их байна.');

    $info = @getimagesize($file['tmp_name']);
    $allowed = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    if (!$info || !isset($allowed[$info[2]])) throw new RuntimeException('Зөвхөн JPG, PNG, WEBP, GIF зураг оруулна уу.');
    $ext = $allowed[$info[2]];

    $dir = ROOT_DIR . '/assets/uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = date('Y-m') . '-' . bin2hex(random_bytes(5)) . '.' . $ext;
    $dest = $dir . '/' . $name;

    // GD байвал хэт том зургийг жижигрүүлнэ
    $resized = false;
    if (function_exists('imagecreatetruecolor') && max($info[0], $info[1]) > $maxSide && $ext !== 'gif') {
        $src = match ($ext) {
            'jpg' => @imagecreatefromjpeg($file['tmp_name']),
            'png' => @imagecreatefrompng($file['tmp_name']),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file['tmp_name']) : false,
            default => false,
        };
        if ($src) {
            $r = $maxSide / max($info[0], $info[1]);
            $w = (int) round($info[0] * $r);
            $h = (int) round($info[1] * $r);
            $dst = imagecreatetruecolor($w, $h);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $info[0], $info[1]);
            $resized = match ($ext) {
                'jpg' => imagejpeg($dst, $dest, 85),
                'png' => imagepng($dst, $dest, 7),
                'webp' => imagewebp($dst, $dest, 85),
            };
        }
    }
    if (!$resized && !move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Зургийг хадгалж чадсангүй. assets/uploads хавтасны эрхийг шалгана уу.');
    }
    return 'assets/uploads/' . $name;
}

/** Олон файлтай <input multiple>-ийг тус тусад нь задлах */
function files_array(array $f): array
{
    $out = [];
    if (!is_array($f['name'] ?? null)) return [$f];
    foreach ($f['name'] as $i => $n) {
        $out[] = ['name' => $n, 'type' => $f['type'][$i], 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]];
    }
    return $out;
}

/** Хадгалсан upload файлыг устгах (зөвхөн uploads доторх) */
function remove_upload(?string $path): void
{
    if ($path && str_starts_with($path, 'assets/uploads/')) {
        $f = ROOT_DIR . '/' . $path;
        if (is_file($f)) @unlink($f);
    }
}

/* ---------- Бүтээгдэхүүний туслах ---------- */
/** Бүтээгдэхүүний үндсэн зураг */
function product_image(array $p): string
{
    return img($p['image'] ?? null);
}

/** Бүтээгдэхүүний SQL (үндсэн зурагтай) */
function product_select(): string
{
    return 'SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug,
        (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.sort, pi.id LIMIT 1) AS image
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        LEFT JOIN brands b ON b.id = p.brand_id';
}

/** Ангилал болон түүний бүх дэд ангиллын ID-ууд */
function category_ids(int $id): array
{
    $ids = [$id];
    foreach (rows('SELECT id FROM categories WHERE parent_id = ?', [$id]) as $c) {
        $ids = array_merge($ids, category_ids((int) $c['id']));
    }
    return $ids;
}

/** Цэсэнд хэрэглэх ангиллын мод */
function category_tree(): array
{
    static $tree = null;
    if ($tree !== null) return $tree;
    $all = rows('SELECT * FROM categories WHERE is_active = 1 ORDER BY sort, name');
    $tree = [];
    foreach ($all as $c) if (!$c['parent_id']) { $c['children'] = []; $tree[$c['id']] = $c; }
    foreach ($all as $c) if ($c['parent_id'] && isset($tree[$c['parent_id']])) $tree[$c['parent_id']]['children'][] = $c;
    return array_values($tree);
}

/** Бүтээгдэхүүний анхдагч эрэмбэ: хямдаас үнэтэй рүү, үнэгүй ("Үнийн санал авах") нь хамгийн сүүлд */
const PRICE_ORDER = 'CASE WHEN p.price IS NULL THEN 1 ELSE 0 END, p.price ASC, p.sort, p.id';
