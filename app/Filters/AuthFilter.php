<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Pengaman halaman SI-EKSTRA (pengganti config/auth_guard.php).
 *
 *   'filter' => 'auth'               -> wajib login (role apa pun)
 *   'filter' => 'auth:admin'         -> wajib login dengan role admin
 *   'filter' => 'auth:admin,pembina' -> wajib login dengan salah satu role itu
 *
 * Setiap kali halaman dibuka:
 *   - belum login -> dialihkan ke halaman login,
 *   - sesi diam lebih dari 2 jam dikeluarkan,
 *   - sesi dicocokkan dengan tabel user (akun dihapus / role atau ekstrakurikuler diubah langsung berlaku),
 *   - POST tanpa token CSRF yang benar ditolak,
 *   - role tidak berhak -> tampil "fitur tidak dapat diakses",
 *   - sesudah halaman dibuat: token CSRF disisipkan otomatis ke semua <form method="post">
 *     dan browser dilarang menyimpan halaman (Back setelah logout tidak menampilkan data lagi).
 */
class AuthFilter implements FilterInterface
{
    public const SESI_MAKS_DIAM = 7200; // detik (2 jam)

    public function before(RequestInterface $request, $arguments = null)
    {
        helper('siekstra');
        $session = session();

        if (empty($session->get('role')) || empty($session->get('id'))) {
            return redirect()->to(urlLogin());
        }

        // batas diam
        $sekarang = time();
        if ($session->get('aktif_terakhir') !== null && ($sekarang - (int) $session->get('aktif_terakhir')) > self::SESI_MAKS_DIAM) {
            keluarkanSesi();

            return redirect()->to(urlLogin());
        }
        $session->set('aktif_terakhir', $sekarang);

        // cocokkan dengan database: akun masih ada? role / ekstrakurikuler berubah?
        $u = db_connect()
            ->query('SELECT username, role, pengguna, id_ekstra FROM user WHERE id = ? LIMIT 1', [(int) $session->get('id')])
            ->getRowArray();

        if (! $u) {
            keluarkanSesi();

            return redirect()->to(urlLogin());
        }
        $session->set([
            'username'  => $u['username'],
            'role'      => $u['role'],
            'pengguna'  => $u['pengguna'],
            'id_ekstra' => $u['id_ekstra'],
        ]);

        // CSRF
        if ($request->is('post') && ! csrfValid()) {
            return responNotifHalaman(
                'error',
                'Permintaan Ditolak',
                'Sesi formulir sudah kedaluwarsa atau ukuran file terlalu besar. Muat ulang halaman lalu coba lagi.',
                '__kembali',
                400
            );
        }

        // role
        if ($arguments && ! in_array($session->get('role'), $arguments, true)) {
            return responTolakAkses($arguments);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        helper('siekstra');

        // halaman berisi data pribadi: jangan disimpan cache browser/proxy
        $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->setHeader('Pragma', 'no-cache');

        // halaman cetak (PDF) tidak berisi form; jangan lewatkan data biner PDF ke penyaring HTML
        $segmen = $request->getUri()->getSegments();
        $akhir  = $segmen ? end($segmen) : '';
        if (strpos($akhir, 'cetak_') === 0 || stripos($response->getHeaderLine('Content-Type'), 'text/html') === false) {
            return $response;
        }

        $html = (string) $response->getBody();
        if (stripos($html, '<form') === false) {
            return $response;
        }

        // Sisipkan <input name="csrf_token"> ke setiap <form method="post">
        $input = '<input type="hidden" name="csrf_token" value="' . esc(csrfToken()) . '">';
        $html  = preg_replace_callback('/<form\b[^>]*>/i', static function ($m) use ($input) {
            return preg_match('/\bmethod\s*=\s*["\']?post\b/i', $m[0]) ? $m[0] . $input : $m[0];
        }, $html);

        return $response->setBody($html);
    }
}
