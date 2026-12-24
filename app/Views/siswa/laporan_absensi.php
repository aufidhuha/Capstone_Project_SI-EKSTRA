<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Laporan Kehadiran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/theme.css') ?>?v=<?= (int) @filemtime(FCPATH . 'assets/css/theme.css'); ?>" rel="stylesheet">

    <style>
        .tabel-laporan-wrap {
            overflow: auto;
            max-height: 70vh;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        table.laporan {
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
            width: max-content;
            min-width: 100%;
        }

        table.laporan th,
        table.laporan td {
            border-right: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
            padding: 6px 8px;
            text-align: center;
            white-space: nowrap;
        }

        table.laporan thead th {
            position: sticky;
            top: 0;
            background: #e0e7ff;
            color: #312e81;
            z-index: 3;
        }

        table.laporan thead tr:nth-child(2) th {
            top: 34px;
        }

        table.laporan thead tr.baris-tgl th {
            top: 68px;
            font-size: 11px;
            font-weight: 500;
        }

        table.laporan .stk1,
        table.laporan .stk2 {
            position: sticky;
            background: #fff;
            z-index: 2;
            text-align: left;
        }

        table.laporan .stk1 {
            left: 0;
            min-width: 42px;
            text-align: center;
        }

        table.laporan .stk2 {
            left: 42px;
            min-width: 210px;
            box-shadow: 2px 0 4px rgba(0, 0, 0, .05);
        }

        table.laporan thead .stk1,
        table.laporan thead .stk2 {
            background: #e0e7ff;
            z-index: 4;
        }

        td.c-izin {
            background: #fde047;
            font-weight: 700;
            color: #713f12;
        }

        td.c-alpha {
            background: #ef4444;
            font-weight: 700;
            color: #fff;
        }

        td.c-kosong {
            background: #f3f4f6;
            color: #9ca3af;
        }

        td.t-hadir {
            font-weight: 700;
            background: #f0fdf4;
        }

        td.t-izin {
            font-weight: 700;
            background: #fefce8;
        }

        td.t-alpha {
            font-weight: 700;
            background: #fef2f2;
        }

        .legend span.kotak {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            vertical-align: middle;
            margin-right: 6px;
        }

        /* ---------- tampilan mobile: kartu per siswa ---------- */
        .siswa-card {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            background: #fff;
            padding: 12px 14px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(30, 27, 75, .05);
        }

        .siswa-card .sc-head {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .siswa-card .sc-no {
            flex: 0 0 28px;
            height: 28px;
            border-radius: 50%;
            background: #e0e7ff;
            color: #312e81;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .siswa-card .sc-nama {
            font-weight: 700;
            font-size: 14px;
            line-height: 1.25;
        }

        .siswa-card .sc-kelas {
            font-size: 12px;
            color: #6b7280;
        }

        .siswa-card .sc-total {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin: 10px 0;
        }

        .siswa-card .tot {
            border-radius: 10px;
            padding: 6px 4px;
            text-align: center;
            line-height: 1.1;
        }

        .siswa-card .tot b {
            display: block;
            font-size: 20px;
        }

        .siswa-card .tot small {
            font-size: 11px;
            font-weight: 600;
        }

        .siswa-card .tot.h { background: #f0fdf4; color: #15803d; }
        .siswa-card .tot.i { background: #fefce8; color: #a16207; }
        .siswa-card .tot.a { background: #fef2f2; color: #b91c1c; }

        .siswa-card .sc-strip {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 6px;
            padding-top: 8px;
            border-top: 1px dashed #e5e7eb;
        }

        .siswa-card .pc {
            text-align: center;
            font-size: 10px;
            color: #6b7280;
            line-height: 1.2;
        }

        .siswa-card .pc .box {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 28px;
            margin: 2px 0;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12px;
            color: #15803d;
            background: #fff;
        }

        .siswa-card .pc .box.s-izin { background: #fde047; border-color: #fde047; color: #713f12; }
        .siswa-card .pc .box.s-alpha { background: #ef4444; border-color: #ef4444; color: #fff; }
        .siswa-card .pc .box.s-kosong { background: #f3f4f6; color: #9ca3af; }

        @media (max-width: 767.98px) {
            .legend { font-size: 12px; gap: 8px 14px !important; }
        }
    </style>
</head>

<body>

    <div class="d-flex">

        <?= $this->include('layout/sidebar') ?>

        <div class="flex-grow-1">

            <?= $this->include('layout/navbar') ?>

            <div class="content">

                <div class="page-hero mb-4">
                    <div>
                        <div class="hero-eyebrow"><i class="bi bi-table"></i> Laporan Kehadiran</div>
                        <h3 class="mb-1"><?= e($namaEkstra); ?></h3>
                        <p class="mb-0 opacity-75">Rekap kehadiran siswa dari seluruh pertemuan yang sudah diabsen.</p>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?= site_url('siswa/siswa_aktif_pembina') ?>" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Siswa Aktif</a>
                        <a href="<?= site_url('siswa/absensi') ?><?= $tahun ? '?id_tahun=' . (int) $tahun['id_tahun'] : ''; ?>"
                            class="btn btn-warning btn-sm"><i class="bi bi-clipboard-check"></i> Isi Absensi</a>
                    </div>
                </div>

                <?php if (!$tahun) { ?>

                    <div class="card card-dashboard">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-calendar-x display-4 text-muted"></i>
                            <h5 class="mt-3">Tahun ajaran belum diatur</h5>
                            <p class="text-muted mb-0">Minta admin menambahkan tahun ajaran di menu
                                <strong>Pengaturan &rsaquo; Tahun Ajaran</strong>.</p>
                        </div>
                    </div>

                <?php } else { ?>

                    <div class="card card-dashboard">
                        <div class="card-body">

                            <form method="GET" class="row g-3 align-items-end mb-4" id="formLaporan">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Tahun Ajaran</label>
                                    <select name="id_tahun" class="form-select" onchange="this.form.submit()">
                                        <?php foreach ($semuaTahun as $t) { ?>
                                            <option value="<?= (int) $t['id_tahun']; ?>"
                                                <?= ((int) $t['id_tahun'] === (int) $tahun['id_tahun']) ? 'selected' : ''; ?>>
                                                <?= e($t['nama_tahun']); ?><?= $t['status'] === 'aktif' ? ' (aktif)' : ''; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Kelas</label>
                                    <select name="kelas" class="form-select" onchange="this.form.submit()">
                                        <option value="">Semua kelas</option>
                                        <?php foreach (array_keys($daftarKelas) as $nk) { ?>
                                            <option value="<?= e($nk); ?>" <?= $kelas === $nk ? 'selected' : ''; ?>><?= e($nk); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <a class="btn btn-danger <?= ($jmlPertemuan === 0 || empty($siswa)) ? 'disabled' : ''; ?>"
                                        target="_blank"
                                        href="<?= site_url('siswa/cetak_absensi') ?>?id_tahun=<?= (int) $tahun['id_tahun']; ?>&kelas=<?= urlencode($kelas); ?>">
                                        <i class="bi bi-file-earmark-pdf"></i> Cetak / Simpan PDF
                                    </a>
                                </div>
                            </form>

                            <!-- RINGKASAN -->
                            <div class="row g-3 mb-4">
                                <div class="col-6 col-md-3">
                                    <div class="stat-mini"><span class="num"><?= $jmlPertemuan; ?></span><span class="lbl">Pertemuan</span></div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="stat-mini"><span class="num text-success"><?= $totH; ?></span><span class="lbl">Total Hadir</span></div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="stat-mini"><span class="num text-warning"><?= $totI; ?></span><span class="lbl">Total Izin</span></div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="stat-mini"><span class="num text-danger"><?= $totA; ?></span><span class="lbl">Total Alpha</span></div>
                                </div>
                            </div>

                            <div class="legend small mb-3 d-flex flex-wrap gap-3">
                                <span><span class="kotak" style="background:#fff"></span>Hadir (kosong / H)</span>
                                <span><span class="kotak" style="background:#fde047"></span>Izin (kuning)</span>
                                <span><span class="kotak" style="background:#ef4444"></span>Alpha (merah)</span>
                                <span><span class="kotak" style="background:#f3f4f6"></span>Belum tercatat</span>
                            </div>

                            <?php if ($jmlPertemuan === 0) { ?>
                                <div class="text-center text-muted py-5">
                                    <i class="bi bi-clipboard-x display-5"></i>
                                    <p class="mt-2 mb-3">Belum ada pertemuan yang diabsen pada tahun ajaran <?= e($tahun['nama_tahun']); ?>.</p>
                                    <a href="<?= site_url('siswa/absensi') ?>?id_tahun=<?= (int) $tahun['id_tahun']; ?>" class="btn btn-primary">
                                        <i class="bi bi-clipboard-check"></i> Mulai Absensi
                                    </a>
                                </div>
                            <?php } elseif (empty($siswa)) { ?>
                                <p class="text-muted text-center py-4 mb-0">Tidak ada siswa untuk filter ini.</p>
                            <?php } else { ?>

                                <div class="small text-muted mb-2">
                                    Menampilkan pertemuan ke-<?= $mulaiP + 1; ?>&ndash;<?= $mulaiP + $jmlTampil; ?> dari <?= $jmlPertemuan; ?>.
                                    Kolom <strong>H / I / A</strong> adalah jumlah dari seluruh pertemuan.
                                </div>

                                <!-- DESKTOP / TABLET: tabel -->
                                <div class="tabel-laporan-wrap d-none d-md-block">
                                    <table class="laporan">
                                        <thead>
                                            <tr>
                                                <th class="stk1" rowspan="2">No</th>
                                                <th class="stk2" rowspan="2">Nama Siswa</th>
                                                <th rowspan="2">Kelas</th>
                                                <th colspan="<?= $jmlTampil; ?>">Pertemuan ke-</th>
                                                <th colspan="3" title="Jumlah dari seluruh pertemuan">Jumlah</th>
                                            </tr>
                                            <tr>
                                                <?php foreach ($pertemuanTampil as $i => $p) { ?>
                                                    <th title="<?= e(formatTanggalIndo($p['tanggal']) . ($p['topik'] ? ' — ' . $p['topik'] : '')); ?>"><?= $mulaiP + $i + 1; ?></th>
                                                <?php } ?>
                                                <th class="text-success">H</th>
                                                <th class="text-warning">I</th>
                                                <th class="text-danger">A</th>
                                            </tr>
                                            <tr class="baris-tgl">
                                                <th class="stk1"></th>
                                                <th class="stk2">Tanggal</th>
                                                <th></th>
                                                <?php foreach ($pertemuanTampil as $p) { ?>
                                                    <th><?= e(formatTanggalIndo($p['tanggal'], true)); ?></th>
                                                <?php } ?>
                                                <th></th><th></th><th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($siswa as $n => $s) { ?>
                                                <tr>
                                                    <td class="stk1"><?= $n + 1; ?></td>
                                                    <td class="stk2"><?= e($s['nama_siswa']); ?></td>
                                                    <td><?= e($s['nama_kelas'] ?? '-'); ?></td>
                                                    <?php foreach ($pertemuanTampil as $p) {
                                                        $st = $s['status'][$p['id_pertemuan']];
                                                        if ($st === 'izin') {
                                                            echo '<td class="c-izin" title="Izin">I</td>';
                                                        } elseif ($st === 'alpha') {
                                                            echo '<td class="c-alpha" title="Alpha">A</td>';
                                                        } elseif ($st === 'hadir') {
                                                            echo '<td title="Hadir"></td>';
                                                        } else {
                                                            echo '<td class="c-kosong" title="Belum tercatat">&ndash;</td>';
                                                        }
                                                    } ?>
                                                    <td class="t-hadir"><?= $s['hadir']; ?></td>
                                                    <td class="t-izin"><?= $s['izin']; ?></td>
                                                    <td class="t-alpha"><?= $s['alpha']; ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <p class="small text-muted mt-2 mb-0 d-none d-md-block"><i class="bi bi-info-circle"></i> Arahkan kursor ke nomor pertemuan untuk melihat tanggal &amp; topik.</p>

                                <!-- MOBILE: kartu per siswa (H / I / A selalu terlihat) -->
                                <div class="d-md-none">
                                    <?php foreach ($siswa as $n => $s) { ?>
                                        <div class="siswa-card">
                                            <div class="sc-head">
                                                <span class="sc-no"><?= $n + 1; ?></span>
                                                <div>
                                                    <div class="sc-nama"><?= e($s['nama_siswa']); ?></div>
                                                    <div class="sc-kelas">Kelas <?= e($s['nama_kelas'] ?? '-'); ?></div>
                                                </div>
                                            </div>
                                            <div class="sc-total">
                                                <div class="tot h"><b><?= (int) $s['hadir']; ?></b><small>Hadir</small></div>
                                                <div class="tot i"><b><?= (int) $s['izin']; ?></b><small>Izin</small></div>
                                                <div class="tot a"><b><?= (int) $s['alpha']; ?></b><small>Alpha</small></div>
                                            </div>
                                            <div class="sc-strip">
                                                <?php foreach ($pertemuanTampil as $i => $p) {
                                                    $st = $s['status'][$p['id_pertemuan']];
                                                    $map = ['hadir' => ['s-hadir', 'H'], 'izin' => ['s-izin', 'I'], 'alpha' => ['s-alpha', 'A']];
                                                    [$kls, $huruf] = $map[$st] ?? ['s-kosong', '–'];
                                                    ?>
                                                    <div class="pc">
                                                        <div>Ke-<?= $mulaiP + $i + 1; ?></div>
                                                        <div class="box <?= $kls; ?>"><?= $huruf; ?></div>
                                                        <div><?= e(formatTanggalIndo($p['tanggal'], true)); ?></div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>

                                <?php renderPagination($halaman, $totalHalaman, function ($h) { return buatUrlHalaman(['hal' => $h]); }, '', 'mt-4'); ?>

                            <?php } ?>
                        </div>
                    </div>

                <?php } ?>

            </div>
        </div>
    </div>

</body>

</html>
