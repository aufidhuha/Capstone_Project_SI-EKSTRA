<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Data User</title>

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

        .flex-grow-1 {
            min-width: 0;
           
        }

        .ts-control,
        .ts-dropdown {
            max-width: 100%;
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

                <div class="card card-dashboard">
                    <div class="card-body">

                        <h3 class="mb-4">
                            Kelola Akun
                        </h3>

                        <form method="POST" autocomplete="off">

                            <input type="hidden" name="id" id="id">

                            <!-- Input -->
                            <div class="row g-3 mb-4">

                                <!-- Username -->
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">
                                        Username
                                    </label>
                                    <input type="text" name="username" id="username" class="form-control"
                                        placeholder="Masukkan username" autocomplete="off" required>

                                </div>

                                <!-- Password -->
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">
                                        Password
                                    </label>
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="Masukkan password" autocomplete="new-password">
                                </div>

                                <!-- Role -->
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">
                                        Role
                                    </label>

                                    <select name="role" id="role" class="form-select" required>

                                        <option value="">Pilih Role</option>
                                        <option value="admin">Admin</option>
                                        <option value="pembina">Pembina</option>

                                    </select>

                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">
                                        Ekstrakurikuler
                                    </label>

                                    <select name="id_ekstra" id="id_ekstra" class="form-select">

                                        <option value="">Pilih Ekstrakurikuler</option>

                                        <?php

                                        foreach ($daftarEkstra as $e) {

                                            ?>

                                            <option value="<?= esc($e['id_ekstra']); ?>">

                                                <?= esc($e['nama_ekstra']); ?>

                                            </option>

                                        <?php } ?>

                                    </select>

                                </div>

                                <!-- Pengguna -->
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">
                                        Pengguna
                                    </label>

                                    <input type="text" name="pengguna" id="pengguna" class="form-control"
                                        placeholder="Nama pengguna" required>

                                </div>

                            </div>

                            <!-- Tombol -->
                            <div class="d-flex gap-2 mb-3">

                                <button type="submit" name="simpan" id="btnSimpan" class="btn btn-primary">

                                    <i class="bi bi-plus-circle"></i>
                                    Tambah

                                </button>

                                <button type="submit" name="hapus" id="btnHapus" class="btn btn-danger">

                                    <i class="bi bi-trash"></i>
                                    Hapus

                                </button>

                                <button type="button" id="btnBatal" class="btn btn-secondary">

                                    <i class="bi bi-arrow-clockwise"></i>
                                    Batal

                                </button>

                            </div>

                        </form>
                        <hr>

                        <!-- Pembungkus tabel: bila ada banyak halaman, tinggi dikunci supaya pagination tidak naik-turun -->
                        <div class="adm-table-wrap<?= $totalHalaman > 1 ? ' is-paged' : ''; ?>" style="--adm-baris: 58px">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle adm-table adm-table--lebar table-stack">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>ID</th>
                                            <th>Username</th>
                                            <th>Role</th>
                                            <th>Ekstrakurikuler</th>
                                            <th>Pengguna</th>
                                            <th class="col-aksi">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!$dataAkun) { ?>
                                            <tr>
                                                <td colspan="6" class="adm-empty"><i class="bi bi-inbox"></i> Belum ada akun.</td>
                                            </tr>
                                        <?php } ?>
                                        <?php foreach ($dataAkun as $row) { ?>
                                            <tr>
                                                <td data-label="ID"><span class="adm-kode"><?= esc($row['id']); ?></span></td>
                                                <td data-label="Username"><span class="adm-nama"><?= esc($row['username']); ?></span></td>
                                                <td data-label="Role">
                                                    <?php if ($row['role'] == "admin") { ?>
                                                        <span class="badge bg-danger-subtle text-danger-emphasis">Admin</span>
                                                    <?php } else { ?>
                                                        <span class="badge bg-primary-subtle text-primary-emphasis">Pembina</span>
                                                    <?php } ?>
                                                </td>
                                                <td data-label="Ekstrakurikuler"><?= $row['nama_ekstra'] !== null && $row['nama_ekstra'] !== '' ? esc($row['nama_ekstra']) : '<span class="text-muted">-</span>'; ?></td>
                                                <td data-label="Pengguna"><?= esc($row['pengguna']); ?></td>
                                                <td class="col-aksi" data-label="Aksi">
                                                    <button type="button" class="btn btn-outline-primary btn-sm btn-ubah btn-select"
                                                        data-id="<?= esc($row['id']); ?>" data-username="<?= esc($row['username']); ?>"
                                                        data-role="<?= esc($row['role']); ?>"
                                                        data-pengguna="<?= esc($row['pengguna']); ?>"
                                                        data-id_ekstra="<?= esc($row['id_ekstra']); ?>">
                                                        <i class="bi bi-pencil-square"></i> Ubah
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Di LUAR pembungkus tabel: tidak ikut bergeser saat tabel di-scroll -->
                        <div class="adm-foot">
                            <div class="adm-foot__info"><?= esc($infoData); ?></div>
                            <?php if ($totalHalaman > 1) {
                                renderPagination($halaman, $totalHalaman, function ($h) { return buatUrlHalaman(['halaman' => $h]); }, '', 'm-0');
                            } ?>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        const btnSimpan = document.getElementById('btnSimpan');
        const btnHapus = document.getElementById('btnHapus');
        const btnBatal = document.getElementById('btnBatal');

        let idTerpilih = "";

        const roleSelect = document.getElementById('role');
        const idEkstraSelect = document.getElementById('id_ekstra');

        const tomEkstra = new TomSelect("#id_ekstra", {
            create: false,
            sortField: { field: "text", direction: "asc" },
            placeholder: "Pilih ekstrakurikuler..."
        });

        function toggleEkstra() {
            if (roleSelect.value === 'admin') {
                tomEkstra.clear();
                tomEkstra.disable();
                idEkstraSelect.removeAttribute('required');
            } else {
                tomEkstra.enable();
                if (roleSelect.value === 'pembina') {
                    idEkstraSelect.setAttribute('required', 'required');
                }
            }
        }

        roleSelect.addEventListener('change', toggleEkstra);

        // SELECT
        document.querySelectorAll(".btn-select").forEach(btn => {
            btn.addEventListener("click", function () {
                idTerpilih = this.dataset.id;

                // sorot baris yang dipilih; di layar kecil bawa pengguna ke form di atas
                document.querySelectorAll('.adm-table tbody tr.is-selected').forEach(r => r.classList.remove('is-selected'));
                this.closest('tr').classList.add('is-selected');
                if (window.innerWidth < 992) {
                    document.getElementById('username').scrollIntoView({ behavior: 'smooth', block: 'center' });
                }

                document.getElementById("id").value = this.dataset.id;
                document.getElementById("username").value = this.dataset.username;
                document.getElementById("password").value = "";
                document.getElementById("role").value = this.dataset.role;
                document.getElementById("pengguna").value = this.dataset.pengguna;

                tomEkstra.setValue(this.dataset.id_ekstra);

                toggleEkstra();

                btnSimpan.innerHTML = '<i class="bi bi-pencil-square"></i> Ubah';
                btnSimpan.name = "ubah";

                btnSimpan.classList.remove("btn-primary");
                btnSimpan.classList.add("btn-warning");
            });
        });

        
        btnHapus.addEventListener("click", function (e) {
            // ditahan dulu; data baru dikirim setelah dikonfirmasi
            e.preventDefault();
            if (idTerpilih == "") {
                Notif.peringatan("Pilih data terlebih dahulu!");
                return;
            }
            Notif.hapus().then(function (ya) {
                if (ya) Notif.kirimHapus(btnHapus);
            });
        });

        
        btnBatal.addEventListener("click", function () {
            idTerpilih = "";
            document.querySelectorAll('.adm-table tbody tr.is-selected').forEach(r => r.classList.remove('is-selected'));

            document.getElementById("id").value = "";
            document.getElementById("username").value = "";
            document.getElementById("password").value = "";
            document.getElementById("role").value = "";
            document.getElementById("pengguna").value = "";

            tomEkstra.clear();

            btnSimpan.innerHTML = '<i class="bi bi-plus-circle"></i> Tambah';
            btnSimpan.name = "simpan";

            btnSimpan.classList.remove("btn-warning");
            btnSimpan.classList.add("btn-primary");
        });
    </script>

</body>

</html>