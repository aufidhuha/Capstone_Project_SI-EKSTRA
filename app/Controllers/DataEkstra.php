<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class DataEkstra extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $role = session()->get('role');


        if ($this->request->getGet('ajax_pembina') !== null) {
            $batasPembina = 5;
            $cariPembina = trim((string) ($this->request->getGet('cari_pembina') ?? ''));
            $wherePembina = '';
            $tipePembina = '';
            $paramPembina = [];
            if ($cariPembina !== '') {
                $wherePembina = " WHERE nip LIKE ? OR nama_pembina LIKE ?";
                $tipePembina = 'ss';
                $paramPembina = [likeMengandung($cariPembina), likeMengandung($cariPembina)];
            }
            $totalPembinaAjax = queryHitung($db, "SELECT COUNT(*) AS n FROM pembina" . $wherePembina, $tipePembina, $paramPembina);
            $totalHalamanPembinaAjax = max(1, (int) ceil($totalPembinaAjax / $batasPembina));
            $halamanPembina = min(max(1, (int) ($this->request->getGet('halaman_pembina') ?? 1)), $totalHalamanPembinaAjax);
            $mulaiPembina = ($halamanPembina - 1) * $batasPembina;
            $barisPembina = queryBaris($db, "SELECT nip, nama_pembina FROM pembina" . $wherePembina . " ORDER BY nip ASC LIMIT " . (int) $batasPembina . " OFFSET " . (int) $mulaiPembina, $tipePembina, $paramPembina);

            return view('admin_pembina/_ajax_pembina', compact('barisPembina', 'cariPembina', 'halamanPembina', 'totalHalamanPembinaAjax'));
        }


        $id_ekstra = $this->kodeEkstraBerikutnya($db);



        $pesanEkstraSama = "Peringatan: Nama Ekstrakurikuler sudah terdaftar, silakan gunakan nama lain.";

        if ($this->request->getPost('simpan') !== null) {

            $nama_ekstra = trim($this->request->getPost('nama_ekstra') ?? '');
            $nip_pembina = trim($this->request->getPost('nip_pembina') ?? '');

            if ($nama_ekstra === '') {
                notifHalaman('warning', 'Nama Kosong', 'Nama ekstrakurikuler wajib diisi.', '__kembali');
            }
            if ($nip_pembina === '') {
                notifHalaman('warning', 'Pembina Belum Dipilih', 'Silakan pilih Pembina terlebih dahulu!', '__kembali');
            }
            $kode_ekstra = $this->kodeEkstraBerikutnya($db); // dihitung ulang di server

            $this->jalankanQuery(
                $db,
                "INSERT INTO ekstra(id_ekstra, nama_ekstra, nip_pembina) VALUES (?, ?, ?)",
                "sss",
                [$kode_ekstra, $nama_ekstra, $nip_pembina],
                "Data berhasil ditambahkan",
                $pesanEkstraSama,
                site_url('admin_pembina/data_ekstra')
            );
        }

        if ($this->request->getPost('ubah') !== null) {

            $kode_ekstra = $this->request->getPost('kode_ekstra') ?? '';
            $nama_ekstra = trim($this->request->getPost('nama_ekstra') ?? '');
            $nip_pembina = trim($this->request->getPost('nip_pembina') ?? '');

            if ($nama_ekstra === '') {
                notifHalaman('warning', 'Nama Kosong', 'Nama ekstrakurikuler wajib diisi.', '__kembali');
            }
            if ($nip_pembina === '') {
                notifHalaman('warning', 'Pembina Belum Dipilih', 'Silakan pilih Pembina terlebih dahulu!', '__kembali');
            }

            // (versi lama menjalankan UPDATE dua kali; yang pertama tanpa try/catch sehingga nama kembar
            //  membuat halaman error fatal. Sekarang hanya satu kali, lewat jalankanQuery.)
            $this->jalankanQuery(
                $db,
                "UPDATE ekstra SET nama_ekstra = ?, nip_pembina = ? WHERE id_ekstra = ?",
                "sss",
                [$nama_ekstra, $nip_pembina, $kode_ekstra],
                "Data berhasil diubah",
                $pesanEkstraSama,
                site_url('admin_pembina/data_ekstra')
            );
        }

        if ($this->request->getPost('hapus') !== null) {

            $kode_ekstra = $this->request->getPost('kode_ekstra') ?? '';

            $this->jalankanQuery(
                $db,
                "DELETE FROM ekstra WHERE id_ekstra = ?",
                "s",
                [$kode_ekstra],
                "Data berhasil dihapus",
                "Peringatan: Data tidak bisa dihapus karena masih digunakan di data lain.",
                site_url('admin_pembina/data_ekstra')
            );
        }
        // ======================
        // DATA TABEL (pencarian + pagination)
        // ======================
        $batas = 10;
        $cari = trim((string) ($this->request->getGet('cari') ?? ''));
        $where = '';
        $tipe = '';
        $param = [];
        if ($cari !== '') {
            $where = " WHERE e.id_ekstra LIKE ? OR e.nama_ekstra LIKE ? OR p.nama_pembina LIKE ?";
            $tipe = 'sss';
            $param = [likeMengandung($cari), likeMengandung($cari), likeMengandung($cari)];
        }
        $dariEkstra = " FROM ekstra e LEFT JOIN pembina p ON e.nip_pembina = p.nip";
        $totalSemua = queryHitung($db, "SELECT COUNT(*) AS n FROM ekstra");
        $totalData = queryHitung($db, "SELECT COUNT(*) AS n" . $dariEkstra . $where, $tipe, $param);
        $totalHalaman = max(1, (int) ceil($totalData / $batas));
        $halaman = min(max(1, (int) ($this->request->getGet('halaman') ?? 1)), $totalHalaman);
        $mulai = ($halaman - 1) * $batas;
        $baris = queryBaris(
            $db,
            "SELECT e.id_ekstra, e.nama_ekstra, e.nip_pembina, p.nama_pembina,
                    (SELECT COUNT(*) FROM ekstrasiswa s WHERE s.id_ekstra = e.id_ekstra AND s.status = 'aktif') AS siswa_aktif"
            . $dariEkstra . $where . " ORDER BY e.id_ekstra ASC LIMIT " . (int) $batas . " OFFSET " . (int) $mulai,
            $tipe,
            $param
        );
        $infoData = $totalData > 0
            ? 'Menampilkan ' . ($mulai + 1) . '–' . ($mulai + count($baris)) . ' dari ' . $totalData . ' data'
            : 'Tidak ada data';

        return view('admin_pembina/data_ekstra', compact('baris', 'cari', 'halaman', 'id_ekstra', 'infoData', 'mulai', 'role', 'totalData', 'totalHalaman', 'totalSemua'));
    }

    // AUTO ID: kode terbesar + 1 (urutan angka, bukan urutan huruf, jadi tetap benar setelah KDE999)
    private function kodeEkstraBerikutnya($db)
    {
        $res = $db->query("SELECT COALESCE(MAX(CAST(SUBSTRING(id_ekstra, 4) AS UNSIGNED)), 0) + 1 AS berikut FROM ekstra WHERE id_ekstra REGEXP '^KDE[0-9]+$'");
        return "KDE" . str_pad((string) (int) $res->getRowArray()['berikut'], 3, "0", STR_PAD_LEFT);
    }

    private function jalankanQuery($db, $sql, $tipe, array $param, $pesanSukses, $pesanGagalUnique, $redirect)
    {
        try {
            $db->query($sql, $param);

            notifAntri('success', 'Berhasil', $pesanSukses, $redirect);

        } catch (DatabaseException $e) {

            $kode = (int) $e->getCode();
            if ($kode === 1062) {
                $pesan = $pesanGagalUnique;
            } elseif ($kode === 1451) { // masih dipakai tabel lain (foreign key)
                $pesan = "Data tidak bisa dihapus karena masih digunakan di data lain.";
            } else {
                $pesan = "Terjadi kesalahan penginputan, tolong cek kembali data yang diinputkan.";
            }

            log_message('error', "Query gagal: " . $e->getMessage());

            notifAntri('warning', 'Peringatan', preg_replace('/^Peringatan:\s*/u', '', $pesan), $redirect);
        }
    }
}
