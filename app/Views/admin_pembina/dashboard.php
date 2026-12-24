<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Dashboard</title>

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

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: white;
        }

        .card-dashboard {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        }

        .info-card {
            border: none;
            border-radius: 4px;
            color: white;
            position: relative;
            overflow: hidden;
            transition: .3s;
        }

        .info-card:hover {
            transform: translateY(-3px);
        }

        .info-card .card-body {
            padding: 15px;
            position: relative;
            z-index: 2;
        }

        .info-card h2 {
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 0;
            padding-bottom: 8px;
        }

        .info-card h6 {
            font-size: 15px;
            font-weight: 400;
            text-transform: none;
            margin-bottom: 0;
        }

        .info-card .icon {
            position: absolute;
            padding-top: 8px;
            top: -10px;
            right: 15px;
            font-size: 48px;
            color: rgba(0, 0, 0, 0.15);
            z-index: 1;
        }

        .info-card .more-info {
            display: block;
            position: relative;
            z-index: 2;
            background: rgba(0, 0, 0, 0.1);
            color: white;
            text-decoration: none;
            padding: 6px 15px;
            font-size: 13px;
            text-align: center;
            transition: .2s;
        }

        .info-card .more-info:hover {
            background: rgba(0, 0, 0, 0.25);
            color: white;
        }
    </style>
    <link href="<?= base_url('assets/css/theme.css') ?>?v=<?= (int) @filemtime(FCPATH . 'assets/css/theme.css'); ?>" rel="stylesheet">
</head>

