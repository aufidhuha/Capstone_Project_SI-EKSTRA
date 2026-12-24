<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>SI-EKSTRA</title>
    <link href="<?= e(base_url('assets/css/theme.css')); ?>" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eef0ff, #f6f7fb);
        }
    </style>
</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= e(base_url('assets/js/notif.js')); ?>"></script>
    <script>
        (function () {
            var n = <?= $json; ?>;
            Notif.tampil(n.tipe, n.judul, n.pesan, n.tujuan);
        })();
    </script>
    <noscript><p style="padding:24px"><?= e($pesan); ?></p></noscript>
</body>

</html>
