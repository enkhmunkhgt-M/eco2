<?php
/**
 * Бүх хуудасны эхэнд дуудагдана.
 */
define('ROOT_DIR', dirname(__DIR__));

require __DIR__ . '/config.php';
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';

if (DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// Суулгаагүй бол суулгагч руу шилжүүлнэ
if (!defined('SKIP_INSTALL_CHECK') && !db_installed()) {
    redirect(url('install.php'));
}

// Session-ийг хуудас хэвлэж эхлэхээс өмнө нээнэ (CSRF хамгаалалтад хэрэгтэй)
if (PHP_SAPI !== 'cli') start_session();
