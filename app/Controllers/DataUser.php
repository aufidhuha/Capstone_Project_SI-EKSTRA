<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class DataUser extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $role = session()->get('role');



        // Catatan: variabel $role (dipakai sidebar) = role pengguna yang sedang login. Jangan ditimpa
        // oleh role akun yang diisi di form (versi lama menimpanya sehingga menu sidebar berubah
        // setelah simpan). Role dari form disimpan di $roleBaru.







        // ======================
        // SIMPAN
        // ======================
        if ($this->request->getPost('simpan') !== null) {

            $username = trim($this->request->getPost('username') ?? '');
            $password = (string) ($this->request->getPost('password') ?? '');
            $roleBaru = (string) ($this->request->getPost('role') ?? '');
            $pengguna = trim($this->request->getPost('pengguna') ?? '');
            $id_ekstra = $this->ambilEkstraForm($roleBaru);

            $galat = $this->validasiAkun($db, $username, $pengguna, $roleBaru, $id_ekstra, 0);
            if ($galat === '' && strlen($password) < 6) {
                $galat = 'Password minimal 6 karakter.';
            }
            if ($galat !== '') {
                notifHalaman('warning', 'Data Tidak Valid', $galat, '__kembali');
            }

            try {
                $hash = hashPassword($password);
                sisipDenganIdBerikutnya($db, 'user', function ($idBaru) use ($db, $username, $hash, $roleBaru, $pengguna, $id_ekstra) {
                    $db->query("INSERT INTO user (id, username, password, role, pengguna, id_ekstra) VALUES (?, ?, ?, ?, ?, ?)", [$idBaru, $username, $hash, $roleBaru, $pengguna, $id_ekstra]);
                });
                notifAntri('success', 'Berhasil', 'Data berhasil ditambahkan', site_url('admin_pembina/data_user'));
            } catch (DatabaseException $ex) {
                log_message('error', 'Tambah akun gagal: ' . $ex->getMessage());
                notifAntri('warning', 'Peringatan', 'Akun gagal disimpan, periksa kembali data yang diinputkan.', site_url('admin_pembina/data_user'));
            }
        }

        // ======================
        // UBAH
        // ======================
        if ($this->request->getPost('ubah') !== null) {

            $id = (int) ($this->request->getPost('id') ?? 0);
            $username = trim($this->request->getPost('username') ?? '');
            $roleBaru = (string) ($this->request->getPost('role') ?? '');
            $pengguna = trim($this->request->getPost('pengguna') ?? '');
            $password = (string) ($this->request->getPost('password') ?? '');
            $id_ekstra = $this->ambilEkstraForm($roleBaru);

            $lama = $this->ambilUser($db, $id);
            if (!$lama) {
                notifHalaman('warning', 'Akun Tidak Ditemukan', 'Akun yang dipilih sudah tidak ada.', site_url('admin_pembina/data_user'));
            }

            $galat = $this->validasiAkun($db, $username, $pengguna, $roleBaru, $id_ekstra, $id);
            if ($galat === '' && $password !== '' && strlen($password) < 6) {
                $galat = 'Password baru minimal 6 karakter.';
            }
            // admin tidak boleh menurunkan role akunnya sendiri, dan harus selalu tersisa minimal satu Admin
            if ($galat === '' && $id === (int) session()->get('id') && $roleBaru !== $lama['role']) {
                $galat = 'Role akun yang sedang Anda pakai tidak bisa diubah. Minta Admin lain untuk mengubahnya.';
            }
            if ($galat === '' && $lama['role'] === 'admin' && $roleBaru !== 'admin' && $this->jumlahAdmin($db) <= 1) {
                $galat = 'Minimal harus ada satu akun Admin. Role akun ini tidak bisa diubah.';
            }
            if ($galat !== '') {
                notifHalaman('warning', 'Data Tidak Valid', $galat, '__kembali');
            }

            try {
                if ($password !== '') {
                    $hash = hashPassword($password);
                    $db->query("UPDATE user SET username = ?, password = ?, role = ?, pengguna = ?, id_ekstra = ? WHERE id = ?", [$username, $hash, $roleBaru, $pengguna, $id_ekstra, $id]);
                } else {
                    $db->query("UPDATE user SET username = ?, role = ?, pengguna = ?, id_ekstra = ? WHERE id = ?", [$username, $roleBaru, $pengguna, $id_ekstra, $id]);
                    
                }
                notifAntri('success', 'Berhasil', 'Data berhasil diubah', site_url('admin_pembina/data_user'));
            } catch (DatabaseException $ex) {
                log_message('error', 'Ubah akun gagal: ' . $ex->getMessage());
                notifAntri('warning', 'Peringatan', 'Akun gagal diubah, periksa kembali data yang diinputkan.', site_url('admin_pembina/data_user'));
            }

        }

        // ======================
        // HAPUS
        // ======================
        if ($this->request->getPost('hapus') !== null) {

            $id = (int) ($this->request->getPost('id') ?? 0);
            $target = $this->ambilUser($db, $id);

            if (!$target) {
                notifHalaman('warning', 'Akun Tidak Ditemukan', 'Akun yang dipilih sudah tidak ada.', site_url('admin_pembina/data_user'));
            }
            if ($id === (int) session()->get('id')) {
                notifHalaman('warning', 'Tidak Dapat Dihapus', 'Akun yang sedang Anda pakai tidak bisa dihapus.', site_url('admin_pembina/data_user'));
            }
            if ($target['role'] === 'admin' && $this->jumlahAdmin($db) <= 1) {
                notifHalaman('warning', 'Tidak Dapat Dihapus', 'Minimal harus ada satu akun Admin.', site_url('admin_pembina/data_user'));
            }

            try {
                $db->query("DELETE FROM user WHERE id = ?", [$id]);
                
                
                
                notifAntri('success', 'Berhasil', 'Data berhasil dihapus', site_url('admin_pembina/data_user'));
            } catch (DatabaseException $ex) {
                log_message('error', 'Hapus akun gagal: ' . $ex->getMessage());
                notifAntri('warning', 'Peringatan', 'Akun tidak bisa dihapus karena masih digunakan di data lain.', site_url('admin_pembina/data_user'));
            }

        }

        $daftarEkstra = $db->query("SELECT * FROM ekstra ORDER BY nama_ekstra ASC")->getResultArray();

        // Pagination: 10 akun per halaman
        $batas = 10;
        $totalData = (int) $db->query("SELECT COUNT(*) AS n FROM user")->getRowArray()['n'];
        $totalHalaman = max(1, (int) ceil($totalData / $batas));
        $halaman = min(max(1, (int) ($this->request->getGet('halaman') ?? 1)), $totalHalaman);
        $mulai = ($halaman - 1) * $batas;
        $dataAkun = $db->query("SELECT u.*, e.nama_ekstra FROM user u LEFT JOIN ekstra e ON u.id_ekstra=e.id_ekstra ORDER BY u.id LIMIT $mulai, $batas")->getResultArray();
        $infoData = $totalData > 0
            ? 'Menampilkan ' . ($mulai + 1) . '–' . ($mulai + count($dataAkun)) . ' dari ' . $totalData . ' akun'
            : 'Tidak ada data';

        return view('admin_pembina/data_user', compact('role', 'daftarEkstra', 'dataAkun', 'halaman', 'infoData', 'mulai', 'totalData', 'totalHalaman'));
    }

    private function usernameSudahDipakai($db, $username, $kecualiId = 0)
    {
        
        
        
        $ada = $db->query("SELECT 1 FROM user WHERE username = ? AND id <> ? LIMIT 1", [$username, $kecualiId])->getNumRows() > 0;
        
        return $ada;
    }

    private function ekstraAda($db, $idEkstra)
    {
        
        
        
        $ada = $db->query("SELECT 1 FROM ekstra WHERE id_ekstra = ? LIMIT 1", [$idEkstra])->getNumRows() > 0;
        
        return $ada;
    }

    private function jumlahAdmin($db)
    {
        return (int) $db->query("SELECT COUNT(*) AS n FROM user WHERE role = 'admin'")->getRowArray()['n'];
    }

    private function ambilUser($db, $id)
    {
        
        
        
        $row = $db->query("SELECT id, role FROM user WHERE id = ? LIMIT 1", [$id])->getRowArray();
        
        return $row ?: null;
    }

    // Validasi isian form akun (dipakai tambah & ubah). Mengembalikan pesan error atau '' bila valid.
    private function validasiAkun($db, $username, $pengguna, $roleBaru, $id_ekstra, $idSendiri)
    {
        if ($username === '' || $pengguna === '') {
            return 'Username dan nama pengguna wajib diisi.';
        }
        if (!in_array($roleBaru, ['admin', 'pembina'], true)) {
            return 'Role tidak valid.';
        }
        if ($roleBaru === 'pembina' && ($id_ekstra === null || !$this->ekstraAda($db, $id_ekstra))) {
            return 'Akun pembina wajib dikaitkan dengan satu ekstrakurikuler yang terdaftar.';
        }
        if ($this->usernameSudahDipakai($db, $username, $idSendiri)) {
            return 'Username sudah dipakai akun lain, silakan gunakan username lain.';
        }
        return '';
    }

    private function ambilEkstraForm($roleBaru)
    {
        if ($roleBaru === 'admin') {
            return null; // admin tidak terikat ekstrakurikuler
        }
        $v = trim($this->request->getPost('id_ekstra') ?? '');
        return $v === '' ? null : $v;
    }
}
