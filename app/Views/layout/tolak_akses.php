<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI-EKSTRA - Fitur Tidak Dapat Diakses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #f3f5fb;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            padding: 16px;
        }

        .kotak {
            max-width: 440px;
            width: 100%;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 18px 45px rgba(30, 27, 75, .12);
            padding: 34px 28px;
            text-align: center;
        }

        .ikon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #fee2e2;
            color: #dc2626;
            display: grid;
            place-items: center;
            font-size: 34px;
            margin: 0 auto 16px;
        }
    </style>
</head>

<body>
    <div class="kotak">
        <div class="ikon"><i class="bi bi-shield-lock"></i></div>
        <h4 class="mb-2">Fitur tidak dapat diakses</h4>
        <p class="text-muted mb-1">Halaman ini hanya dapat dibuka oleh <strong><?= e($untuk); ?></strong>.</p>
        <p class="text-muted small">Anda masuk sebagai <strong><?= e($anda); ?></strong>.</p>
        <a href="<?= e(urlDashboard()); ?>" class="btn btn-primary px-4 mt-2">
            <i class="bi bi-house"></i> Kembali ke Dashboard
        </a>
    </div>
</body>

</html>
