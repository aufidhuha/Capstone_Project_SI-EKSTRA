<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;
use Dompdf\Dompdf;
use Dompdf\Options;

class CetakPdf extends BaseController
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


        // Gunakan __DIR__ supaya path selalu absolut, tidak tergantung dari mana script dipanggil
        $logoPath = !empty($dataSekolah['logo']) ? FCPATH . 'img/' . basename($dataSekolah['logo']) : '';
        $logoSekolah = $this->logoKeBase64($logoPath);

        // identitas pencetak: dari sesi (sudah dicocokkan dengan tabel user oleh AuthFilter)
        $namaPengguna = session()->get('pengguna') ?? ucfirst(session()->get('role'));
        $roleUser = session()->get('role');
        $idEkstraPembina = session()->get('id_ekstra') ?? '';

        $namaEkstraUser = '';
        if ($roleUser == 'pembina' && !empty($idEkstraPembina)) {
            
            
            
            $namaEkstraUser = $db->query("SELECT nama_ekstra FROM ekstra WHERE id_ekstra = ?", [$idEkstraPembina])->getRowArray()['nama_ekstra'] ?? '';
            
        }

        // Tentukan mode dan filter sesuai role
        $mode = $this->request->getGet('mode') !== null && $this->request->getGet('mode') === 'nonaktif' ? 'nonaktif' : 'aktif';
        $nama = $this->request->getGet('nama') !== null ? trim($this->request->getGet('nama')) : '';
        $status = $this->request->getGet('status') !== null ? trim($this->request->getGet('status')) : '';
        $ekstra = $this->request->getGet('ekstra') !== null ? trim($this->request->getGet('ekstra')) : '';
        $kelas = $this->request->getGet('kelas') !== null ? trim($this->request->getGet('kelas')) : '';

        $sql = "SELECT
                    ekstrasiswa.id_ekstrasiswa,
                    ekstrasiswa.nama_siswa,
                    ekstrasiswa.jk,
                    kelas.nama_kelas,
                    ekstra.nama_ekstra,
                    ekstrasiswa.status
                FROM ekstrasiswa LEFT JOIN kelas ON ekstrasiswa.id_kelas = kelas.id_kelas JOIN ekstra ON ekstrasiswa.id_ekstra = ekstra.id_ekstra WHERE 1=1";
        $tipe = '';
        $param = [];

        if ($mode === 'aktif') {
            $sql .= " AND ekstrasiswa.status = 'aktif'";
            $judulLaporan = "Data Siswa Aktif Ekstrakurikuler";
        } else {
            $sql .= " AND (ekstrasiswa.status = 'tidak aktif' OR ekstrasiswa.status = 'purna')";
            $judulLaporan = "Data Siswa Tidak Aktif / Purna Ekstrakurikuler";
            if ($status === 'tidak aktif' || $status === 'purna') { // daftar putih
                $sql .= " AND ekstrasiswa.status = ?";
                $tipe .= 's';
                $param[] = $status;
            }
        }

        if ($nama !== '') {
            [$sqlNama, $tipeNama, $paramNama] = kondisiNama('ekstrasiswa.nama_siswa', $nama);
            $sql .= $sqlNama;
            $tipe .= $tipeNama;
            $param = array_merge($param, $paramNama);
        }

        // filter kelas (sebelumnya dikirim oleh halaman Siswa Aktif tetapi tidak pernah dipakai, sehingga PDF selalu mencetak semua kelas)
        if ($kelas !== '') {
            $sql .= " AND kelas.nama_kelas = ?";
            $tipe .= 's';
            $param[] = $kelas;
        }

        if ($roleUser === 'pembina') {
            $sql .= " AND ekstrasiswa.id_ekstra = ?";
            $tipe .= 's';
            $param[] = $idEkstraPembina;
        } elseif ($ekstra !== '') {
            $sql .= " AND ekstra.nama_ekstra = ?";
            $tipe .= 's';
            $param[] = $ekstra;
        }

        $sql .= " ORDER BY ekstrasiswa.id_ekstrasiswa ASC";

        $data = $db->query($sql, $param ?: null)->getResultArray();

        // tampilan susunan pdf

        $html = view('siswa/cetak_pdf', compact('alamatLengkap', 'data', 'ekstra', 'judulLaporan', 'kontakSekolah', 'logoSekolah', 'nama', 'namaEkstraUser', 'namaPengguna', 'namaSekolah', 'roleUser', 'status'));

        $options = new Options();
        $options->set('isRemoteEnabled', false); // logo sudah di-embed (data URI)
        $options->set('isPhpEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $namaFile = ($mode === 'aktif' ? 'siswa_aktif' : 'siswa_nonaktif') . '_' . date('Ymd_His') . '.pdf';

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
        $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : $ext; // png, jpeg, gif, webp dll
        $data = file_get_contents($path);
        if ($data === false) {
            return '';
        }
        return 'data:image/' . $mime . ';base64,' . base64_encode($data);
    }
}