<body>

    <div class="d-flex">

        <?= $this->include('layout/sidebar') ?>

        <!-- Sidebar -->

        <!-- Main Area -->
        <div class="flex-grow-1">

            <!-- Navbar -->
            <?= $this->include('layout/navbar') ?>

            <!-- Content -->
            <div class="content">

                <div class="card card-dashboard">
                    <div class="card-body my-2 mx-2">

                        <?php
                        if ($role == 'pembina') {
                            if ($ingatNaikKelas) { ?>
                                <div class="alert alert-info d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                    <span><i class="bi bi-info-circle"></i> Tahun ajaran aktif sekarang
                                        <strong><?= esc($ingatNaikKelas['nama_tahun']); ?></strong>.
                                        Jika ada siswa yang naik kelas, atur di menu <strong>Naik Kelas</strong>. Siswa baru tidak perlu diubah.</span>
                                    <span class="d-flex gap-2">
                                        <a href="<?= site_url('siswa/abaikan_naik_kelas') ?>" class="btn btn-outline-secondary btn-sm">Nanti saja</a>
                                        <a href="<?= site_url('siswa/naik_kelas') ?>" class="btn btn-primary btn-sm">Buka Naik Kelas</a>
                                    </span>
                                </div>
                            <?php }
                        } ?>

                        <div class="page-hero">
                            <div>
                                <div class="hero-eyebrow"><i class="bi bi-stars"></i> SI-EKSTRA</div>
                                <h3>
                                    Selamat Datang,
                                    <?php if ($role == 'admin'): ?>
                                        <?= esc($namaPengguna); ?>
                                    <?php elseif ($role == 'pembina'): ?>
                                        Pembina <?= esc($dataEkstra['nama_ekstra'] ?? '-'); ?>
                                    <?php endif; ?>
                                </h3>
                                <p class="mb-0 mt-1 opacity-75">
                                    <?= $role == 'admin' ? 'Kelola data master, tahun ajaran, dan pantau seluruh kegiatan ekstrakurikuler.' : 'Kelola siswa dan catat kehadiran kegiatan ekstrakurikuler Anda.'; ?>
                                </p>
                            </div>
                            <?php if ($role == 'pembina'): ?>
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="<?= site_url('siswa/absensi') ?>" class="btn btn-warning"><i class="bi bi-clipboard-check"></i> Isi Absensi</a>
                                    <a href="<?= site_url('siswa/laporan_absensi') ?>" class="btn btn-light"><i class="bi bi-table"></i> Laporan Kehadiran</a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($role == 'admin'): ?>

                            <div class="row my-4">

                                <!-- Total Kelas -->
                                <div class="col-md-3 mb-3">
                                    <div class="card info-card bg-primary shadow-sm">
                                        <div class="card-body">
                                            <h2><?= $totalKelas ?></h2>
                                            <h6>Total Kelas</h6>
                                            <i class="bi bi-building icon"></i>
                                        </div>
                                        <a href="<?= site_url('admin_pembina/data_kelas') ?>" class="more-info">
                                            More Info <i class="bi bi-arrow-right-circle"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Total Pembina -->
                                <div class="col-md-3 mb-3">
                                    <div class="card info-card bg-success shadow-sm">
                                        <div class="card-body">
                                            <h2><?= $totalPembina ?></h2>
                                            <h6>Total Pembina</h6>
                                            <i class="bi bi-person-workspace icon"></i>
                                        </div>
                                        <a href="<?= site_url('admin_pembina/data_pembina') ?>" class="more-info">
                                            More Info <i class="bi bi-arrow-right-circle"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Total Ekstrakurikuler -->
                                <div class="col-md-3 mb-3">
                                    <div class="card info-card bg-warning shadow-sm">
                                        <div class="card-body">
                                            <h2><?= $totalEkstra ?></h2>
                                            <h6>Total Ekstrakurikuler</h6>
                                            <i class="bi bi-list-stars icon"></i>
                                        </div>
                                        <a href="<?= site_url('admin_pembina/data_ekstra') ?>" class="more-info">
                                            More Info <i class="bi bi-arrow-right-circle"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Total Siswa -->
                                <div class="col-md-3 mb-3">
                                    <div class="card info-card bg-danger shadow-sm">
                                        <div class="card-body">
                                            <h2><?= $totalSiswa ?></h2>
                                            <h6>Total Siswa</h6>
                                            <i class="bi bi-people-fill icon"></i>
                                        </div>
                                        <a href="<?= site_url('siswa/siswa_admin') ?>" class="more-info">
                                            More Info <i class="bi bi-arrow-right-circle"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>

                            <div class="card card-dashboard mt-3">

                                <div class="card-header">

                                    <h4 class="mb-0">
                                        Informasi Lembaga
                                    </h4>

                                </div>

                                <div class="card-body">

                                    <div class="row align-items-center">

                                        <div class="col-md-3 text-center">

                                            <img src="../img/<?= esc(!empty($bio['logo']) ? rawurlencode($bio['logo']) : 'SI-EKSTRA%20320.png'); ?>"
                                                alt="Logo Sekolah" class="img-thumbnail" style="     width:200px;
                                                height:200px;
                                                object-fit:contain;
                                                background:#fff;
                                                padding:10px; ">

                                        </div>

                                        <div class="col-md-9">

                                            <h4 class="fw-bold mb-4 mt-2">
                                                <?= esc($bio['nama_sekolah'] ?? ''); ?>
                                            </h4>

                                            <p>
                                                <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                                                <?= esc($bio['alamat'] ?? ''); ?>
                                            </p>

                                            <p>
                                                <i class="bi bi-mailbox text-primary me-2"></i>
                                                <?= esc($bio['kodepos'] ?? ''); ?>
                                            </p>

                                            <p>
                                                <i class="bi bi-telephone-fill text-primary me-2"></i>
                                                <?= esc($bio['telepon'] ?? ''); ?>
                                            </p>

                                            <p>
                                                <i class="bi bi-envelope-fill text-primary me-2"></i>
                                                <?= esc($bio['email'] ?? ''); ?>
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        <?php elseif ($role == 'pembina'): ?>

                            <div class="row py-2">

                                <!-- Statistik -->
                                <div class="row mt-4">

                                    <div class="col-md-4 mb-3">
                                        <div class="card info-card bg-primary shadow-sm">
                                            <div class="card-body">
                                                <h2><?= $totalAktif ?></h2>
                                                <h6>Total Siswa Aktif</h6>
                                                <i class="bi bi-person-check-fill icon"></i>
                                            </div>
                                            <a href="<?= site_url('siswa/siswa_aktif_pembina') ?>" class="more-info">
                                                More Info <i class="bi bi-arrow-right-circle"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="card info-card bg-warning shadow-sm">
                                            <div class="card-body">
                                                <h2><?= $totalTidakAktif ?></h2>
                                                <h6>Total Siswa Tidak Aktif</h6>
                                                <i class="bi bi-person-dash-fill icon"></i>
                                            </div>
                                            <a href="<?= site_url('siswa/siswa_nonaktif_pembina') ?>" class="more-info">
                                                More Info <i class="bi bi-arrow-right-circle"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="card info-card bg-success shadow-sm">
                                            <div class="card-body">
                                                <h2><?= $totalPertemuan ?></h2>
                                                <h6>Pertemuan Diabsen &middot; <?= esc($namaTahunAktif); ?></h6>
                                                <i class="bi bi-clipboard-check icon"></i>
                                            </div>
                                            <a href="<?= site_url('siswa/laporan_absensi') ?>" class="more-info">
                                                Lihat Laporan <i class="bi bi-arrow-right-circle"></i>
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

            </div>

        </div>
    </div>
   
</body>

</html>