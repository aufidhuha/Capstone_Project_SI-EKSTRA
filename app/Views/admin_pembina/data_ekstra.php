<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Data Ekstrakurikuler</title>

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

        <div class="flex-grow-1">

            <!-- Navbar -->
            <?= $this->include('layout/navbar') ?>

            <!-- Content -->
            <div class="content">

                <div class="page-hero mb-4">
                    <div>
                        <div class="hero-eyebrow"><i class="bi bi-trophy"></i> Data Master</div>
                        <h3 class="mb-1">Data Ekstrakurikuler</h3>
                        <p class="mb-0 opacity-75">Kelola daftar ekstrakurikuler beserta pembinanya.</p>
                    </div>
                    <div class="adm-chip"><i class="bi bi-collection"></i> <?= (int) $totalSemua; ?> ekstrakurikuler</div>
                </div>

                <div class="adm-stack">

                    <!-- FORM -->
                    <section class="adm-card" id="panelForm">
                        <div class="adm-card__head">
                            <h4 class="adm-card__title"><i class="bi bi-pencil-square"></i> Form Ekstrakurikuler</h4>
                            <span id="modeForm" class="adm-mode"><span class="dot"></span><span class="adm-mode__teks">Menambah data baru</span></span>
                        </div>
                        <div class="adm-card__body">
                            <form method="post" id="formEkstra" class="adm-form" autocomplete="off">

                                <div class="row g-3">
                                    <div class="col-12 col-md-3">
                                        <label class="form-label" for="kode_ekstra">Kode Ekstrakurikuler</label>
                                        <input type="text" name="kode_ekstra" id="kode_ekstra" class="form-control"
                                            value="<?= esc($id_ekstra); ?>" readonly>
                                        <div class="form-text">Dibuat otomatis oleh sistem.</div>
                                    </div>
                                    <div class="col-12 col-md-5">
                                        <label class="form-label" for="nama_ekstra">Nama Ekstrakurikuler</label>
                                        <input type="text" name="nama_ekstra" id="nama_ekstra" class="form-control"
                                            placeholder="Contoh: Pramuka" required>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label class="form-label" for="nama_pembina">Pembina</label>
                                        <div class="input-group">
                                            <input type="hidden" name="nip_pembina" id="nip_pembina">
                                            <input type="text" id="nama_pembina" class="form-control adm-picker"
                                                placeholder="Klik untuk memilih pembina" readonly>
                                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                                data-bs-target="#modalPembina">
                                                <i class="bi bi-search"></i> Pilih
                                            </button>
                                        </div>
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
                                    <span class="form-text align-self-center ms-md-2">Untuk mengubah atau menghapus, klik salah satu baris pada tabel di bawah.</span>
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
                                        placeholder="Cari kode, ekstrakurikuler, pembina..." value="<?= esc($cari); ?>"
                                        aria-label="Cari ekstrakurikuler">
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
                                                <th>Kode</th>
                                                <th>Nama Ekstrakurikuler</th>
                                                <th>Pembina</th>
                                                <th class="text-center">Siswa Aktif</th>
                                                <th class="col-aksi">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tabelEkstra">
                                            <?php if (!$baris) { ?>
                                                <tr>
                                                    <td colspan="6" class="adm-empty">
                                                        <i class="bi bi-inbox"></i>
                                                        <?= $cari !== '' ? 'Tidak ada data yang cocok dengan “' . esc($cari) . '”.' : 'Belum ada data ekstrakurikuler.'; ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                            <?php foreach ($baris as $i => $d) { ?>
                                                <tr class="adm-row" tabindex="0" aria-selected="false"
                                                    data-kode="<?= esc($d['id_ekstra']); ?>" data-nama="<?= esc($d['nama_ekstra']); ?>"
                                                    data-pembina="<?= esc($d['nama_pembina']); ?>" data-nip="<?= esc($d['nip_pembina']); ?>">
                                                    <td class="col-no" data-label="No"><?= $mulai + $i + 1; ?></td>
                                                    <td data-label="Kode"><span class="adm-kode"><?= esc($d['id_ekstra']); ?></span></td>
                                                    <td data-label="Ekstrakurikuler"><?= esc($d['nama_ekstra']); ?></td>
                                                    <td data-label="Pembina"><?= $d['nama_pembina'] !== null && $d['nama_pembina'] !== '' ? esc($d['nama_pembina']) : '<span class="text-muted small">Belum ada pembina</span>'; ?></td>
                                                    <td class="text-center" data-label="Siswa Aktif"><span class="badge bg-success-subtle text-success-emphasis"><?= (int) $d['siswa_aktif']; ?> siswa</span></td>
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

    <!-- MODAL PEMBINA -->
    <div class="modal fade" id="modalPembina" tabindex="-1" aria-labelledby="judulModalPembina" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="judulModalPembina"><i class="bi bi-person-badge me-1"></i> Pilih Pembina</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="adm-search mb-3" style="max-width:none">
                        <i class="bi bi-search"></i>
                        <input type="text" id="cariPembina" class="form-control" autocomplete="off"
                            placeholder="Cari nomor identitas atau nama pembina...">
                        <button type="button" class="adm-clear" id="hapusCariPembina" aria-label="Hapus pencarian"><i class="bi bi-x-lg"></i></button>
                    </div>
                    <div id="pembinaContainer" class="adm-modal-list">
                        <!-- Diisi otomatis lewat AJAX -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/js/admin-data.js') ?>"></script>
    <script>
        (function () {
            var btnSimpan = document.getElementById('btnSimpan');
            var btnHapus = document.getElementById('btnHapus');
            var btnBatal = document.getElementById('btnBatal');
            var txtKode = document.getElementById('kode_ekstra');
            var txtNama = document.getElementById('nama_ekstra');
            var txtNip = document.getElementById('nip_pembina');
            var txtPembina = document.getElementById('nama_pembina');
            var modalEl = document.getElementById('modalPembina');
            var autoId = <?= json_encode($id_ekstra, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

            var mode = AdminData.mode({ simpan: btnSimpan, pill: document.getElementById('modeForm'), hapus: btnHapus });

            AdminData.cari(document.querySelector('#formCari input'), document.getElementById('formCari'));

            /* ---------- modal pilih pembina (dengan pencarian) ---------- */
            var cariPembina = document.getElementById('cariPembina');
            var timerCari;

            function bukaModal() {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }

            function loadPembina(halaman) {
                var url = '<?= site_url('admin_pembina/data_ekstra') ?>?ajax_pembina=1&halaman_pembina=' + encodeURIComponent(halaman) +
                    '&cari_pembina=' + encodeURIComponent(cariPembina.value.trim());
                fetch(url, { credentials: 'same-origin' })
                    .then(function (res) { return res.text(); })
                    .then(function (html) {
                        document.getElementById('pembinaContainer').innerHTML = html;
                        pasangEventPembina();
                    });
            }

            function pilihPembina(id, nama) {
                txtNip.value = id;
                txtPembina.value = nama;
                txtPembina.classList.add('is-valid');
                bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            }

            function pasangEventPembina() {
                document.querySelectorAll('.pilih-pembina').forEach(function (btn) {
                    btn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        pilihPembina(this.dataset.id, this.dataset.nama);
                    });
                });
                // klik di mana saja pada baris juga memilih
                document.querySelectorAll('#pembinaContainer tr.pilih-baris').forEach(function (tr) {
                    tr.addEventListener('click', function () {
                        var b = tr.querySelector('.pilih-pembina');
                        if (b) pilihPembina(b.dataset.id, b.dataset.nama);
                    });
                });
                document.querySelectorAll('.pembina-page').forEach(function (link) {
                    link.addEventListener('click', function (e) {
                        e.preventDefault();
                        loadPembina(this.dataset.halaman);
                    });
                });
            }

            cariPembina.addEventListener('input', function () {
                cariPembina.closest('.adm-search').classList.toggle('has-value', cariPembina.value !== '');
                clearTimeout(timerCari);
                timerCari = setTimeout(function () { loadPembina(1); }, 300);
            });
            document.getElementById('hapusCariPembina').addEventListener('click', function () {
                cariPembina.value = '';
                cariPembina.closest('.adm-search').classList.remove('has-value');
                loadPembina(1);
                cariPembina.focus();
            });

            // setiap modal dibuka: kosongkan pencarian, muat dari halaman 1, fokus ke kotak cari
            modalEl.addEventListener('show.bs.modal', function () {
                cariPembina.value = '';
                cariPembina.closest('.adm-search').classList.remove('has-value');
                loadPembina(1);
            });
            modalEl.addEventListener('shown.bs.modal', function () { cariPembina.focus(); });

            // kolom pembina bisa diklik langsung
            txtPembina.addEventListener('click', bukaModal);

            /* ---------- validasi sebelum kirim ---------- */
            document.getElementById('formEkstra').addEventListener('submit', function (e) {
                // Jika tombol Hapus yang ditekan, tidak perlu cek pembina
                if (document.activeElement && document.activeElement.id === 'btnHapus') return;
                if (txtPembina.value.trim() === '' || txtNip.value.trim() === '') {
                    e.preventDefault();
                    txtPembina.classList.add('is-invalid');
                    Notif.peringatan('Silakan pilih Pembina Ekstrakurikuler terlebih dahulu.').then(bukaModal);
                }
            });

            /* ---------- pilih baris tabel ---------- */
            function kosongkan() {
                txtKode.value = autoId;
                txtNama.value = '';
                txtPembina.value = '';
                txtNip.value = '';
                txtPembina.classList.remove('is-valid', 'is-invalid');
                mode.tambah();
            }

            var baris = AdminData.pilihBaris(document.getElementById('tabelEkstra'), {
                onPilih: function (ds) {
                    txtKode.value = ds.kode;
                    txtNama.value = ds.nama;
                    txtPembina.value = ds.pembina;
                    txtNip.value = ds.nip;
                    txtPembina.classList.remove('is-invalid');
                    txtPembina.classList.toggle('is-valid', ds.nip !== '');
                    mode.ubah(ds.nama);
                    AdminData.keForm(document.getElementById('panelForm'));
                    txtNama.focus({ preventScroll: true });
                },
                onLepas: kosongkan
            });

            btnBatal.addEventListener('click', function () {
                if (baris.ada()) baris.lepas(); else kosongkan();
                txtNama.focus();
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
