<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - About</title>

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
                <div class="mb-4">
                    <h3 class="fw-bold">
                        <i class="bi bi-info-circle text-primary"></i>
                        Tentang Aplikasi SI-EKSTRA
                    </h3>

                    <p class="text-muted mb-0">
                        Informasi Sistem Informasi Manajemen Ekstrakurikuler
                    </p>
                </div>

                <div class="card card-dashboard p-4 mb-4">
                    <h5 class="fw-bold mb-3">Deskripsi Aplikasi</h5>
                    <p>
                        SI-EKSTRA (Sistem Informasi Manajemen Ekstrakurikuler) adalah aplikasi yang dirancang
                        untuk membantu proses pengelolaan kegiatan ekstrakurikuler di sekolah. Aplikasi ini
                        memudahkan pihak sekolah dalam mengelola data ekstrakurikuler, anggota, jadwal kegiatan,
                        serta presensi siswa secara lebih terstruktur, cepat, dan efisien dibandingkan dengan
                        pencatatan manual.
                    </p>
                </div>

                <div class="card card-dashboard p-4">
                    <h5 class="fw-bold mb-3">Tim Pengembang</h5>
                    <p class="text-muted">Aplikasi ini dikembangkan oleh Mahasiswa <strong>Institut Teknologi Mojosari</strong>:</p>
                    <ol class="mb-0">
                        <li>(2024572015) - Aufi Dhuha Mutaafif</li>
                        <li>(2024572013) - Anna Cahya Ningrum</li>
                        <li>(2024572016) - Aura Medina</li>
                        <li>(2024572019) - Citra Yuda</li>
                        <li>(2024572024) - Helmy Rahmat Tullah</li>
                        <li>(2024572026) - Ismatul Haniah</li>
                        <li>(2024572068) - Wahyu Masrun Nadjib</li>
                    </ol>
                </div>
            </div>

        </div>

    </div>

</body>

</html>