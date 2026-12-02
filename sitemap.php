<?php
/** Хайлтын системд (Google) зориулсан сайтын газрын зураг */
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$urls = [abs_url(), abs_url('products.php'), abs_url('deals.php'), abs_url('brands.php'), abs_url('blog.php'), abs_url('contact.php')];
foreach (rows('SELECT slug FROM categories WHERE is_active = 1') as $r) $urls[] = abs_url('products.php', ['cat' => $r['slug']]);
foreach (rows('SELECT slug FROM products WHERE is_active = 1') as $r) $urls[] = abs_url('product.php', ['slug' => $r['slug']]);
foreach (rows('SELECT slug FROM posts WHERE is_published = 1') as $r) $urls[] = abs_url('post.php', ['slug' => $r['slug']]);
foreach (rows('SELECT slug FROM pages') as $r) $urls[] = abs_url('page.php', ['slug' => $r['slug']]);
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) echo '  <url><loc>' . e($u) . "</loc></url>\n";
echo '</urlset>';
