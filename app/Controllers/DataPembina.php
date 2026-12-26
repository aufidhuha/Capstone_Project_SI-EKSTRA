<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class DataPembina extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $role = session()->get('role');

        $pesanNipSama = "Peringatan: Nomor identitas sudah terdaftar, silakan gunakan nomor lain.";

        if ($this->request->getPost('simpan') !== null) {

            $nip = trim($this->request->getPost('nip_pembina') ?? '');
            $nama = trim($this->request->getPost('nama_pembina') ?? '');
            if ($nip === '' || $nama === '') {
                notifHalaman('warning', 'Data Belum Lengkap', 'Nomor identitas dan nama pembina wajib diisi.', '__kembali');
            }

            $this->jalankanQuery(
                $db,
                "INSERT INTO pembina(nip, nama_pembina) VALUES (?, ?)",
                "ss",
                [$nip, $nama],
                "Data berhasil ditambahkan",
                $pesanNipSama,
                site_url('admin_pembina/data_pembina')
            );
        }

        if ($this->request->getPost('ubah') !== null) {

            $nip = trim($this->request->getPost('nip_pembina') ?? '');
            $nama = trim($this->request->getPost('nama_pembina') ?? '');
            if ($nip === '' || $nama === '') {
                notifHalaman('warning', 'Data Belum Lengkap', 'Nomor identitas dan nama pembina wajib diisi.', '__kembali');
            }

            // Hanya nama yang diubah, nomor identitas tetap
            $this->jalankanQuery(
                $db,
                "UPDATE pembina SET nama_pembina = ? WHERE nip = ?",
                "ss",
                [$nama, $nip],
                "Data berhasil diubah",
                $pesanNipSama,
                site_url('admin_pembina/data_pembina')
            );
        }

        if ($this->request->getPost('hapus') !== null) {

            $nip = $this->request->getPost('nip_pembina') ?? '';

            $this->jalankanQuery(
                $db,
                "DELETE FROM pembina WHERE nip = ?",
                "s",
                [$nip],
                "Data berhasil dihapus",
                "Peringatan: Data tidak bisa dihapus karena masih digunakan di data lain.",
                site_url('admin_pembina/data_pembina')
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
            $where = " WHERE p.nip LIKE ? OR p.nama_pembina LIKE ?";
            $tipe = 'ss';
            $param = [likeMengandung($cari), likeMengandung($cari)];
        }
        $totalSemua = queryHitung($db, "SELECT COUNT(*) AS n FROM pembina");
        $totalData = queryHitung($db, "SELECT COUNT(*) AS n FROM pembina p" . $where, $tipe, $param);
        $totalHalaman = max(1, (int) ceil($totalData / $batas));
        $halaman = min(max(1, (int) ($this->request->getGet('halaman') ?? 1)), $totalHalaman);
        $mulai = ($halaman - 1) * $batas;
        $baris = queryBaris(
            $db,
            "SELECT p.nip, p.nama_pembina,
                    (SELECT GROUP_CONCAT(e.nama_ekstra ORDER BY e.nama_ekstra SEPARATOR '||') FROM ekstra e WHERE e.nip_pembina = p.nip) AS daftar_ekstra
             FROM pembina p" . $where . " ORDER BY p.nip ASC LIMIT " . (int) $batas . " OFFSET " . (int) $mulai,
            $tipe,
            $param
        );
        $infoData = $totalData > 0
            ? 'Menampilkan ' . ($mulai + 1) . '–' . ($mulai + count($baris)) . ' dari ' . $totalData . ' data'
            : 'Tidak ada data';

        return view('admin_pembina/data_pembina', compact('baris', 'cari', 'halaman', 'infoData', 'mulai', 'role', 'totalData', 'totalHalaman', 'totalSemua'));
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