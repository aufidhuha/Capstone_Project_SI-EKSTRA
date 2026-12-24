<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;
use DateTime;
use Throwable;

class Absensi extends BaseController
{
    public function index()
    {
        $db = $this->db;

        date_default_timezone_set('Asia/Jakarta');


        $role = session()->get('role');
        $idEkstra = session()->get('id_ekstra') ?? '';



        
        
        
        $namaEkstra = $db->query("SELECT nama_ekstra FROM ekstra WHERE id_ekstra = ?", [$idEkstra])->getRowArray()['nama_ekstra'] ?? '-';
        

        $semuaTahun = ambilSemuaTahun($db);

        /* =========================================================
           PROSES: HAPUS PERTEMUAN
           ========================================================= */
        if ($this->request->is('post') && $this->request->getPost('hapus_pertemuan') !== null) {
            $idPertemuan = (int) ($this->request->getPost('id_pertemuan') ?? 0);
            $idTahunBack = (int) ($this->request->getPost('id_tahun') ?? 0);
            $rpBack = max(1, (int) ($this->request->getPost('rp') ?? 1)); // halaman riwayat saat tombol hapus ditekan

            $db->query("DELETE FROM pertemuan WHERE id_pertemuan = ? AND id_ekstra = ?", [$idPertemuan, $idEkstra]);
            
            
            $terhapus = $db->affectedRows();
            

            $this->flash($terhapus > 0 ? "Pertemuan beserta data absensinya berhasil dihapus." : "Pertemuan tidak ditemukan.", $terhapus > 0 ? 'success' : 'warning');
            // tetap di halaman riwayat yang sama (bila halaman itu sudah kosong, tampilan otomatis dijepit ke halaman terakhir)
            return redirect()->to(site_url('siswa/absensi') . "?id_tahun=" . $idTahunBack . ($rpBack > 1 ? "&rp=" . $rpBack : "") . "#riwayat");
        }

        /* =========================================================
           PROSES: SIMPAN ABSENSI
           ========================================================= */
        if ($this->request->is('post') && $this->request->getPost('simpan_absensi') !== null) {
            $idTahun = (int) ($this->request->getPost('id_tahun') ?? 0);
            $tanggal = trim($this->request->getPost('tanggal') ?? '');
            $topik = trim($this->request->getPost('topik') ?? '');
            $statusInput = $this->request->getPost('status') ?? [];

            $rpBack = max(1, (int) ($this->request->getPost('rp') ?? 1)); // halaman riwayat saat form dikirim
            $redirect = site_url('siswa/absensi') . "?id_tahun={$idTahun}&tanggal=" . urlencode($tanggal) . ($rpBack > 1 ? "&rp=" . $rpBack : "");

            $tahun = pilihTahun($semuaTahun, $idTahun);
            $tglObj = DateTime::createFromFormat('Y-m-d', $tanggal);

            if (!$tahun || (int) $tahun['id_tahun'] !== $idTahun) {
                $this->flash("Tahun ajaran tidak valid.", 'danger');
                return redirect()->to(site_url('siswa/absensi'));
            }
            if (!$tglObj || $tglObj->format('Y-m-d') !== $tanggal) {
                $this->flash("Format tanggal tidak valid.", 'danger');
                return redirect()->to($redirect);
            }
            if ($tanggal < $tahun['tgl_mulai'] || $tanggal > $tahun['tgl_selesai']) {
                $this->flash("Tanggal pertemuan harus berada dalam tahun ajaran {$tahun['nama_tahun']} (" . formatTanggalIndo($tahun['tgl_mulai']) . " s/d " . formatTanggalIndo($tahun['tgl_selesai']) . ").", 'danger');
                return redirect()->to($redirect);
            }
            if (empty($statusInput) || !is_array($statusInput)) {
                $this->flash("Tidak ada data siswa yang diabsen.", 'warning');
                return redirect()->to($redirect);
            }
            if (mb_strlen($topik) > 128) {
                $topik = mb_substr($topik, 0, 128);
            }

            // siswa yang sah = milik ekstrakurikuler pembina ini
            $sahSiswa = [];
            
            
            
            $res = $db->query("SELECT id_ekstrasiswa FROM ekstrasiswa WHERE id_ekstra = ?", [$idEkstra]);
            foreach ($res->getResultArray() as $r) {
                $sahSiswa[$r['id_ekstrasiswa']] = true;
            }
            

            $db->transBegin();
            try {
                // pertemuan pada tanggal ini sudah ada? -> perbarui, kalau belum -> buat baru
                
                
                
                $ada = $db->query("SELECT id_pertemuan FROM pertemuan WHERE id_ekstra = ? AND tanggal = ?", [$idEkstra, $tanggal])->getRowArray();
                

                if ($ada) {
                    $idPertemuan = (int) $ada['id_pertemuan'];
                    $db->query("UPDATE pertemuan SET id_tahun = ?, topik = ? WHERE id_pertemuan = ?", [$idTahun, $topik, $idPertemuan]);
                    
                    
                    
                    $modeBaru = false;
                } else {
                    $idPertemuan = sisipDenganIdBerikutnya($db, 'pertemuan', function ($idBaru) use ($db, $idEkstra, $idTahun, $tanggal, $topik) {
                        $db->query("INSERT INTO pertemuan (id_pertemuan, id_ekstra, id_tahun, tanggal, topik) VALUES (?, ?, ?, ?, ?)", [$idBaru, $idEkstra, $idTahun, $tanggal, $topik]);
                    });
                    $modeBaru = true;
                }

                // catatan absensi yang sudah ada pada pertemuan ini -> diperbarui; yang belum ada -> ditambah
                $sudahAda = [];
                
                
                
                $res = $db->query("SELECT id_ekstrasiswa FROM absensi WHERE id_pertemuan = ?", [$idPertemuan]);
                foreach ($res->getResultArray() as $r) {
                    $sudahAda[$r['id_ekstrasiswa']] = true;
                }
                

                $jumlah = 0;
                foreach ($statusInput as $idSiswa => $st) {
                    $idSiswa = (string) $idSiswa;
                    if (!isset($sahSiswa[$idSiswa]) || !in_array($st, ['hadir', 'izin', 'alpha'], true)) {
                        continue;
                    }
                    if (isset($sudahAda[$idSiswa])) {
                        $db->query("UPDATE absensi SET status = ? WHERE id_pertemuan = ? AND id_ekstrasiswa = ?", [$st, $idPertemuan, $idSiswa]);
                    } else {
                        sisipDenganIdBerikutnya($db, 'absensi', function ($idBaru) use ($db, $idPertemuan, $idSiswa, $st) {
                            $db->query("INSERT INTO absensi (id_absensi, id_pertemuan, id_ekstrasiswa, status) VALUES (?, ?, ?, ?)", [$idBaru, $idPertemuan, $idSiswa, $st]);
                        });
                    }
                    $jumlah++;
                }

                $db->transCommit();
                $this->flash(($modeBaru ? "Absensi berhasil disimpan" : "Absensi berhasil diperbarui") . " ({$jumlah} siswa).", 'success');
            } catch (Throwable $ex) {
                $db->transRollback();
                log_message('error', "Gagal simpan absensi: " . $ex->getMessage());
                $this->flash("Terjadi kesalahan saat menyimpan absensi. Silakan coba lagi.", 'danger');
            }

            return redirect()->to($redirect);
        }

        /* =========================================================
           TAMPILAN
           ========================================================= */
        $pesan = session()->get('pesan') ?? null;
        $pesanTipe = session()->get('pesan_tipe') ?? 'success';
        session()->remove(['pesan', 'pesan_tipe']);

        $tanggal = trim($this->request->getGet('tanggal') ?? date('Y-m-d'));
        $tglObj = DateTime::createFromFormat('Y-m-d', $tanggal);
        if (!$tglObj || $tglObj->format('Y-m-d') !== $tanggal) {
            $tanggal = date('Y-m-d');
        }

        // kalau pada tanggal itu sudah ada pertemuan, ikuti tahun ajaran pertemuan tersebut
        $pertemuanAda = null;
        
        
        
        $pertemuanAda = $db->query("SELECT id_pertemuan, id_tahun, topik FROM pertemuan WHERE id_ekstra = ? AND tanggal = ?", [$idEkstra, $tanggal])->getRowArray() ?: null;
        

        $idTahunDiminta = $pertemuanAda['id_tahun'] ?? ($this->request->getGet('id_tahun') ?? '');
        $tahun = pilihTahun($semuaTahun, $idTahunDiminta);

        $siswaList = [];
        $statusLama = [];
        $daftarKelas = [];
        $riwayat = [];
        $nomorPertemuan = 1;
        $diLuarRentang = false;

        if ($tahun) {
            $idTahun = (int) $tahun['id_tahun'];
            $diLuarRentang = ($tanggal < $tahun['tgl_mulai'] || $tanggal > $tahun['tgl_selesai']);

            $idPertemuan = (int) ($pertemuanAda['id_pertemuan'] ?? 0);

            // siswa aktif + siswa yang sudah punya catatan di pertemuan ini
            
            
            
            $siswaList = $db->query("SELECT s.id_ekstrasiswa, s.nama_siswa, s.jk, k.nama_kelas
                FROM ekstrasiswa s LEFT JOIN kelas k ON s.id_kelas = k.id_kelas
                WHERE s.id_ekstra = ?
                  AND (s.status = 'aktif' OR s.id_ekstrasiswa IN (SELECT id_ekstrasiswa FROM absensi WHERE id_pertemuan = ?))
                ORDER BY k.nama_kelas ASC, s.nama_siswa ASC, s.id_ekstrasiswa ASC", [$idEkstra, $idPertemuan])->getResultArray();
            

            foreach ($siswaList as $s) {
                if (!empty($s['nama_kelas'])) {
                    $daftarKelas[$s['nama_kelas']] = true;
                }
            }
            ksort($daftarKelas);

            if ($idPertemuan) {
                
                
                
                $res = $db->query("SELECT id_ekstrasiswa, status FROM absensi WHERE id_pertemuan = ?", [$idPertemuan]);
                foreach ($res->getResultArray() as $r) {
                    $statusLama[$r['id_ekstrasiswa']] = $r['status'];
                }
                
            }

            // nomor pertemuan
            
            
            
            $nomorPertemuan = (int) $db->query("SELECT COUNT(*) AS n FROM pertemuan WHERE id_ekstra = ? AND id_tahun = ? AND tanggal < ?", [$idEkstra, $idTahun, $tanggal])->getRowArray()['n'] + 1;
            

            // riwayat pertemuan pada tahun ajaran ini
            
            
            
            $riwayat = $db->query("SELECT p.id_pertemuan, p.tanggal, p.topik,
                    SUM(a.status = 'hadir') AS hadir, SUM(a.status = 'izin') AS izin, SUM(a.status = 'alpha') AS alpha
                FROM pertemuan p LEFT JOIN absensi a ON a.id_pertemuan = p.id_pertemuan
                WHERE p.id_ekstra = ? AND p.id_tahun = ?
                GROUP BY p.id_pertemuan, p.tanggal, p.topik
                ORDER BY p.tanggal DESC, p.id_pertemuan DESC", [$idEkstra, $idTahun])->getResultArray();
            
        }

        $modeUbah = $pertemuanAda !== null;

        // Pagination riwayat pertemuan: 5 pertemuan per halaman
        $perHalaman = 5;
        $totalRiwayat = count($riwayat);
        $totalHalaman = max(1, (int) ceil($totalRiwayat / $perHalaman));
        $halaman = $this->request->getGet('rp') !== null ? max(1, (int) $this->request->getGet('rp')) : 1;
        $halaman = min($halaman, $totalHalaman);
        $mulaiR = ($halaman - 1) * $perHalaman;
        $riwayatTampil = array_slice($riwayat, $mulaiR, $perHalaman);

        return view('siswa/absensi', compact('daftarKelas', 'diLuarRentang', 'halaman', 'modeUbah', 'mulaiR', 'namaEkstra', 'nomorPertemuan', 'pertemuanAda', 'pesan', 'pesanTipe', 'riwayat', 'riwayatTampil', 'role', 's', 'semuaTahun', 'siswaList', 'statusLama', 'tahun', 'tanggal', 'totalHalaman', 'totalRiwayat'));
    }

    private function flash($pesan, $tipe = 'success')
    {
        session()->set('pesan', $pesan);
        session()->set('pesan_tipe', $tipe);
    }
}
