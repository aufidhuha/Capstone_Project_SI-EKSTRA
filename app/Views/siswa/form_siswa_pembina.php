<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Form Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
                        <div class="hero-eyebrow"><i class="bi bi-person-vcard"></i> Data Siswa</div>
                        <h3 class="mb-1">Form Data Siswa</h3>
                        <p class="mb-0 opacity-75">Tambah siswa baru atau ubah data siswa yang dipilih dari daftar siswa.</p>
                    </div>
                    <div class="adm-chip"><i class="bi bi-trophy"></i> <?= esc($namaEkstra); ?></div>
                </div>

                <div class="adm-stack">
                    <section class="adm-card">
                        <div class="adm-card__head">
                            <h4 class="adm-card__title"><i class="bi bi-pencil-square"></i> Isian Data</h4>
                            <span class="adm-mode<?= !empty($kode) ? ' is-ubah' : ''; ?>" id="modePill">
                                <span class="dot"></span>
                                <span class="adm-mode__teks"><?= !empty($kode) ? 'Mengubah data: ' . esc($nama) : 'Menambah data baru'; ?></span>
                            </span>
                        </div>

                        <div class="adm-card__body">
                            <form method="POST" id="formSiswa" class="adm-form" autocomplete="off" novalidate>

                                <input type="hidden" name="id_lama" id="id_lama" value="<?= esc($kode); ?>">
                                <!-- nama kolom ini berganti "tambah" / "ubah" mengikuti mode (tombol tidak diberi nama
                                     supaya tetap terkirim walau dikunci saat proses simpan) -->
                                <input type="hidden" name="<?= !empty($kode) ? 'ubah' : 'tambah'; ?>" value="1" id="aksiForm">

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label" for="kode_ekstra">Kode Siswa</label>
                                        <input type="text" id="kode_ekstra" name="id_ekstrasiswa" class="form-control"
                                            value="<?= !empty($kode) ? esc($kode) : esc($kodeBaru); ?>"
                                            readonly>
                                        <div class="form-text">Dibuat otomatis, tidak bisa diubah.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="nama_siswa">Nama Siswa</label>
                                        <input type="text" id="nama_siswa" name="nama_siswa" class="form-control"
                                            placeholder="Nama lengkap siswa" value="<?= esc($nama); ?>" required>
                                        <div class="invalid-feedback">Nama siswa wajib diisi.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="jenis_kelamin">Jenis Kelamin</label>
                                        <select id="jenis_kelamin" name="jk" class="form-select" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="laki-laki" <?= ($jk == 'laki-laki') ? 'selected' : '' ?>>Laki-Laki</option>
                                            <option value="perempuan" <?= ($jk == 'perempuan') ? 'selected' : '' ?>>Perempuan</option>
                                        </select>
                                        <div class="invalid-feedback">Pilih jenis kelamin.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" id="labelKelas">Kelas</label>
                                        <input type="hidden" id="id_kelas" name="id_kelas" value="<?= esc($id_kelas_get); ?>">
                                        <button type="button" id="btnKelas"
                                            class="pilih-field<?= $kelas === '' ? ' kosong' : ''; ?>"
                                            aria-labelledby="labelKelas" aria-haspopup="dialog"
                                            data-bs-toggle="modal" data-bs-target="#modalKelas">
                                            <i class="bi bi-mortarboard text-muted"></i>
                                            <span class="pilih-teks" id="namaKelasTeks"><?= $kelas !== '' ? esc($kelas) : 'Pilih kelas…'; ?></span>
                                            <i class="bi bi-chevron-expand text-muted"></i>
                                        </button>
                                        <div class="pilih-feedback">Silakan pilih kelas terlebih dahulu.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="ekstra_nama">Ekstrakurikuler</label>
                                        <input type="text" id="ekstra_nama" class="form-control" value="<?= esc($namaEkstra); ?>" readonly>
                                        <div class="form-text">Sesuai ekstrakurikuler yang Anda bina.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="status">Status Keaktifan</label>
                                        <select id="status" name="status" class="form-select" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="aktif" <?= ($status == 'aktif') ? 'selected' : '' ?>>Aktif</option>
                                            <option value="tidak aktif" <?= ($status == 'tidak aktif') ? 'selected' : '' ?>>Tidak Aktif</option>
                                            <option value="purna" <?= ($status == 'purna') ? 'selected' : '' ?>>Purna</option>
                                        </select>
                                        <div class="invalid-feedback">Pilih status keaktifan.</div>
                                    </div>

                                </div>

                                <div class="form-aksi">
                                    <button type="button" id="btnHapus" name="hapus" class="btn btn-outline-danger"
                                        <?= empty($kode) ? 'disabled' : ''; ?>>
                                        <i class="bi bi-trash"></i> <span>Hapus</span>
                                    </button>
                                    <button type="button" id="btnBatal" class="btn btn-light border">
                                        <i class="bi bi-x-circle"></i> <span>Batal</span>
                                    </button>
                                    <button type="submit" id="btnSimpan"
                                        class="btn btn-simpan <?= !empty($kode) ? 'btn-warning' : 'btn-primary'; ?>">
                                        <?php if (!empty($kode)) { ?>
                                            <i class="bi bi-check2-circle"></i> <span>Simpan Perubahan</span>
                                        <?php } else { ?>
                                            <i class="bi bi-plus-circle"></i> <span>Tambah</span>
                                        <?php } ?>
                                    </button>
                                </div>

                            </form>
                        </div>
                    </section>
                </div>

            </div>

        </div>

    </div>

    <!-- Modal pilih kelas -->
    <div class="modal fade" id="modalKelas" tabindex="-1" aria-labelledby="judulModalKelas" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="judulModalKelas">Pilih Kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="pilih-cari">
                        <div class="adm-search" style="max-width:none">
                            <i class="bi bi-search"></i>
                            <input type="text" id="cariKelas" class="form-control" placeholder="Cari kode atau nama kelas..."
                                aria-label="Cari kelas" autocomplete="off">
                            <button type="button" class="adm-clear" aria-label="Hapus pencarian"><i class="bi bi-x-lg"></i></button>
                        </div>
                    </div>
                    <div id="pilihKelasWadah"><!-- diisi lewat AJAX --></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var form = document.getElementById('formSiswa');
            var aksi = document.getElementById('aksiForm');
            var pill = document.getElementById('modePill');
            var inKode = document.getElementById('kode_ekstra');
            var inIdLama = document.getElementById('id_lama');
            var inNama = document.getElementById('nama_siswa');
            var inJk = document.getElementById('jenis_kelamin');
            var inStatus = document.getElementById('status');
            var inIdKelas = document.getElementById('id_kelas');
            var picker = document.getElementById('btnKelas');
            var teksKelas = document.getElementById('namaKelasTeks');
            var btnSimpan = document.getElementById('btnSimpan');
            var btnHapus = document.getElementById('btnHapus');
            var btnBatal = document.getElementById('btnBatal');
            var modalEl = document.getElementById('modalKelas');
            var wadah = document.getElementById('pilihKelasWadah');
            var cari = document.getElementById('cariKelas');
            var cariBungkus = cari.closest('.adm-search');
            var kodeBaru = <?= json_encode($kodeBaru); ?>;

            // ---------- tampilan mode Tambah / Ubah ----------
            function setMode(ubah, namaSiswa) {
                aksi.name = ubah ? 'ubah' : 'tambah';
                pill.className = 'adm-mode' + (ubah ? ' is-ubah' : '');
                pill.querySelector('.adm-mode__teks').textContent = ubah ? 'Mengubah data: ' + namaSiswa : 'Menambah data baru';
                btnSimpan.classList.toggle('btn-warning', ubah);
                btnSimpan.classList.toggle('btn-primary', !ubah);
                btnSimpan.innerHTML = ubah
                    ? '<i class="bi bi-check2-circle"></i> <span>Simpan Perubahan</span>'
                    : '<i class="bi bi-plus-circle"></i> <span>Tambah</span>';
                btnHapus.disabled = !ubah;
            }

            // ---------- pemilih kelas ----------
            function setKelas(id, nama) {
                inIdKelas.value = id || '';
                teksKelas.textContent = id ? nama : 'Pilih kelas…';
                picker.classList.toggle('kosong', !id);
                picker.classList.remove('is-invalid');
            }

            var ctrl = null;
            function muatKelas(hal, q) {
                if (ctrl) ctrl.abort();
                var saya = ctrl = new AbortController();
                wadah.classList.add('memuat');
                var url = '<?= site_url('siswa/form_siswa_pembina') ?>?ajax_kelas=1'
                    + (hal === null ? '' : '&halaman_kelas=' + encodeURIComponent(hal))
                    + '&q=' + encodeURIComponent(q) + '&pilih=' + encodeURIComponent(inIdKelas.value);
                fetch(url, { credentials: 'same-origin', signal: saya.signal })
                    .then(function (r) { return r.text(); })
                    .then(function (html) { wadah.innerHTML = html; })
                    .catch(function (e) {
                        if (e && e.name === 'AbortError') return;
                        wadah.innerHTML = '<div class="pilih-area"><div class="pilih-kosong"><i class="bi bi-wifi-off"></i><strong>Daftar gagal dimuat</strong><span>Periksa koneksi lalu coba lagi.</span></div></div>';
                    })
                    .then(function () { if (saya === ctrl) wadah.classList.remove('memuat'); });
            }

            var timer;
            cari.addEventListener('input', function () {
                cariBungkus.classList.toggle('has-value', cari.value !== '');
                clearTimeout(timer);
                timer = setTimeout(function () { muatKelas(1, cari.value.trim()); }, 280);
            });
            cariBungkus.querySelector('.adm-clear').addEventListener('click', function () {
                cari.value = '';
                cariBungkus.classList.remove('has-value');
                muatKelas(1, '');
                cari.focus();
            });

            wadah.addEventListener('click', function (e) {
                var item = e.target.closest('.pilih-item');
                if (item) {
                    setKelas(item.dataset.id, item.dataset.nama);
                    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                    return;
                }
                var a = e.target.closest('a.kelas-page');
                if (a) {
                    e.preventDefault();
                    var li = a.closest('.page-item');
                    if (li && (li.classList.contains('disabled') || li.classList.contains('active'))) return;
                    muatKelas(a.dataset.halaman, cari.value.trim());
                }
            });

            modalEl.addEventListener('show.bs.modal', function () {
                cari.value = '';
                cariBungkus.classList.remove('has-value');
                muatKelas(null, '');
            });
            modalEl.addEventListener('shown.bs.modal', function () { cari.focus(); });

            // ---------- simpan: validasi + cegah kirim ganda ----------
            form.addEventListener('submit', function (e) {
                form.classList.add('was-validated');
                if (!form.checkValidity()) {
                    e.preventDefault();
                    var salah = form.querySelector(':invalid');
                    if (salah) salah.focus();
                    return;
                }
                if (inIdKelas.value.trim() === '') {
                    e.preventDefault();
                    picker.classList.remove('is-invalid');
                    void picker.offsetWidth; // ulangi animasi getar
                    picker.classList.add('is-invalid');
                    Notif.peringatan('Silakan pilih kelas terlebih dahulu.').then(function () {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    });
                    return;
                }
                btnSimpan.dataset.html = btnSimpan.innerHTML;
                btnSimpan.disabled = true;
                btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> <span>Menyimpan…</span>';
            });
            // tombol Kembali browser: jangan biarkan tombol terkunci
            window.addEventListener('pageshow', function () {
                if (btnSimpan.dataset.html) {
                    btnSimpan.disabled = false;
                    btnSimpan.innerHTML = btnSimpan.dataset.html;
                    delete btnSimpan.dataset.html;
                }
            });

            // ---------- batal: kembali ke mode Tambah ----------
            function batal(fokus) {
                form.classList.remove('was-validated');
                inIdLama.value = '';
                inKode.value = kodeBaru;
                inNama.value = '';
                inJk.value = '';
                inStatus.value = '';
                setKelas('', '');
                setMode(false, '');
                // buang parameter data lama dari alamat, supaya muat ulang tidak masuk mode ubah lagi
                if (window.history && history.replaceState) history.replaceState(null, '', location.pathname);
                if (fokus) inNama.focus();
            }
            btnBatal.addEventListener('click', function () { batal(true); });

            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape' || inIdLama.value === '') return;
                // Esc yang ditekan di dalam modal/dialog hanya menutup modal itu, bukan membatalkan mode ubah
                if (e.defaultPrevented || (e.target.closest && e.target.closest('.modal, .swal2-container'))) return;
                if (document.querySelector('.modal.show, .swal2-container')) return;
                batal(false);
            });

            // ---------- hapus: wajib konfirmasi ----------
            btnHapus.addEventListener('click', function () {
                if (inIdLama.value === '') return;
                Notif.hapus('Data siswa “' + inNama.value + '” akan dihapus. Data yang dihapus tidak dapat dikembalikan.').then(function (ya) {
                    if (!ya) return;
                    aksi.disabled = true; // jangan ikut mengirim "ubah"/"tambah" bersama "hapus"
                    Notif.kirimHapus(btnHapus);
                });
            });

            if (inIdLama.value === '') inNama.focus();
        })();
    </script>

</body>

</html>
