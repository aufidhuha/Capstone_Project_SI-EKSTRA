<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class FormSiswaPembina extends BaseController
{
    public function index()
    {
        $db = $this->db;

        if ($this->request->getGet('ajax_kelas') !== null) {
            // Daftar kelas untuk modal pemilih: pencarian + pagination (tinggi area dipatenkan lewat CSS)
            $qK = trim((string) ($this->request->getGet('q') ?? ''));
            $pilihK = (string) ($this->request->getGet('pilih') ?? '');
            $whereK = '';
            $tipeK = '';
            $paramK = [];
            if ($qK !== '') {
                $whereK = ' WHERE id_kelas LIKE ? OR nama_kelas LIKE ?';
                $tipeK = 'ss';
                $paramK = [likeMengandung($qK), likeMengandung($qK)];
            }
            $batasK = 5;
            $totalK = queryHitung($db, 'SELECT COUNT(*) AS n FROM kelas' . $whereK, $tipeK, $paramK);
            $totalHalK = max(1, (int) ceil($totalK / $batasK));

            // dibuka tanpa nomor halaman + ada kelas terpilih -> langsung ke halaman tempat kelas itu berada
            $halamanKelasGet = $this->request->getGet('halaman_kelas');
            if ($halamanKelasGet === null && $qK === '' && $pilihK !== '') {
                $posisiK = queryHitung($db, 'SELECT COUNT(*) AS n FROM kelas WHERE id_kelas < ?', 's', [$pilihK]);
                $halamanKelasGet = intdiv($posisiK, $batasK) + 1;
            }
            $halK = min(max(1, (int) ($halamanKelasGet ?? 1)), $totalHalK);
            $mulaiK = ($halK - 1) * $batasK;
            $dataK = queryBaris($db, 'SELECT id_kelas, nama_kelas FROM kelas' . $whereK . ' ORDER BY id_kelas ASC LIMIT ' . (int) $mulaiK . ', ' . (int) $batasK, $tipeK, $paramK);

            return view('siswa/_ajax_kelas', compact('dataK', 'halK', 'mulaiK', 'pilihK', 'qK', 'totalHalK', 'totalK'));
        }

        $kode = $this->request->getGet('kode') ?? '';
        $nama = $this->request->getGet('nama') ?? '';
        $jk = $this->request->getGet('jk') ?? '';
        $kelas = $this->request->getGet('kelas') ?? '';
        $ekstra = $this->request->getGet('ekstra') ?? '';
        $status = $this->request->getGet('status') ?? '';
        $id_kelas_get = $this->request->getGet('id_kelas') ?? '';

        $role = session()->get('role');

        // Ekstrakurikuler pembina: session()->get('id_ekstra') sudah disegarkan dari database oleh AuthFilter
        // pada setiap permintaan (admin bisa mengganti/menghapus ekstrakurikuler setelah pembina login).
        $idEkstra = session()->get('id_ekstra') ?? '';

        $namaEkstra = null;
        if (!empty($idEkstra)) {
            
            
            
            $rowE = $db->query("SELECT nama_ekstra FROM ekstra WHERE id_ekstra = ? LIMIT 1", [$idEkstra])->getRowArray();
            
            $namaEkstra = $rowE['nama_ekstra'] ?? null;
        }

        if (empty($idEkstra) || $namaEkstra === null) {
            notifHalaman('warning', 'Belum Ada Ekstrakurikuler', 'Pembina belum memiliki ekstrakurikuler.', urlDashboard());
        }





        if ($this->request->getPost('tambah') !== null) {

            $nama_siswa = trim($this->request->getPost('nama_siswa') ?? '');
            $jk = (string) ($this->request->getPost('jk') ?? '');
            $id_kelas = (string) ($this->request->getPost('id_kelas') ?? '');
            $status = (string) ($this->request->getPost('status') ?? '');

            // id ekstra otomatis dari pembina login
            $id_ekstra = $idEkstra;

            $galat = $this->validasiSiswa($db, $nama_siswa, $jk, $id_kelas, $status);
            if ($galat !== '') {
                notifHalaman('warning', 'Data Tidak Valid', $galat, '__kembali');
            }

            $berhasil = false;
            // ulangi bila kode bentrok karena dua pembina menyimpan bersamaan
            for ($coba = 0; $coba < 3 && !$berhasil; $coba++) {
                $id_ekstrasiswa = $this->generateKodeSiswa($db, $namaEkstra);
                try {
                    $db->query("INSERT INTO ekstrasiswa (id_ekstrasiswa, nama_siswa, jk, id_kelas, id_ekstra, status) VALUES (?, ?, ?, ?, ?, ?)", [$id_ekstrasiswa, $nama_siswa, $jk, $id_kelas, $id_ekstra, $status]);
                    
                    try {
                        
                        $berhasil = true;
                    } finally {
                        
                    }
                } catch (DatabaseException $ex) {
                    if ((int) $ex->getCode() !== 1062) {
                        log_message('error', 'Tambah siswa gagal: ' . $ex->getMessage());
                        break;
                    }
                }
            }

            if ($berhasil) {
                notifHalaman('success', 'Berhasil', 'Data berhasil disimpan', site_url('siswa/form_siswa_pembina'));
            } else {
                notifHalaman('error', 'Gagal', 'Data siswa gagal disimpan. Silakan coba lagi.', '__kembali');
            }

        }

        if ($this->request->getPost('ubah') !== null) {

            $id_lama = (string) ($this->request->getPost('id_lama') ?? '');
            $nama_siswa = trim($this->request->getPost('nama_siswa') ?? '');
            $jk = (string) ($this->request->getPost('jk') ?? '');
            $id_kelas = (string) ($this->request->getPost('id_kelas') ?? '');
            $status = (string) ($this->request->getPost('status') ?? '');

            $galat = $this->validasiSiswa($db, $nama_siswa, $jk, $id_kelas, $status);
            if ($galat !== '') {
                notifHalaman('warning', 'Data Tidak Valid', $galat, '__kembali');
            }

            $db->query("UPDATE ekstrasiswa SET nama_siswa = ?, jk = ?, id_kelas = ?, status = ? WHERE id_ekstrasiswa = ? AND id_ekstra = ?", [$nama_siswa, $jk, $id_kelas, $status, $id_lama, $idEkstra]);
            
            
            

            notifAntri('success', 'Berhasil', 'Data berhasil diubah', site_url('siswa/form_siswa_pembina'));

        }

        if ($this->request->getPost('hapus') !== null) {

            $id_lama = (string) ($this->request->getPost('id_lama') ?? '');

            $db->query("DELETE FROM ekstrasiswa WHERE id_ekstrasiswa = ? AND id_ekstra = ?", [$id_lama, $idEkstra]);
            
            
            

            notifAntri('success', 'Berhasil', 'Data berhasil dihapus', site_url('siswa/form_siswa_pembina'));

        }

        $kodeBaru = $this->generateKodeSiswa($db, $namaEkstra, $idEkstra);

        return view('siswa/form_siswa_pembina', compact('kodeBaru', 'idEkstra', 'id_kelas_get', 'jk', 'kelas', 'kode', 'nama', 'namaEkstra', 'role', 'status'));
    }

    private function prefixKodeSiswa($namaEkstra)
    {
        // Ambil huruf saja (buang spasi/simbol), lalu potong 3 huruf depan, uppercase
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $namaEkstra), 0, 3));
        return $prefix !== '' ? $prefix : 'SIS';
    }

    // Kode siswa = prefix + nomor 4 digit. Nomor dicari dari SELURUH tabel dengan prefix yang sama
    // (bukan hanya ekstra ini): dua ekstra yang awalan namanya sama (mis. "Pramuka Siaga" dan
    // "Pramuka Penggalang") sebelumnya menghasilkan kode kembar sehingga simpan gagal.
    private function generateKodeSiswa($db, $namaEkstra, $idEkstra = null)
    {
        $prefix = $this->prefixKodeSiswa($namaEkstra);
        $pola = '^' . $prefix . '[0-9]+$';

        
        $mulai = strlen($prefix) + 1;
        
        
        $angkaBaru = (int) $db->query("SELECT COALESCE(MAX(CAST(SUBSTRING(id_ekstrasiswa, ?) AS UNSIGNED)), 0) + 1 AS berikut FROM ekstrasiswa WHERE id_ekstrasiswa REGEXP ?", [$mulai, $pola])->getRowArray()['berikut'];
        

        return $prefix . str_pad((string) $angkaBaru, 4, '0', STR_PAD_LEFT);
    }

    // Pastikan kelas yang dipilih benar-benar ada
    private function kelasAda($db, $idKelas)
    {
        
        
        
        $ada = $db->query("SELECT 1 FROM kelas WHERE id_kelas = ? LIMIT 1", [$idKelas])->getNumRows() > 0;
        
        return $ada;
    }

    // Validasi isian form siswa; mengembalikan pesan error atau '' bila valid
    private function validasiSiswa($db, $nama, $jk, $idKelas, $status)
    {
        if ($nama === '') {
            return 'Nama siswa wajib diisi.';
        }
        if (!in_array($jk, ['laki-laki', 'perempuan'], true)) {
            return 'Jenis kelamin tidak valid.';
        }
        if ($idKelas === '' || !$this->kelasAda($db, $idKelas)) {
            return 'Silakan pilih kelas terlebih dahulu.';
        }
        if (!in_array($status, ['aktif', 'tidak aktif', 'purna'], true)) {
            return 'Status tidak valid.';
        }
        return '';
    }
}
