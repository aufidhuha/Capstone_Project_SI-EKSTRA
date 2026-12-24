<?php

namespace App\Controllers;

/**
 * Login & logout (pengganti secure/login/index.php, auth/proses_login.php, auth/logout.php).
 */
class Auth extends BaseController
{
    // Halaman login
    public function index()
    {
        // sudah login -> langsung ke dashboard (jika sesinya sudah tidak sah, dashboard akan mengembalikan ke sini)
        if (! empty(session()->get('id')) && ! empty(session()->get('role'))) {
            return redirect()->to(site_url('admin_pembina/dashboard'));
        }

        return view('auth/login');
    }

    // Proses login
    public function proses()
    {
        if (! $this->request->is('post')) {
            return redirect()->to(site_url('secure/login'));
        }

        if (! csrfValid()) {
            return $this->kembaliKeLogin('Sesi login kedaluwarsa. Silakan coba lagi.');
        }

        $username = trim((string) ($this->request->getPost('username') ?? ''));
        $password = (string) ($this->request->getPost('password') ?? '');
        $role     = (string) ($this->request->getPost('role') ?? '');

        if ($username === '' || $password === '' || ! in_array($role, ['admin', 'pembina'], true)) {
            return $this->kembaliKeLogin('Username / Password / Role salah!');
        }

        // query user (input tidak pernah disambung langsung ke SQL)
        $data = $this->db
            ->query('SELECT id, username, password, role, pengguna, id_ekstra FROM user WHERE username = ? AND role = ? LIMIT 1', [$username, $role])
            ->getRowArray();

        // waktu proses dibuat mirip walau username tidak ada (menyulitkan menebak username yang terdaftar)
        if ($data) {
            $cocok = cekPassword($password, (string) $data['password']);
        } else {
            password_verify($password, '$2y$10$43AZ6UaHxbLzYCaIWUB9wuFZ.kZAAH7syeqspOk5GyaIbEpqm0IpC'); // hash tiruan, hasilnya diabaikan
            $cocok = false;
        }

        if ($data && $cocok) {
            // password lama (SHA-384) diganti ke format baru secara diam-diam
            if (perluRehash((string) $data['password'])) {
                try {
                    $this->db->query('UPDATE user SET password = ? WHERE id = ?', [hashPassword($password), $data['id']]);
                } catch (\Throwable $e) {
                    log_message('error', 'Rehash password gagal: ' . $e->getMessage()); // tidak fatal; login tetap lanjut
                }
            }

            session()->regenerate(true); // cegah session fixation

            session()->set([
                'id'             => $data['id'],
                'username'       => $data['username'],
                'role'           => $data['role'],
                'pengguna'       => $data['pengguna'],
                'id_ekstra'      => $data['id_ekstra'],
                'aktif_terakhir' => time(),
                'csrf'           => bin2hex(random_bytes(32)),
            ]);

            return redirect()->to(site_url('admin_pembina/dashboard'));
        }

        return $this->kembaliKeLogin('Username / Password / Role salah!');
    }

    // Logout: kosongkan data sesi, hapus cookie-nya, lalu hancurkan sesi di server
    public function logout()
    {
        keluarkanSesi();

        return redirect()->to(site_url('secure/login'));
    }

    private function kembaliKeLogin(string $pesan)
    {
        session()->set('error', $pesan);

        return redirect()->to(site_url('secure/login'));
    }
}
