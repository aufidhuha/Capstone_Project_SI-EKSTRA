<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Data Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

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

        <div class="flex-grow-1">

            <!-- Navbar -->
            <?= $this->include('layout/navbar') ?>

            <div class="content">

                <div class="page-hero mb-4">
                    <div>
                        <div class="hero-eyebrow"><i class="bi bi-people"></i> Data Siswa</div>
                        <h3 class="mb-1">Data Siswa Aktif</h3>
                        <p class="mb-0 opacity-75">Daftar seluruh siswa aktif dari semua ekstrakurikuler. Gunakan pencarian dan filter untuk mempersempit data.</p>
                    </div>
                    <div class="adm-chip"><i class="bi bi-person-check"></i> <?= (int) $totalSemua; ?> siswa aktif</div>
                </div>

                <div class="adm-stack">

                    <!-- FILTER -->
                    <section class="adm-card">
                        <div class="adm-card__head">
                            <h4 class="adm-card__title"><i class="bi bi-funnel"></i> Pencarian &amp; Filter</h4>
                            <?php if ($filterAktif) { ?>
                                <a href="<?= site_url('siswa/siswa_admin') ?>" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset filter
                                </a>
                            <?php } ?>
                        </div>
                        <div class="adm-card__body">
                            <form method="GET" id="formFilter" class="adm-form">
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="searchSiswa">Nama Siswa</label>
                                        <div class="adm-search" style="max-width:none">
                                            <i class="bi bi-search"></i>
                                            <input type="text" id="searchSiswa" name="nama" class="form-control" autocomplete="off"
                                                placeholder="Ketik nama siswa..." value="<?= esc($nama); ?>">
                                            <button type="button" class="adm-clear" aria-label="Hapus pencarian"><i class="bi bi-x-lg"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="filterEkstra">Ekstrakurikuler</label>
                                        <select id="filterEkstra" name="ekstra" class="form-select">
                                            <option value="">Semua Ekstrakurikuler</option>
                                            <?php foreach ($daftarEkstra as $row) { ?>
                                                <option value="<?= esc($row['nama_ekstra']); ?>" <?= $ekstra === $row['nama_ekstra'] ? 'selected' : ''; ?>>
                                                    <?= esc($row['nama_ekstra']); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </form>

                            <?php if ($filterAktif) { ?>
                                <div class="adm-filter-aktif">
                                    <?php if ($nama !== '') { ?>
                                        <span class="adm-chip"><i class="bi bi-search"></i> Nama: <?= esc($nama); ?>
                                            <a href="<?= esc(buatUrlHalaman(['nama' => null, 'halaman' => null])); ?>" aria-label="Hapus filter nama"><i class="bi bi-x"></i></a></span>
                                    <?php } ?>
                                    <?php if ($ekstra !== '') { ?>
                                        <span class="adm-chip"><i class="bi bi-trophy"></i> <?= esc($ekstra); ?>
                                            <a href="<?= esc(buatUrlHalaman(['ekstra' => null, 'halaman' => null])); ?>" aria-label="Hapus filter ekstrakurikuler"><i class="bi bi-x"></i></a></span>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    </section>

                    <!-- TABEL -->
                    <section class="adm-card">
                        <div class="adm-card__body">

                            <div class="adm-toolbar">
                                <span class="adm-chip"><i class="bi bi-list-ul"></i> <?= (int) $totalData; ?> siswa<?= $filterAktif ? ' ditemukan' : ''; ?></span>
                                <div class="adm-toolbar__kanan">
                                    <a href="<?= esc($urlPdf); ?>" target="_blank" rel="noopener"
                                        class="btn btn-danger btn-sm<?= $totalData < 1 ? ' disabled' : ''; ?>"
                                        <?= $totalData < 1 ? 'aria-disabled="true" tabindex="-1"' : ''; ?>>
                                        <i class="bi bi-file-earmark-pdf"></i> Simpan PDF
                                    </a>
                                </div>
                            </div>

                            <div class="adm-table-wrap<?= $totalHalaman > 1 ? ' is-paged' : ''; ?>" style="--adm-baris: 62px">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle adm-table adm-table--lebar table-stack">
                                        <thead class="table-primary">
                                            <tr>
                                                <th class="col-no">No</th>
                                                <th>Kode</th>
                                                <th>Nama Siswa</th>
                                                <th>Jenis Kelamin</th>
                                                <th>Kelas</th>
                                                <th>Ekstrakurikuler</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tabelSiswa">
                                            <?php if (!$baris) { ?>
                                                <tr>
                                                    <td colspan="7" class="adm-empty">
                                                        <i class="bi bi-inbox"></i>
                                                        <?= $filterAktif ? 'Tidak ada siswa yang cocok dengan filter ini.' : 'Belum ada siswa aktif.'; ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                            <?php foreach ($baris as $i => $d) {
                                                $jkLaki = strtolower((string) $d['jk']) === 'laki-laki';
                                                ?>
                                                <tr>
                                                    <td class="col-no" data-label="No"><?= $mulai + $i + 1; ?></td>
                                                    <td data-label="Kode"><span class="adm-kode"><?= esc($d['id_ekstrasiswa']); ?></span></td>
                                                    <td data-label="Nama Siswa">
                                                        <span class="adm-nama"><?= esc($d['nama_siswa']); ?></span>
                                                    </td>
                                                    <td data-label="Jenis Kelamin">
                                                        <span class="adm-pill"><i class="bi <?= $jkLaki ? 'bi-gender-male text-primary' : 'bi-gender-female text-danger'; ?>"></i> <?= esc(ucfirst((string) $d['jk'])); ?></span>
                                                    </td>
                                                    <td data-label="Kelas"><?= $d['nama_kelas'] !== null && $d['nama_kelas'] !== '' ? '<span class="adm-pill">' . esc($d['nama_kelas']) . '</span>' : '<span class="text-muted">-</span>'; ?></td>
                                                    <td data-label="Ekstrakurikuler"><?= esc($d['nama_ekstra']); ?></td>
                                                    <td class="adm-label-akhir" data-label="Status"><span class="badge bg-success-subtle text-success-emphasis"><?= esc(ucfirst((string) $d['status'])); ?></span></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Di luar pembungkus tabel: tidak ikut bergeser saat tabel di-scroll -->
                            <div class="adm-foot">
                                <div class="adm-foot__info"><?= esc($infoData); ?></div>
                                <?php if ($totalHalaman > 1) {
                                    renderPagination($halaman, $totalHalaman, function ($h) { return buatUrlHalaman(['halaman' => $h]); }, '', 'm-0');
                                } ?>
                            </div>

                        </div>
                    </section>

                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script src="<?= base_url('assets/js/admin-data.js') ?>"></script>
    <script>
        (function () {
            var form = document.getElementById('formFilter');

            // Cari nama: otomatis dikirim setelah berhenti mengetik; tombol x mengosongkan
            AdminData.cari(document.getElementById('searchSiswa'), form);

            // Pilih ekstrakurikuler: bisa diketik untuk mencari, langsung terapkan saat dipilih
            var tom = new TomSelect('#filterEkstra', {
                create: false,
                sortField: { field: 'text', direction: 'asc' },
                placeholder: 'Cari ekstrakurikuler...'
            });
            tom.on('change', function () { form.submit(); });
        })();
    </script>

</body>

</html>
