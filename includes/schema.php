<?php
/**
 * Өгөгдлийн сангийн хүснэгтүүд. SQLite болон MySQL хоёуланд ажиллана.
 */
function schema_sql(string $driver): array
{
    $pk   = $driver === 'mysql' ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $txt  = $driver === 'mysql' ? 'MEDIUMTEXT' : 'TEXT';
    $s    = 'VARCHAR(255)';
    $int  = 'INT';
    $big  = $driver === 'mysql' ? 'BIGINT' : 'INTEGER';
    $tail = $driver === 'mysql' ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';

    return [
        "CREATE TABLE IF NOT EXISTS settings (name VARCHAR(100) PRIMARY KEY, value $txt)$tail",
        "CREATE TABLE IF NOT EXISTS admins (id $pk, username VARCHAR(100) NOT NULL UNIQUE, password_hash $s NOT NULL, created_at $s)$tail",
        "CREATE TABLE IF NOT EXISTS categories (id $pk, parent_id $int NULL, name $s NOT NULL, slug VARCHAR(190) NOT NULL UNIQUE,
            description $txt, image $s, sort $int DEFAULT 0, is_active $int DEFAULT 1)$tail",
        "CREATE TABLE IF NOT EXISTS brands (id $pk, name $s NOT NULL, slug VARCHAR(190) NOT NULL UNIQUE, logo $s,
            description $txt, sort $int DEFAULT 0, is_active $int DEFAULT 1)$tail",
        "CREATE TABLE IF NOT EXISTS products (id $pk, category_id $int NULL, brand_id $int NULL, name $s NOT NULL,
            slug VARCHAR(190) NOT NULL UNIQUE, sku VARCHAR(100), short_desc $txt, description $txt, specs $txt,
            price $big NULL, old_price $big NULL, price_note $s, is_featured $int DEFAULT 0, is_deal $int DEFAULT 0,
            is_active $int DEFAULT 1, sort $int DEFAULT 0, views $int DEFAULT 0, search $txt, created_at $s, updated_at $s)$tail",
        "CREATE TABLE IF NOT EXISTS product_images (id $pk, product_id $int NOT NULL, path $s NOT NULL, sort $int DEFAULT 0)$tail",
        "CREATE TABLE IF NOT EXISTS banners (id $pk, eyebrow $s, title $s NOT NULL, subtitle $txt, button_text $s, link $s,
            image $s, theme VARCHAR(20) DEFAULT 'light', sort $int DEFAULT 0, is_active $int DEFAULT 1)$tail",
        "CREATE TABLE IF NOT EXISTS posts (id $pk, title $s NOT NULL, slug VARCHAR(190) NOT NULL UNIQUE, cover $s,
            excerpt $txt, body $txt, is_published $int DEFAULT 1, published_at $s, created_at $s)$tail",
        "CREATE TABLE IF NOT EXISTS pages (id $pk, title $s NOT NULL, slug VARCHAR(190) NOT NULL UNIQUE, body $txt,
            show_in_footer $int DEFAULT 1, sort $int DEFAULT 0)$tail",
        "CREATE TABLE IF NOT EXISTS inquiries (id $pk, type VARCHAR(20), name $s, phone VARCHAR(40), email $s, message $txt,
            items $txt, total $big DEFAULT 0, status VARCHAR(20) DEFAULT 'new', note $txt, ip VARCHAR(64), created_at $s)$tail",
        "CREATE TABLE IF NOT EXISTS subscribers (id $pk, email VARCHAR(190) NOT NULL UNIQUE, created_at $s)$tail",
    ];
}

/** Бүтээгдэхүүний хайлтын текстийг шинэчлэх (кирилл том/жижиг үсгийг ялгахгүй хайхын тулд) */
function product_search_text(array $p): string
{
    $brand = !empty($p['brand_id']) ? (string) val('SELECT name FROM brands WHERE id = ?', [$p['brand_id']]) : '';
    $cat   = !empty($p['category_id']) ? (string) val('SELECT name FROM categories WHERE id = ?', [$p['category_id']]) : '';
    $text = mb_strtolower(implode(' ', [$p['name'] ?? '', $p['sku'] ?? '', $p['short_desc'] ?? '', $brand, $cat, $p['specs'] ?? '']), 'UTF-8');
    // Үсэг, тооноос бусад тэмдэгтийг зай болгоно → үг бүрийн өмнө зай байна ("агаар-ус" → " агаар ус")
    return ' ' . trim(preg_replace('~[^\p{L}\p{N}]+~u', ' ', $text)) . ' ';
}
