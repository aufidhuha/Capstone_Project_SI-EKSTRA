<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Data Siswa Nonaktif</title>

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

        #searchSiswa {
            max-width: 400px;
        }
    </style>

    <link href="<?= base_url('assets/css/theme.css') ?>?v=<?= (int) @filemtime(FCPATH . 'assets/css/theme.css'); ?>" rel="stylesheet">
</head>

<body>
    <div class="d-flex">

        <?= $this->include('layout/sidebar') ?>

        <div class="flex-grow-1">

            <?= $this->include('layout/navbar') ?>

            <div class="content">

                <div class="page-hero mb-4">
                    <div>
                        <div class="hero-eyebrow"><i class="bi bi-person-dash"></i> Data Siswa &middot; <?= esc($namaEkstra); ?></div>
                        <h3 class="mb-1">Data Siswa Tidak Aktif / Purna</h3>
                        <p class="mb-0 opacity-75">Arsip siswa yang sudah tidak aktif atau sudah purna dari ekstrakurikuler Anda.</p>
                    </div>
                    <div class="adm-chip"><i class="bi bi-archive"></i> <?= (int) $totalSemua; ?> siswa</div>
                </div>

                <?php if ($pesan) { ?>
                    <div class="alert alert-<?= esc($pesanTipe); ?> alert-dismissible fade show" role="alert">
                        <?= esc($pesan); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <div class="adm-stack">

                    <!-- FILTER -->
                    <section class="adm-card">
                        <div class="adm-card__head">
                            <h4 class="adm-card__title"><i class="bi bi-funnel"></i> Pencarian &amp; Filter</h4>
                            <?php if ($filterAktif) { ?>
                                <a href="<?= site_url('siswa/siswa_nonaktif_pembina') ?>" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset filter
                                </a>
                            <?php } ?>
                        </div>
                        <div class="adm-card__body">
                            <form method="GET" id="formFilter" class="adm-form">
                                <div class="row g-3">
                                    <div class="col-12 col-md-7">
                                        <label class="form-label" for="searchSiswa">Nama Siswa</label>
                                        <div class="adm-search" style="max-width:none">
                                            <i class="bi bi-search"></i>
                                            <input type="text" id="searchSiswa" name="nama" class="form-control" autocomplete="off"
                                                placeholder="Ketik sebagian nama siswa..." value="<?= esc($nama); ?>">
                                            <button type="button" class="adm-clear" aria-label="Hapus pencarian"><i class="bi bi-x-lg"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-5">
                                        <label class="form-label" for="filterStatus">Status</label>
                                        <select id="filterStatus" name="status" class="form-select">
                                            <option value="">Semua</option>
                                            <option value="tidak aktif" <?= ($status === 'tidak aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                                            <option value="purna" <?= ($status === 'purna') ? 'selected' : ''; ?>>Purna</option>
                                        </select>
                                    </div>
                                </div>
                            </form>

                            <?php if ($filterAktif) { ?>
                                <div class="adm-filter-aktif">
                                    <?php if ($nama !== '') { ?>
                                        <span class="adm-chip"><i class="bi bi-search"></i> Nama: <?= esc($nama); ?>
                                            <a href="<?= esc(buatUrlHalaman(['nama' => null, 'page' => null])); ?>" aria-label="Hapus filter nama"><i class="bi bi-x"></i></a></span>
                                    <?php } ?>
                                    <?php if ($status !== '') { ?>
                                        <span class="adm-chip"><i class="bi bi-tag"></i> <?= esc(ucfirst($status)); ?>
                                            <a href="<?= esc(buatUrlHalaman(['status' => null, 'page' => null])); ?>" aria-label="Hapus filter status"><i class="bi bi-x"></i></a></span>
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
                                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalHapusNonaktif"<?= $totalSemua < 1 ? ' disabled' : ''; ?>>
                                        <i class="bi bi-trash"></i> Hapus Semua Data
                                    </button>
                                </div>
                            </div>

                            <div class="adm-table-wrap<?= $totalPage > 1 ? ' is-paged' : ''; ?>" style="--adm-baris: 58px">
                                <div class="table-responsive">
                                    <table id="tabelSiswa" class="table table-hover align-middle adm-table adm-table--lebar table-stack">
                                        <thead class="table-primary">
                                            <tr>
                                                <th class="col-no">No</th>
                                                <th>Kode</th>
                                                <th>Nama Siswa</th>
                                                <th>Jenis Kelamin</th>
                                                <th>Kelas</th>
                                                <th>Status</th>
                                                <th class="col-aksi">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!$rows) { ?>
                                                <tr>
                                                    <td colspan="7" class="adm-empty">
                                                        <i class="bi bi-inbox"></i>
                                                        <?= $filterAktif ? 'Tidak ada siswa yang cocok dengan filter ini.' : 'Belum ada siswa tidak aktif / purna.'; ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                            <?php foreach ($rows as $i => $row) {
                                                $jkLaki = strtolower((string) $row['jk']) === 'laki-laki';
                                                $badgeClass = match (strtolower((string) $row['status'])) {
                                                    'tidak aktif' => 'bg-danger-subtle text-danger-emphasis',
                                                    'purna' => 'bg-warning-subtle text-warning-emphasis',
                                                    default => 'bg-success-subtle text-success-emphasis',
                                                };
                                                $urlUbah = site_url('siswa/form_siswa_pembina') . '?' . http_build_query([
                                                    'kode' => $row['id_ekstrasiswa'],
                                                    'nama' => $row['nama_siswa'],
                                                    'jk' => $row['jk'],
                                                    'id_kelas' => $row['id_kelas'] ?? '',
                                                    'kelas' => $row['nama_kelas'] ?? '',
                                                    'status' => $row['status'],
                                                ]);
                                                ?>
                                                <tr class="adm-row" tabindex="0" data-href="<?= esc($urlUbah); ?>">
                                                    <td class="col-no" data-label="No"><?= $offset + $i + 1; ?></td>
                                                    <td data-label="Kode"><span class="adm-kode"><?= esc($row['id_ekstrasiswa']); ?></span></td>
                                                    <td data-label="Nama Siswa"><span class="adm-nama"><?= esc($row['nama_siswa']); ?></span></td>
                                                    <td data-label="Jenis Kelamin">
                                                        <span class="adm-pill"><i class="bi <?= $jkLaki ? 'bi-gender-male text-primary' : 'bi-gender-female text-danger'; ?>"></i> <?= esc(ucfirst((string) $row['jk'])); ?></span>
                                                    </td>
                                                    <td data-label="Kelas"><?= !empty($row['nama_kelas']) ? '<span class="adm-pill">' . esc($row['nama_kelas']) . '</span>' : '<span class="text-muted">-</span>'; ?></td>
                                                    <td data-label="Status"><span class="badge <?= $badgeClass; ?>"><?= esc(ucfirst($row['status'])); ?></span></td>
                                                    <td class="col-aksi">
                                                        <a href="<?= esc($urlUbah); ?>" class="btn btn-outline-primary btn-sm btn-ubah">
                                                            <i class="bi bi-pencil-square"></i> Ubah
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Di luar pembungkus tabel: tidak ikut bergeser saat tabel di-scroll -->
                            <div class="adm-foot">
                                <div class="adm-foot__info"><?= esc($infoData); ?></div>
                                <?php if ($totalPage > 1) {
                                    renderPagination($page, $totalPage, function ($h) { return buatUrlHalaman(['page' => $h]); }, '', 'm-0');
                                } ?>
                            </div>

                        </div>
                    </section>

                </div>

            </div>
        </div>
    </div>

    <!-- modal hapus data siswa tidak aktif / purna -->
    <div class="modal fade" id="modalHapusNonaktif" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle"></i> Hapus Semua Data
                        Siswa Tidak Aktif / Purna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Tindakan ini akan <strong>menghapus permanen seluruh data siswa berstatus TIDAK AKTIF dan
                            PURNA</strong> pada ekstrakurikuler ini (total <strong><?= (int) $totalSemua; ?> siswa</strong>).
                        Data yang sudah dihapus <strong>tidak dapat dikembalikan</strong>.
                    </p>
                    <label class="form-label">Ketik <strong>HAPUS</strong> untuk konfirmasi:</label>
                    <input type="text" id="konfirmasiHapusNonaktif" class="form-control" autocomplete="off">
                    <input type="hidden" name="hapus_data_nonaktif" value="1">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger" id="btnHapusNonaktif" disabled>
                        <i class="bi bi-trash"></i> Hapus Semua Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="<?= base_url('assets/js/admin-data.js') ?>"></script>
    <script>
        (function () {
            var form = document.getElementById('formFilter');

            // Cari nama: otomatis dikirim setelah berhenti mengetik; tombol x mengosongkan
            AdminData.cari(document.getElementById('searchSiswa'), form);

            document.getElementById('filterStatus').addEventListener('change', function () { form.submit(); });

            // klik di mana saja pada baris (atau Enter) membuka form ubah
            document.querySelectorAll('tr.adm-row[data-href]').forEach(function (tr) {
                tr.addEventListener('click', function (e) {
                    if (e.target.closest('a, button')) return;
                    window.location.href = tr.dataset.href;
                });
                tr.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' && e.target === tr) window.location.href = tr.dataset.href;
                });
            });

            var inputKonfirmasi = document.getElementById('konfirmasiHapusNonaktif');
            var btnHapus = document.getElementById('btnHapusNonaktif');
            inputKonfirmasi.addEventListener('input', function () {
                btnHapus.disabled = (this.value.trim().toUpperCase() !== 'HAPUS');
            });
            document.getElementById('modalHapusNonaktif').addEventListener('hidden.bs.modal', function () {
                inputKonfirmasi.value = '';
                btnHapus.disabled = true;
            });
        })();
    </script>
</body>

</html>
