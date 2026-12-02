<?php
/**
 * ============================================================
 *  ECO2.MN — ҮНДСЭН ТОХИРГОО
 *  Хостинг дээр байршуулахдаа зөвхөн энэ файлыг засна.
 * ============================================================
 *
 *  НУУЦ МЭДЭЭЛЭЛ (MySQL нууц үг гэх мэт)-ийг энд биш,
 *  includes/config.local.php файлд бичнэ. Тэр файл GitHub-д орохгүй.
 *  Жишээ: includes/config.local.example.php
 */

if (is_file(__DIR__ . '/config.local.php')) require __DIR__ . '/config.local.php';

// ---- 1. Өгөгдлийн сан (Database) ----
// 'sqlite' — тусдаа өгөгдлийн сан үүсгэх шаардлагагүй, хамгийн хялбар (санал болгож буй).
// 'mysql'  — Datacom cPanel дээр MySQL өгөгдлийн сан үүсгэсэн бол үүнийг сонгоно.
defined('DB_DRIVER') || define('DB_DRIVER', 'sqlite');

// SQLite файлын байршил (өөрчлөх шаардлагагүй)
defined('DB_SQLITE_PATH') || define('DB_SQLITE_PATH', __DIR__ . '/../data/eco2.sqlite');

// MySQL ашиглах үед л бөглөнө (cPanel → MySQL Databases хэсгээс авна)
defined('DB_HOST') || define('DB_HOST', 'localhost');
defined('DB_NAME') || define('DB_NAME', '');
defined('DB_USER') || define('DB_USER', '');
defined('DB_PASS') || define('DB_PASS', '');

// ---- 2. Сайтын хаяг ----
// Хоосон үлдээвэл автоматаар тодорхойлно. Шаардлагатай бол: 'https://www.eco2.mn'
defined('SITE_URL') || define('SITE_URL', '');

// ---- 3. Алдааг харуулах эсэх ----
// Туршиж байхдаа true, ашиглалтад оруулахдаа заавал false болгоно.
defined('DEBUG') || define('DEBUG', false);

// ---- 4. Цагийн бүс ----
date_default_timezone_set('Asia/Ulaanbaatar');
