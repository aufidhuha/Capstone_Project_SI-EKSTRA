<title>Absensi Manual - <?= h($namaEkstra); ?></title>

<style>
    @page { margin: 10mm; }
    body { font-family: sans-serif; font-size: 10px; color: #222; }

    .kop { display: table; width: 100%; border-bottom: 3px solid #000; padding-bottom: 8px; margin-bottom: 10px; }
    .kop .logo { display: table-cell; width: 70px; vertical-align: middle; }
    .kop .logo img { width: 60px; }
    .kop .teks { display: table-cell; vertical-align: middle; text-align: center; padding: 0 10px; }
    .kop .teks h2 { margin: 0; font-size: 20px; }
    .kop .teks p { margin: 2px 0 0; font-size: 11px; line-height: 1.4; }

    h3.judul { text-align: center; margin: 6px 0 2px; font-size: 14px; text-decoration: underline; }
    p.keterangan { text-align: center; margin: 0 0 8px; font-size: 11px; color: #444; }

    table.isian { width: 100%; font-size: 11px; margin-bottom: 8px; border-collapse: collapse; }
    table.isian td { padding: 2px 0; }
    .garis { border-bottom: 1px dotted #000; }

    table.manual { width: 100%; border-collapse: collapse; }
    table.manual th, table.manual td { border: 1px solid #333; text-align: center; }
    table.manual th { background: #dce6f1; font-size: 9px; padding: 4px 2px; }
    table.manual td { height: 22px; font-size: 10px; padding: 0 2px; }
    table.manual td.nama { text-align: left; padding-left: 4px; white-space: nowrap; overflow: hidden; }
    table.manual thead { display: table-header-group; }
    table.manual tr { page-break-inside: avoid; }
    table.manual th.tglisi { height: 18px; background: #fff; }

    .petunjuk { margin-top: 8px; font-size: 10px; }

    .ttd { display: table; width: 100%; margin-top: 16px; page-break-inside: avoid; font-size: 11px; }
    .ttd .kol { display: table-cell; width: 50%; text-align: center; vertical-align: top; }
    .ttd .ruang { height: 55px; }
</style>

<div class="kop">
    <?php if (!empty($logoSekolah)) { ?>
        <div class="logo"><img src="<?= $logoSekolah; ?>"></div>
    <?php } ?>
    <div class="teks">
        <h2><?= h($namaSekolah); ?></h2>
        <?php if (!empty($alamatLengkap)) { ?><p><?= h($alamatLengkap); ?></p><?php } ?>
        <?php if (!empty($kontakSekolah)) { ?><p><?= h($kontakSekolah); ?></p><?php } ?>
    </div>
</div>

<h3 class="judul">Daftar Hadir Manual Ekstrakurikuler</h3>
<p class="keterangan">
    Ekstrakurikuler: <strong><?= h($namaEkstra); ?></strong> |
    Tahun Ajaran: <strong><?= h($tahun['nama_tahun']); ?></strong>
    <?php if ($kelas !== '') { ?> | Kelas: <strong><?= h($kelas); ?></strong><?php } ?>
</p>

<table class="isian">
    <tr>
        <td style="width:16%;">Pembina</td>
        <td style="width:34%;">: <?= h($namaPembina); ?></td>
        <td style="width:18%;">Petugas pengganti</td>
        <td class="garis" style="width:32%;">:</td>
    </tr>
</table>

<table class="manual">
    <colgroup>
        <col style="width:<?= pcm($wNo, $lebar); ?>;">
        <col style="width:<?= pcm($wNama, $lebar); ?>;">
        <col style="width:<?= pcm($wKelas, $lebar); ?>;">
        <?php for ($i = 0; $i < $jmlKolom; $i++) { ?>
            <col style="width:<?= pcm($wP, $lebar); ?>;">
        <?php } ?>
    </colgroup>
    <thead>
        <tr>
            <th rowspan="3">No</th>
            <th rowspan="3">Nama Siswa</th>
            <th rowspan="3">Kelas</th>
            <th colspan="<?= $jmlKolom; ?>">Pertemuan ke-</th>
        </tr>
        <tr>
            <?php for ($i = 0; $i < $jmlKolom; $i++) { ?>
                <th><?= $noAwal + $i; ?></th>
            <?php } ?>
        </tr>
        <tr>
            <?php for ($i = 0; $i < $jmlKolom; $i++) { ?>
                <th class="tglisi">tgl: &nbsp;&nbsp;&nbsp;&nbsp;/</th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($siswa as $n => $d) { ?>
            <tr>
                <td><?= $n + 1; ?></td>
                <td class="nama"><?= h($d['nama_siswa']); ?></td>
                <td><?= h($d['nama_kelas'] ?? '-'); ?></td>
                <?php for ($i = 0; $i < $jmlKolom; $i++) { ?>
                    <td>&nbsp;</td>
                <?php } ?>
            </tr>
        <?php } ?>
    </tbody>
</table>

<div class="petunjuk">
    <strong>Petunjuk pengisian:</strong> tulis tanggal pertemuan pada kolom <em>tgl</em>, lalu isi
    <strong>H</strong> = Hadir, <strong>I</strong> = Izin, <strong>A</strong> = Alpha pada kolom tiap siswa.
    Total siswa: <strong><?= count($siswa); ?></strong>.
</div>

<div class="ttd">
    <div class="kol">
        Petugas Pengganti,
        <div class="ruang"></div>
        ( ............................................. )
    </div>
    <div class="kol">
        <?= h($tanggalCetak); ?><br>
        Pembina Ekstrakurikuler,
        <div class="ruang"></div>
        <strong><?= h($namaPembina); ?></strong>
    </div>
</div>
