<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;
use Throwable;

class NaikKelas extends BaseController
{
    public function index()
    {
        $db = $this->db;

        date_default_timezone_set('Asia/Jakarta');


        $role = session()->get('role');
        $idEkstra = session()->get('id_ekstra') ?? '';



        $semuaTahun = ambilSemuaTahun($db);
        $tahun = pilihTahun($semuaTahun, '');   // tahun ajaran yang sedang aktif

        // daftar kelas
        $kelasList = $db->query("SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC")->getResultArray();
        $kelasById = [];
        $kelasByKey = []; // "tingkat|jurusan" => id_kelas
        foreach ($kelasList as $k) {
            $kelasById[$k['id_kelas']] = $k['nama_kelas'];
            [$t, $j] = pecahKelas($k['nama_kelas']);
            if ($t !== null) {
                $kelasByKey[$t . '|' . $j] = $k['id_kelas'];
            }
        }

        /* ===================== PROSES SIMPAN ===================== */
        if ($this->request->is('post') && $this->request->getPost('simpan_naik_kelas') !== null) {
            $tujuan = $this->request->getPost('tujuan') ?? [];

            
            
            
            $aktif = [];
            $res = $db->query("SELECT id_ekstrasiswa, id_kelas FROM ekstrasiswa WHERE id_ekstra = ? AND status = 'aktif'", [$idEkstra]);
            foreach ($res->getResultArray() as $r) {
                $aktif[$r['id_ekstrasiswa']] = $r['id_kelas'];
            }
            

            $naik = $purna = $tetap = 0;

            $db->transBegin();
            try {
                foreach ($tujuan as $idSiswa => $nilai) {
                    $idSiswa = (string) $idSiswa;
                    if (!array_key_exists($idSiswa, $aktif)) {
                        continue; // hanya siswa AKTIF milik ekstrakurikuler ini
                    }
                    if ($nilai === '__purna') {
                        $db->query("UPDATE ekstrasiswa SET status = 'purna' WHERE id_ekstrasiswa = ? AND id_ekstra = ? AND status = 'aktif'", [$idSiswa, $idEkstra]);
                        $purna++;
                    } elseif (isset($kelasById[$nilai]) && $nilai !== $aktif[$idSiswa]) {
                        $db->query("UPDATE ekstrasiswa SET id_kelas = ? WHERE id_ekstrasiswa = ? AND id_ekstra = ? AND status = 'aktif'", [$nilai, $idSiswa, $idEkstra]);
                        $naik++;
                    } else {
                        $tetap++;
                    }
                }
                $db->transCommit();

                // catat bahwa naik kelas sudah dijalankan pada tahun ajaran aktif (tidak fatal bila tabel log belum ada)
                if ($tahun && ($naik + $purna) > 0) {
                    try {
                        $idT = (int) $tahun['id_tahun'];
                        sisipDenganIdBerikutnya($db, 'naik_kelas_log', function ($idBaru) use ($db, $idEkstra, $idT, $naik, $purna, $tetap) {
                            $db->query("INSERT INTO naik_kelas_log (id_log, id_ekstra, id_tahun, jml_naik, jml_purna, jml_tetap) VALUES (?, ?, ?, ?, ?, ?)", [$idBaru, $idEkstra, $idT, $naik, $purna, $tetap]);
                        });
                    } catch (Throwable $ex) {
                        log_message('error', "naik_kelas_log: " . $ex->getMessage());
                    }
                }

                session()->set('pesan', "Naik kelas selesai: {$naik} siswa pindah kelas, {$purna} siswa dijadikan purna, {$tetap} siswa tetap.");
                session()->set('pesan_tipe', 'success');
            } catch (Throwable $ex) {
                $db->transRollback();
                log_message('error', "Naik kelas gagal: " . $ex->getMessage());
                session()->set('pesan', "Terjadi kesalahan, tidak ada data yang diubah.");
                session()->set('pesan_tipe', 'danger');
            }

            return redirect()->to(site_url('siswa/siswa_aktif_pembina'));
        }

        /* ===================== DATA TAMPIL ===================== */
        
        
        
        $siswaList = $db->query("SELECT s.id_ekstrasiswa, s.nama_siswa, s.jk, s.id_kelas, k.nama_kelas
            FROM ekstrasiswa s LEFT JOIN kelas k ON s.id_kelas = k.id_kelas
            WHERE s.id_ekstra = ? AND s.status = 'aktif'
            ORDER BY k.nama_kelas ASC, s.nama_siswa ASC, s.id_ekstrasiswa ASC", [$idEkstra])->getResultArray();
        

        // usulan otomatis per siswa
        $tanpaTujuan = 0;
        foreach ($siswaList as &$s) {
            $s['usulan'] = '__tetap';
            $s['catatan'] = '';
            if (!empty($s['nama_kelas'])) {
                [$t, $j] = pecahKelas($s['nama_kelas']);
                if ($t !== null && $t >= 12) {
                    $s['usulan'] = '__purna';
                    $s['catatan'] = 'Kelas akhir';
                } elseif ($t !== null && isset($kelasByKey[($t + 1) . '|' . $j])) {
                    $s['usulan'] = $kelasByKey[($t + 1) . '|' . $j];
                } else {
                    $s['catatan'] = 'Kelas tujuan belum ada';
                    $s['tujuanHilang'] = ($t !== null) ? (($t + 1) . ' ' . $j) : '';
                    $tanpaTujuan++;
                }
            } else {
                $s['catatan'] = 'Belum punya kelas';
            }
        }
        unset($s);

        // sudah pernah dijalankan pada tahun ajaran aktif?
        $sudahJalan = null;
        if ($tahun) {
            try {
                
                $idT = (int) $tahun['id_tahun'];
                
                
                $sudahJalan = $db->query("SELECT tanggal, jml_naik, jml_purna FROM naik_kelas_log WHERE id_ekstra = ? AND id_tahun = ? AND (jml_naik + jml_purna) > 0 ORDER BY id_log DESC LIMIT 1", [$idEkstra, $idT])->getRowArray() ?: null;
                
            } catch (Throwable $ex) {
                $sudahJalan = null;
            }
        }

        // kelompokkan per kelas asal, urut alami (10 ..., 11 ..., 12 ...); tanpa kelas di paling bawah
        $grup = [];
        foreach ($siswaList as $s) {
            $grup[$s['nama_kelas'] ?? ''][] = $s;
        }
        uksort($grup, function ($x, $y) {
            if ($x === '') {
                return 1;
            }
            if ($y === '') {
                return -1;
            }
            return strnatcasecmp($x, $y);
        });

        return view('siswa/naik_kelas', compact('grup', 'k', 'kelasById', 'kelasList', 'role', 's', 'siswaList', 'sudahJalan', 't', 'tahun'));
    }


    // Menyembunyikan pengingat Naik Kelas di dashboard selama sesi login ini (tidak mengubah data apa pun).
    public function abaikan()
    {
        if (session()->has('role')) {
            session()->set('abaikan_nk', true);
        }

        return redirect()->to(site_url('admin_pembina/dashboard'));
    }
}
