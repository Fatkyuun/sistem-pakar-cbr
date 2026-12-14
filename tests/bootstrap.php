<?php
declare(strict_types=1);

/**
 * tests/bootstrap.php — bootstrap untuk PHPUnit.
 *
 * Menyiapkan autoloader sederhana (Controller, Model, Service)
 * sehingga kelas bisa dipakai dalam uji tanpa antarmuka web.
 *
 * Konvensi pengujian: framework diuji dengan data DUMMY dari
 * database/seed.sql, tidak pernah data medis sungguhan.
 */

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

require BASE_PATH . '/config/database.php';
require BASE_PATH . '/app/helpers.php';

spl_autoload_register(static function (string $class): void {
    foreach (['controllers', 'models', 'services'] as $dir) {
        $file = BASE_PATH . '/app/' . $dir . '/' . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

/**
 * Apakah database uji bisa dihubungi? Uji integrasi (ValidasiDbTest,
 * EvaluasiTest) memanggil ini lalu markTestSkipped() bila MySQL belum
 * berjalan, sehingga uji murni CBREngine tetap bisa dijalankan.
 */
function db_tersedia(): bool
{
    static $hasil = null;
    if ($hasil === null) {
        try {
            db()->query('SELECT 1 FROM kasus LIMIT 1');
            $hasil = true;
        } catch (Throwable $e) {
            $hasil = false;
        }
    }
    return $hasil;
}
