
<title>Laporan Kehadiran - <?= htmlspecialchars($namaEkstra); ?></title>

<style>
    @page {
        margin: 10mm;
    }

    body {
        font-family: sans-serif;
        font-size: 10px;
        color: #222;
    }

    .kop {
        display: table;
        width: 100%;
        border-bottom: 3px solid #000;
        padding-bottom: 8px;
        margin-bottom: 12px;
    }

    .kop .logo {
        display: table-cell;
        width: 70px;
        vertical-align: middle;
    }

    .kop .logo img {
        width: 60px;
    }

    .kop .teks {
        display: table-cell;
        vertical-align: middle;
        text-align: center;
        padding: 0 10px;
    }

    .kop .teks h2 {
        margin: 0;
        font-size: 20px;
    }

    .kop .teks p {
        margin: 2px 0 0;
        font-size: 11px;
        line-height: 1.4;
    }

    h3.judul {
        text-align: center;
        margin: 8px 0 2px 0;
        font-size: 14px;
        text-decoration: underline;
    }

    p.keterangan {
        text-align: center;
        margin: 0 0 10px 0;
        font-size: 11px;
        color: #444;
    }

    table.laporan {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    table.laporan th,
    table.laporan td {
        border: 1px solid #333;
        padding: 3px 2px;
        text-align: center;
        font-size: 9px;
        overflow: hidden;
    }

    table.laporan th {
        background: #dce6f1;
    }

    table.laporan tr {
        page-break-inside: avoid;
    }

    table.laporan tr.pengatur td {
        border: none;
        padding: 0;
        height: 0;
        line-height: 0;
        font-size: 0;
    }

    table.laporan td.nama {
        text-align: left;
        padding-left: 4px;
        white-space: nowrap;
    }

    table.laporan th.tgl {
        font-size: 6.5px;
        font-weight: normal;
        padding: 2px 0;
    }

    td.izin {
        background: #fde047;
        font-weight: bold;
    }

    td.alpha {
        background: #ef4444;
        color: #fff;
        font-weight: bold;
    }

    td.kosong {
        background: #eeeeee;
        color: #888;
    }

    td.tot {
        font-weight: bold;
        background: #f5f5f5;
    }

    .legend {
        font-size: 10px;
        margin-bottom: 8px;
    }

    .legend span.k {
        display: inline-block;
        width: 11px;
        height: 11px;
        border: 1px solid #333;
        vertical-align: middle;
        margin: 0 3px 0 10px;
    }

    table.daftar-pertemuan {
        width: 100%;
        border-collapse: collapse;
        font-size: 9px;
        margin-bottom: 10px;
    }

    table.daftar-pertemuan td {
        border: none;
        padding: 1px 4px;
        vertical-align: top;
        width: 33%;
    }

    .footer-info {
        margin-top: 14px;
        font-size: 11px;
        display: table;
        width: 100%;
        page-break-inside: avoid;
    }

    .footer-info .kiri {
        display: table-cell;
        width: 65%;
        vertical-align: top;
    }

    .footer-info .kanan {
        display: table-cell;
        width: 35%;
        text-align: center;
        vertical-align: top;
    }

    .ttd-box {
        margin-top: 50px;
    }
</style>

<div class="kop">
    <?php if (!empty($logoSekolah)) { ?>
        <div class="logo"><img src="<?= $logoSekolah; ?>"></div>
    <?php } ?>
    <div class="teks">
    <h2><?= htmlspecialchars($namaSekolah); ?></h2>
    <?php if (!empty($alamatLengkap)) { ?>
        <p><?= htmlspecialchars($alamatLengkap); ?></p>
    <?php } ?>
    <?php if (!empty($kontakSekolah)) { ?>
        <p><?= htmlspecialchars($kontakSekolah); ?></p>
    <?php } ?>
</div>
</div>



<h3 class="judul">Laporan Kehadiran Siswa Ekstrakurikuler</h3>
<p class="keterangan">
    Ekstrakurikuler: <strong><?= htmlspecialchars($namaEkstra); ?></strong> |
    Tahun Ajaran: <strong><?= htmlspecialchars($tahun['nama_tahun']); ?></strong> |
    Jumlah Pertemuan: <strong><?= $jml; ?></strong>
    <?php if (!empty($kelas)) { ?>
        | Kelas: <strong><?= htmlspecialchars($kelas); ?></strong>
    <?php } ?>
</p>

<div class="legend">
    <strong>Keterangan:</strong>
    <span class="k" style="background:#fff"></span>Hadir (kosong)
    <span class="k" style="background:#fde047"></span>Izin (I)
    <span class="k" style="background:#ef4444"></span>Alpha (A)
    <span class="k" style="background:#eee"></span>Belum tercatat (-)
</div>

<table class="laporan" style="width:100%;">
    <colgroup>
        <col style="width:<?= pc($wNo, $lebarHalaman); ?>;">
        <col style="width:<?= pc($wNama, $lebarHalaman); ?>;">
        <col style="width:<?= pc($wKelas, $lebarHalaman); ?>;">
        <?php for ($i = 0; $i < $jml; $i++) { ?>
            <col style="width:<?= pc($wP, $lebarHalaman); ?>;">
        <?php } ?>
        <col style="width:<?= pc($wTot, $lebarHalaman); ?>;">
        <col style="width:<?= pc($wTot, $lebarHalaman); ?>;">
        <col style="width:<?= pc($wTot, $lebarHalaman); ?>;">
    </colgroup>
    <thead>
        <tr>
            <th rowspan="2" style="width:<?= pc($wNo, $lebarHalaman); ?>;">No</th>
            <th rowspan="2" style="width:<?= pc($wNama, $lebarHalaman); ?>;">Nama Siswa</th>
            <th rowspan="2" style="width:<?= pc($wKelas, $lebarHalaman); ?>;">Kelas</th>
            <th colspan="<?= $jml; ?>">Pertemuan ke-</th>
            <th colspan="3" style="width:<?= pc(3 * $wTot, $lebarHalaman); ?>;">Jumlah</th>
        </tr>
        <tr>
            <?php foreach ($pertemuan as $i => $p) { ?>
                <th class="tgl" style="width:<?= pc($wP, $lebarHalaman); ?>;"><?= $i + 1; ?><br><?= htmlspecialchars(formatTanggalIndo($p['tanggal'], true)); ?></th>
            <?php } ?>
            <th style="width:<?= pc($wTot, $lebarHalaman); ?>;">H</th>
            <th style="width:<?= pc($wTot, $lebarHalaman); ?>;">I</th>
            <th style="width:<?= pc($wTot, $lebarHalaman); ?>;">A</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $totH = $totI = $totA = 0;
        foreach ($siswa as $n => $d) {
            $totH += $d['hadir'];
            $totI += $d['izin'];
            $totA += $d['alpha'];
            ?>
            <tr>
                <td style="width:<?= pc($wNo, $lebarHalaman); ?>;"><?= $n + 1; ?></td>
                <td class="nama" style="width:<?= pc($wNama, $lebarHalaman); ?>;"><?= htmlspecialchars($d['nama_siswa']); ?></td>
                <td style="width:<?= pc($wKelas, $lebarHalaman); ?>;"><?= htmlspecialchars($d['nama_kelas'] ?? '-'); ?></td>
                <?php foreach ($pertemuan as $p) {
                    $st = $d['status'][$p['id_pertemuan']];
                    if ($st === 'izin') {
                        echo '<td class="izin" style="width:' . pc($wP, $lebarHalaman) . ';">I</td>';
                    } elseif ($st === 'alpha') {
                        echo '<td class="alpha" style="width:' . pc($wP, $lebarHalaman) . ';">A</td>';
                    } elseif ($st === 'hadir') {
                        echo '<td style="width:' . pc($wP, $lebarHalaman) . ';">&nbsp;</td>';
                    } else {
                        echo '<td class="kosong" style="width:' . pc($wP, $lebarHalaman) . ';">-</td>';
                    }
                } ?>
                <td class="tot" style="width:<?= pc($wTot, $lebarHalaman); ?>;"><?= $d['hadir']; ?></td>
                <td class="tot" style="width:<?= pc($wTot, $lebarHalaman); ?>;"><?= $d['izin']; ?></td>
                <td class="tot" style="width:<?= pc($wTot, $lebarHalaman); ?>;"><?= $d['alpha']; ?></td>
            </tr>
        <?php } ?>
        <?php if (empty($siswa)) { ?>
            <tr>
                <td colspan="<?= 6 + $jml; ?>">Tidak ada data siswa</td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php
// daftar tanggal pertemuan (3 kolom)
$kolom = 3;
$baris = (int) ceil($jml / $kolom);
?>
<strong style="font-size:10px;">Daftar Pertemuan:</strong>
<table class="daftar-pertemuan">
    <?php for ($r = 0; $r < $baris; $r++) { ?>
        <tr>
            <?php for ($c = 0; $c < $kolom; $c++) {
                $idx = $c * $baris + $r;
                if ($idx < $jml) {
                    $p = $pertemuan[$idx]; ?>
                    <td><?= $idx + 1; ?>. <?= htmlspecialchars(formatTanggalIndo($p['tanggal'])); ?><?= !empty($p['topik']) ? ' &ndash; ' . htmlspecialchars($p['topik']) : ''; ?></td>
                <?php } else { ?>
                    <td></td>
                <?php }
            } ?>
        </tr>
    <?php } ?>
</table>

<div class="footer-info">
    <div class="kiri">
        Total siswa: <strong><?= count($siswa); ?></strong> &nbsp;|&nbsp;
        Total Hadir: <strong><?= $totH; ?></strong> &nbsp;|&nbsp;
        Total Izin: <strong><?= $totI; ?></strong> &nbsp;|&nbsp;
        Total Alpha: <strong><?= $totA; ?></strong>
    </div>
    <div class="kanan">
        <?= htmlspecialchars($tanggalTampil); ?><br>
        Pembina Ekstrakurikuler,
        <div class="ttd-box">
            <strong><?= htmlspecialchars($namaPengguna); ?></strong>
        </div>
    </div>
</div>

