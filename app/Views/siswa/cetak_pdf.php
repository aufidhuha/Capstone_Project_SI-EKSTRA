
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
        /* dari 11px */
        margin-bottom: 20px;
    }

    th,
    td {
        border: 1px solid #333;
        padding: 6px;
        /* dari 5px 7px */
        text-align: left;
    }

    th {
        background: #dce6f1;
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
        width: 40%;
        text-align: center;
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
    <?php
    $ket = [];
    if ($roleUser === 'pembina') {
        $ket[] = "Ekstrakurikuler: " . htmlspecialchars($namaEkstraUser);
    } elseif (!empty($ekstra)) {
        $ket[] = "Ekstrakurikuler: " . htmlspecialchars($ekstra);
    }
    if (!empty($nama))
        $ket[] = "Nama: " . htmlspecialchars($nama);
    if (!empty($status))
        $ket[] = "Status: " . ucfirst($status);
    echo !empty($ket) ? implode(" | ", $ket) : "Semua Data";
    ?>
</p>

<table>
    <thead>
        <tr>
            <th style="width:30px;">No</th>
            <th>Nama Siswa</th>
            <th>Jenis Kelamin</th>
            <th>Kelas</th>
            <?php if ($roleUser !== 'pembina') { ?>
                <th>Ekstrakurikuler</th>
            <?php } ?>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 0;
        foreach ($data as $d) {
            $no++;
            ?>
            <tr>
                <td><?= $no; ?></td>
                <td><?= htmlspecialchars($d['nama_siswa']); ?></td>
                <td><?= esc($d['jk']); ?></td>
                <td><?= esc($d['nama_kelas']); ?></td>
                <?php if ($roleUser !== 'pembina') { ?>
                    <td><?= esc($d['nama_ekstra']); ?></td>
                <?php } ?>
                <td><?= esc(ucfirst($d['status'])); ?></td>
            </tr>
        <?php } ?>
        <?php if ($no === 0) { ?>
            <tr>
                <td colspan="<?= $roleUser !== 'pembina' ? 6 : 5; ?>" style="text-align:center;">Tidak ada data</td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<div class="footer-info">
    <div class="kiri">
        Dicetak oleh: <strong><?= htmlspecialchars($namaPengguna); ?></strong>
        (<?= ucfirst($roleUser); ?><?= $namaEkstraUser ? ' - ' . htmlspecialchars($namaEkstraUser) : ''; ?>)<br><br>
        Waktu cetak: <?= date('d-m-Y H:i:s'); ?>
    </div>
    <div class="kanan">
        Total data: <strong><?= $no; ?> siswa</strong>
    </div>
</div>

