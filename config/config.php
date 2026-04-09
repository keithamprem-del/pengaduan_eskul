<?php
/**
 * Konfigurasi Aplikasi
 * Sistem Pengaduan Siswa Ekstrakulikuler
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_pengaduan_eskul');
define('DB_USER', 'root');
define('DB_PASS', '');

// Konfigurasi Aplikasi
define('BASE_URL', 'http://localhost/pengaduan_eskul/');
define('APP_NAME', 'Sistem Pengaduan Ekstrakulikuler');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
