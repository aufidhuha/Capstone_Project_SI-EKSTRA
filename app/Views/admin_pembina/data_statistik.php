<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Data Statistik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            overflow-x: hidden;
            background: #f4f6f9;
        }

        .content {
            flex: 1;
            padding: 30px;
        }

        .card-dashboard {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        }
    </style>
    <link href="<?= base_url('assets/css/theme.css') ?>?v=<?= (int) @filemtime(FCPATH . 'assets/css/theme.css'); ?>" rel="stylesheet">
</head>

<body>

    <div class="d-flex">

        <!-- Sidebar -->
        <?= $this->include('layout/sidebar') ?>

        <!-- Main Area -->
        <div class="flex-grow-1">

            <!-- Navbar -->
            <?= $this->include('layout/navbar') ?>

            <!-- Content -->
            <div class="content">

                <!-- Judul -->
                <div class="mb-4 d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <h3 class="fw-bold">
                            <i class="bi bi-bar-chart-line-fill text-primary"></i>
                            Statistik Ekstrakurikuler
                        </h3>

                        <p class="text-muted mb-0">
                            Statistik peserta dan kehadiran ekstrakurikuler per tahun ajaran.
                        </p>
                    </div>

                    <?php if ($tahun): ?>
                        <a href="<?= site_url('admin_pembina/cetak_statistik') ?>?id_tahun=<?= (int) $tahun['id_tahun']; ?>" target="_blank"
                            class="btn btn-danger">
                            <i class="bi bi-file-earmark-pdf"></i>
                            Simpan PDF
                        </a>
                    <?php endif; ?>
                </div>

                <?php if (!$tahun): ?>

                    <div class="alert alert-warning">
                        Belum ada tahun ajaran. Tambahkan dulu di menu <strong>Pengaturan &rsaquo; Tahun Ajaran</strong>.
                    </div>

                <?php else: ?>

                <!-- Pilih tahun ajaran -->
                <div class="card card-dashboard mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Tahun Ajaran</label>
                                <select name="id_tahun" class="form-select" onchange="this.form.submit()">
                                    <?php foreach ($semuaTahun as $t): ?>
                                        <option value="<?= (int) $t['id_tahun']; ?>"
                                            <?= ((int) $t['id_tahun'] === (int) $tahun['id_tahun']) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($t['nama_tahun']); ?><?= $t['status'] === 'aktif' ? ' (aktif)' : ''; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-8 small text-muted">
                                <i class="bi bi-calendar-range"></i>
                                <?= htmlspecialchars(formatTanggalIndo($tahun['tgl_mulai'])); ?> &ndash;
                                <?= htmlspecialchars(formatTanggalIndo($tahun['tgl_selesai'])); ?>.
                                <?= $tahun['status'] === 'aktif' ? 'Tahun ajaran aktif: jumlah siswa mencakup siswa aktif saat ini dan siswa yang sudah tercatat absensinya.' : 'Jumlah siswa dihitung dari siswa yang tercatat absensinya pada tahun ajaran ini.'; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Ringkasan -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-lg-3"><div class="stat-mini"><span class="num"><?= $totPertemuan; ?></span><span class="lbl">Total Pertemuan</span></div></div>
                    <div class="col-6 col-lg-3"><div class="stat-mini"><span class="num text-success"><?= $totHadir; ?></span><span class="lbl">Hadir (<?= $persenHadir; ?>%)</span></div></div>
                    <div class="col-6 col-lg-3"><div class="stat-mini"><span class="num text-warning"><?= $totIzin; ?></span><span class="lbl">Izin</span></div></div>
                    <div class="col-6 col-lg-3"><div class="stat-mini"><span class="num text-danger"><?= $totAlpha; ?></span><span class="lbl">Alpha</span></div></div>
                </div>

                <!-- Diagram dan Tabel -->
                <div class="row g-3">

                    <!-- Diagram -->
                    <div class="col-lg-7">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center gap-2">
                                <span><i class="bi bi-bar-chart-fill"></i> Diagram Peserta &middot; <?= htmlspecialchars($tahun['nama_tahun']); ?></span>
                                <span class="badge bg-light text-primary"><?= $jmlEkstra; ?> ekstrakurikuler</span>
                            </div>
                            <div class="card-body p-2 p-md-3">
                                <?php if ($jmlEkstra > 0): ?>
                                    <div class="stat-scroll stat-scroll--chart">
                                        <div class="stat-chart" style="height: <?= (int) $tinggiChart; ?>px">
                                            <canvas id="chartEkstra"></canvas>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <p class="text-center text-muted py-4 mb-0">Belum ada data ekstrakurikuler.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Detail -->
                    <div class="col-lg-5">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-success text-white">
                                <i class="bi bi-table"></i> Detail Statistik
                            </div>
                            <div class="card-body p-0">

                                <?php if ($jmlEkstra === 0): ?>
                                    <p class="text-center text-muted py-4 mb-0">Belum ada data ekstrakurikuler.</p>
                                <?php else: ?>

                                    <!-- Tablet & desktop: tabel -->
                                    <div class="stat-scroll d-none d-md-block">
                                        <table class="table table-hover mb-0 stat-tabel">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th>Ekstrakurikuler</th>
                                                    <th class="text-center">Siswa</th>
                                                    <th class="text-center">Pert.</th>
                                                    <th class="text-center">H</th>
                                                    <th class="text-center">I</th>
                                                    <th class="text-center">A</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($dataStatistik as $i => $d): ?>
                                                    <tr>
                                                        <td class="text-center"><?= $i + 1; ?></td>
                                                        <td><?= htmlspecialchars($d['nama_ekstra']); ?></td>
                                                        <td class="text-center fw-semibold"><?= (int) $d['jumlah']; ?></td>
                                                        <td class="text-center"><?= (int) $d['pertemuan']; ?></td>
                                                        <td class="text-center text-success"><?= (int) $d['hadir']; ?></td>
                                                        <td class="text-center text-warning"><?= (int) $d['izin']; ?></td>
                                                        <td class="text-center text-danger"><?= (int) $d['alpha']; ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- HP: daftar kartu (tabel 7 kolom terlalu sempit) -->
                                    <div class="stat-scroll d-md-none">
                                        <?php foreach ($dataStatistik as $i => $d): ?>
                                            <div class="stat-item">
                                                <div class="stat-item__top">
                                                    <span class="stat-item__no"><?= $i + 1; ?></span>
                                                    <span class="stat-item__nama"><?= htmlspecialchars($d['nama_ekstra']); ?></span>
                                                    <span class="stat-item__siswa"><b><?= (int) $d['jumlah']; ?></b> siswa</span>
                                                </div>
                                                <div class="stat-item__bar" aria-hidden="true"><span style="width: <?= round((int) $d['jumlah'] / $maksSiswa * 100); ?>%"></span></div>
                                                <div class="stat-item__chips">
                                                    <span class="c-pert">Pertemuan <b><?= (int) $d['pertemuan']; ?></b></span>
                                                    <span class="c-h">Hadir <b><?= (int) $d['hadir']; ?></b></span>
                                                    <span class="c-i">Izin <b><?= (int) $d['izin']; ?></b></span>
                                                    <span class="c-a">Alpha <b><?= (int) $d['alpha']; ?></b></span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                <?php endif; ?>

                            </div>
                        </div>
                    </div>

                </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        const elChart = document.getElementById('chartEkstra');
        if (elChart) {
            const labelEkstra = <?= json_encode($labelEkstra, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE); ?>;
            const jumlahSiswa = <?= json_encode($jumlahSiswa, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

            // angka jumlah siswa di ujung tiap batang (semua ekstrakurikuler tampil, jadi angka langsung terbaca)
            const labelAngka = {
                id: 'labelAngka',
                afterDatasetsDraw(chart) {
                    const { ctx } = chart;
                    const meta = chart.getDatasetMeta(0);
                    ctx.save();
                    ctx.font = '600 12px system-ui, sans-serif';
                    ctx.fillStyle = '#374151';
                    ctx.textBaseline = 'middle';
                    meta.data.forEach((bar, i) => ctx.fillText(jumlahSiswa[i], bar.x + 6, bar.y));
                    ctx.restore();
                }
            };

            // nama panjang dipotong sesuai lebar layar; nama lengkap tetap tampil di tooltip
            function potong(teks) {
                const w = window.innerWidth;
                const maks = w < 576 ? 13 : (w < 992 ? 24 : 22);
                return teks.length > maks ? teks.slice(0, maks - 1) + '…' : teks;
            }

            new Chart(elChart.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labelEkstra,
                    datasets: [{
                        label: 'Jumlah Siswa',
                        data: jumlahSiswa,
                        backgroundColor: '#0d6efd',
                        borderRadius: 6,
                        maxBarThickness: 22
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { right: 18 } },
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, grace: '8%', ticks: { precision: 0 } },
                        y: {
                            grid: { display: false },
                            ticks: {
                                autoSkip: false,
                                callback: function (v) { return potong(this.getLabelForValue(v)); }
                            }
                        }
                    }
                },
                plugins: [labelAngka]
            });
        }
    </script>

</body>

</html>