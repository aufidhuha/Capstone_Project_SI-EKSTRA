<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;
use Dompdf\Dompdf;
use Dompdf\Options;

class CetakAbsensiManual extends BaseController
{
    public function index()
    {
        $db = $this->db;

        // Lembar absensi MANUAL (kosong) untuk dicetak.
        // Dipakai saat pembina berhalangan hadir: lembar diberikan ke petugas pengganti / ketua kelas,
        // diisi tangan, lalu datanya bisa dimasukkan ke sistem lewat menu Absensi.


        date_default_timezone_set('Asia/Jakarta');




        /* ---------- identitas sekolah (kop) ---------- */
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
        $logoSekolah = $this->logoKeBase64Manual($logoPath);

        /* ---------- pembina & ekstrakurikuler ---------- */
        $idEkstra = session()->get('id_ekstra') ?? '';
        $username = session()->get('username') ?? '';

        
        
        
        $namaPembina = $db->query("SELECT pengguna FROM user WHERE username = ?", [$username])->getRowArray()['pengguna'] ?? 'Pembina';
        

        
        
        
        $namaEkstra = $db->query("SELECT nama_ekstra FROM ekstra WHERE id_ekstra = ?", [$idEkstra])->getRowArray()['nama_ekstra'] ?? '';
        

        /* ---------- parameter ---------- */
        $semuaTahun = ambilSemuaTahun($db);
        $tahun = pilihTahun($semuaTahun, $this->request->getGet('id_tahun') ?? '');
        if (!$tahun) {
            return $this->response->setBody("Tahun ajaran belum diatur oleh admin.");
        }
        $idTahun = (int) $tahun['id_tahun'];

        $kelas = trim($this->request->getGet('kelas') ?? '');
        $jmlKolom = (int) ($this->request->getGet('kolom') ?? 5);
        $jmlKolom = max(1, min(20, $jmlKolom));      // 1 - 20 kolom pertemuan

        // nomor pertemuan awal: default = pertemuan berikutnya pada tahun ajaran ini
        
        
        
        $sudahAda = (int) $db->query("SELECT COUNT(*) AS n FROM pertemuan WHERE id_ekstra = ? AND id_tahun = ?", [$idEkstra, $idTahun])->getRowArray()['n'];
        

        $noAwal = $this->request->getGet('mulai') !== null && (int) $this->request->getGet('mulai') > 0 ? (int) $this->request->getGet('mulai') : $sudahAda + 1;

        /* ---------- siswa aktif ---------- */
        $sql = "SELECT s.id_ekstrasiswa, s.nama_siswa, k.nama_kelas
                FROM ekstrasiswa s LEFT JOIN kelas k ON s.id_kelas = k.id_kelas
                WHERE s.id_ekstra = ? AND s.status = 'aktif'";
        $types = "s";
        $params = [$idEkstra];
        if ($kelas !== '') {
            $sql .= " AND k.nama_kelas = ?";
            $types .= "s";
            $params[] = $kelas;
        }
        $sql .= " ORDER BY k.nama_kelas ASC, s.nama_siswa ASC, s.id_ekstrasiswa ASC";
        
        
        
        $siswa = $db->query($sql, $params)->getResultArray();
        

        if (empty($siswa)) {
            return $this->response->setBody("Tidak ada siswa aktif untuk dicetak.");
        }

        /* ---------- ukuran & lebar kolom ---------- */
        $landscape = $jmlKolom > 6;
        $paper = ($jmlKolom > 14) ? 'A3' : 'A4';
        if ($paper === 'A4') {
            $lebar = $landscape ? 277 : 190;
        } else {
            $lebar = $landscape ? 400 : 277;
        }
        $wNo = 8;
        $wKelas = 20;
        $wNama = $landscape ? 55 : 52;
        $wP = max(9, floor((($lebar - $wNo - $wNama - $wKelas) / $jmlKolom) * 10) / 10);
        $wNama = $lebar - $wNo - $wKelas - ($wP * $jmlKolom);   // sisa pembulatan masuk ke kolom nama


        $tanggalCetak = formatTanggalIndo(date('Y-m-d'));

        $html = view('siswa/cetak_absensi_manual', compact('alamatLengkap', 'jmlKolom', 'kelas', 'kontakSekolah', 'lebar', 'logoSekolah', 'namaEkstra', 'namaPembina', 'namaSekolah', 'noAwal', 'siswa', 'tahun', 'tanggalCetak', 'wKelas', 'wNama', 'wNo', 'wP'));

        $options = new Options();
        $options->set('isRemoteEnabled', false); // logo sudah di-embed (data URI)
        $options->set('isPhpEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper($paper, $landscape ? 'landscape' : 'portrait');
        $dompdf->render();

        $namaFile = 'absensi_manual_' . preg_replace('/[^A-Za-z0-9]+/', '_', $namaEkstra) . '_' . date('Ymd_His') . '.pdf';

        return $this->response
            ->setStatusCode(200)
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $namaFile . '"')
            ->setBody($dompdf->output());

    }


    private function logoKeBase64Manual($path)
    {
        if (empty($path) || !file_exists($path)) {
            return '';
        }
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : $ext;
        $data = file_get_contents($path);
        return $data === false ? '' : 'data:image/' . $mime . ';base64,' . base64_encode($data);
    }

}
