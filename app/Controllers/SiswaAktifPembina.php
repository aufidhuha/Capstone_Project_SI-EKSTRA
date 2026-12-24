<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class SiswaAktifPembina extends BaseController
{
    public function index()
    {
        $db = $this->db;

        $role = session()->get('role');

        if ($this->request->is('post') && $this->request->getPost('hapus_data_aktif') !== null) {

            $idEkstraHapus = session()->get('id_ekstra');

            $db->query("DELETE FROM ekstrasiswa WHERE id_ekstra = ? AND status = 'aktif'", [$idEkstraHapus]);
            
            
            $jumlahHapus = $db->affectedRows();
            

            session()->set('pesan', "Berhasil menghapus {$jumlahHapus} data siswa aktif.");
            session()->set('pesan_tipe', "success");

            return redirect()->to(site_url('siswa/siswa_aktif_pembina'));
        }

        // Pesan flash (hasil proses hapus data)
        $pesan = session()->get('pesan') ?? null;
        $pesanTipe = session()->get('pesan_tipe') ?? 'success';
        session()->remove(['pesan', 'pesan_tipe']);


        // ======================
        // DATA TABEL (filter + pagination)
        // ======================
        $limit = 10;
        $idEkstra = session()->get('id_ekstra') ?? '';

        $nama = $this->request->getGet('nama') !== null ? trim((string) $this->request->getGet('nama')) : '';
        $kelas = $this->request->getGet('kelas') !== null ? trim((string) $this->request->getGet('kelas')) : '';

        [$sqlNama, $tipeNama, $paramNama] = kondisiNama('ekstrasiswa.nama_siswa', $nama);
        $where = " WHERE ekstrasiswa.status = 'aktif' AND ekstrasiswa.id_ekstra = ?" . $sqlNama;
        $tipe = 's' . $tipeNama;
        $param = array_merge([$idEkstra], $paramNama);
        if ($kelas !== '') {
            $where .= " AND kelas.nama_kelas = ?";
            $tipe .= 's';
            $param[] = $kelas;
        }
        $dari = " FROM ekstrasiswa LEFT JOIN kelas ON ekstrasiswa.id_kelas = kelas.id_kelas JOIN ekstra ON ekstrasiswa.id_ekstra = ekstra.id_ekstra";

        $totalData = queryHitung($db, "SELECT COUNT(*) AS n" . $dari . $where, $tipe, $param);
        $totalPage = max(1, (int) ceil($totalData / $limit));
        $page = min(max(1, (int) ($this->request->getGet('page') ?? 1)), $totalPage);
        $offset = ($page - 1) * $limit;
        $rows = queryBaris(
            $db,
            "SELECT ekstrasiswa.id_ekstrasiswa, ekstrasiswa.nama_siswa, ekstrasiswa.jk, kelas.id_kelas, kelas.nama_kelas, ekstra.nama_ekstra, ekstrasiswa.status"
            . $dari . $where . " ORDER BY ekstrasiswa.id_ekstrasiswa ASC LIMIT " . (int) $limit . " OFFSET " . (int) $offset,
            $tipe,
            $param
        );

        $totalSemua = queryHitung($db, "SELECT COUNT(*) AS n FROM ekstrasiswa WHERE id_ekstra = ? AND status = 'aktif'", 's', [$idEkstra]);
        $namaEkstra = queryBaris($db, "SELECT nama_ekstra FROM ekstra WHERE id_ekstra = ?", 's', [$idEkstra])[0]['nama_ekstra'] ?? '-';
        $daftarKelas = queryBaris($db, "SELECT nama_kelas FROM kelas ORDER BY nama_kelas ASC");
        $filterAktif = ($nama !== '' || $kelas !== '');
        $infoData = $totalData > 0
            ? 'Menampilkan ' . ($offset + 1) . '–' . ($offset + count($rows)) . ' dari ' . $totalData . ' siswa'
            : 'Tidak ada data';
        $urlPdf = site_url('siswa/cetak_pdf') . '?mode=aktif&nama=' . urlencode($nama) . '&kelas=' . urlencode($kelas);

        return view('siswa/siswa_aktif_pembina', compact('daftarKelas', 'filterAktif', 'infoData', 'kelas', 'nama', 'namaEkstra', 'offset', 'page', 'pesan', 'pesanTipe', 'role', 'rows', 'totalData', 'totalPage', 'totalSemua', 'urlPdf'));
    }
}
