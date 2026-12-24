<?php

namespace App\Controllers;

use App\Exceptions\HentikanHalaman;
use CodeIgniter\Database\Exceptions\DatabaseException;
use DateTime;

class DataTahunAjaran extends BaseController
{
    public function index()
    {
        $db = $this->db;

        date_default_timezone_set('Asia/Jakarta');

        $role = session()->get('role');





        /* ---------- SIMPAN (tambah) & UBAH ---------- */
        if ($this->request->is('post') && ($this->request->getPost('simpan') !== null || $this->request->getPost('ubah') !== null)) {

            $id = (int) ($this->request->getPost('id_tahun') ?? 0);
            $nama = trim($this->request->getPost('nama_tahun') ?? '');
            $mulai = trim($this->request->getPost('tgl_mulai') ?? '');
            $selesai = trim($this->request->getPost('tgl_selesai') ?? '');
            $status = (($this->request->getPost('status') ?? '') === 'aktif') ? 'aktif' : 'tidak aktif';

            if ($nama === '' || mb_strlen($nama) > 64) {
                $this->flash("Nama tahun ajaran wajib diisi (maksimal 64 karakter).", 'danger');
            }
            if (!$this->valid_tanggal($mulai) || !$this->valid_tanggal($selesai)) {
                $this->flash("Tanggal mulai dan tanggal selesai wajib diisi dengan benar.", 'danger');
            }
            if ($mulai > $selesai) {
                $this->flash("Tanggal mulai tidak boleh setelah tanggal selesai.", 'danger');
            }

            // rentang tanggal antar tahun ajaran tidak boleh tumpang tindih (agar tiap tanggal pertemuan jelas masuk tahun mana)
            
            
            
            $bentrok = $db->query("SELECT nama_tahun FROM tahun_ajaran WHERE id_tahun <> ? AND tgl_mulai <= ? AND tgl_selesai >= ? LIMIT 1", [$id, $selesai, $mulai])->getRowArray();
            
            if ($bentrok) {
                $this->flash("Rentang tanggal bertabrakan dengan tahun ajaran {$bentrok['nama_tahun']}. Atur agar tidak saling tumpang tindih.", 'danger');
            }

            $db->transBegin();
            try {
                if ($this->request->getPost('ubah') !== null) {
                    // pertemuan yang sudah ada tidak boleh keluar dari cakupan baru
                    
                    
                    
                    $luar = (int) $db->query("SELECT COUNT(*) AS n FROM pertemuan WHERE id_tahun = ? AND (tanggal < ? OR tanggal > ?)", [$id, $mulai, $selesai])->getRowArray()['n'];
                    

                    if ($luar > 0) {
                        $db->transRollback();
                        $this->flash("Rentang tanggal tidak bisa dipersempit: ada {$luar} pertemuan yang tanggalnya berada di luar rentang baru.", 'danger');
                    }

                    if ($status === 'aktif') {
                        $db->query("UPDATE tahun_ajaran SET status = 'tidak aktif'");
                    }
                    $db->query("UPDATE tahun_ajaran SET nama_tahun = ?, tgl_mulai = ?, tgl_selesai = ?, status = ? WHERE id_tahun = ?", [$nama, $mulai, $selesai, $status, $id]);
                    
                    
                    
                    $pesanOk = "Tahun ajaran berhasil diubah.";
                } else {
                    if ($status === 'aktif') {
                        $db->query("UPDATE tahun_ajaran SET status = 'tidak aktif'");
                    }
                    sisipDenganIdBerikutnya($db, 'tahun_ajaran', function ($idBaru) use ($db, $nama, $mulai, $selesai, $status) {
                        $db->query("INSERT INTO tahun_ajaran (id_tahun, nama_tahun, tgl_mulai, tgl_selesai, status) VALUES (?, ?, ?, ?, ?)", [$idBaru, $nama, $mulai, $selesai, $status]);
                    });
                    $pesanOk = "Tahun ajaran berhasil ditambahkan.";
                }
                $db->transCommit();
                $this->flash($pesanOk, 'success');
            } catch (DatabaseException $ex) {
                $db->transRollback();
                $pesan = ($ex->getCode() === 1062)
                    ? "Nama tahun ajaran sudah terdaftar, silakan gunakan nama lain."
                    : "Terjadi kesalahan penyimpanan, periksa kembali data yang diinputkan.";
                log_message('error', "Tahun ajaran gagal: " . $ex->getMessage());
                $this->flash($pesan, 'danger');
            }
        }

        /* ---------- JADIKAN AKTIF ---------- */
        if ($this->request->is('post') && $this->request->getPost('aktifkan') !== null) {
            $id = (int) ($this->request->getPost('id_tahun') ?? 0);
            $db->transBegin();
            try {
                $db->query("UPDATE tahun_ajaran SET status = 'tidak aktif'");
                $db->query("UPDATE tahun_ajaran SET status = 'aktif' WHERE id_tahun = ?", [$id]);
                
                
                $berubah = $db->affectedRows();
                
                if ($berubah < 1) {
                    // id tidak ada: batalkan, jangan sampai semua tahun ajaran jadi tidak aktif
                    $db->transRollback();
                    $this->flash("Tahun ajaran tidak ditemukan.", 'warning');
                }
                $db->transCommit();
            } catch (DatabaseException $ex) {
                $db->transRollback();
                log_message('error', "Aktifkan tahun ajaran gagal: " . $ex->getMessage());
                $this->flash("Terjadi kesalahan, tahun ajaran tidak diubah.", 'danger');
            }
            $this->flash("Tahun ajaran dijadikan aktif.", 'success');
        }

        /* ---------- HAPUS ---------- */
        if ($this->request->is('post') && $this->request->getPost('hapus') !== null) {
            $id = (int) ($this->request->getPost('id_tahun') ?? 0);
            $db->query("DELETE FROM tahun_ajaran WHERE id_tahun = ?", [$id]);
            
            
            $n = $db->affectedRows();
            
            $this->flash($n > 0 ? "Tahun ajaran beserta data pertemuan & absensinya berhasil dihapus." : "Data tidak ditemukan.", $n > 0 ? 'success' : 'warning');
        }

        /* ---------- DATA TAMPIL ---------- */
        $pesan = session()->get('pesan') ?? null;
        $pesanTipe = session()->get('pesan_tipe') ?? 'success';
        session()->remove(['pesan', 'pesan_tipe']);

        // Pagination: 10 tahun ajaran per halaman
        $batas = 10;
        $totalData = (int) $db->query("SELECT COUNT(*) AS n FROM tahun_ajaran")->getRowArray()['n'];
        $totalHalaman = max(1, (int) ceil($totalData / $batas));
        $halaman = $this->request->getGet('halaman') !== null ? max(1, (int) $this->request->getGet('halaman')) : 1;
        $halaman = min($halaman, $totalHalaman);
        $mulai = ($halaman - 1) * $batas;

        $rows = $db->query("SELECT t.*, 
                (SELECT COUNT(*) FROM pertemuan p WHERE p.id_tahun = t.id_tahun) AS jml_pertemuan
            FROM tahun_ajaran t ORDER BY t.tgl_mulai DESC, t.id_tahun DESC LIMIT $mulai, $batas")->getResultArray();


        $infoData = $totalData > 0
            ? 'Menampilkan ' . ($mulai + 1) . '–' . ($mulai + count($rows)) . ' dari ' . $totalData . ' tahun ajaran'
            : 'Tidak ada data';
        $tahunAktifRow = $db->query("SELECT nama_tahun FROM tahun_ajaran WHERE status = 'aktif' LIMIT 1")->getRowArray();

        return view('admin_pembina/data_tahun_ajaran', compact('halaman', 'infoData', 'mulai', 'pesan', 'pesanTipe', 'role', 'rows', 'tahunAktifRow', 'totalData', 'totalHalaman'));
    }

    private function flash($pesan, $tipe = 'success')
    {
        session()->set('pesan', $pesan);
        session()->set('pesan_tipe', $tipe);
        throw new HentikanHalaman(redirect()->to(site_url('admin_pembina/data_tahun_ajaran')));
    }

    private function valid_tanggal($t)
    {
        $d = DateTime::createFromFormat('Y-m-d', $t);
        return $d && $d->format('Y-m-d') === $t;
    }

}
