<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Data User</title>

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

        .flex-grow-1 {
            min-width: 0;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control,
        .form-select {
            height: 50px;
            font-size: 14px;
            border-radius: 12px;
        }

        .input-icon-left {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 16px;
            pointer-events: none;
        }

        .input-with-icon {
            padding-left: 42px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.15);
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #6c757d;
            cursor: pointer;
            font-size: 18px;
        }

        .toggle-password:hover {
            color: #0d6efd;
        }

        .toggle-password:focus {
            outline: none;
        }

        .password-box {
            max-width: 400px;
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

                        <h3 class="mb-2">
                            Ganti Password
                        </h3>

                        <form method="POST" autocomplete="off">

                            <!-- Informasi Akun -->
                            <div class="row g-3 mb-4">

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Nama Pembina
                                    </label>

                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($data['pengguna'] ?? ''); ?>" readonly>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Role
                                    </label>

                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars(ucfirst($data['role'] ?? '')); ?>" readonly>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        Ekstrakurikuler
                                    </label>

                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($data['nama_ekstra'] ?? ''); ?>" readonly>
                                </div>

                            </div>

                            <hr class="my-4">

                            <!-- Password -->
                            <div class="row g-3 mb-4">

                                <div class="col-md-4 password-box">

                                    <label class="form-label fw-semibold">
                                        Password Lama
                                    </label>

                                    <div class="input-wrapper">

                                        <i class="bi bi-lock-fill input-icon-left"></i>

                                        <input type="password" id="password_lama" name="password_lama"
                                            class="form-control input-with-icon" placeholder="Masukkan password lama"
                                            autocomplete="current-password" required>

                                        <button type="button" id="togglePasswordLama" class="toggle-password">

                                            <i class="bi bi-eye"></i>

                                        </button>

                                    </div>

                                </div>

                                <div class="col-md-4 password-box">

                                    <label class="form-label fw-semibold">
                                        Password Baru
                                    </label>

                                    <div class="input-wrapper">

                                        <i class="bi bi-key-fill input-icon-left"></i>

                                        <input type="password" id="password_baru" name="password_baru"
                                            class="form-control input-with-icon" placeholder="Masukkan password baru"
                                            autocomplete="new-password" minlength="6" required>

                                        <button type="button" id="togglePasswordBaru" class="toggle-password">

                                            <i class="bi bi-eye"></i>

                                        </button>

                                    </div>

                                </div>

                            </div>

                            <!-- Tombol -->
                            <div class="d-flex justify-content-end gap-2">

                                <button type="reset" class="btn btn-secondary">

                                    <i class="bi bi-arrow-clockwise"></i>
                                    Reset

                                </button>

                                <button type="submit" name="ubah" class="btn btn-primary">

                                    <i class="bi bi-key-fill"></i>
                                    Ubah Password

                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function togglePassword(inputId, buttonId) {

            const password = document.getElementById(inputId);
            const button = document.getElementById(buttonId);

            button.addEventListener('click', function () {

                const type = password.getAttribute('type') === 'password'
                    ? 'text'
                    : 'password';

                password.setAttribute('type', type);

                this.innerHTML = type === 'password'
                    ? '<i class="bi bi-eye"></i>'
                    : '<i class="bi bi-eye-slash"></i>';

            });

        }


        // Password Lama
        togglePassword(
            'password_lama',
            'togglePasswordLama'
        );


        // Password Baru
        togglePassword(
            'password_baru',
            'togglePasswordBaru'
        );
    </script>

</body>

</html>