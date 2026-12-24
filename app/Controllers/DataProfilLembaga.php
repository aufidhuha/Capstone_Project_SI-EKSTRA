<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class DataProfilLembaga extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $role = session()->get('role');


        $query = $db->query("SELECT * FROM biosekolah LIMIT 1");
        $data = $query->getRowArray();

        if ($this->request->getPost('submit') !== null) {

            // profil lembaga hanya satu baris: id diambil dari database, bukan dari kiriman browser
            $id = $data['id'] ?? '';
            $nama_sekolah = trim($this->request->getPost('nama_sekolah') ?? '');
            $alamat = trim($this->request->getPost('alamat') ?? '');
            $kodepos = trim($this->request->getPost('kodepos') ?? '');
            $telepon = trim($this->request->getPost('telepon') ?? '');
            $email = trim($this->request->getPost('email') ?? '');

            if ($nama_sekolah === '') {
                notifHalaman('warning', 'Nama Kosong', 'Nama lembaga wajib diisi.', '__kembali');
            }
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                notifHalaman('warning', 'Email Tidak Valid', 'Format email tidak benar.', '__kembali');
            }

            $logoLama = $data['logo'] ?? '';
            $logo = $logoLama;

            // ---- validasi logo SEBELUM apa pun disimpan: hanya JPG, JPEG, PNG, maksimal 2 MB ----
            $f = $_FILES['logo'] ?? null;
            $pesanError = '';
            $namaFileBaru = '';

            if ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
                $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
                $mimeBoleh = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];

                if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) {
                    $pesanError = 'Ukuran gambar maksimal 2 MB.';
                } elseif ($f['error'] !== UPLOAD_ERR_OK) {
                    $pesanError = 'Gagal mengunggah file. Silakan coba lagi.';
                } elseif (!isset($mimeBoleh[$ext])) {
                    $pesanError = 'Format logo harus JPG, JPEG atau PNG.';
                } elseif ($f['size'] > 2 * 1024 * 1024) {
                    $pesanError = 'Ukuran gambar maksimal 2 MB.';
                } else {
                    // cek isi file yang sebenarnya (bukan hanya nama/ekstensinya)
                    $info = @getimagesize($f['tmp_name']);
                    if ($info === false || ($info['mime'] ?? '') !== $mimeBoleh[$ext]) {
                        $pesanError = 'File bukan gambar JPG, JPEG atau PNG yang valid.';
                    } else {
                        $namaFileBaru = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    }
                }
            }

            if ($pesanError !== '') {
                notifHalaman('error', 'Logo Tidak Valid', $pesanError, '__kembali');
            }

            if ($namaFileBaru !== '') {
                if (move_uploaded_file($f['tmp_name'], FCPATH . 'img/' . $namaFileBaru)) {
                    $logo = $namaFileBaru;
                } else {
                    notifHalaman('error', 'Gagal Menyimpan', 'Logo gagal disimpan di server.', '__kembali');
                }
            }

            if ($id === '' || $id === null) {

                sisipDenganIdBerikutnya($db, 'biosekolah', function ($idBaru) use ($db, $nama_sekolah, $alamat, $kodepos, $telepon, $email, $logo) {
                    $db->query("INSERT INTO biosekolah (id, nama_sekolah, alamat, kodepos, telepon, email, logo) VALUES (?, ?, ?, ?, ?, ?, ?)", [$idBaru, $nama_sekolah, $alamat, $kodepos, $telepon, $email, $logo]);
                });

            } else {

                $db->query("UPDATE biosekolah SET nama_sekolah = ?, alamat = ?, kodepos = ?, telepon = ?, email = ?, logo = ? WHERE id = ?", [$nama_sekolah, $alamat, $kodepos, $telepon, $email, $logo, $id]);
                
                
                

            }

            // logo lama yang sudah tergantikan dihapus supaya folder img tidak menumpuk
            // (hanya file hasil unggahan aplikasi: pola "<angka>_<nama>", bukan gambar bawaan aplikasi)
            if ($logoLama !== '' && $logoLama !== $logo && preg_match('/^\d+_[A-Za-z0-9._-]+$/', $logoLama)) {
                $fileLama = FCPATH . 'img/' . $logoLama;
                if (is_file($fileLama)) {
                    @unlink($fileLama);
                }
            }

            notifHalaman('success', 'Berhasil', 'Data Profil Lembaga berhasil disimpan', site_url('admin_pembina/data_profil_lembaga'));
        }

        return view('admin_pembina/data_profil_lembaga', compact('data', 'role'));
    }
}
