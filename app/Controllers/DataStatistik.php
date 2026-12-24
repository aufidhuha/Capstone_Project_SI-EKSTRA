<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class DataStatistik extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $role = session()->get('role');



        $semuaTahun = ambilSemuaTahun($db);
        $tahun = pilihTahun($semuaTahun, $this->request->getGet('id_tahun') ?? '');

        $semuaStatistik = $tahun ? ambilStatistikTahun($db, (int) $tahun['id_tahun'], $tahun['status'] === 'aktif') : [];

        // diagram, tabel, dan daftar HP memuat SEMUA ekstrakurikuler (urut peserta terbanyak)
        $dataStatistik = $semuaStatistik;
        $labelEkstra = array_column($dataStatistik, 'nama_ekstra');
        $jumlahSiswa = array_map('intval', array_column($dataStatistik, 'jumlah'));
        $jmlEkstra = count($dataStatistik);
        $maksSiswa = max(1, $jmlEkstra ? max($jumlahSiswa) : 1);
        $tinggiChart = max(240, $jmlEkstra * 36 + 50); // tiap batang diberi ruang tetap

        $totSiswa = array_sum(array_column($semuaStatistik, 'jumlah'));
        $totPertemuan = array_sum(array_column($semuaStatistik, 'pertemuan'));
        $totHadir = array_sum(array_column($semuaStatistik, 'hadir'));
        $totIzin = array_sum(array_column($semuaStatistik, 'izin'));
        $totAlpha = array_sum(array_column($semuaStatistik, 'alpha'));
        $totCatatan = $totHadir + $totIzin + $totAlpha;
        $persenHadir = $totCatatan > 0 ? round($totHadir / $totCatatan * 100, 1) : 0;

        return view('admin_pembina/data_statistik', compact('dataStatistik', 'jmlEkstra', 'jumlahSiswa', 'labelEkstra', 'maksSiswa', 'persenHadir', 'role', 'semuaTahun', 'tahun', 'tinggiChart', 'totAlpha', 'totHadir', 'totIzin', 'totPertemuan'));
    }
}
