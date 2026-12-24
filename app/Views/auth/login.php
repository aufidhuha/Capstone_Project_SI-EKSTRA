<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Login</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a8a 0%, #4f46e5 55%, #7c3aed 100%) !important;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            max-width: 900px;
            width: 100%;
            max-height: 550px;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.18);
        }

        .left-side {
            background: #eaf3ff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .left-side img {
            width: 100%;
            max-width: 350px;
        }

        .right-side {
            background: white;
            padding: 40px;
        }

        .brand-title {
            color: #0d6efd;
            font-weight: 700;
        }

        .welcome-text {
            color: #6c757d;
            margin-bottom: 30px;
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

        .alert-custom {
            display: flex;
            align-items: center;
            background: #f8d7da;
            border: 1px solid #f5c2c7;
            border-radius: 14px;
            padding: 8px 12px;
            margin-bottom: 20px;
            color: #842029;
            box-shadow: 0 4px 12px rgba(220, 53, 69, .08);
        }

        .alert-icon {
            font-size: 16px;
            color: #dc3545;
            margin-right: 10px;
        }

        .alert-text {
            flex: 1;
            font-size: 12px;
            font-weight: 500;
        }

        .alert-close {
            border: none;
            background: none;
            color: #888;
            padding: 0;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: .2s;
        }

        .alert-close:hover {
            color: #b42318;
        }

        .btn-login {
            height: 45px;
            font-size: 14px;
            border-radius: 8px;
        }

        @media(max-width:768px) {
            .left-side {
                display: none;
            }

            .right-side {
                padding: 30px;
            }
        }
    </style>
    <link href="<?= base_url('assets/css/theme.css') ?>" rel="stylesheet">
</head>

<body>

    <div class="card login-card">
        <div class="row g-0">

            <!-- Sisi Kiri -->
            <div class="col-md-6 left-side">
                <img src="<?= base_url('img/SI-EKSTRA 320.png') ?>" alt="Login Illustration">
            </div>

            <!-- Sisi Kanan -->
            <div class="col-md-6 right-side">

                <div class="text-center mb-4">
                    <h3 class="brand-title">LOGIN</h3>
                    <p class="welcome-text">
                        Silakan login untuk mengakses SI-EKSTRA
                    </p>
                </div>

                <?php if (session()->has('error')): ?>

                    <div class="alert-custom">

                        <div class="alert-icon">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>

                        <div class="alert-text">
                            <?= esc(session()->get('error')); ?>
                        </div>

                        <button type="button" class="alert-close" data-bs-dismiss="alert"
                            onclick="this.parentElement.remove();">
                            <i class="bi bi-x-lg"></i>
                        </button>

                    </div>

                    <?php session()->remove('error'); ?>
                <?php endif; ?>

                <form action="<?= site_url('auth/proses_login') ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= esc(csrfToken()); ?>">

                    <!-- Username -->
                    <div class="mb-4">
                        <div class="input-wrapper">
                            <i class="bi bi-person input-icon-left"></i>

                            <input type="text" name="username" class="form-control input-with-icon"
                                placeholder="Masukkan username" autocomplete="username" required>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <div class="input-wrapper">
                            <i class="bi bi-lock input-icon-left"></i>

                            <input type="password" id="password" name="password" class="form-control input-with-icon"
                                placeholder="Masukkan password" autocomplete="current-password" required>

                            <button type="button" id="togglePassword" class="toggle-password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="mb-4">
                        <select name="role" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="pembina">Pembina</option>
                        </select>
                    </div>


                    <!-- Button Login -->
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-login">
                            <i class="bi bi-box-arrow-in-right me-2 "></i>
                            Login
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function () {

            const type = password.getAttribute('type') === 'password'
                ? 'text'
                : 'password';

            password.setAttribute('type', type);

            this.innerHTML = type === 'password'
                ? '<i class="bi bi-eye"></i>'
                : '<i class="bi bi-eye-slash"></i>';
        });
    </script>

</body>

</html>