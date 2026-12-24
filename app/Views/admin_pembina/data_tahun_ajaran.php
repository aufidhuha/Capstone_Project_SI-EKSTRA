<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Tahun Ajaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
                        <div class="hero-eyebrow"><i class="bi bi-calendar-range"></i> Pengaturan</div>
                        <h3 class="mb-1">Tahun Ajaran</h3>
                        <p class="mb-0 opacity-75">Tentukan cakupan/jenjang pertemuan. Absensi pembina hanya bisa dicatat pada tanggal di dalam rentang tahun ajaran.</p>
                    </div>
                    <div class="adm-chip"><i class="bi bi-calendar-check"></i>
                        <?= $tahunAktifRow ? 'Aktif: ' . e($tahunAktifRow['nama_tahun']) : 'Belum ada tahun aktif'; ?></div>
                </div>

                <?php if ($pesan) { ?>
                    <div class="alert alert-<?= e($pesanTipe); ?> alert-dismissible fade show" role="alert">
                        <?= e($pesan); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <div class="adm-stack">

                    <!-- FORM -->
                    <section class="adm-card" id="kartuForm">
                        <div class="adm-card__head">
                            <h4 class="adm-card__title"><i class="bi bi-calendar-plus"></i> Isian Tahun Ajaran</h4>
                            <span class="adm-mode" id="modePill"><span class="dot"></span><span class="adm-mode__teks">Menambah data baru</span></span>
                        </div>

                        <div class="adm-card__body">
                            <form method="POST" id="formTahun" class="adm-form" novalidate autocomplete="off">
                                <input type="hidden" name="id_tahun" id="id_tahun" value="">

                                <div class="row g-3">
                                    <div class="col-12 col-md-6 col-xl-3">
                                        <label class="form-label" for="nama_tahun">Nama Tahun Ajaran</label>
                                        <input type="text" name="nama_tahun" id="nama_tahun" maxlength="64" class="form-control"
                                            placeholder="Contoh: 2026/2027" required>
                                        <div class="invalid-feedback">Nama tahun ajaran wajib diisi.</div>
                                    </div>
                                    <div class="col-12 col-md-6 col-xl-3">
                                        <label class="form-label" for="tgl_mulai">Tanggal Mulai</label>
                                        <input type="date" name="tgl_mulai" id="tgl_mulai" class="form-control" required>
                                        <div class="invalid-feedback">Tanggal mulai wajib diisi.</div>
                                    </div>
                                    <div class="col-12 col-md-6 col-xl-3">
                                        <label class="form-label" for="tgl_selesai">Tanggal Selesai</label>
                                        <input type="date" name="tgl_selesai" id="tgl_selesai" class="form-control" required>
                                        <div class="invalid-feedback" id="galatSelesai">Tanggal selesai wajib diisi.</div>
                                        <div class="form-text" id="infoDurasi"></div>
                                    </div>
                                    <div class="col-12 col-md-6 col-xl-3">
                                        <label class="form-label" for="status">Status</label>
                                        <select name="status" id="status" class="form-select">
                                            <option value="aktif">Aktif</option>
                                            <option value="tidak aktif">Tidak aktif</option>
                                        </select>
                                        <div class="form-text">Hanya satu tahun ajaran yang bisa aktif.</div>
                                    </div>
                                </div>

                                <div class="adm-actions mt-4">
                                    <button type="submit" id="btnSimpan" name="simpan" class="btn btn-primary">
                                        <i class="bi bi-plus-circle"></i> Tambah
                                    </button>
                                    <button type="button" id="btnBatal" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Batal
                                    </button>
                                    <button type="button" id="btnHapus" class="btn btn-outline-danger adm-actions__sisi" disabled>
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            </form>

                            <!-- form tersembunyi untuk hapus -->
                            <form method="POST" id="formHapus" class="d-none">
                                <input type="hidden" name="hapus" value="1">
                                <input type="hidden" name="id_tahun" id="hapus_id">
                            </form>
                        </div>
                    </section>

                    <!-- TABEL -->
                    <section class="adm-card">
                        <div class="adm-card__body">

                            <div class="adm-toolbar">
                                <span class="adm-chip"><i class="bi bi-list-ul"></i> <?= (int) $totalData; ?> tahun ajaran</span>
                                <span class="small text-muted d-none d-md-inline">Klik baris untuk mengubah &middot; tekan Esc untuk membatalkan</span>
                            </div>

                            <div class="adm-table-wrap<?= $totalHalaman > 1 ? ' is-paged' : ''; ?>" style="--adm-baris: 62px">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle adm-table table-stack">
                                        <thead class="table-primary">
                                            <tr>
                                                <th class="col-no">No</th>
                                                <th>Tahun Ajaran</th>
                                                <th>Cakupan Tanggal</th>
                                                <th>Pertemuan</th>
                                                <th>Status</th>
                                                <th class="col-aksi">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tabelTahun">
                                            <?php if (empty($rows)) { ?>
                                                <tr>
                                                    <td colspan="6" class="adm-empty"><i class="bi bi-inbox"></i> Belum ada tahun ajaran.</td>
                                                </tr>
                                            <?php } ?>
                                            <?php foreach ($rows as $i => $r) { ?>
                                                <tr class="adm-row" tabindex="0" aria-selected="false"
                                                    data-id="<?= (int) $r['id_tahun']; ?>"
                                                    data-nama="<?= e($r['nama_tahun']); ?>"
                                                    data-mulai="<?= e($r['tgl_mulai']); ?>"
                                                    data-selesai="<?= e($r['tgl_selesai']); ?>"
                                                    data-status="<?= e($r['status']); ?>"
                                                    data-jml="<?= (int) $r['jml_pertemuan']; ?>">
                                                    <td class="col-no" data-label="No"><?= $mulai + $i + 1; ?></td>
                                                    <td data-label="Tahun Ajaran"><span class="adm-nama"><?= e($r['nama_tahun']); ?></span></td>
                                                    <td data-label="Cakupan Tanggal"><?= e(tglIndo($r['tgl_mulai'])); ?> &ndash; <?= e(tglIndo($r['tgl_selesai'])); ?></td>
                                                    <td data-label="Pertemuan"><span class="badge bg-primary-subtle text-primary-emphasis rounded-pill"><?= (int) $r['jml_pertemuan']; ?> pertemuan</span></td>
                                                    <td data-label="Status">
                                                        <?php if ($r['status'] === 'aktif') { ?>
                                                            <span class="badge bg-success-subtle text-success-emphasis">Aktif</span>
                                                        <?php } else { ?>
                                                            <span class="badge bg-secondary-subtle text-secondary-emphasis">Tidak aktif</span>
                                                        <?php } ?>
                                                    </td>
                                                    <td class="col-aksi" data-label="Aksi">
                                                        <span class="aksi-grup">
                                                            <button type="button" class="btn btn-outline-primary btn-sm btn-ubah">
                                                                <i class="bi bi-pencil-square"></i> Ubah
                                                            </button>
                                                            <?php if ($r['status'] !== 'aktif') { ?>
                                                                <form method="POST" class="form-aktifkan" data-nama="<?= e($r['nama_tahun']); ?>">
                                                                    <input type="hidden" name="aktifkan" value="1">
                                                                    <input type="hidden" name="id_tahun" value="<?= (int) $r['id_tahun']; ?>">
                                                                    <button type="submit" class="btn btn-outline-success btn-sm" title="Jadikan tahun ajaran aktif">
                                                                        <i class="bi bi-toggle-on"></i> Aktifkan
                                                                    </button>
                                                                </form>
                                                            <?php } ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Di LUAR pembungkus tabel: tidak ikut bergeser saat tabel di-scroll -->
                            <div class="adm-foot">
                                <div class="adm-foot__info"><?= e($infoData); ?></div>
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
            var form = document.getElementById('formTahun');
            var btnSimpan = document.getElementById('btnSimpan');
            var btnHapus = document.getElementById('btnHapus');
            var btnBatal = document.getElementById('btnBatal');
            var inMulai = document.getElementById('tgl_mulai');
            var inSelesai = document.getElementById('tgl_selesai');
            var infoDurasi = document.getElementById('infoDurasi');
            var galatSelesai = document.getElementById('galatSelesai');
            var jmlTerpilih = 0;
            var terkirim = false;

            var mode = AdminData.mode({ simpan: btnSimpan, pill: document.getElementById('modePill'), hapus: btnHapus });
            mode.tambah();

            // ---------- durasi + validasi rentang tanggal (langsung saat diketik) ----------
            function hariAntara(a, b) {
                return Math.round((new Date(b + 'T00:00:00') - new Date(a + 'T00:00:00')) / 86400000) + 1;
            }
            function periksaTanggal() {
                var m = inMulai.value, s = inSelesai.value;
                inSelesai.setCustomValidity('');
                galatSelesai.textContent = 'Tanggal selesai wajib diisi.';
                infoDurasi.textContent = '';
                if (m && s) {
                    if (s < m) {
                        inSelesai.setCustomValidity('x');
                        galatSelesai.textContent = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
                    } else {
                        var h = hariAntara(m, s);
                        infoDurasi.textContent = 'Cakupan ' + h + ' hari (±' + Math.round(h / 30.4) + ' bulan)';
                    }
                }
            }
            inMulai.addEventListener('input', periksaTanggal);
            inSelesai.addEventListener('input', periksaTanggal);

            // ---------- pilih baris -> form masuk mode Ubah ----------
            function kosongkan() {
                form.reset();
                document.getElementById('id_tahun').value = '';
                jmlTerpilih = 0;
                form.classList.remove('was-validated');
                periksaTanggal();
                mode.tambah();
            }

            var baris = AdminData.pilihBaris(document.getElementById('tabelTahun'), {
                onPilih: function (d) {
                    document.getElementById('id_tahun').value = d.id;
                    document.getElementById('nama_tahun').value = d.nama;
                    inMulai.value = d.mulai;
                    inSelesai.value = d.selesai;
                    document.getElementById('status').value = d.status;
                    jmlTerpilih = parseInt(d.jml, 10) || 0;
                    form.classList.remove('was-validated');
                    periksaTanggal();
                    mode.ubah(d.nama);
                    AdminData.keForm(document.getElementById('kartuForm'));
                },
                onLepas: kosongkan
            });

            btnBatal.addEventListener('click', function () {
                if (baris.ada()) baris.lepas(); else kosongkan();
            });

            // ---------- simpan: validasi inline + cegah kirim ganda ----------
            form.addEventListener('submit', function (e) {
                periksaTanggal();
                form.classList.add('was-validated');
                if (terkirim || !form.checkValidity()) {
                    e.preventDefault();
                    var salah = form.querySelector(':invalid');
                    if (salah) salah.focus();
                    return;
                }
                terkirim = true;
                btnSimpan.classList.add('disabled');
                btnSimpan.setAttribute('aria-busy', 'true');
            });
            window.addEventListener('pageshow', function () {
                terkirim = false;
                btnSimpan.classList.remove('disabled');
                btnSimpan.removeAttribute('aria-busy');
            });

            // ---------- aktifkan tahun ajaran: minta konfirmasi ----------
            document.getElementById('tabelTahun').addEventListener('submit', function (e) {
                var f = e.target.closest('.form-aktifkan');
                if (!f || f.dataset.ok === '1') return;
                e.preventDefault();
                Swal.fire({
                    title: 'Jadikan tahun ajaran aktif?',
                    html: 'Tahun ajaran <b></b> akan menjadi pilihan awal di absensi pembina, dan tahun aktif sebelumnya menjadi tidak aktif.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, aktifkan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#3b4fe4',
                    reverseButtons: true,
                    didOpen: function (el) { el.querySelector('b').textContent = f.dataset.nama; }
                }).then(function (res) {
                    if (res.isConfirmed) { f.dataset.ok = '1'; f.submit(); }
                });
            });

            // ---------- hapus ----------
            btnHapus.addEventListener('click', function () {
                var id = document.getElementById('id_tahun').value;
                if (!id) return;
                Swal.fire({
                    title: 'Hapus tahun ajaran?',
                    html: jmlTerpilih > 0
                        ? 'Terdapat <b>' + jmlTerpilih + ' pertemuan</b> beserta seluruh data absensinya yang ikut terhapus permanen.'
                        : 'Data tahun ajaran ini akan dihapus.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545',
                    reverseButtons: true
                }).then(function (res) {
                    if (res.isConfirmed) {
                        document.getElementById('hapus_id').value = id;
                        document.getElementById('formHapus').submit();
                    }
                });
            });
        })();
    </script>

</body>

</html>
