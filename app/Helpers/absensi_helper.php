<?php

// Fungsi bantu untuk fitur absensi & laporan kehadiran
// (dipakai Absensi, LaporanAbsensi, CetakAbsensi, DataStatistik, Dashboard)

use CodeIgniter\Database\BaseConnection;

if (! function_exists('ambilSemuaTahun')) {
    function ambilSemuaTahun(BaseConnection $db): array
    {
        return $db->query('SELECT * FROM tahun_ajaran ORDER BY tgl_mulai DESC, id_tahun DESC')->getResultArray();
    }

    // Pilih tahun ajaran: yang diminta (jika valid) -> yang berstatus aktif -> yang terbaru
    function pilihTahun(array $semuaTahun, $idDiminta)
    {
        foreach ($semuaTahun as $t) {
            if ((string) $t['id_tahun'] === (string) $idDiminta) {
                return $t;
            }
        }
        foreach ($semuaTahun as $t) {
            if ($t['status'] === 'aktif') {
                return $t;
            }
        }

        return $semuaTahun[0] ?? null;
    }

    function formatTanggalIndo($tgl, $pendek = false)
    {
        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $d     = DateTime::createFromFormat('Y-m-d', $tgl);
        if (! $d) {
            return $tgl;
        }
        if ($pendek) {
            return $d->format('d/m');
        }

        return $d->format('j') . ' ' . $bulan[(int) $d->format('n')] . ' ' . $d->format('Y');
    }

    // Data laporan: daftar pertemuan + tiap siswa beserta status per pertemuan dan total H/I/A
    function ambilLaporan(BaseConnection $db, $idEkstra, $idTahun, $kelas = '')
    {
        // daftar pertemuan (urut tanggal) = kolom tabel
        $pertemuan = $db->query(
            'SELECT id_pertemuan, tanggal, topik FROM pertemuan WHERE id_ekstra = ? AND id_tahun = ? ORDER BY tanggal ASC, id_pertemuan ASC',
            [$idEkstra, $idTahun]
        )->getResultArray();

        // siswa: yang berstatus aktif ATAU yang punya catatan absensi pada tahun ajaran ini
        $sql = "SELECT s.id_ekstrasiswa, s.nama_siswa, s.jk, k.nama_kelas
            FROM ekstrasiswa s
            LEFT JOIN kelas k ON s.id_kelas = k.id_kelas
            WHERE s.id_ekstra = ?
              AND (s.status = 'aktif' OR s.id_ekstrasiswa IN (
                    SELECT a.id_ekstrasiswa FROM absensi a
                    JOIN pertemuan p ON a.id_pertemuan = p.id_pertemuan
                    WHERE p.id_ekstra = ? AND p.id_tahun = ?))";
        $params = [$idEkstra, $idEkstra, $idTahun];
        if ($kelas !== '') {
            $sql .= ' AND k.nama_kelas = ?';
            $params[] = $kelas;
        }
        $sql .= ' ORDER BY k.nama_kelas ASC, s.nama_siswa ASC, s.id_ekstrasiswa ASC';

        $siswa = $db->query($sql, $params)->getResultArray();

        // seluruh catatan absensi tahun ajaran ini, dipetakan [siswa][pertemuan] = status
        $peta = [];
        $res  = $db->query(
            'SELECT a.id_ekstrasiswa, a.id_pertemuan, a.status
             FROM absensi a JOIN pertemuan p ON a.id_pertemuan = p.id_pertemuan
             WHERE p.id_ekstra = ? AND p.id_tahun = ?',
            [$idEkstra, $idTahun]
        )->getResultArray();
        foreach ($res as $r) {
            $peta[$r['id_ekstrasiswa']][$r['id_pertemuan']] = $r['status'];
        }

        foreach ($siswa as &$s) {
            $s['hadir']  = $s['izin'] = $s['alpha'] = 0;
            $s['status'] = [];
            foreach ($pertemuan as $p) {
                $st                               = $peta[$s['id_ekstrasiswa']][$p['id_pertemuan']] ?? null;
                $s['status'][$p['id_pertemuan']] = $st;
                if ($st !== null) {
                    $s[$st]++;
                }
            }
        }
        unset($s);

        return ['pertemuan' => $pertemuan, 'siswa' => $siswa];
    }

    // Apakah pembina ini perlu diingatkan menjalankan Naik Kelas?
    // Ya bila: ada tahun ajaran aktif, ekstrakurikuler ini sudah punya pertemuan di tahun ajaran LAIN
    // (artinya ini bukan tahun pertama), dan naik kelas belum dicatat untuk tahun ajaran aktif.
    function perluNaikKelas(BaseConnection $db, $idEkstra)
    {
        try {
            $aktif = $db->query("SELECT id_tahun, nama_tahun FROM tahun_ajaran WHERE status = 'aktif' ORDER BY tgl_mulai DESC LIMIT 1")->getRowArray();
            if (! $aktif) {
                return null;
            }
            $idT = (int) $aktif['id_tahun'];

            $riwayatLain = (int) $db->query('SELECT COUNT(*) AS n FROM pertemuan WHERE id_ekstra = ? AND id_tahun <> ?', [$idEkstra, $idT])->getRowArray()['n'];
            if ($riwayatLain === 0) {
                return null;
            }

            $sudah = (int) $db->query('SELECT COUNT(*) AS n FROM naik_kelas_log WHERE id_ekstra = ? AND id_tahun = ? AND (jml_naik + jml_purna) > 0', [$idEkstra, $idT])->getRowArray()['n'];

            return $sudah === 0 ? $aktif : null;
        } catch (Throwable $ex) {
            return null; // tabel log belum dibuat -> jangan ganggu halaman
        }
    }

    // Statistik per tahun ajaran: tiap ekstrakurikuler -> jumlah siswa, jumlah pertemuan, total hadir/izin/alpha.
    // Jumlah siswa = siswa yang tercatat absensinya pada tahun ajaran itu.
    // Bila $sertakanAktif = true (dipakai untuk tahun ajaran AKTIF), siswa berstatus aktif saat ini ikut dihitung
    // sehingga ekstrakurikuler yang belum sempat absen tetap menampilkan pesertanya.
    function ambilStatistikTahun(BaseConnection $db, $idTahun, $sertakanAktif = false)
    {
        $rows = $db->query("SELECT e.id_ekstra, e.nama_ekstra,
            COUNT(DISTINCT p.id_pertemuan) AS pertemuan,
            COALESCE(SUM(a.status = 'hadir'), 0) AS hadir,
            COALESCE(SUM(a.status = 'izin'), 0) AS izin,
            COALESCE(SUM(a.status = 'alpha'), 0) AS alpha
        FROM ekstra e
        LEFT JOIN pertemuan p ON p.id_ekstra = e.id_ekstra AND p.id_tahun = ?
        LEFT JOIN absensi a ON a.id_pertemuan = p.id_pertemuan
        GROUP BY e.id_ekstra, e.nama_ekstra", [$idTahun])->getResultArray();

        // peserta: yang tercatat absen di tahun ini (+ siswa aktif saat ini bila tahun aktif)
        $sqlPeserta = 'SELECT s.id_ekstra, COUNT(DISTINCT s.id_ekstrasiswa) AS n
        FROM ekstrasiswa s
        WHERE s.id_ekstrasiswa IN (SELECT a.id_ekstrasiswa FROM absensi a JOIN pertemuan p ON a.id_pertemuan = p.id_pertemuan WHERE p.id_tahun = ?)'
            . ($sertakanAktif ? " OR s.status = 'aktif'" : '') . '
        GROUP BY s.id_ekstra';
        $peserta = [];
        foreach ($db->query($sqlPeserta, [$idTahun])->getResultArray() as $r) {
            $peserta[$r['id_ekstra']] = (int) $r['n'];
        }

        foreach ($rows as &$r) {
            $r['jumlah'] = $peserta[$r['id_ekstra']] ?? 0;
            foreach (['pertemuan', 'hadir', 'izin', 'alpha'] as $k) {
                $r[$k] = (int) $r[$k];
            }
        }
        unset($r);

        usort($rows, static function ($x, $y) {
            return [$y['jumlah'], $x['nama_ekstra']] <=> [$x['jumlah'], $y['nama_ekstra']];
        });

        return $rows;
    }
}
