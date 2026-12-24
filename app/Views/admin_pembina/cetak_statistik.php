<title><?= htmlspecialchars($judulLaporan); ?></title>

<style>
    body {
        font-family: sans-serif;
        font-size: 12px;
        color: #222;
    }

    .kop {
        display: table;
        width: 100%;
        border-bottom: 3px solid #000;
        padding-bottom: 8px;
        margin-bottom: 15px;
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
        margin: 10px 0 2px 0;
        text-decoration: underline;
    }

    p.keterangan {
        text-align: center;
        margin: 0 0 15px 0;
        padding: 8px;
        font-size: 12px;
        color: #444;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        margin-bottom: 20px;
    }

    th,
    td {
        border: 1px solid #333;
        padding: 6px;
        text-align: left;
    }

    th {
        background: #dce6f1;
    }

    .ringkasan {
        display: table;
        width: 100%;
        margin-bottom: 18px;
    }

    .ringkasan .kotak {
        display: table-cell;
        width: 50%;
        border: 1px solid #333;
        text-align: center;
        padding: 12px 5px;
    }

    .ringkasan .kotak:first-child {
        border-right: none;
    }

    .ringkasan .kotak .angka {
        font-size: 20px;
        font-weight: bold;
    }

    .ringkasan .kotak .label {
        font-size: 11px;
        color: #444;
    }

    .footer-info {
        margin-top: 25px;
        font-size: 12px;
        display: table;
        width: 100%;
    }

    .footer-info .kiri {
        display: table-cell;
        width: 60%;
    }

    .footer-info .kanan {
        display: table-cell;
        width: 20%;
        vertical-align: top;
        text-align: right;
    }

    .ringkasan-footer {
        display: inline-table;
        border-collapse: collapse;
    }

    .ringkasan-footer td {
        border: none;
        padding: 4px 0;
        font-size: 12px;
    }

    .ringkasan-footer td.label {
        text-align: left;
        padding-right: 15px;
    }

    .ringkasan-footer td.nilai {
        text-align: right;
        font-weight: bold;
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

<h3 class="judul"><?= htmlspecialchars($judulLaporan); ?></h3>
<p class="keterangan">
    Tahun Ajaran <strong><?= htmlspecialchars($tahun['nama_tahun']); ?></strong>
    (<?= htmlspecialchars(formatTanggalIndo($tahun['tgl_mulai'])); ?> &ndash; <?= htmlspecialchars(formatTanggalIndo($tahun['tgl_selesai'])); ?>).
    <?= $tahun['status'] === 'aktif' ? 'Jumlah siswa mencakup siswa aktif saat ini dan siswa yang sudah tercatat absensinya' : 'Jumlah siswa dihitung dari siswa yang tercatat absensinya'; ?>, diurutkan dari yang terbanyak.
</p>

<div class="ringkasan">
    <div class="kotak">
        <div class="angka"><?= $totalEkstra; ?></div>
        <div class="label">Total Ekstrakurikuler</div>
    </div>
    <div class="kotak">
        <div class="angka"><?= $totalSiswaAktif; ?></div>
        <div class="label">Total Siswa Terabsen</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th style="width:35px;">Rank</th>
            <th>Ekstrakurikuler</th>
            <th style="width:60px;">Siswa</th>
            <th style="width:60px;">Pertemuan</th>
            <th style="width:45px;">Hadir</th>
            <th style="width:45px;">Izin</th>
            <th style="width:45px;">Alpha</th>
            <th style="width:70px;">% Hadir</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 0;
        foreach ($dataStatistik as $d) {
            $no++;
            $catat = $d['hadir'] + $d['izin'] + $d['alpha'];
            $persen = $catat > 0 ? round($d['hadir'] / $catat * 100, 1) : 0;
            ?>
            <tr>
                <td style="text-align:center;"><?= $no; ?></td>
                <td><?= htmlspecialchars($d['nama_ekstra']); ?></td>
                <td style="text-align:center;"><?= $d['jumlah']; ?></td>
                <td style="text-align:center;"><?= $d['pertemuan']; ?></td>
                <td style="text-align:center;"><?= $d['hadir']; ?></td>
                <td style="text-align:center;"><?= $d['izin']; ?></td>
                <td style="text-align:center;"><?= $d['alpha']; ?></td>
                <td style="text-align:center;"><?= $persen; ?>%</td>
            </tr>
        <?php } ?>
        <?php if ($no === 0) { ?>
            <tr>
                <td colspan="8" style="text-align:center;">Belum ada data ekstrakurikuler</td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<div class="footer-info">
    <div class="kiri">
        Dicetak oleh: <strong><?= htmlspecialchars($namaPengguna); ?></strong>
        (<?= esc(ucfirst($roleUser)); ?><?= $namaEkstraUser ? ' - ' . esc($namaEkstraUser) : ''; ?>)<br><br>
        Waktu cetak: <?= date('d-m-Y H:i:s'); ?>
    </div>
    <div class="kanan">
        <table class="ringkasan-footer">
            <tr>
                <td class="label">Total Ekstrakurikuler</td>
                <td class="nilai"><?= $totalEkstra; ?></td>
            </tr>
            <tr>
                <td class="label">Total Siswa Terabsen</td>
                <td class="nilai"><?= $totalSiswaAktif; ?></td>
            </tr>
            <tr>
                <td class="label">Total Pertemuan</td>
                <td class="nilai"><?= $totPertemuan; ?></td>
            </tr>
        </table>
    </div>
</div>

