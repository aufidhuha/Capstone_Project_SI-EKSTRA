# Catatan Konversi SI-EKSTRA → CodeIgniter 4

Sumber: `e_update_naik_kelas_v12_7_ui` (PHP native). Hasil: project CodeIgniter 4.7 dengan struktur instalasi standar
(`composer create-project codeigniter4/appstarter`); framework berada di `vendor/codeigniter4/framework`.
Tampilan dan fungsi aplikasi tidak diubah.

## Menjalankan
**XAMPP** — ekstrak ke `htdocs/e27/` lalu buka `http://localhost/e27/` (`.htaccess` di folder induk mengarahkan ke `public/`).
**Bawaan CI4** — `php spark serve`, lalu buka `http://localhost:8080/`.

Kebutuhan: PHP 8.2+ (ekstensi `intl`, `mbstring`, `mysqli`, `dom`, `gd`), database lama `sistemekstra_web2`.
Pengaturan database ada di `.env` (bawaan: root tanpa password). `vendor/` sudah disertakan; jika perlu: `composer install`.

## Tambahan di atas instalasi standar
| Lokasi | Isi |
|---|---|
| `app/Controllers/` | satu controller per halaman lama (bagian PHP di atas tiap file lama) |
| `app/Views/` | tampilan (bagian HTML tiap file lama) + `layout/sidebar`, `navbar` |
| `app/Filters/AuthFilter.php` | pengganti `config/auth_guard.php` (login, role, CSRF, batas diam 2 jam) — dipasang di route sebagai `auth:admin`, `auth:pembina`, `auth:admin,pembina` |
| `app/Helpers/siekstra_helper.php` | pengganti `config/helpers, pagination, auto_id, password, notif` |
| `app/Helpers/absensi_helper.php` | pengganti `siswa/absensi_helper.php` |
| `app/Exceptions/HentikanHalaman.php` | pengganti `exit;` setelah menampilkan halaman |
| `app/Config/Routes.php` | semua alamat halaman |
| `app/Config/{App,Cookie,Database,Filters,Session}.php`, `Boot/production.php` | penyesuaian kecil (base URL otomatis, cookie `SIEKSTRA`, env `DB_*`, sql_mode mengikuti server, warning tidak menghentikan halaman) |
| `public/assets`, `public/img` | CSS/JS/gambar lama |
| `public/.htaccess`, `public/.user.ini`, `.htaccess` | header keamanan lama + front controller CI4; `.htaccess` induk menutup `app/`, `vendor/`, `writable/`, `tests/`, `sql/` |
| `sql/` | file migrasi lama (tidak berubah) |

## Alamat halaman
Sama seperti sebelumnya, hanya tanpa `.php` (contoh `siswa/absensi.php` → `siswa/absensi`).
Catatan: bookmark lama perlu diperbarui; semua pengguna login ulang sekali (cookie sesi kini `SIEKSTRA`).
