<?php
// ====== PENGATURAN DATABASE ======
// Nilai bawaan ini untuk XAMPP di laptop. Di hosting, JANGAN edit di sini:
// buat file koneksi.local.php (lihat koneksi.local.contoh.php) supaya password hosting tidak ikut ke GitHub.
$host = 'localhost';
$db   = 'tahfidz';
$user = 'root';
$pass = '';
if (is_file(__DIR__ . '/koneksi.local.php')) require __DIR__ . '/koneksi.local.php';

// ====== ALAMAT FOLDER (otomatis) ======
// Dihitung dari lokasi folder proyek terhadap root web, jadi aman di
// localhost/tahfidz, domain.com/tahfidz, maupun langsung di domain.com atau subdomain.
$root = rtrim(str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
$dir  = str_replace('\\', '/', (string)realpath(__DIR__));
$base = ($root !== '' && strpos($dir, $root) === 0) ? substr($dir, strlen($root)) : '/tahfidz';
define('BASE_URL', rtrim($base, '/') . '/');

date_default_timezone_set('Asia/Jakarta');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Koneksi DB gagal: ' . $e->getMessage());
    die('Koneksi database gagal. Periksa pengaturan database (koneksi.php / koneksi.local.php).');
}
