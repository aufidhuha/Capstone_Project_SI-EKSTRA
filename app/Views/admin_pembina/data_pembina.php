<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Data Pembina</title>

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
    <link href="<?= base_url('assets/css/theme.css') ?>?v=<?= (int) @filemtime(FCPATH . 'assets/css/theme.css'); ?>"
        rel="stylesheet">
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
                        <div class="hero-eyebrow"><i class="bi bi-person-badge"></i> Data Master</div>
                        <h3 class="mb-1">Data Pembina</h3>
                        <p class="mb-0 opacity-75">Kelola data pembina yang nantinya dikaitkan dengan ekstrakurikuler.
                        </p>
                    </div>
                    <div class="adm-chip"><i class="bi bi-people"></i> <?= (int) $totalSemua; ?> pembina</div>
                </div>

                <div class="adm-stack">

                    <!-- FORM -->
                    <section class="adm-card" id="panelForm">
                        <div class="adm-card__head">
                            <h4 class="adm-card__title"><i class="bi bi-pencil-square"></i> Form Pembina</h4>
                            <span id="modeForm" class="adm-mode"><span class="dot"></span><span
                                    class="adm-mode__teks">Menambah data baru</span></span>
                        </div>
                        <div class="adm-card__body">
                            <form method="post" id="formPembina" class="adm-form" autocomplete="off">

                                <div class="row g-3">
                                    <div class="col-12 col-md-4">
                                        <label class="form-label" for="nip_pembina">NIP / Nomor Identitas</label>
                                        <input type="text" id="nip_pembina" name="nip_pembina" class="form-control"
                                            placeholder="NIP, NIK, atau lainnya" maxlength="32" required>
                                        <div class="form-text" id="infoNip">Utamakan NIP, jika tidak punya isi NIK atau
                                            identitas lain. Nomor tidak dapat diubah setelah disimpan.</div>
                                    </div>
                                    <div class="col-12 col-md-8">
                                        <label class="form-label" for="nama_pembina">Nama Pembina</label>
                                        <input type="text" id="nama_pembina" name="nama_pembina" class="form-control"
                                            placeholder="Nama lengkap beserta gelar" maxlength="64" required>
                                        <div class="form-text">Untuk mengubah atau menghapus, klik salah satu baris pada
                                            tabel di bawah.</div>
                                    </div>
                                </div>

                                <div class="adm-actions mt-4">
                                    <button type="submit" id="btnSimpan" name="simpan" class="btn btn-primary">
                                        <i class="bi bi-plus-circle"></i> Tambah
                                    </button>
                                    <button type="button" id="btnHapus" class="btn btn-danger" disabled
                                        title="Pilih baris pada tabel terlebih dahulu">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                    <button type="button" id="btnBatal" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-counterclockwise"></i> Batal
                                    </button>
                                </div>

                            </form>

                            <form id="formHapus" method="POST">
                                <input type="hidden" name="nip_pembina" id="hapus_nip">
                                <input type="hidden" name="hapus" value="1">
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
                                        placeholder="Cari nomor identitas atau nama pembina..."
                                        value="<?= esc($cari); ?>" aria-label="Cari pembina">
                                    <button type="button" class="adm-clear" aria-label="Hapus pencarian"><i
                                            class="bi bi-x-lg"></i></button>
                                </form>
                                <span class="adm-chip"><i class="bi bi-list-ul"></i> <?= (int) $totalData; ?>
                                    data<?= $cari !== '' ? ' ditemukan' : ''; ?></span>
                            </div>

                            <div class="adm-table-wrap<?= $totalHalaman > 1 ? ' is-paged' : ''; ?>"
                                style="--adm-baris: 58px">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle adm-table table-stack">
                                        <thead class="table-primary">
                                            <tr>
                                                <th class="col-no">No</th>
                                                <th>No. Identitas</th>
                                                <th>Nama Pembina</th>
                                                <th>Membina</th>
                                                <th class="col-aksi">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tabelPembina">
                                            <?php if (!$baris) { ?>
                                                <tr>
                                                    <td colspan="5" class="adm-empty">
                                                        <i class="bi bi-inbox"></i>
                                                        <?= $cari !== '' ? 'Tidak ada pembina yang cocok dengan “' . esc($cari) . '”.' : 'Belum ada data pembina.'; ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                            <?php foreach ($baris as $i => $d) { ?>
                                                <tr class="adm-row" tabindex="0" aria-selected="false"
                                                    data-id="<?= esc($d['nip']); ?>"
                                                    data-nama="<?= esc($d['nama_pembina']); ?>">
                                                    <td class="col-no" data-label="No"><?= $mulai + $i + 1; ?></td>
                                                    <td data-label="Identitas"><span
                                                            class="adm-kode"><?= esc($d['nip']); ?></span></td>
                                                    <td data-label="Nama Pembina"><?= esc($d['nama_pembina']); ?></td>
                                                    <td data-label="Membina">
                                                        <?php if (!empty($d['daftar_ekstra'])) { ?>
                                                            <span class="adm-pills">
                                                                <?php foreach (explode('||', $d['daftar_ekstra']) as $namaEks) { ?>
                                                                    <span class="adm-pill"><?= esc($namaEks); ?></span>
                                                                <?php } ?>
                                                            </span>
                                                        <?php } else { ?>
                                                            <span class="text-muted small">Belum membina</span>
                                                        <?php } ?>
                                                    </td>
                                                    <td class="col-aksi">
                                                        <button type="button"
                                                            class="btn btn-outline-primary btn-sm btn-ubah">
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
                                    renderPagination($halaman, $totalHalaman, function ($h) {
                                        return buatUrlHalaman(['halaman' => $h]); }, '', 'm-0');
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
            var inNip = document.getElementById('nip_pembina');
            var inNama = document.getElementById('nama_pembina');
            var btnSimpan = document.getElementById('btnSimpan');
            var btnHapus = document.getElementById('btnHapus');
            var btnBatal = document.getElementById('btnBatal');

            var mode = AdminData.mode({ simpan: btnSimpan, pill: document.getElementById('modeForm'), hapus: btnHapus });

            AdminData.cari(document.querySelector('#formCari input'), document.getElementById('formCari'));

            function kosongkan() {
                inNip.value = '';
                inNama.value = '';
                inNip.removeAttribute('readonly');
                mode.tambah();
            }

            var baris = AdminData.pilihBaris(document.getElementById('tabelPembina'), {
                onPilih: function (ds) {
                    inNip.value = ds.id;
                    inNama.value = ds.nama;
                    inNip.setAttribute('readonly', 'readonly'); // nomor identitas dikunci
                    mode.ubah(ds.nama);
                    AdminData.keForm(document.getElementById('panelForm'));
                    inNama.focus({ preventScroll: true });
                },
                onLepas: kosongkan
            });

            btnBatal.addEventListener('click', function () {
                if (baris.ada()) baris.lepas(); else kosongkan();
                (inNip.hasAttribute('readonly') ? inNama : inNip).focus();
            });

            btnHapus.addEventListener('click', function () {
                if (!baris.ada()) {
                    Notif.peringatan('Pilih data terlebih dahulu!');
                    return;
                }
                Notif.hapus().then(function (ya) {
                    if (!ya) return;
                    document.getElementById('hapus_nip').value = inNip.value;
                    document.getElementById('formHapus').submit();
                });
            });
        })();
    </script>

</body>

</html>