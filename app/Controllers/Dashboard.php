<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;
use Throwable;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = $this->db;

        // hanya terisi sesuai role (admin / pembina); view memakainya di dalam cabang role masing-masing
        $ingatNaikKelas = $bio = $dataEkstra = $idEkstra = $namaPengguna = $namaTahunAktif = $role = $totalAktif = $totalEkstra = $totalKelas = $totalPembina = $totalPertemuan = $totalSiswa = $totalTidakAktif = null;

        $role = session()->get('role');


        // Nama pengguna dari sesi (sudah dicocokkan dengan tabel user oleh AuthFilter)
        $namaPengguna = session()->get('pengguna') ?? ucfirst($role);

        $qBio = $db->query("SELECT * FROM biosekolah LIMIT 1");
        $bio = $qBio->getRowArray();



        if ($role == 'admin') {

            $totalKelas = $this->hitungSatu($db, "SELECT COUNT(*) AS total FROM kelas");
            $totalPembina = $this->hitungSatu($db, "SELECT COUNT(*) AS total FROM pembina");
            $totalEkstra = $this->hitungSatu($db, "SELECT COUNT(*) AS total FROM ekstra");
            $totalSiswa = $this->hitungSatu($db, "SELECT COUNT(*) AS total FROM ekstrasiswa WHERE status = 'aktif'");

        }

        if ($role == 'pembina') {
            $idEkstra = session()->get('id_ekstra') ?? '';

            
            
            
            $dataEkstra = $db->query("SELECT nama_ekstra FROM ekstra WHERE id_ekstra = ?", [$idEkstra])->getRowArray();
            

            $totalAktif = $this->hitungSatu($db, "SELECT COUNT(*) AS total FROM ekstrasiswa WHERE id_ekstra = ? AND status = 'aktif'", $idEkstra);

            $totalTidakAktif = $this->hitungSatu($db, "SELECT COUNT(*) AS total FROM ekstrasiswa WHERE id_ekstra = ? AND (status = 'tidak aktif' OR status = 'purna')", $idEkstra);

            // ringkasan absensi (aman bila migrasi database belum dijalankan)
            $totalPertemuan = 0;
            $namaTahunAktif = '-';
            try {
                $qTa = $db->query("SELECT id_tahun, nama_tahun FROM tahun_ajaran WHERE status='aktif' ORDER BY tgl_mulai DESC LIMIT 1");
                $ta = $qTa ? $qTa->getRowArray() : null;
                if ($ta) {
                    $namaTahunAktif = $ta['nama_tahun'];
                    $idTa = (int) $ta['id_tahun'];
                    
                    
                    
                    $totalPertemuan = (int) $db->query("SELECT COUNT(*) AS total FROM pertemuan WHERE id_ekstra = ? AND id_tahun = ?", [$idEkstra, $idTa])->getRowArray()['total'];
                    
                }
            } catch (Throwable $ex) {
                log_message('error', 'Dashboard absensi: ' . $ex->getMessage());
            }

        }

        // pengingat Naik Kelas (hanya pembina; disembunyikan sementara lewat "Nanti saja")
        $ingatNaikKelas = ($role == 'pembina' && empty(session()->get('abaikan_nk'))) ? perluNaikKelas($db, $idEkstra) : null;

        return view('admin_pembina/dashboard', compact('ingatNaikKelas', 'bio', 'dataEkstra', 'idEkstra', 'namaPengguna', 'namaTahunAktif', 'role', 'totalAktif', 'totalEkstra', 'totalKelas', 'totalPembina', 'totalPertemuan', 'totalSiswa', 'totalTidakAktif'));
    }

    // helper kecil: satu angka COUNT dengan 1 parameter string (prepared statement)
    private function hitungSatu($db, $sql, $param = null)
    {
        
        if ($param !== null) {
            
        }
        
        $n = (int) $db->query($sql, [$param])->getRowArray()['total'];
        
        return $n;
    }
}
