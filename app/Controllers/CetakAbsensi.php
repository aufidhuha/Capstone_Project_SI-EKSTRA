<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;
use Dompdf\Dompdf;
use Dompdf\Options;

class CetakAbsensi extends BaseController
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

        // identitas dari sesi (sudah dicocokkan dengan tabel user oleh AuthFilter)
        $namaPengguna = session()->get('pengguna') ?? 'Pembina';
        $idEkstra = session()->get('id_ekstra') ?? '';

        
        
        
        $namaEkstra = $db->query("SELECT nama_ekstra FROM ekstra WHERE id_ekstra = ?", [$idEkstra])->getRowArray()['nama_ekstra'] ?? '';
        


        $kelas = $this->request->getGet('kelas') !== null ? trim($this->request->getGet('kelas')) : '';

        $semuaTahun = ambilSemuaTahun($db);
        $tahun = pilihTahun($semuaTahun, $this->request->getGet('id_tahun') ?? '');

        if (!$tahun) {
            return $this->response->setBody("Tahun ajaran belum diatur oleh admin.");
        }

        $laporan = ambilLaporan($db, $idEkstra, (int) $tahun['id_tahun'], $kelas);
        $pertemuan = $laporan['pertemuan'];
        $siswa = $laporan['siswa'];
        $jml = count($pertemuan);

        if ($jml === 0) {
            return $this->response->setBody("Belum ada pertemuan yang diabsen pada tahun ajaran " . htmlspecialchars($tahun['nama_tahun']) . ".");
        }

        $tanggalTampil = date('d-m-Y');

        // ukuran kertas menyesuaikan jumlah pertemuan agar kolom tetap terbaca
        $paper = ($jml > 20) ? 'A3' : 'A4';
        $lebarHalaman = ($paper === 'A3') ? 400 : 277; // mm, sudah dikurangi margin 10mm kiri-kanan
        $wNo = 8;
        $wNama = ($paper === 'A3') ? 60 : 52;
        $wKelas = 24;
        $wTot = 9;
        $wP = max(5, floor((($lebarHalaman - $wNo - $wNama - $wKelas - 3 * $wTot) / $jml) * 10) / 10);
        $wNama = $lebarHalaman - $wNo - $wKelas - 3 * $wTot - ($wP * $jml); // sisa pembulatan masuk ke kolom nama
        if ($wNama < 40) {
            $wNama = 40;
        }


        // tampilan susunan pdf

        $html = view('siswa/cetak_absensi', compact('lebarHalaman', 'alamatLengkap', 'jml', 'kelas', 'kontakSekolah', 'logoSekolah', 'namaEkstra', 'namaPengguna', 'namaSekolah', 'pertemuan', 'siswa', 'tahun', 'tanggalTampil', 'wKelas', 'wNama', 'wNo', 'wP', 'wTot'));

        $options = new Options();
        $options->set('isRemoteEnabled', false); // logo sudah di-embed (data URI)
        $options->set('isPhpEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper($paper, 'landscape');
        $dompdf->render();

        $namaFile = 'laporan_kehadiran_' . preg_replace('/[^A-Za-z0-9]+/', '_', $namaEkstra) . '_' . date('Ymd_His') . '.pdf';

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
