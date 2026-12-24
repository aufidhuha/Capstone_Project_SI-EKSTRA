<?php

/*
 * Fungsi bantu SI-EKSTRA.
 * Gabungan dari config/helpers.php, config/pagination.php, config/auto_id.php,
 * config/password.php dan config/notif.php pada aplikasi lama.
 * Dimuat otomatis lewat BaseController::$helpers.
 */

use App\Exceptions\HentikanHalaman;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Exceptions\DatabaseException;

// ============================================================
// Umum: escape HTML (esc() bawaan CodeIgniter), CSRF, LIKE, query
// ============================================================

// Escape pendek untuk dicetak ke HTML. Pakai di SEMUA data dari database / input pengguna.
if (! function_exists('e')) {
    function e($v): string
    {
        return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// Token CSRF per sesi. Form POST wajib membawa token ini (disisipkan otomatis oleh AuthFilter).
if (! function_exists('csrfToken')) {
    function csrfToken(): string
    {
        $token = session()->get('csrf');
        if (empty($token) || ! is_string($token)) {
            $token = bin2hex(random_bytes(32));
            session()->set('csrf', $token);
        }

        return $token;
    }
}

if (! function_exists('csrfValid')) {
    function csrfValid(): bool
    {
        $request = service('request');
        $kirim   = $request->getPost('csrf_token') ?? $request->getHeaderLine('X-CSRF-TOKEN');
        $asli    = session()->get('csrf') ?? '';

        return is_string($kirim) && is_string($asli) && $asli !== '' && hash_equals($asli, $kirim);
    }
}

// Pola LIKE "diawali teks": karakter khusus % _ \ pada teks pencarian diperlakukan sebagai huruf biasa.
if (! function_exists('likeAwalan')) {
    function likeAwalan($teks): string
    {
        return addcslashes((string) $teks, '%_\\') . '%';
    }
}

// Pola LIKE "mengandung teks": karakter khusus % _ \ diperlakukan sebagai huruf biasa.
if (! function_exists('likeMengandung')) {
    function likeMengandung($teks): string
    {
        return '%' . addcslashes((string) $teks, '%_\\') . '%';
    }
}

// Jalankan SELECT berparameter, kembalikan semua baris sebagai array.
// ($tipe dipertahankan agar pemanggilan sama seperti aplikasi lama; CodeIgniter menentukan tipe sendiri.)
if (! function_exists('queryBaris')) {
    function queryBaris(BaseConnection $db, string $sql, string $tipe = '', array $param = []): array
    {
        return $db->query($sql, $param ?: null)->getResultArray();
    }
}

// SELECT COUNT(*) AS n ... -> angka
if (! function_exists('queryHitung')) {
    function queryHitung(BaseConnection $db, string $sql, string $tipe = '', array $param = []): int
    {
        $baris = queryBaris($db, $sql, $tipe, $param);

        return (int) ($baris[0]['n'] ?? 0);
    }
}

// Pencarian nama PER KATA: setiap kata yang diketik harus ada di nama, di posisi mana pun dan urutan bebas.
// Contoh: nama "Aufi Dhuha Firmansyah" ditemukan lewat "firmansyah", "dhuha", "dhuha aufi", atau "fir aufi".
// Mengembalikan [potongan SQL berawalan " AND ...", tipe bind, parameter]. $kolom harus berupa konstanta kode, bukan input pengguna.
if (! function_exists('kondisiNama')) {
    function kondisiNama(string $kolom, $teks): array
    {
        $kata  = preg_split('/\s+/u', trim((string) $teks), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $kata  = array_slice($kata, 0, 6); // batasi 6 kata agar query tetap ringan
        $sql   = '';
        $tipe  = '';
        $param = [];
        foreach ($kata as $k) {
            $sql .= ' AND ' . $kolom . ' LIKE ?';
            $tipe .= 's';
            $param[] = likeMengandung($k);
        }

        return [$sql, $tipe, $param];
    }
}

// ============================================================
// ID otomatis "nomor terbesar + 1"
// ============================================================
if (! function_exists('kolomIdDiizinkan')) {
    // daftar tabel/kolom yang diizinkan (mencegah nama tabel dari luar masuk ke query)
    function kolomIdDiizinkan(): array
    {
        return [
            'user'           => 'id',
            'tahun_ajaran'   => 'id_tahun',
            'pertemuan'      => 'id_pertemuan',
            'absensi'        => 'id_absensi',
            'naik_kelas_log' => 'id_log',
            'biosekolah'     => 'id',
        ];
    }

    function idBerikutnya(BaseConnection $db, $tabel): int
    {
        $peta = kolomIdDiizinkan();
        if (! isset($peta[$tabel])) {
            throw new InvalidArgumentException("Tabel tidak terdaftar untuk ID otomatis: $tabel");
        }
        $kolom = $peta[$tabel];
        $row   = $db->query("SELECT COALESCE(MAX(`$kolom`), 0) + 1 AS berikut FROM `$tabel`")->getRowArray();

        return (int) $row['berikut'];
    }

    /**
     * Jalankan $insert($idBaru) dengan ID = nomor terbesar + 1.
     * Jika bentrok di PRIMARY KEY (dua orang menyimpan bersamaan), hitung ulang dan coba lagi.
     * Error lain (mis. nama duplikat) dilempar apa adanya.
     *
     * @return int ID yang dipakai
     */
    function sisipDenganIdBerikutnya(BaseConnection $db, $tabel, callable $insert, $maksCoba = 5): int
    {
        for ($i = 1; ; $i++) {
            $id = idBerikutnya($db, $tabel);

            try {
                $insert($id);

                return $id;
            } catch (DatabaseException $e) {
                $bentrokPk = ((int) $e->getCode() === 1062) && stripos($e->getMessage(), 'PRIMARY') !== false;
                if (! $bentrokPk || $i >= $maksCoba) {
                    throw $e;
                }
            }
        }
    }
}

// ============================================================
// Password
// Data lama memakai SHA2-384 tanpa salt; password BARU memakai password_hash() (bcrypt).
// Password lama tetap bisa login dan otomatis di-upgrade saat pemiliknya berhasil login.
// ============================================================
if (! function_exists('hashPassword')) {
    function hashPassword(string $plain): string
    {
        return password_hash($plain, PASSWORD_DEFAULT);
    }

    function hashPasswordModern(string $tersimpan): bool
    {
        return (bool) preg_match('/^\$(2[aby]|argon2id?)\$/', $tersimpan);
    }

    function cekPassword(string $plain, string $tersimpan): bool
    {
        if ($tersimpan === '') {
            return false;
        }
        if (hashPasswordModern($tersimpan)) {
            return password_verify($plain, $tersimpan);
        }

        return hash_equals(strtolower($tersimpan), hash('sha384', $plain)); // format lama
    }

    function perluRehash(string $tersimpan): bool
    {
        return ! hashPasswordModern($tersimpan) || password_needs_rehash($tersimpan, PASSWORD_DEFAULT);
    }
}

// ============================================================
// Pagination
// Pola nomor halaman: jendela geser 5 nomor, halaman aktif diusahakan di tengah.
// ============================================================
if (! function_exists('jendelaPagination')) {
    /**
     * Hitung nomor halaman awal & akhir yang ditampilkan.
     *
     * @return array [awal, akhir]
     */
    function jendelaPagination($halaman, $totalHalaman, $ukuran = 5)
    {
        $halaman      = max(1, min((int) $halaman, max(1, (int) $totalHalaman)));
        $totalHalaman = max(1, (int) $totalHalaman);

        $awal  = $halaman - (int) floor($ukuran / 2);
        $awal  = max(1, min($awal, $totalHalaman - $ukuran + 1));
        $akhir = min($totalHalaman, $awal + $ukuran - 1);

        return [max(1, $awal), $akhir];
    }
}

if (! function_exists('renderPagination')) {
    /**
     * Cetak <nav> pagination.
     *
     * @param int           $halaman      halaman aktif
     * @param int           $totalHalaman total halaman
     * @param callable|null $buatLink     fn(int $h): string  -> href untuk halaman $h.
     *                                    Jika null, link dibuat '#' + atribut data-halaman (untuk AJAX).
     * @param string        $kelasLink    class tambahan untuk <a> (dipakai pagination AJAX di modal)
     * @param string        $kelasNav     class tambahan untuk <nav>
     * @param int           $ukuran       jumlah nomor yang tampil (default 5)
     */
    function renderPagination($halaman, $totalHalaman, $buatLink = null, $kelasLink = '', $kelasNav = 'mt-4', $ukuran = 5)
    {
        $totalHalaman = (int) $totalHalaman;
        if ($totalHalaman < 1) {
            return;
        }
        $halaman = max(1, min((int) $halaman, $totalHalaman));
        [$awal, $akhir] = jendelaPagination($halaman, $totalHalaman, $ukuran);

        $href = static function ($h) use ($buatLink) {
            return $buatLink ? htmlspecialchars($buatLink($h), ENT_QUOTES, 'UTF-8') : '#';
        };
        $attr = static function ($h) use ($buatLink) {
            return $buatLink ? '' : ' data-halaman="' . (int) $h . '"';
        };
        $kelasLink = trim($kelasLink);
        $cls       = 'page-link' . ($kelasLink !== '' ? ' ' . $kelasLink : '');

        echo '<nav class="' . htmlspecialchars($kelasNav) . '" aria-label="Navigasi halaman">';
        echo '<ul class="pagination pagination-geser justify-content-center flex-wrap">';

        $prev = max(1, $halaman - 1);
        echo '<li class="page-item ' . ($halaman <= 1 ? 'disabled' : '') . '">';
        echo '<a class="' . $cls . '" href="' . $href($prev) . '"' . $attr($prev) . ' aria-label="Sebelumnya">&laquo;</a></li>';

        for ($i = $awal; $i <= $akhir; $i++) {
            echo '<li class="page-item ' . ($i === $halaman ? 'active' : '') . '">';
            echo '<a class="' . $cls . '" href="' . $href($i) . '"' . $attr($i) . '>' . $i . '</a></li>';
        }

        $next = min($totalHalaman, $halaman + 1);
        echo '<li class="page-item ' . ($halaman >= $totalHalaman ? 'disabled' : '') . '">';
        echo '<a class="' . $cls . '" href="' . $href($next) . '"' . $attr($next) . ' aria-label="Berikutnya">&raquo;</a></li>';

        echo '</ul></nav>';
    }
}

if (! function_exists('buatUrlHalaman')) {
    /**
     * Bangun URL halaman ini dengan parameter GET saat ini + override.
     * Contoh: buatUrlHalaman(['halaman' => 3]) mempertahankan filter lain (nama, kelas, dst.).
     */
    function buatUrlHalaman(array $override, $jangkar = '')
    {
        $q = array_merge(service('request')->getGet() ?? [], $override);
        foreach ($q as $k => $v) {
            if ($v === null) {
                unset($q[$k]);
            }
        }

        return '?' . http_build_query($q) . ($jangkar !== '' ? '#' . $jangkar : '');
    }
}

// ============================================================
// Alamat halaman
// ============================================================
if (! function_exists('urlLogin')) {
    function urlLogin(): string
    {
        return site_url('secure/login');
    }

    function urlDashboard(): string
    {
        return site_url('admin_pembina/dashboard');
    }
}

// ============================================================
// Notifikasi server -> browser (SweetAlert2)
//
//   notifAntri($tipe, $judul, $pesan, $tujuan = '')
//       Menunda pesan; ditampilkan oleh layout/sidebar setelah halaman siap.
//   notifHalaman($tipe, $judul, $pesan, $tujuan = '')
//       Menampilkan pesan di halaman mandiri lalu BERHENTI (pengganti exit).
//
// $tipe   : success | error | warning | info
// $tujuan : '' (tetap di halaman), alamat URL, atau '__kembali' (history.back()).
// ============================================================
if (! function_exists('notifAntri')) {
    function notifAntri(string $tipe, string $judul, string $pesan, string $tujuan = ''): void
    {
        $GLOBALS['notif_antri']   = $GLOBALS['notif_antri'] ?? [];
        $GLOBALS['notif_antri'][] = ['tipe' => $tipe, 'judul' => $judul, 'pesan' => $pesan, 'tujuan' => $tujuan];
    }

    // dipanggil dari layout/sidebar, tepat setelah notif.js dimuat
    function notifAntriScript(): string
    {
        $daftar = $GLOBALS['notif_antri'] ?? [];
        if (! $daftar) {
            return '';
        }
        $GLOBALS['notif_antri'] = [];
        $json                   = json_encode($daftar, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

        return "<script>Notif.antri($json);</script>\n";
    }

    // Response halaman notifikasi mandiri (dipakai notifHalaman dan AuthFilter)
    function responNotifHalaman(string $tipe, string $judul, string $pesan, string $tujuan = '', int $status = 200)
    {
        $json = json_encode(
            ['tipe' => $tipe, 'judul' => $judul, 'pesan' => $pesan, 'tujuan' => $tujuan],
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
        $html = view('layout/notif_halaman', ['json' => $json, 'pesan' => $pesan]);

        return service('response')->setStatusCode($status)->setBody($html);
    }

    function notifHalaman(string $tipe, string $judul, string $pesan, string $tujuan = '', int $status = 200): void
    {
        throw new HentikanHalaman(responNotifHalaman($tipe, $judul, $pesan, $tujuan, $status));
    }

    // Response "fitur tidak dapat diakses" (403)
    function responTolakAkses(array $roleBoleh = [])
    {
        $namaRole = ['admin' => 'Administrator', 'pembina' => 'Pembina'];
        $untuk    = implode(' / ', array_map(static fn ($r) => $namaRole[$r] ?? $r, $roleBoleh));
        $role     = session()->get('role') ?? '';
        $anda     = $namaRole[$role] ?? ($role !== '' ? $role : '-');
        $html     = view('layout/tolak_akses', ['untuk' => $untuk, 'anda' => $anda]);

        return service('response')->setStatusCode(403)->setBody($html);
    }
}

// ============================================================
// Sesi
// ============================================================

// Hapus sesi sepenuhnya (data + cookie)
if (! function_exists('keluarkanSesi')) {
    function keluarkanSesi(): void
    {
        $session    = session();
        $namaCookie = config('Session')->cookieName;
        $cookie     = config('Cookie');

        $session->destroy();
        service('response')->setCookie([
            'name'     => $namaCookie,
            'value'    => '',
            'expire'   => time() - 42000,
            'path'     => $cookie->path,
            'domain'   => $cookie->domain,
            'secure'   => $cookie->secure,
            'httponly' => $cookie->httponly,
            'samesite' => $cookie->samesite ?: 'Lax',
            'prefix'   => '',
        ]);
    }
}

// ============================================================
// Fungsi kecil yang dipakai langsung oleh view
// ============================================================
if (! function_exists('h')) {
    // escape HTML (dipakai di halaman cetak PDF)
    function h($v)
    {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }
}

if (! function_exists('pc')) {
    // lebar kolom dalam persen terhadap lebar halaman (cetak absensi)
    function pc($w, $lebarHalaman)
    {
        return round($w / $lebarHalaman * 100, 2) . '%';
    }
}

if (! function_exists('tglIndo')) {
    function tglIndo($t)
    {
        $b = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $d = DateTime::createFromFormat('Y-m-d', $t);

        return $d ? $d->format('j') . ' ' . $b[(int) $d->format('n')] . ' ' . $d->format('Y') : $t;
    }
}

if (! function_exists('pecahKelas')) {
    // "10 IPA 1" -> [10, "IPA 1"]
    function pecahKelas($nama)
    {
        if (preg_match('/^\s*(\d+)\s*(.*)$/u', (string) $nama, $m)) {
            return [(int) $m[1], mb_strtoupper(trim($m[2]))];
        }

        return [null, mb_strtoupper(trim((string) $nama))];
    }
}

if (! function_exists('pcm')) {
    // lebar kolom dalam persen terhadap lebar halaman (cetak absensi manual)
    function pcm($w, $lebar)
    {
        return round($w / $lebar * 100, 2) . '%';
    }
}
