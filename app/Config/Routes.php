<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Alamat halaman SI-EKSTRA.
 * Struktur alamat sama dengan aplikasi lama (folder/nama_halaman), hanya tanpa ".php".
 * Filter "auth:<role>" menggantikan wajibLogin() / wajibRole([...]) pada aplikasi lama.
 *
 * @var RouteCollection $routes
 */

// ---- Pintu masuk & autentikasi (tanpa filter) ----
$routes->get('/', 'Home::index');
$routes->get('secure/login', 'Auth::index');
$routes->post('auth/proses_login', 'Auth::proses');
$routes->get('auth/proses_login', 'Auth::proses');
$routes->get('auth/logout', 'Auth::logout');

// ---- Admin ----
$routes->group('admin_pembina', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->match(['get', 'post'], 'about', 'About::index');
    $routes->match(['get', 'post'], 'data_kelas', 'DataKelas::index');
    $routes->match(['get', 'post'], 'data_pembina', 'DataPembina::index');
    $routes->match(['get', 'post'], 'data_ekstra', 'DataEkstra::index');
    $routes->match(['get', 'post'], 'data_user', 'DataUser::index');
    $routes->match(['get', 'post'], 'data_profil_lembaga', 'DataProfilLembaga::index');
    $routes->match(['get', 'post'], 'data_tahun_ajaran', 'DataTahunAjaran::index');
    $routes->match(['get', 'post'], 'data_statistik', 'DataStatistik::index');
    $routes->match(['get', 'post'], 'cetak_statistik', 'CetakStatistik::index');
});

// ---- Admin & pembina ----
$routes->match(['get', 'post'], 'admin_pembina/dashboard', 'Dashboard::index', ['filter' => 'auth:admin,pembina']);
$routes->match(['get', 'post'], 'siswa/cetak_pdf', 'CetakPdf::index', ['filter' => 'auth:admin,pembina']);
$routes->match(['get', 'post'], 'siswa/abaikan_naik_kelas', 'NaikKelas::abaikan', ['filter' => 'auth']);

// ---- Admin: siswa ----
$routes->match(['get', 'post'], 'siswa/siswa_admin', 'SiswaAdmin::index', ['filter' => 'auth:admin']);

// ---- Pembina ----
$routes->group('', ['filter' => 'auth:pembina'], static function ($routes) {
    $routes->match(['get', 'post'], 'pembina/dashboard', 'PembinaDashboard::index');
    $routes->match(['get', 'post'], 'admin_pembina/data_user_pembina', 'DataUserPembina::index');
    $routes->match(['get', 'post'], 'siswa/siswa_aktif_pembina', 'SiswaAktifPembina::index');
    $routes->match(['get', 'post'], 'siswa/siswa_nonaktif_pembina', 'SiswaNonaktifPembina::index');
    $routes->match(['get', 'post'], 'siswa/form_siswa_pembina', 'FormSiswaPembina::index');
    $routes->match(['get', 'post'], 'siswa/absensi', 'Absensi::index');
    $routes->match(['get', 'post'], 'siswa/laporan_absensi', 'LaporanAbsensi::index');
    $routes->match(['get', 'post'], 'siswa/naik_kelas', 'NaikKelas::index');
    $routes->match(['get', 'post'], 'siswa/cetak_absensi', 'CetakAbsensi::index');
    $routes->match(['get', 'post'], 'siswa/cetak_absensi_manual', 'CetakAbsensiManual::index');
});
