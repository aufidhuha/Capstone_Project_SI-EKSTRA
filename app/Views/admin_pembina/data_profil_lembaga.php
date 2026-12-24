<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Data Profil Lembaga</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            overflow-x: hidden;
            background: #f4f6f9;
        }

        .content {
            padding: 30px;
        }

        .alamat-preview {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;

            overflow: hidden;
            text-overflow: ellipsis;

            white-space: normal;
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

            <!-- CONTENT -->
            <div class="content">

                <div class="d-flex justify-content-center">

                    <div class="w-100 mx-auto" style="max-width:850px;">

                        <div class="row g-3">

                            <!-- FORM -->
                            <div class="col-12">

                                <div class="card shadow-sm border-0">

                                    <div class="card-header bg-primary text-white py-2">
                                        <h6 class="mb-0">
                                            <i class="bi bi-building-fill me-2"></i>
                                            Form Profil Lembaga
                                        </h6>
                                    </div>

                                    <div class="card-body p-3">

                                        <form method="POST" enctype="multipart/form-data">

                                            <input type="hidden" name="id" value="<?= esc($data['id'] ?? ''); ?>">

                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">Nama Sekolah</label>
                                                <input type="text" name="nama_sekolah"
                                                    class="form-control form-control-sm" style="max-width: 450px;" value="" required>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">Alamat</label>
                                                <textarea name="alamat" rows="2" class="form-control form-control-sm"
                                                    required></textarea>
                                            </div>

                                            <div class="row g-2">

                                                <div class="col-md-4">
                                                    <label class="form-label small fw-semibold">Kode Pos</label>
                                                    <input type="text" name="kodepos"
                                                        class="form-control form-control-sm" value="" required>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label small fw-semibold">Telepon</label>
                                                    <input type="text" name="telepon"
                                                        class="form-control form-control-sm" value="" required>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label small fw-semibold">Email</label>
                                                    <input type="email" name="email"
                                                        class="form-control form-control-sm" value="" required>
                                                </div>

                                            </div>

                                            <div class="mt-2">
                                                <label class="form-label small fw-semibold">Logo Sekolah</label>
                                                <input type="file" name="logo" class="form-control form-control-sm"
                                                    accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
                                            </div>

                                            <div class="form-text py-2">
                                                Format: JPG, JPEG, PNG (maksimal 2 MB)<br>
                                                Disarankan logo persegi minimal 500 × 500 px.
                                            </div>

                                            <div class="d-flex justify-content-end gap-2 mt-3">
                                                <button type="reset" class="btn btn-sm btn-secondary">
                                                    Reset
                                                </button>
                                                <button type="submit" name="submit" class="btn btn-sm btn-primary">
                                                    Simpan
                                                </button>
                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                            <!-- PREVIEW -->
                            <div class="col-12">

                                <div class="card shadow-sm border-0">

                                    <div class="card-header bg-light py-2">
                                        <strong class="small">Preview Profil</strong>
                                    </div>

                                    <div class="card-body text-center p-3">

                                        <div class="text-center mb-3">
                                            <img src="../img/<?= esc(!empty($data['logo']) ? rawurlencode($data['logo']) : 'SI-EKSTRA%20320.png'); ?>"
                                                alt="Logo Sekolah" class="img-thumbnail" style="
                                                width:100px;
                                                height:100px;
                                                object-fit:contain;
                                                background:#fff;
                                                padding:10px;
                                            ">
                                        </div>
                                        <h6 class="fw-bold mb-1">
                                            <?= esc($data['nama_sekolah'] ?? 'Nama Sekolah'); ?>
                                        </h6>

                                        <p class="text-muted small mb-2 alamat-preview">
                                            <?= esc($data['alamat'] ?? 'Alamat sekolah'); ?>
                                        </p>

                                        <hr class="my-2">

                                        <div class="text-start small">

                                            <p class="mb-1">📍 <?= esc($data['kodepos'] ?? 'Kode Pos'); ?></p>
                                            <p class="mb-1">📞 <?= esc($data['telepon'] ?? 'Telepon'); ?></p>
                                            <p class="mb-1">✉️ <?= esc($data['email'] ?? 'Email'); ?></p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>