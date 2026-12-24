<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Absensi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/theme.css') ?>?v=<?= (int) @filemtime(FCPATH . 'assets/css/theme.css'); ?>" rel="stylesheet">

    <style>
        /* tombol status hadir / izin / alpha */
        .seg {
            display: inline-flex;
            gap: 6px;
        }

        .seg .btn {
            min-width: 76px;
            font-weight: 600;
            border-radius: 10px !important;
        }

        .seg .btn-check:checked+.btn-outline-success {
            background: #16a34a;
            border-color: #16a34a;
            color: #fff;
            box-shadow: 0 4px 12px rgba(22, 163, 74, .35);
        }

        .seg .btn-check:checked+.btn-outline-warning {
            background: #f59e0b;
            border-color: #f59e0b;
            color: #fff;
            box-shadow: 0 4px 12px rgba(245, 158, 11, .35);
        }

        .seg .btn-check:checked+.btn-outline-danger {
            background: #dc2626;
            border-color: #dc2626;
            color: #fff;
            box-shadow: 0 4px 12px rgba(220, 38, 38, .35);
        }

        .rekap-chip {
            border-radius: 14px;
            padding: 12px 18px;
            color: #fff;
            min-width: 110px;
        }

        .rekap-chip .angka {
            font-size: 28px;
            font-weight: 700;
            line-height: 1;
        }

        .rekap-chip .label {
            font-size: 12px;
            opacity: .9;
        }

        .chip-hadir {
            background: linear-gradient(135deg, #22c55e, #15803d);
        }

        .chip-izin {
            background: linear-gradient(135deg, #fbbf24, #d97706);
        }

        .chip-alpha {
            background: linear-gradient(135deg, #f87171, #b91c1c);
        }

        .chip-total {
            background: linear-gradient(135deg, #6366f1, #4338ca);
        }

        .save-bar {
            position: sticky;
            bottom: 0;
            z-index: 20;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(8px);
            border-top: 1px solid #e5e7eb;
            margin: 24px -1.25rem -1.25rem;
            padding: 14px 1.25rem;
            border-radius: 0 0 16px 16px;
        }

        tr.baris-siswa.tersembunyi {
            display: none;
        }

        /* ---------- mobile: baris siswa jadi kartu ---------- */
        @media (max-width: 767.98px) {
            #tabelAbsen thead { display: none; }
            #tabelAbsen, #tabelAbsen tbody { display: block; }
            #tabelAbsen tr.baris-siswa {
                display: grid;
                grid-template-columns: 1fr auto;
                gap: 6px 10px;
                padding: 12px 4px;
                border-bottom: 1px solid #e5e7eb;
            }
            #tabelAbsen tr.baris-siswa.tersembunyi { display: none; }
            #tabelAbsen tr.baris-siswa td { display: block; border: 0; padding: 0; }
            #tabelAbsen td.nomor { display: none !important; }
            #tabelAbsen tr.baris-siswa td:nth-child(3) { text-align: right; font-size: 12px; color: #6b7280; }
            #tabelAbsen tr.baris-siswa td:nth-child(4) { grid-column: 1 / -1; }
            #tabelAbsen .seg { display: grid; grid-template-columns: repeat(3, 1fr); width: 100%; }
            #tabelAbsen .seg .btn { min-width: 0; padding: .5rem 0; }
            #tabelAbsen tr#barisKosong { display: block; }
            .rekap-chip { flex: 1 1 calc(50% - 8px); min-width: 0; }
            .save-bar { flex-direction: column; align-items: stretch !important; }
            .save-bar .btn { width: 100%; }
        }
    </style>
</head>

<body>

    <div class="d-flex">

        <?= $this->include('layout/sidebar') ?>

        <div class="flex-grow-1">

            <?= $this->include('layout/navbar') ?>

            <div class="content">

                <!-- HEADER HALAMAN -->
                <div class="page-hero mb-4">
                    <div>
                        <div class="hero-eyebrow"><i class="bi bi-clipboard-check"></i> Absensi Kegiatan</div>
                        <h3 class="mb-1"><?= e($namaEkstra); ?></h3>
                        <p class="mb-0 opacity-75">Catat kehadiran siswa pada setiap pertemuan, lalu lihat rekapnya di laporan kehadiran.</p>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?= site_url('siswa/siswa_aktif_pembina') ?>" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Siswa Aktif</a>
                        <?php if ($tahun) { ?>
                            <button type="button" class="btn btn-outline-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalManual">
                                <i class="bi bi-printer"></i> Absensi Manual
                            </button>
                        <?php } ?>
                        <a href="<?= site_url('siswa/laporan_absensi') ?><?= $tahun ? '?id_tahun=' . (int) $tahun['id_tahun'] : ''; ?>"
                            class="btn btn-warning btn-sm"><i class="bi bi-table"></i> Laporan Kehadiran</a>
                    </div>
                </div>

                <?php if ($pesan) { ?>
                    <div class="alert alert-<?= e($pesanTipe); ?> alert-dismissible fade show" role="alert">
                        <?= e($pesan); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <?php if (!$tahun) { ?>

                    <div class="card card-dashboard">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-calendar-x display-4 text-muted"></i>
                            <h5 class="mt-3">Tahun ajaran belum diatur</h5>
                            <p class="text-muted mb-0">Minta admin menambahkan tahun ajaran di menu
                                <strong>Pengaturan &rsaquo; Tahun Ajaran</strong> terlebih dahulu.</p>
                        </div>
                    </div>

                <?php } else { ?>

                    <!-- PILIH TAHUN AJARAN & TANGGAL -->
                    <div class="card card-dashboard mb-4">
                        <div class="card-body">
                            <form method="GET" id="formPilih" class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Tahun Ajaran</label>
                                    <select name="id_tahun" id="selTahun" class="form-select">
                                        <?php foreach ($semuaTahun as $t) { ?>
                                            <option value="<?= (int) $t['id_tahun']; ?>"
                                                data-mulai="<?= e($t['tgl_mulai']); ?>" data-selesai="<?= e($t['tgl_selesai']); ?>"
                                                <?= ((int) $t['id_tahun'] === (int) $tahun['id_tahun']) ? 'selected' : ''; ?>>
                                                <?= e($t['nama_tahun']); ?><?= $t['status'] === 'aktif' ? ' (aktif)' : ''; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Tanggal Pertemuan</label>
                                    <input type="date" name="tanggal" id="inpTanggal" class="form-control"
                                        value="<?= e($tanggal); ?>" min="<?= e($tahun['tgl_mulai']); ?>"
                                        max="<?= e($tahun['tgl_selesai']); ?>">
                                </div>
                                <div class="col-md-4">
                                    <div class="small text-muted">
                                        <i class="bi bi-calendar-range"></i> Cakupan:
                                        <?= e(formatTanggalIndo($tahun['tgl_mulai'])); ?> &ndash;
                                        <?= e(formatTanggalIndo($tahun['tgl_selesai'])); ?>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <?php if ($diLuarRentang) { ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i>
                            Tanggal yang dipilih berada di luar cakupan tahun ajaran <strong><?= e($tahun['nama_tahun']); ?></strong>.
                            Pilih tanggal di dalam rentang tersebut agar absensi bisa disimpan.
                        </div>
                    <?php } ?>

                    <!-- FORM ABSENSI -->
                    <div class="card card-dashboard mb-4">
                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <h5 class="mb-0">
                                    Pertemuan ke-<?= $nomorPertemuan; ?>
                                    <small class="text-muted fw-normal">&middot; <?= e(formatTanggalIndo($tanggal)); ?></small>
                                </h5>
                                <?php if ($modeUbah) { ?>
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-2">
                                        <i class="bi bi-pencil-square"></i> Sudah diabsen &mdash; mengubah data
                                    </span>
                                <?php } else { ?>
                                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-3 py-2">
                                        <i class="bi bi-plus-circle"></i> Pertemuan baru
                                    </span>
                                <?php } ?>
                            </div>

                            <?php if (empty($siswaList)) { ?>
                                <div class="text-center text-muted py-5">
                                    <i class="bi bi-people display-5"></i>
                                    <p class="mt-2 mb-0">Belum ada siswa aktif pada ekstrakurikuler ini.</p>
                                </div>
                            <?php } else { ?>

                                <form method="POST" id="formAbsensi">
                                    <input type="hidden" name="simpan_absensi" value="1">
                                    <input type="hidden" name="id_tahun" value="<?= (int) $tahun['id_tahun']; ?>">
                                    <input type="hidden" name="tanggal" value="<?= e($tanggal); ?>">
                                    <input type="hidden" name="rp" value="<?= (int) $halaman; ?>">

                                    <div class="row g-3 mb-3">
                                        <div class="col-lg-5">
                                            <label class="form-label fw-semibold">Topik / Kegiatan <span class="text-muted fw-normal">(opsional)</span></label>
                                            <input type="text" name="topik" maxlength="128" class="form-control"
                                                placeholder="Contoh: Latihan baris-berbaris"
                                                value="<?= e($pertemuanAda['topik'] ?? ''); ?>">
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <label class="form-label fw-semibold">Cari siswa</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                                <input type="text" id="cariSiswa" class="form-control" placeholder="Ketik nama...">
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6">
                                            <label class="form-label fw-semibold">Kelas</label>
                                            <select id="filterKelasAbsen" class="form-select">
                                                <option value="">Semua kelas</option>
                                                <?php foreach (array_keys($daftarKelas) as $nk) { ?>
                                                    <option value="<?= e($nk); ?>"><?= e($nk); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- REKAP LIVE -->
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <div class="rekap-chip chip-total"><div class="angka" id="cTotal">0</div><div class="label">Total siswa</div></div>
                                        <div class="rekap-chip chip-hadir"><div class="angka" id="cHadir">0</div><div class="label">Hadir</div></div>
                                        <div class="rekap-chip chip-izin"><div class="angka" id="cIzin">0</div><div class="label">Izin</div></div>
                                        <div class="rekap-chip chip-alpha"><div class="angka" id="cAlpha">0</div><div class="label">Alpha</div></div>
                                    </div>

                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <span class="small text-muted me-1">Tandai semua yang tampil:</span>
                                        <button type="button" class="btn btn-sm btn-outline-success" data-set="hadir">Hadir</button>
                                        <button type="button" class="btn btn-sm btn-outline-warning" data-set="izin">Izin</button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-set="alpha">Alpha</button>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0" id="tabelAbsen">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th style="width:50px;">No</th>
                                                    <th>Nama Siswa</th>
                                                    <th style="width:110px;">Kelas</th>
                                                    <th style="width:290px;" class="text-center">Kehadiran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $no = 0;
                                                foreach ($siswaList as $s) {
                                                    $no++;
                                                    $id = $s['id_ekstrasiswa'];
                                                    $cur = $statusLama[$id] ?? 'hadir';
                                                    ?>
                                                    <tr class="baris-siswa" data-nama="<?= e(mb_strtolower($s['nama_siswa'])); ?>"
                                                        data-kelas="<?= e($s['nama_kelas'] ?? ''); ?>">
                                                        <td class="nomor"><?= $no; ?></td>
                                                        <td>
                                                            <div class="fw-semibold"><?= e($s['nama_siswa']); ?></div>
                                                            <div class="small text-muted"><?= e($id); ?> &middot; <?= e($s['jk']); ?></div>
                                                        </td>
                                                        <td><?= e($s['nama_kelas'] ?? '-'); ?></td>
                                                        <td class="text-center">
                                                            <div class="seg">
                                                                <?php foreach (['hadir' => 'success', 'izin' => 'warning', 'alpha' => 'danger'] as $st => $warna) { ?>
                                                                    <input type="radio" class="btn-check" name="status[<?= e($id); ?>]"
                                                                        id="st_<?= e($id); ?>_<?= $st; ?>" value="<?= $st; ?>"
                                                                        <?= $cur === $st ? 'checked' : ''; ?>>
                                                                    <label class="btn btn-outline-<?= $warna; ?> btn-sm"
                                                                        for="st_<?= e($id); ?>_<?= $st; ?>"><?= ucfirst($st); ?></label>
                                                                <?php } ?>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                                <tr id="barisKosong" style="display:none;">
                                                    <td colspan="4" class="text-center text-muted py-4">Tidak ada siswa yang cocok.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="save-bar d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <span class="small text-muted">
                                            <i class="bi bi-info-circle"></i> Status awal <strong>Hadir</strong>; ubah hanya untuk siswa yang izin atau alpha.
                                        </span>
                                        <button type="submit" class="btn btn-primary px-4" <?= $diLuarRentang ? 'disabled' : ''; ?>>
                                            <i class="bi bi-check2-circle"></i> <?= $modeUbah ? 'Perbarui Absensi' : 'Simpan Absensi'; ?>
                                        </button>
                                    </div>
                                </form>

                            <?php } ?>
                        </div>
                    </div>

                    <!-- RIWAYAT PERTEMUAN -->
                    <div class="card card-dashboard">
                        <div class="card-body" id="riwayat">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Riwayat Pertemuan &middot; <?= e($tahun['nama_tahun']); ?></h5>
                                <span class="badge bg-primary rounded-pill"><?= count($riwayat); ?> pertemuan</span>
                            </div>

                            <?php if (empty($riwayat)) { ?>
                                <p class="text-muted mb-0">Belum ada pertemuan yang diabsen pada tahun ajaran ini.</p>
                            <?php } else { ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0 table-stack">
                                        <thead class="table-primary">
                                            <tr>
                                                <th style="width:60px;">Ke-</th>
                                                <th>Tanggal</th>
                                                <th>Topik</th>
                                                <th class="text-center">Hadir</th>
                                                <th class="text-center">Izin</th>
                                                <th class="text-center">Alpha</th>
                                                <th style="width:150px;" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($riwayatTampil as $i => $r) { ?>
                                                <tr>
                                                    <td data-label="Pertemuan ke-"><?= $totalRiwayat - ($mulaiR + $i); ?></td>
                                                    <td data-label="Tanggal"><?= e(formatTanggalIndo($r['tanggal'])); ?></td>
                                                    <td data-label="Topik"><?= e($r['topik'] ?: '-'); ?></td>
                                                    <td class="text-center" data-label="Hadir"><span class="badge bg-success"><?= (int) $r['hadir']; ?></span></td>
                                                    <td class="text-center" data-label="Izin"><span class="badge bg-warning text-dark"><?= (int) $r['izin']; ?></span></td>
                                                    <td class="text-center" data-label="Alpha"><span class="badge bg-danger"><?= (int) $r['alpha']; ?></span></td>
                                                    <td class="text-center" data-label="Aksi">
                                                        <a class="btn btn-sm btn-outline-primary"
                                                            href="?id_tahun=<?= (int) $tahun['id_tahun']; ?>&tanggal=<?= e($r['tanggal']); ?>&rp=<?= (int) $halaman; ?>"
                                                            title="Ubah"><i class="bi bi-pencil"></i></a>
                                                        <form method="POST" class="d-inline form-hapus-pertemuan">
                                                            <input type="hidden" name="hapus_pertemuan" value="1">
                                                            <input type="hidden" name="id_pertemuan" value="<?= (int) $r['id_pertemuan']; ?>">
                                                            <input type="hidden" name="id_tahun" value="<?= (int) $tahun['id_tahun']; ?>">
                                                            <input type="hidden" name="rp" value="<?= (int) $halaman; ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"
                                                                data-tanggal="<?= e(formatTanggalIndo($r['tanggal'])); ?>">
                                                                <i class="bi bi-trash"></i></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>

                                <?php renderPagination($halaman, $totalHalaman, function ($h) { return buatUrlHalaman(['rp' => $h], 'riwayat'); }, '', 'mt-4'); ?>
                            <?php } ?>
                        </div>
                    </div>

                <?php } ?>

            </div>
        </div>
    </div>

    <?php if ($tahun) { ?>
        <!-- MODAL: ABSENSI MANUAL (di luar .content agar tidak tertutup backdrop) -->
        <div class="modal fade" id="modalManual" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="GET" action="<?= site_url('siswa/cetak_absensi_manual') ?>" target="_blank" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-printer"></i> Cetak Absensi Manual</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted">
                            Untuk saat pembina berhalangan hadir. Cetak lembar kosong, serahkan ke petugas pengganti
                            untuk diisi tangan, lalu masukkan datanya ke sistem lewat halaman ini.
                        </p>
                        <input type="hidden" name="id_tahun" value="<?= (int) $tahun['id_tahun']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <select name="kelas" class="form-select">
                                <option value="">Semua kelas</option>
                                <?php foreach (array_keys($daftarKelas) as $nk) { ?>
                                    <option value="<?= e($nk); ?>"><?= e($nk); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label">Jumlah kolom pertemuan</label>
                                <input type="number" name="kolom" class="form-control" min="1" max="20" value="5">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Mulai dari pertemuan ke-</label>
                                <input type="number" name="mulai" class="form-control" min="1" value="<?= (int) $nomorPertemuan; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-file-earmark-pdf"></i> Cetak / Simpan PDF</button>
                    </div>
                </form>
            </div>
        </div>
    <?php } ?>

    <script>
        // ganti tahun ajaran / tanggal -> muat ulang halaman
        const formPilih = document.getElementById('formPilih');
        if (formPilih) {
            const selTahun = document.getElementById('selTahun');
            const inpTanggal = document.getElementById('inpTanggal');

            selTahun.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                const hari = inpTanggal.value;
                // jika tanggal di luar rentang tahun terpilih, pakai tanggal mulai (atau hari ini bila masuk rentang)
                const today = new Date().toISOString().slice(0, 10);
                if (hari < opt.dataset.mulai || hari > opt.dataset.selesai) {
                    inpTanggal.value = (today >= opt.dataset.mulai && today <= opt.dataset.selesai) ? today : opt.dataset.mulai;
                }
                formPilih.submit();
            });
            inpTanggal.addEventListener('change', function () {
                if (this.value) {
                    // tahun ajaran mengikuti pertemuan yang sudah ada / pilihan saat ini
                    formPilih.submit();
                }
            });
        }

        // rekap live + filter + tandai semua
        const baris = Array.from(document.querySelectorAll('tr.baris-siswa'));

        function hitung() {
            let h = 0, i = 0, a = 0;
            baris.forEach(tr => {
                const r = tr.querySelector('input[type=radio]:checked');
                if (!r) return;
                if (r.value === 'hadir') h++;
                else if (r.value === 'izin') i++;
                else if (r.value === 'alpha') a++;
            });
            const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
            set('cTotal', baris.length); set('cHadir', h); set('cIzin', i); set('cAlpha', a);
        }

        function terapkanFilter() {
            const q = (document.getElementById('cariSiswa')?.value || '').trim().toLowerCase();
            const k = document.getElementById('filterKelasAbsen')?.value || '';
            let tampil = 0;
            baris.forEach(tr => {
                const cocok = (!q || tr.dataset.nama.includes(q)) && (!k || tr.dataset.kelas === k);
                tr.classList.toggle('tersembunyi', !cocok);
                if (cocok) { tampil++; tr.querySelector('.nomor').textContent = tampil; }
            });
            const kosong = document.getElementById('barisKosong');
            if (kosong) kosong.style.display = (tampil === 0) ? '' : 'none';
        }

        baris.forEach(tr => tr.querySelectorAll('input[type=radio]').forEach(r => r.addEventListener('change', hitung)));
        document.getElementById('cariSiswa')?.addEventListener('input', terapkanFilter);
        document.getElementById('filterKelasAbsen')?.addEventListener('change', terapkanFilter);

        document.querySelectorAll('[data-set]').forEach(btn => {
            btn.addEventListener('click', function () {
                const st = this.dataset.set;
                baris.forEach(tr => {
                    if (tr.classList.contains('tersembunyi')) return;
                    const r = tr.querySelector('input[type=radio][value="' + st + '"]');
                    if (r) r.checked = true;
                });
                hitung();
            });
        });
        hitung();

        // konfirmasi hapus pertemuan
        document.querySelectorAll('.form-hapus-pertemuan').forEach(f => {
            f.addEventListener('submit', function (ev) {
                ev.preventDefault();
                const tgl = this.querySelector('button').dataset.tanggal;
                Swal.fire({
                    title: 'Hapus pertemuan?',
                    text: 'Pertemuan ' + tgl + ' beserta seluruh data absensinya akan dihapus permanen.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545',
                    reverseButtons: true
                }).then(res => { if (res.isConfirmed) f.submit(); });
            });
        });

        // peringatan sebelum menutup halaman jika ada perubahan yang belum disimpan
        let berubah = false;
        document.getElementById('formAbsensi')?.addEventListener('change', () => { berubah = true; });
        document.getElementById('formAbsensi')?.addEventListener('submit', () => { berubah = false; });
        window.addEventListener('beforeunload', ev => { if (berubah) { ev.preventDefault(); ev.returnValue = ''; } });
    </script>

</body>

</html>
