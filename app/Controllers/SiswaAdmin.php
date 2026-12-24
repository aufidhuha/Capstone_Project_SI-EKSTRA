<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class SiswaAdmin extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $role = session()->get('role');






        // ======================
        // DATA TABEL (filter + pagination)
        // ======================
        $batas = 10;
        $nama = $this->request->getGet('nama') !== null ? trim((string) $this->request->getGet('nama')) : '';
        $ekstra = $this->request->getGet('ekstra') !== null ? trim((string) $this->request->getGet('ekstra')) : '';
        $totalSemua = $this->getTotalSiswa($db, '', '');
        $totalData = $this->getTotalSiswa($db, $nama, $ekstra);
        $totalHalaman = max(1, (int) ceil($totalData / $batas));
        $halaman = min(max(1, (int) ($this->request->getGet('halaman') ?? 1)), $totalHalaman);
        $mulai = ($halaman - 1) * $batas;
        $baris = $this->getDataSiswa($db, $nama, $ekstra, $mulai, $batas)->getResultArray();
        $daftarEkstra = queryBaris($db, "SELECT nama_ekstra FROM ekstra ORDER BY nama_ekstra ASC");
        $filterAktif = ($nama !== '' || $ekstra !== '');
        $infoData = $totalData > 0
            ? 'Menampilkan ' . ($mulai + 1) . '–' . ($mulai + count($baris)) . ' dari ' . $totalData . ' siswa'
            : 'Tidak ada data';
        $urlPdf = site_url('siswa/cetak_pdf') . '?mode=aktif&nama=' . urlencode($nama) . '&ekstra=' . urlencode($ekstra);

        return view('siswa/siswa_admin', compact('baris', 'daftarEkstra', 'ekstra', 'filterAktif', 'halaman', 'infoData', 'mulai', 'nama', 'role', 'totalData', 'totalHalaman', 'totalSemua', 'urlPdf'));
    }

    // Bangun bagian WHERE + parameter pencarian (prepared statement)
    private function kondisiSiswa($nama, $ekstra)
    {
        $where = " WHERE ekstrasiswa.status = 'aktif'";
        $tipe = '';
        $param = [];
        if ($nama !== '') {
            [$sqlNama, $tipeNama, $paramNama] = kondisiNama('ekstrasiswa.nama_siswa', $nama);
            $where .= $sqlNama;
            $tipe .= $tipeNama;
            $param = array_merge($param, $paramNama);
        }
        if ($ekstra !== '') {
            $where .= " AND ekstra.nama_ekstra = ?";
            $tipe .= 's';
            $param[] = $ekstra;
        }
        return [$where, $tipe, $param];
    }

    private function jalankanSiswa($db, $sql, $tipe, $param)
    {
        
        if ($param) {
            
        }
        
        $hasil = $db->query($sql, $param);
        
        return $hasil;
    }

    private function getDataSiswa($db, $nama = '', $ekstra = '', $mulai = 0, $batas = 10)
    {
        [$where, $tipe, $param] = $this->kondisiSiswa($nama, $ekstra);
        $sql = "SELECT
                    ekstrasiswa.id_ekstrasiswa,
                    ekstrasiswa.nama_siswa,
                    ekstrasiswa.jk,
                    kelas.nama_kelas,
                    ekstra.nama_ekstra,
                    ekstrasiswa.status
                FROM ekstrasiswa LEFT JOIN kelas ON ekstrasiswa.id_kelas = kelas.id_kelas JOIN ekstra ON ekstrasiswa.id_ekstra = ekstra.id_ekstra"
            . $where . " ORDER BY ekstrasiswa.id_ekstrasiswa ASC LIMIT " . (int) $mulai . ", " . (int) $batas;
        return $this->jalankanSiswa($db, $sql, $tipe, $param);
    }

    private function getTotalSiswa($db, $nama = '', $ekstra = '')
    {
        [$where, $tipe, $param] = $this->kondisiSiswa($nama, $ekstra);
        $sql = "SELECT COUNT(*) AS n FROM ekstrasiswa LEFT JOIN kelas ON ekstrasiswa.id_kelas = kelas.id_kelas JOIN ekstra ON ekstrasiswa.id_ekstra = ekstra.id_ekstra" . $where;
        return (int) $this->jalankanSiswa($db, $sql, $tipe, $param)->getRowArray()['n'];
    }
}
