<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;
use Dompdf\Dompdf;
use Dompdf\Options;

class CetakStatistik extends BaseController
{
    public function index()
    {
        $db = $this->db;

        date_default_timezone_set('Asia/Jakarta');



        $qSekolah = $db->query("SELECT nama_sekolah, alamat, kodepos, telepon, email, logo FROM biosekolah LIMIT 1");
        $dataSekolah = $qSekolah->getRowArray();

        $namaSekolah = $dataSekolah['nama_sekolah'] ?? 'Nama Sekolah Belum Diatur';
        $alamatLengkap = trim($dataSekolah['alamat'] ?? '');

        $kontak = [];
        if (!empty($dataSekolah['kodepos'])) {
            $kontak[] = 'Kode Pos ' . $dataSekolah['kodepos'];
        }
        if (!empty($dataSekolah['telepon'])) {
            $kontak[] = 'Telp. ' . $dataSekolah['telepon'];
        }
        if (!empty($dataSekolah['email'])) {
            $kontak[] = 'Email: ' . $dataSekolah['email'];
        }
        $kontakSekolah = implode(' | ', $kontak);



        $logoPath = !empty($dataSekolah['logo']) ? FCPATH . 'img/' . basename($dataSekolah['logo']) : '';
        $logoSekolah = $this->logoKeBase64($logoPath);


        // identitas pencetak: dari sesi (sudah dicocokkan dengan tabel user oleh AuthFilter)
        $namaPengguna = session()->get('pengguna') ?? ucfirst(session()->get('role'));
        $roleUser = session()->get('role');
        $namaEkstraUser = '';


        $semuaTahun = ambilSemuaTahun($db);
        $tahun = pilihTahun($semuaTahun, $this->request->getGet('id_tahun') ?? '');

        if (!$tahun) {
            return $this->response->setBody("Tahun ajaran belum diatur.");
        }

        $dataStatistik = ambilStatistikTahun($db, (int) $tahun['id_tahun'], $tahun['status'] === 'aktif');

        $totalSiswaAktif = array_sum(array_column($dataStatistik, 'jumlah'));
        $totPertemuan = array_sum(array_column($dataStatistik, 'pertemuan'));
        $totHadir = array_sum(array_column($dataStatistik, 'hadir'));
        $totIzin = array_sum(array_column($dataStatistik, 'izin'));
        $totAlpha = array_sum(array_column($dataStatistik, 'alpha'));

        $totalEkstra = count($dataStatistik);
        $judulLaporan = "Statistik Peserta Ekstrakurikuler";

        $html = view('admin_pembina/cetak_statistik', compact('alamatLengkap', 'dataStatistik', 'judulLaporan', 'kontakSekolah', 'logoSekolah', 'namaEkstraUser', 'namaPengguna', 'namaSekolah', 'roleUser', 'tahun', 'totPertemuan', 'totalEkstra', 'totalSiswaAktif'));

        $options = new Options();
        $options->set('isRemoteEnabled', false); // logo sudah di-embed (data URI); tidak perlu mengambil URL luar
        $options->set('isPhpEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $namaFile = 'statistik_ekstrakurikuler_' . preg_replace('/[^A-Za-z0-9]+/', '_', $tahun['nama_tahun']) . '_' . date('Ymd_His') . '.pdf';

        return $this->response
            ->setStatusCode(200)
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $namaFile . '"')
            ->setBody($dompdf->output());

    }

    private function logoKeBase64($path)
    {
        if (empty($path) || !file_exists($path)) {
            return '';
        }
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : $ext; 
        $data = file_get_contents($path);
        if ($data === false) {
            return '';
        }
        return 'data:image/' . $mime . ';base64,' . base64_encode($data);
    }
}
