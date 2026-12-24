<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class DataKelas extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $role = session()->get('role');



        $id_kelas = $this->kodeKelasBerikutnya($db);


        $pesanKelasSama = "Peringatan: Nama kelas sudah terdaftar, silakan gunakan nama lain.";

        if ($this->request->getPost('simpan') !== null) {

            $nama = trim($this->request->getPost('nama_kelas') ?? '');
            if ($nama === '') {
                notifHalaman('warning', 'Nama Kelas Kosong', 'Nama kelas wajib diisi.', '__kembali');
            }
            $id = $this->kodeKelasBerikutnya($db); // dihitung ulang di server, tidak percaya kiriman browser

            $this->jalankanQuery(
                $db,
                "INSERT INTO kelas(id_kelas, nama_kelas) VALUES(?, ?)",
                "ss",
                [$id, $nama],
                "Data berhasil ditambahkan",
                $pesanKelasSama,
                site_url('admin_pembina/data_kelas')
            );
        }

        if ($this->request->getPost('ubah') !== null) {

            $id = $this->request->getPost('id_kelas') ?? '';
            $nama = trim($this->request->getPost('nama_kelas') ?? '');
            if ($nama === '') {
                notifHalaman('warning', 'Nama Kelas Kosong', 'Nama kelas wajib diisi.', '__kembali');
            }

            $this->jalankanQuery(
                $db,
                "UPDATE kelas SET nama_kelas = ? WHERE id_kelas = ?",
                "ss",
                [$nama, $id],
                "Data berhasil diubah",
                $pesanKelasSama,
                site_url('admin_pembina/data_kelas')
            );
        }

        if ($this->request->getPost('hapus') !== null) {
            $id = $this->request->getPost('id_kelas') ?? '';

            $this->jalankanQuery(
                $db,
                "DELETE FROM kelas WHERE id_kelas = ?",
                "s",
                [$id],
                "Data berhasil dihapus",
                "Peringatan: Data tidak bisa dihapus karena masih digunakan di data lain.",
                site_url('admin_pembina/data_kelas')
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
            $where = " WHERE id_kelas LIKE ? OR nama_kelas LIKE ?";
            $tipe = 'ss';
            $param = [likeMengandung($cari), likeMengandung($cari)];
        }
        $totalSemua = queryHitung($db, "SELECT COUNT(*) AS n FROM kelas");
        $totalData = queryHitung($db, "SELECT COUNT(*) AS n FROM kelas" . $where, $tipe, $param);
        $totalHalaman = max(1, (int) ceil($totalData / $batas));
        $halaman = min(max(1, (int) ($this->request->getGet('halaman') ?? 1)), $totalHalaman);
        $mulai = ($halaman - 1) * $batas;
        $baris = queryBaris($db, "SELECT id_kelas, nama_kelas FROM kelas" . $where . " ORDER BY id_kelas ASC LIMIT " . (int) $batas . " OFFSET " . (int) $mulai, $tipe, $param);
        $infoData = $totalData > 0
            ? 'Menampilkan ' . ($mulai + 1) . '–' . ($mulai + count($baris)) . ' dari ' . $totalData . ' data'
            : 'Tidak ada data';

        return view('admin_pembina/data_kelas', compact('baris', 'cari', 'halaman', 'id_kelas', 'infoData', 'mulai', 'role', 'totalData', 'totalHalaman', 'totalSemua'));
    }

    // AUTO ID: kode terbesar + 1 (urutan angka, bukan urutan huruf, jadi tetap benar setelah KDK999)
    private function kodeKelasBerikutnya($db)
    {
        $res = $db->query("SELECT COALESCE(MAX(CAST(SUBSTRING(id_kelas, 4) AS UNSIGNED)), 0) + 1 AS berikut FROM kelas WHERE id_kelas REGEXP '^KDK[0-9]+$'");
        return "KDK" . str_pad((string) (int) $res->getRowArray()['berikut'], 3, "0", STR_PAD_LEFT);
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
