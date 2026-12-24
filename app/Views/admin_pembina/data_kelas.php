<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Data Kelas</title>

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

                <div class="page-hero mb-4">
                    <div>
                        <div class="hero-eyebrow"><i class="bi bi-mortarboard"></i> Data Master</div>
                        <h3 class="mb-1">Data Kelas</h3>
                        <p class="mb-0 opacity-75">Kelola daftar kelas yang dipakai pada data siswa ekstrakurikuler.</p>
                    </div>
                    <div class="adm-chip"><i class="bi bi-collection"></i> <?= (int) $totalSemua; ?> kelas</div>
                </div>

                <div class="adm-stack">

                    <!-- FORM -->
                    <section class="adm-card" id="panelForm">
                        <div class="adm-card__head">
                            <h4 class="adm-card__title"><i class="bi bi-pencil-square"></i> Form Kelas</h4>
                            <span id="modeForm" class="adm-mode"><span class="dot"></span><span class="adm-mode__teks">Menambah data baru</span></span>
                        </div>
                        <div class="adm-card__body">
                            <form method="post" id="formKelas" class="adm-form" autocomplete="off">

                                <div class="row g-3">
                                    <div class="col-12 col-md-4">
                                        <label class="form-label" for="id_kelas">Kode Kelas</label>
                                        <input type="text" name="id_kelas" id="id_kelas" class="form-control"
                                            value="<?= esc($id_kelas); ?>" readonly>
                                        <div class="form-text">Dibuat otomatis oleh sistem.</div>
                                    </div>
                                    <div class="col-12 col-md-8">
                                        <label class="form-label" for="nama_kelas">Nama Kelas</label>
                                        <input type="text" name="nama_kelas" id="nama_kelas" class="form-control"
                                            placeholder="Contoh: 10 IPA 1" required>
                                        <div class="form-text">Untuk mengubah atau menghapus, klik salah satu baris pada tabel di bawah.</div>
                                    </div>
                                </div>

                                <div class="adm-actions mt-4">
                                    <button type="submit" id="btnSimpan" name="simpan" class="btn btn-primary">
                                        <i class="bi bi-plus-circle"></i> Tambah
                                    </button>
                                    <button type="submit" id="btnHapus" name="hapus" class="btn btn-danger" disabled
                                        title="Pilih baris pada tabel terlebih dahulu">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                    <button type="button" id="btnBatal" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-counterclockwise"></i> Batal
                                    </button>
                                </div>

                            </form>
                        </div>
                    </section>

                    <!-- TABEL -->
                    <section class="adm-card">
                        <div class="adm-card__body">

                            <div class="adm-toolbar">
                                <form method="get" id="formCari" class="adm-search" role="search">
                                    <i class="bi bi-search"></i>
                                    <input type="text" name="cari" class="form-control" autocomplete="off"
                                        placeholder="Cari kode atau nama kelas..." value="<?= esc($cari); ?>"
                                        aria-label="Cari kelas">
                                    <button type="button" class="adm-clear" aria-label="Hapus pencarian"><i class="bi bi-x-lg"></i></button>
                                </form>
                                <span class="adm-chip"><i class="bi bi-list-ul"></i> <?= (int) $totalData; ?> data<?= $cari !== '' ? ' ditemukan' : ''; ?></span>
                            </div>

                            <div class="adm-table-wrap<?= $totalHalaman > 1 ? ' is-paged' : ''; ?>" style="--adm-baris: 58px">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle adm-table table-stack">
                                        <thead class="table-primary">
                                            <tr>
                                                <th class="col-no">No</th>
                                                <th>Kode Kelas</th>
                                                <th>Nama Kelas</th>
                                                <th class="col-aksi">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tabelKelas">
                                            <?php if (!$baris) { ?>
                                                <tr>
                                                    <td colspan="4" class="adm-empty">
                                                        <i class="bi bi-inbox"></i>
                                                        <?= $cari !== '' ? 'Tidak ada kelas yang cocok dengan “' . esc($cari) . '”.' : 'Belum ada data kelas.'; ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                            <?php foreach ($baris as $i => $d) { ?>
                                                <tr class="adm-row" tabindex="0" aria-selected="false"
                                                    data-id="<?= esc($d['id_kelas']); ?>" data-nama="<?= esc($d['nama_kelas']); ?>">
                                                    <td class="col-no" data-label="No"><?= $mulai + $i + 1; ?></td>
                                                    <td data-label="Kode Kelas"><span class="adm-kode"><?= esc($d['id_kelas']); ?></span></td>
                                                    <td data-label="Nama Kelas"><?= esc($d['nama_kelas']); ?></td>
                                                    <td class="col-aksi">
                                                        <button type="button" class="btn btn-outline-primary btn-sm btn-ubah">
                                                            <i class="bi bi-pencil-square"></i> Ubah
                                                        </button>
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

    <script src="<?= base_url('assets/js/admin-data.js') ?>"></script>
    <script>
        (function () {
            var inKode = document.getElementById('id_kelas');
            var inNama = document.getElementById('nama_kelas');
            var btnSimpan = document.getElementById('btnSimpan');
            var btnHapus = document.getElementById('btnHapus');
            var btnBatal = document.getElementById('btnBatal');
            var autoId = <?= json_encode($id_kelas, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

            var mode = AdminData.mode({ simpan: btnSimpan, pill: document.getElementById('modeForm'), hapus: btnHapus });

            AdminData.cari(document.querySelector('#formCari input'), document.getElementById('formCari'));

            function kosongkan() {
                inKode.value = autoId;
                inNama.value = '';
                mode.tambah();
            }

            var baris = AdminData.pilihBaris(document.getElementById('tabelKelas'), {
                onPilih: function (ds) {
                    inKode.value = ds.id;
                    inNama.value = ds.nama;
                    mode.ubah(ds.nama);
                    AdminData.keForm(document.getElementById('panelForm'));
                    inNama.focus({ preventScroll: true });
                },
                onLepas: kosongkan
            });

            btnBatal.addEventListener('click', function () {
                if (baris.ada()) baris.lepas(); else kosongkan();
                inNama.focus();
            });

            btnHapus.addEventListener('click', function (e) {
                // ditahan dulu; data baru dikirim setelah dikonfirmasi
                e.preventDefault();
                if (!baris.ada()) {
                    Notif.peringatan('Pilih data terlebih dahulu!');
                    return;
                }
                Notif.hapus().then(function (ya) {
                    if (ya) Notif.kirimHapus(btnHapus);
                });
            });
        })();
    </script>

</body>

</html>
