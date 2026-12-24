<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class LaporanAbsensi extends BaseController
{
    public function index()
    {
        $db = $this->db;

        date_default_timezone_set('Asia/Jakarta');


        $role = session()->get('role');
        $idEkstra = session()->get('id_ekstra') ?? '';


        
        
        
        $namaEkstra = $db->query("SELECT nama_ekstra FROM ekstra WHERE id_ekstra = ?", [$idEkstra])->getRowArray()['nama_ekstra'] ?? '-';
        

        $semuaTahun = ambilSemuaTahun($db);
        $tahun = pilihTahun($semuaTahun, $this->request->getGet('id_tahun') ?? '');
        $kelas = trim($this->request->getGet('kelas') ?? '');

        $laporan = ['pertemuan' => [], 'siswa' => []];
        $daftarKelas = [];

        if ($tahun) {
            $idTahun = (int) $tahun['id_tahun'];
            $semua = ambilLaporan($db, $idEkstra, $idTahun, '');
            foreach ($semua['siswa'] as $s) {
                if (!empty($s['nama_kelas'])) {
                    $daftarKelas[$s['nama_kelas']] = true;
                }
            }
            ksort($daftarKelas);
            $laporan = ($kelas === '') ? $semua : ambilLaporan($db, $idEkstra, $idTahun, $kelas);
        }

        $pertemuan = $laporan['pertemuan'];
        $siswa = $laporan['siswa'];
        $jmlPertemuan = count($pertemuan);

        // Pagination kolom pertemuan: 5 pertemuan per halaman (jumlah H/I/A tetap total seluruh pertemuan)
        $perHalaman = 5;
        $totalHalaman = max(1, (int) ceil($jmlPertemuan / $perHalaman));
        $halaman = $this->request->getGet('hal') !== null ? max(1, (int) $this->request->getGet('hal')) : 1;
        $halaman = min($halaman, $totalHalaman);
        $mulaiP = ($halaman - 1) * $perHalaman;
        $pertemuanTampil = array_slice($pertemuan, $mulaiP, $perHalaman);
        $jmlTampil = count($pertemuanTampil);

        $totH = $totI = $totA = 0;
        foreach ($siswa as $s) {
            $totH += $s['hadir'];
            $totI += $s['izin'];
            $totA += $s['alpha'];
        }

        return view('siswa/laporan_absensi', compact('daftarKelas', 'halaman', 'jmlPertemuan', 'jmlTampil', 'kelas', 'mulaiP', 'namaEkstra', 'pertemuanTampil', 'role', 's', 'semuaTahun', 'siswa', 'tahun', 'totA', 'totH', 'totI', 'totalHalaman'));
    }

}
