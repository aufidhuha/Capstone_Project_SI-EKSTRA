<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link rel="icon" type="image/png" href="<?= base_url('img/siekstra_logo.png') ?>">
    <title>SI-EKSTRA - Naik Kelas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/theme.css') ?>?v=<?= (int) @filemtime(FCPATH . 'assets/css/theme.css'); ?>" rel="stylesheet">

    <style>
        /* ================= filter cepat + progres ================= */
        .filter-wrap {
            position: sticky;
            top: 68px;
            z-index: 25;
            background: #fff;
            margin: -1.5rem -1.5rem 14px;
            padding: 12px 1.5rem 10px;
            border-bottom: 1px solid var(--line);
            border-radius: 18px 18px 0 0;
        }

        .filter-chips {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 2px;
        }

        .filter-chips::-webkit-scrollbar { display: none; }

        .fchip {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid #d5d9e6;
            background: #fff;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 999px;
            transition: all .15s;
        }

        .fchip b {
            background: #eef0f7;
            color: #334155;
            border-radius: 999px;
            padding: 1px 8px;
            font-size: 12px;
            transition: all .15s;
        }

        .fchip.on { background: #1e1b4b; border-color: #1e1b4b; color: #fff; }
        .fchip.on b { background: rgba(255, 255, 255, .2); color: #fff; }
        .fchip.bump b { animation: bump .35s ease; }

        @keyframes bump {
            40% { transform: scale(1.35); }
        }

        .progres-nk {
            height: 6px;
            border-radius: 999px;
            background: #eef0f7;
            overflow: hidden;
            display: flex;
            margin-top: 10px;
        }

        .progres-nk i { display: block; height: 100%; transition: width .35s ease; }
        .progres-nk .pg-naik { background: #16a34a; }
        .progres-nk .pg-purna { background: #7c3aed; }

        .teks-progres { font-size: 12px; color: var(--muted); margin-top: 6px; }

        /* ================= kelompok kelas ================= */
        .grup-nk {
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
            margin-bottom: 14px;
            overflow: hidden;
        }

        .grup-head {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 12px 16px;
            background: #f6f7ff;
            cursor: pointer;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        .grup-head .judul-grup {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 700;
            color: #1e1b4b;
        }

        .grup-head .judul-grup .bi { transition: transform .2s; }
        .grup-nk.tutup .judul-grup .bi { transform: rotate(-90deg); }
        .grup-nk.tutup .grup-body { display: none; }

        .ringkas-grup { display: flex; flex-wrap: wrap; gap: 6px; flex: 1; }

        .catatan-grup {
            flex-basis: 100%;
            order: 4;
            font-size: 12.5px;
            color: #92400e;
            background: #fef3c7;
            border-radius: 8px;
            padding: 6px 10px;
        }

        .gs { font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 999px; }
        .gs-naik { background: #dcfce7; color: #166534; }
        .gs-tetap { background: #e2e8f0; color: #334155; }
        .gs-purna { background: #ede9fe; color: #5b21b6; }

        /* ================= kartu siswa (bisa digeser) ================= */
        .nk-item {
            position: relative;
            overflow: hidden;
            border-top: 1px solid var(--line);
        }

        .nk-item.tersembunyi,
        .grup-nk.tersembunyi { display: none; }

        .swipe-bg {
            position: absolute;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
        }

        .swipe-bg .sb-kanan,
        .swipe-bg .sb-kiri {
            display: flex;
            align-items: center;
            gap: 6px;
            opacity: 0;
            transition: opacity .12s;
        }

        .swipe-bg.arah-kanan { background: #16a34a; }
        .swipe-bg.arah-kiri { background: #64748b; }
        .swipe-bg.arah-kanan .sb-kanan { opacity: 1; }
        .swipe-bg.arah-kiri .sb-kiri { opacity: 1; }
        .swipe-bg.siap .sb-kanan,
        .swipe-bg.siap .sb-kiri { transform: scale(1.1); }

        .nk-body {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px 16px;
            padding: 11px 16px;
            background: #fff;
            touch-action: pan-y;
            transition: background .2s;
        }

        .nk-body.menggeser { transition: none; }
        .nk-item:hover .nk-body { background: #fafbff; }

        .nk-orang {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1 1 220px;
        }

        .avatar-nk {
            flex: 0 0 auto;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 15px;
            background: #e2e8f0;
            color: #334155;
            transition: background .2s, color .2s, transform .25s;
        }

        .nk-item[data-st="naik"] .avatar-nk { background: #dcfce7; color: #166534; }
        .nk-item[data-st="purna"] .avatar-nk { background: #ede9fe; color: #5b21b6; }
        .nk-item.pop .avatar-nk { animation: pop .4s ease; }

        @keyframes pop {
            40% { transform: scale(1.22) rotate(-6deg); }
        }

        .nk-info { min-width: 0; }
        .nk-info .nama { font-weight: 600; line-height: 1.25; }

        .nk-status {
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .nk-item[data-st="naik"] .nk-status { color: #15803d; }
        .nk-item[data-st="purna"] .nk-status { color: #6d28d9; }

        .opsi-tujuan { display: flex; flex-wrap: wrap; gap: 6px; }

        .opsi-tujuan .btn {
            font-size: 12.5px;
            padding: 5px 12px;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #475569;
            font-weight: 600;
            transition: all .15s;
            -webkit-tap-highlight-color: transparent;
        }

        .opsi-tujuan .btn:hover { background: #f1f5f9; }
        .opsi-tujuan .btn:active { transform: scale(.95); }
        .opsi-tujuan .btn.aktif-naik { background: #16a34a; border-color: #16a34a; color: #fff; box-shadow: 0 3px 8px rgba(22, 163, 74, .3); }
        .opsi-tujuan .btn.aktif-tetap { background: #64748b; border-color: #64748b; color: #fff; }
        .opsi-tujuan .btn.aktif-purna { background: #7c3aed; border-color: #7c3aed; color: #fff; box-shadow: 0 3px 8px rgba(124, 58, 237, .3); }
        .opsi-tujuan .btn.aktif-lain { background: #2563eb; border-color: #2563eb; color: #fff; box-shadow: 0 3px 8px rgba(37, 99, 235, .3); }

        /* ================= pemilih kelas ================= */
        #daftarKelasPilih { max-height: 48vh; overflow-y: auto; }

        .grup-tingkat h6 {
            font-size: 12px;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #64748b;
            margin: 14px 0 8px;
        }

        .pil-kelas {
            display: inline-block;
            margin: 0 6px 6px 0;
            padding: 8px 16px;
            border-radius: 10px;
            border: 1px solid #c7d2fe;
            background: #eef2ff;
            color: #3730a3;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all .12s;
        }

        .pil-kelas:hover { background: #4f46e5; border-color: #4f46e5; color: #fff; }
        .pil-kelas:active { transform: scale(.96); }
        .pil-kelas[disabled] { opacity: .4; cursor: not-allowed; background: #f1f5f9; border-color: #e2e8f0; color: #64748b; }
        .pil-kelas.p-usulan { background: #dcfce7; border-color: #86efac; color: #166534; }
        .pil-kelas.p-tetap { background: #f1f5f9; border-color: #cbd5e1; color: #334155; }
        .pil-kelas.p-purna { background: #f5f3ff; border-color: #ddd6fe; color: #5b21b6; }

        .sheet-handle { display: none; }

        /* ================= bar simpan ================= */
        .save-bar {
            position: fixed;
            left: var(--sidebar-w, 260px);
            right: 0;
            bottom: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-top: 1px solid #e5e7eb;
            box-shadow: 0 -8px 24px rgba(30, 27, 75, .10);
            border-radius: 18px 18px 0 0;
            padding: 12px 1.5rem calc(12px + env(safe-area-inset-bottom));
        }

        .content.nk-halaman { padding-bottom: 110px !important; }

        .hitung span.gs { font-size: 12.5px; padding: 5px 12px; }
        .btn-proses:disabled { opacity: .55; box-shadow: none; cursor: not-allowed; }

        /* ================= snackbar urungkan ================= */
        .snack {
            position: fixed;
            left: 50%;
            bottom: 90px;
            transform: translate(-50%, 30px);
            z-index: 1060;
            display: flex;
            align-items: center;
            gap: 14px;
            background: #1e1b4b;
            color: #fff;
            font-size: 13.5px;
            padding: 10px 12px 10px 16px;
            border-radius: 14px;
            box-shadow: var(--shadow-lg);
            opacity: 0;
            pointer-events: none;
            transition: all .25s ease;
            max-width: calc(100vw - 24px);
        }

        .snack.tampil { opacity: 1; transform: translate(-50%, 0); pointer-events: auto; }

        .snack button {
            border: 0;
            background: rgba(255, 255, 255, .16);
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            border-radius: 9px;
            padding: 6px 12px;
        }

        /* ================= petunjuk geser ================= */
        .tip-geser {
            display: none;
            align-items: center;
            gap: 10px;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            color: #3730a3;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .tip-geser .bi-hand-index-thumb { font-size: 20px; animation: goyang 1.6s ease-in-out infinite; }

        @keyframes goyang {
            0%, 100% { transform: translateX(-4px); }
            50% { transform: translateX(6px); }
        }

        .tip-geser button { margin-left: auto; border: 0; background: transparent; color: #3730a3; font-size: 18px; line-height: 1; }

        /* ================= tampilan HP ================= */
        @media (max-width: 991.98px) {
            .nk-halaman .card-dashboard .card-body { padding: 14px; }

            .filter-wrap {
                margin: -14px -14px 12px;
                padding: 10px 14px 8px;
                border-radius: 0;
            }

            .save-bar {
                left: 0;
                padding: 10px 14px calc(10px + env(safe-area-inset-bottom));
            }

            .content.nk-halaman { padding-bottom: 135px !important; }
        }

        @media (max-width: 767.98px) {
            .tip-geser.boleh { display: flex; }

            .nk-body {
                flex-direction: column;
                align-items: stretch;
                flex-wrap: nowrap;
                gap: 10px;
                padding: 12px 14px;
            }

            /* penyebab celah besar: flex-basis 220px ikut jadi tinggi saat susunan vertikal */
            .nk-orang { flex: 0 0 auto; }
            .nk-info .nama { font-size: 14.5px; }

            .catatan-nk { padding: 10px 12px; font-size: 13px; margin-bottom: 12px !important; }
            .catatan-nk ul { margin-bottom: 8px !important; }
            .page-hero { margin-bottom: 14px !important; }
            .page-hero h3 { font-size: 1.35rem; }
            .teks-progres { margin-top: 4px; }

            .opsi-tujuan { display: grid; grid-template-columns: repeat(2, 1fr); gap: 6px; }

            .opsi-tujuan .btn {
                min-height: 40px;
                font-size: 13px;
                border-radius: 12px;
            }

            .swipe-bg { display: flex; }
            .grup-head { padding: 12px 14px; }
            .ringkas-grup { order: 3; flex-basis: 100%; }
            .aksi-grup { width: 100%; margin-left: 0 !important; order: 2; }
            .aksi-grup .btn { flex: 1 1 auto; min-height: 42px; }

            .save-bar .btn-proses { width: 100%; min-height: 48px; font-weight: 700; }
            .save-bar .hitung { width: 100%; justify-content: center; gap: 6px !important; }
            .hitung span.gs { font-size: 12px; padding: 4px 10px; }
            #statusUbah { flex-basis: 100%; text-align: center; margin: 0 !important; }

            .snack { bottom: 140px; }

            /* pemilih kelas jadi lembar dari bawah (bottom sheet) */
            #modalPilihKelas .modal-dialog {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                margin: 0;
                max-width: none;
                min-height: 0;
                display: block;
                transform: translateY(100%);
                transition: transform .3s cubic-bezier(.2, .8, .2, 1);
            }

            #modalPilihKelas.show .modal-dialog { transform: none; }

            #modalPilihKelas .modal-content {
                border: 0;
                border-radius: 22px 22px 0 0;
                max-height: 82vh;
                padding-bottom: env(safe-area-inset-bottom);
            }

            #modalPilihKelas .modal-header { border-bottom: 0; padding-top: 6px; }
            #modalPilihKelas .modal-body { padding-top: 0; }
            #daftarKelasPilih { max-height: 38vh; }

            .sheet-handle {
                display: block;
                width: 44px;
                height: 5px;
                border-radius: 999px;
                background: #cbd5e1;
                margin: 10px auto 4px;
            }

            .pil-kelas { padding: 11px 18px; font-size: 14px; border-radius: 12px; }
        }
    </style>
</head>

<body>

    <div class="d-flex">

        <?= $this->include('layout/sidebar') ?>

        <div class="flex-grow-1" style="min-width:0;">

            <?= $this->include('layout/navbar') ?>

            <div class="content nk-halaman">

                <div class="page-hero mb-4">
                    <div>
                        <div class="hero-eyebrow"><i class="bi bi-arrow-up-circle"></i> Pergantian Tahun Ajaran</div>
                        <h3 class="mb-1">Naik Kelas</h3>
                        <p class="mb-0 opacity-75">Siswa aktif dinaikkan ke kelas berikutnya. Siswa tidak aktif dan purna tidak diubah.</p>
                    </div>
                    <a href="<?= site_url('siswa/siswa_aktif_pembina') ?>" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Siswa Aktif</a>
                </div>

                <?php if ($sudahJalan) { ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        Naik kelas tahun ajaran <strong><?= e($tahun['nama_tahun']); ?></strong> sudah dijalankan pada
                        <?= e(date('d-m-Y H:i', strtotime($sudahJalan['tanggal']))); ?>
                        (<?= (int) $sudahJalan['jml_naik']; ?> siswa pindah kelas, <?= (int) $sudahJalan['jml_purna']; ?> siswa purna).
                        Kalau Anda menjalankannya lagi, <strong>siswa yang sudah naik bisa naik sekali lagi</strong>.
                        Pilih hanya siswa yang memang belum naik.
                    </div>
                <?php } ?>

                <?php if (empty($siswaList)) { ?>

                    <div class="card card-dashboard">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-people display-4 text-muted"></i>
                            <p class="mt-3 mb-0">Tidak ada siswa aktif untuk dinaikkan kelasnya.</p>
                        </div>
                    </div>

                <?php } else { ?>

                    <div class="card card-dashboard">
                        <div class="card-body">

                            <div class="alert alert-light border mb-3 catatan-nk">
                                <div class="fw-semibold mb-2"><i class="bi bi-info-circle"></i> Catatan</div>
                                <ul class="small mb-2 ps-3">
                                    <li>Seluruh siswa berstatus <strong>tidak diubah</strong> secara bawaan. Perubahan baru berlaku setelah tujuan dipilih dan tombol <strong>Simpan Naik Kelas</strong> ditekan.</li>
                                    <li>Siswa baru yang masih berada di kelas 10 tidak perlu diproses.</li>
                                    <li>Siswa berstatus tidak aktif atau purna tidak termasuk dalam proses ini.</li>
                                </ul>
                                <div class="small d-flex flex-column gap-1">
                                    <span><span class="gs gs-naik">11 IPA</span> Siswa dipindahkan ke kelas tujuan tersebut.</span>
                                    <span><span class="gs gs-tetap">Tetap</span> Kelas dan status siswa tidak berubah.</span>
                                    <span><span class="gs gs-purna">Purna</span> Siswa dinyatakan lulus dan berstatus tidak aktif; riwayat absensi tetap tersimpan.</span>
                                </div>
                            </div>

                            <form method="POST" id="formNaik">
                                <input type="hidden" name="simpan_naik_kelas" value="1">

                                <!-- filter cepat + progres -->
                                <div class="filter-wrap">
                                    <div class="filter-chips" id="filterChips">
                                        <button type="button" class="fchip on" data-f="semua">Semua <b id="fSemua">0</b></button>
                                        <button type="button" class="fchip" data-f="naik"><i class="bi bi-arrow-up-circle"></i> Pindah <b id="fNaik">0</b></button>
                                        <button type="button" class="fchip" data-f="purna"><i class="bi bi-mortarboard"></i> Purna <b id="fPurna">0</b></button>
                                        <button type="button" class="fchip" data-f="tetap"><i class="bi bi-dash-circle"></i> Tidak diubah <b id="fTetap">0</b></button>
                                    </div>
                                    <div class="progres-nk" aria-hidden="true">
                                        <i class="pg-naik" id="pgNaik" style="width:0"></i>
                                        <i class="pg-purna" id="pgPurna" style="width:0"></i>
                                    </div>
                                    <div class="teks-progres" id="teksProgres">Belum ada siswa yang diatur</div>
                                </div>

                                <div class="tip-geser" id="tipGeser">
                                    <i class="bi bi-hand-index-thumb"></i>
                                    <div>Geser kartu siswa ke <b>kanan</b> untuk menerapkan usulan, ke <b>kiri</b> untuk tidak mengubah.</div>
                                    <button type="button" id="tutupTip" aria-label="Tutup petunjuk">&times;</button>
                                </div>

                                

                                <div class="row g-2 align-items-center mb-3">
                                    <div class="col-md-5">
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                                            <input type="search" id="cariNk" class="form-control" placeholder="Cari nama siswa..." autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-md-7 d-flex flex-wrap gap-2 justify-content-md-end">
                                        <button type="button" class="btn btn-outline-success btn-sm flex-fill flex-md-grow-0" id="btnNaikSemua"
                                            title="Isi tujuan semua siswa sesuai usulan: naik satu tingkat, kelas 12 menjadi purna">
                                            <i class="bi bi-magic"></i> Isi semua sesuai usulan
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm flex-fill flex-md-grow-0" id="btnUsulan">
                                            <i class="bi bi-arrow-counterclockwise"></i> Batalkan semua
                                        </button>
                                        <button type="button" class="btn btn-outline-primary btn-sm flex-fill flex-md-grow-0" id="btnTutupSemua">
                                            <i class="bi bi-arrows-collapse"></i> <span id="lblTutupSemua">Ciutkan kelas</span>
                                        </button>
                                    </div>
                                </div>

                                <div id="daftarGrup">
                                    <?php foreach ($grup as $namaGrup => $anggota) {
                                        $asalId = $anggota[0]['id_kelas'] ?? '';
                                        $usulanGrup = $anggota[0]['usulan'];
                                        ?>
                                        <section class="grup-nk" data-asal="<?= e($asalId); ?>" data-nama="<?= e($namaGrup !== '' ? $namaGrup : 'Belum punya kelas'); ?>"
                                            data-usulan="<?= e($usulanGrup); ?>">
                                            <header class="grup-head">
                                                <div class="judul-grup">
                                                    <i class="bi bi-chevron-down"></i>
                                                    <span><?= e($namaGrup !== '' ? $namaGrup : 'Belum punya kelas'); ?></span>
                                                    <span class="badge bg-primary rounded-pill"><?= count($anggota); ?> siswa</span>
                                                </div>
                                                <div class="ringkas-grup"></div>
                                                <?php
                                                $hilang = $anggota[0]['tujuanHilang'] ?? '';
                                                if ($namaGrup === '') { ?>
                                                    <div class="catatan-grup">Siswa ini belum punya kelas. Isi kelasnya dulu di menu Form Siswa.</div>
                                                <?php } elseif ($hilang !== '') { ?>
                                                    <div class="catatan-grup">Kelas <strong><?= e($hilang); ?></strong> belum dibuat, jadi belum bisa dinaikkan otomatis.
                                                        Minta admin menambahkannya di Data Kelas, atau pilih tujuan lain.</div>
                                                <?php } ?>
                                                <div class="d-flex flex-wrap gap-2 ms-auto aksi-grup">
                                                    <?php if (isset($kelasById[$usulanGrup])) { ?>
                                                        <button type="button" class="btn btn-success btn-sm btn-usulan-grup">
                                                            <i class="bi bi-arrow-up"></i> Naikkan semua ke <?= e($kelasById[$usulanGrup]); ?>
                                                        </button>
                                                    <?php } elseif ($usulanGrup === '__purna') { ?>
                                                        <button type="button" class="btn btn-success btn-sm btn-usulan-grup">
                                                            <i class="bi bi-mortarboard"></i> Jadikan semua purna
                                                        </button>
                                                    <?php } ?>
                                                    <button type="button" class="btn btn-outline-primary btn-sm btn-atur-grup">
                                                        <i class="bi bi-sliders"></i> Pilih tujuan lain
                                                    </button>
                                                </div>
                                            </header>

                                            <div class="grup-body">
                                                <?php foreach ($anggota as $s) {
                                                    $namaUsulan = isset($kelasById[$s['usulan']]) ? $kelasById[$s['usulan']] : '';
                                                    $inisial = mb_strtoupper(mb_substr(trim($s['nama_siswa']), 0, 1)); ?>
                                                    <div class="nk-item" data-st="tetap" data-nama="<?= e(mb_strtolower($s['nama_siswa'])); ?>">
                                                        <div class="swipe-bg" aria-hidden="true">
                                                            <span class="sb-kanan"><i class="bi bi-check2-circle"></i> <span class="sb-teks-kanan"></span></span>
                                                            <span class="sb-kiri">Tidak diubah <i class="bi bi-dash-circle"></i></span>
                                                        </div>
                                                        <div class="nk-body">
                                                            <div class="nk-orang">
                                                                <div class="avatar-nk"><?= e($inisial !== '' ? $inisial : '?'); ?></div>
                                                                <div class="nk-info">
                                                                    <div class="nama"><?= e($s['nama_siswa']); ?></div>
                                                                    <div class="small text-muted"><?= e($s['id_ekstrasiswa']); ?> &middot; <?= e($s['jk']); ?></div>
                                                                    <div class="nk-status"></div>
                                                                </div>
                                                            </div>
                                                            <input type="hidden" name="tujuan[<?= e($s['id_ekstrasiswa']); ?>]" class="val-tujuan"
                                                                value="__tetap" data-usulan="<?= e($s['usulan']); ?>"
                                                                data-asal="<?= e($s['id_kelas'] ?? ''); ?>">
                                                            <div class="opsi-tujuan">
                                                                <?php if ($namaUsulan !== '') { ?>
                                                                    <button type="button" class="btn" data-pilih="<?= e($s['usulan']); ?>">
                                                                        <i class="bi bi-arrow-up"></i> <?= e($namaUsulan); ?>
                                                                    </button>
                                                                <?php } ?>
                                                                <button type="button" class="btn" data-pilih="__tetap">Tetap</button>
                                                                <button type="button" class="btn" data-pilih="__purna">Purna</button>
                                                                <button type="button" class="btn btn-lain" data-lain="1">
                                                                    <span class="lbl-lain">Kelas lain</span> <i class="bi bi-chevron-down"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </section>
                                    <?php } ?>
                                </div>

                                <p id="kosongNk" class="text-center text-muted py-4 mb-0" style="display:none;">Tidak ada siswa yang cocok.</p>
                            </form>
                        </div>
                    </div>

                <?php } ?>

            </div>
        </div>
    </div>

    <?php if (!empty($siswaList)) { ?>
    <!-- bar simpan: sengaja di luar kartu supaya position:fixed menempel ke layar, bukan ke kartu beranimasi -->
    <div class="save-bar">
        <div class="hitung d-flex flex-wrap gap-2 align-items-center">
            <span class="gs gs-naik"><span id="cNaik">0</span> pindah kelas</span>
            <span class="gs gs-purna"><span id="cPurna">0</span> purna</span>
            <span class="gs gs-tetap"><span id="cTetap">0</span> tidak diubah</span>
            <span id="statusUbah" class="small text-muted ms-1">Belum ada perubahan</span>
        </div>
        <button type="button" class="btn btn-primary px-4 btn-proses" id="btnProses">
            <i class="bi bi-check2-circle"></i> Simpan Naik Kelas
        </button>
    </div>
    <?php } ?>

    <!-- snackbar urungkan -->
    <div class="snack" id="snack" role="status" aria-live="polite">
        <span id="snackTeks"></span>
        <button type="button" id="snackUrung"><i class="bi bi-arrow-counterclockwise"></i> Urungkan</button>
    </div>

    <!-- pemilih kelas tujuan (di HP tampil sebagai lembar dari bawah) -->
    <div class="modal fade" id="modalPilihKelas" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="sheet-handle"></div>
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title mb-0" id="judulPilih">Pilih kelas tujuan</h5>
                        <small class="text-muted" id="subPilih"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex gap-2 flex-wrap mb-2">
                        <button type="button" class="pil-kelas p-usulan" id="pilUsulan" data-nilai="" style="display:none;"></button>
                        <button type="button" class="pil-kelas p-tetap" data-nilai="__tetap">Tidak diubah (tetap)</button>
                        <button type="button" class="pil-kelas p-purna" data-nilai="__purna">Purna (lulus)</button>
                    </div>
                    <div class="input-group mt-2">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" id="cariKelasPilih" class="form-control" placeholder="Cari kelas lain, mis. 12 IPA" autocomplete="off">
                    </div>
                    <div id="daftarKelasPilih"></div>
                    <p id="kosongKelasPilih" class="text-muted small mt-3 mb-0" style="display:none;">Tidak ada kelas yang cocok.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const DAFTAR_KELAS = <?= json_encode(array_map(function ($k) {
            [$t] = pecahKelas($k['nama_kelas']);
            return ['id' => $k['id_kelas'], 'nama' => $k['nama_kelas'], 'tingkat' => $t];
        }, $kelasList), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?>;
        const NAMA_KELAS = {};
        DAFTAR_KELAS.forEach(k => { NAMA_KELAS[k.id] = k.nama; });

        const grupEls = Array.from(document.querySelectorAll('.grup-nk'));
        const nilaiEl = Array.from(document.querySelectorAll('.val-tujuan'));
        const TOTAL = nilaiEl.length;
        let filterAktif = 'semua';
        const getar = ms => { try { if (navigator.vibrate) navigator.vibrate(ms); } catch (e) { } };

        // jenis tujuan satu siswa: naik / tetap / purna
        function jenisDari(inp) {
            const v = inp.value;
            if (v === '__purna') return 'purna';
            if (v === '__tetap' || v === inp.dataset.asal) return 'tetap';
            return 'naik';
        }

        function namaTujuan(inp) {
            const j = jenisDari(inp);
            if (j === 'purna') return 'Purna';
            if (j === 'tetap') return 'Tidak diubah';
            return NAMA_KELAS[inp.value] || inp.value;
        }

        function setNilai(inp, v) { inp.value = v; }

        // label geser-kanan tiap kartu: usulan (kelas / purna) atau "Pilih kelas"
        nilaiEl.forEach(inp => {
            const u = inp.dataset.usulan;
            const el = inp.closest('.nk-item').querySelector('.sb-teks-kanan');
            el.textContent = u === '__purna' ? 'Jadikan purna' : (NAMA_KELAS[u] ? 'Naik ke ' + NAMA_KELAS[u] : 'Pilih kelas');
        });

        // ------------------------------------------------------------ snapshot / urungkan
        let snapshot = null, snackTimer = null;
        const snack = document.getElementById('snack');

        function ambilSnapshot() { snapshot = nilaiEl.map(i => i.value); }

        function tampilSnack(teks) {
            document.getElementById('snackTeks').textContent = teks;
            snack.classList.add('tampil');
            clearTimeout(snackTimer);
            snackTimer = setTimeout(() => snack.classList.remove('tampil'), 6500);
        }

        document.getElementById('snackUrung').addEventListener('click', () => {
            if (!snapshot) return;
            nilaiEl.forEach((i, n) => { i.value = snapshot[n]; });
            snapshot = null;
            snack.classList.remove('tampil');
            getar(15);
            segarkan();
        });

        // ------------------------------------------------------------ gambar ulang
        let hitungLama = { naik: -1, purna: -1, tetap: -1 };

        function segarkan(itemBaru) {
            const total = { naik: 0, purna: 0, tetap: 0 };
            nilaiEl.forEach(inp => {
                const item = inp.closest('.nk-item');
                const wrap = item.querySelector('.opsi-tujuan');
                wrap.querySelectorAll('.btn').forEach(b => b.classList.remove('aktif-naik', 'aktif-tetap', 'aktif-purna', 'aktif-lain'));
                const lbl = wrap.querySelector('.lbl-lain');
                lbl.textContent = 'Kelas lain';
                const j = jenisDari(inp);
                total[j]++;
                item.dataset.st = j;

                const asalNama = inp.closest('.grup-nk').dataset.nama;
                const st = item.querySelector('.nk-status');
                if (j === 'purna') {
                    wrap.querySelector('[data-pilih="__purna"]').classList.add('aktif-purna');
                    st.innerHTML = '<i class="bi bi-mortarboard-fill"></i> Purna (lulus)';
                } else if (j === 'tetap') {
                    wrap.querySelector('[data-pilih="__tetap"]').classList.add('aktif-tetap');
                    st.innerHTML = '<i class="bi bi-dash-circle"></i> Tidak diubah';
                } else {
                    const cepat = wrap.querySelector('[data-pilih="' + inp.value + '"]');
                    if (cepat) cepat.classList.add('aktif-naik');
                    else {
                        wrap.querySelector('.btn-lain').classList.add('aktif-lain');
                        lbl.textContent = '→ ' + (NAMA_KELAS[inp.value] || inp.value);
                    }
                    st.textContent = '';
                    const a = document.createElement('span'); a.textContent = asalNama;
                    const ic = document.createElement('i'); ic.className = 'bi bi-arrow-right';
                    const b = document.createElement('span'); b.textContent = NAMA_KELAS[inp.value] || inp.value;
                    st.append(a, ic, b);
                }
            });

            document.getElementById('cNaik').textContent = total.naik;
            document.getElementById('cPurna').textContent = total.purna;
            document.getElementById('cTetap').textContent = total.tetap;

            // chip filter
            [['fSemua', TOTAL], ['fNaik', total.naik], ['fPurna', total.purna], ['fTetap', total.tetap]].forEach(([id, v]) => {
                const b = document.getElementById(id);
                if (b.textContent !== String(v)) {
                    b.textContent = v;
                    const chip = b.closest('.fchip');
                    chip.classList.remove('bump'); void chip.offsetWidth; chip.classList.add('bump');
                }
            });

            // progres
            const diatur = total.naik + total.purna;
            document.getElementById('pgNaik').style.width = (TOTAL ? total.naik / TOTAL * 100 : 0) + '%';
            document.getElementById('pgPurna').style.width = (TOTAL ? total.purna / TOTAL * 100 : 0) + '%';
            document.getElementById('teksProgres').textContent = diatur
                ? diatur + ' dari ' + TOTAL + ' siswa akan diubah'
                : 'Belum ada siswa yang diatur';

            const ada = diatur > 0;
            const btnSimpan = document.getElementById('btnProses');
            btnSimpan.disabled = !ada;
            const st = document.getElementById('statusUbah');
            st.textContent = ada ? 'Perubahan belum disimpan' : 'Belum ada perubahan';
            st.className = ada ? 'small fw-semibold text-warning-emphasis ms-1' : 'small text-muted ms-1';
            window.adaPerubahan = ada;

            grupEls.forEach(g => {
                const c = { naik: 0, purna: 0, tetap: 0 };
                g.querySelectorAll('.val-tujuan').forEach(inp => c[jenisDari(inp)]++);
                const teks = [];
                if (c.naik) teks.push('<span class="gs gs-naik">' + c.naik + ' pindah kelas</span>');
                if (c.purna) teks.push('<span class="gs gs-purna">' + c.purna + ' purna</span>');
                if (c.tetap) teks.push('<span class="gs gs-tetap">' + c.tetap + ' tetap</span>');
                g.querySelector('.ringkas-grup').innerHTML = teks.join('');
            });

            if (itemBaru) {
                itemBaru.classList.remove('pop'); void itemBaru.offsetWidth; itemBaru.classList.add('pop');
            }
        }

        // ------------------------------------------------------------ filter + cari
        function terapkanFilter() {
            const q = document.getElementById('cariNk').value.trim().toLowerCase();
            let tampil = 0;
            grupEls.forEach(g => {
                let n = 0;
                g.querySelectorAll('.nk-item').forEach(it => {
                    const okNama = !q || it.dataset.nama.includes(q);
                    const okSt = filterAktif === 'semua' || it.dataset.st === filterAktif;
                    const ok = okNama && okSt;
                    it.classList.toggle('tersembunyi', !ok);
                    if (ok) n++;
                });
                g.classList.toggle('tersembunyi', n === 0);
                if ((q || filterAktif !== 'semua') && n > 0) g.classList.remove('tutup');
                tampil += n;
            });
            document.getElementById('kosongNk').style.display = tampil === 0 ? '' : 'none';
        }

        document.getElementById('filterChips').addEventListener('click', e => {
            const c = e.target.closest('.fchip');
            if (!c) return;
            filterAktif = c.dataset.f;
            document.querySelectorAll('.fchip').forEach(x => x.classList.toggle('on', x === c));
            getar(8);
            terapkanFilter();
        });
        document.getElementById('cariNk').addEventListener('input', terapkanFilter);

        // ------------------------------------------------------------ pemilih kelas
        const modalEl = document.getElementById('modalPilihKelas');
        const modalPilih = new bootstrap.Modal(modalEl);
        const wadah = document.getElementById('daftarKelasPilih');
        let targetInput = null;
        let targetGrup = null;

        const kelompok = {};
        DAFTAR_KELAS.forEach(k => { (kelompok[k.tingkat === null ? 'Lainnya' : 'Tingkat ' + k.tingkat] ||= []).push(k); });
        Object.keys(kelompok).sort((a, b) => a.localeCompare(b, undefined, { numeric: true })).forEach(nm => {
            const d = document.createElement('div');
            d.className = 'grup-tingkat';
            d.innerHTML = '<h6></h6>';
            d.querySelector('h6').textContent = nm;
            kelompok[nm].forEach(k => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'pil-kelas';
                b.dataset.nilai = k.id;
                b.dataset.nama = k.nama.toLowerCase();
                b.textContent = k.nama;
                d.appendChild(b);
            });
            wadah.appendChild(d);
        });

        function bukaPemilih(inp, grup) {
            targetInput = inp;
            targetGrup = grup;
            const asal = grup ? grup.dataset.asal : inp.dataset.asal;
            const pilUsulan = document.getElementById('pilUsulan');

            if (grup) {
                const n = grup.querySelectorAll('.val-tujuan').length;
                document.getElementById('judulPilih').textContent = 'Atur semua siswa ' + grup.dataset.nama;
                document.getElementById('subPilih').textContent = n + ' siswa akan memakai tujuan yang Anda pilih.';
                const u = grup.dataset.usulan;
                if (NAMA_KELAS[u]) {
                    pilUsulan.dataset.nilai = u;
                    pilUsulan.textContent = 'Naik ke ' + NAMA_KELAS[u];
                    pilUsulan.style.display = '';
                } else pilUsulan.style.display = 'none';
            } else {
                document.getElementById('judulPilih').textContent = 'Pilih tujuan';
                document.getElementById('subPilih').textContent = inp.closest('.nk-item').querySelector('.nama').textContent
                    + ' · sekarang ' + (inp.closest('.grup-nk').dataset.nama);
                pilUsulan.style.display = 'none';
            }
            wadah.querySelectorAll('.pil-kelas').forEach(b => { b.disabled = (b.dataset.nilai === asal && asal !== ''); });
            document.getElementById('cariKelasPilih').value = '';
            saringKelas();
            modalPilih.show();
        }

        function saringKelas() {
            const q = document.getElementById('cariKelasPilih').value.trim().toLowerCase();
            let ada = 0;
            wadah.querySelectorAll('.pil-kelas').forEach(b => {
                const cocok = !q || b.dataset.nama.includes(q);
                b.style.display = cocok ? '' : 'none';
                if (cocok) ada++;
            });
            wadah.querySelectorAll('.grup-tingkat').forEach(g => {
                g.style.display = g.querySelector('.pil-kelas:not([style*="display: none"])') ? '' : 'none';
            });
            document.getElementById('kosongKelasPilih').style.display = ada ? 'none' : '';
        }
        document.getElementById('cariKelasPilih').addEventListener('input', saringKelas);
        // di layar sentuh jangan auto-fokus (supaya keyboard tidak menutupi pilihan)
        modalEl.addEventListener('shown.bs.modal', () => {
            if (!window.matchMedia('(pointer: coarse)').matches) document.getElementById('cariKelasPilih').focus();
        });

        // tarik lembar ke bawah untuk menutup (HP)
        (function () {
            const dlg = modalEl.querySelector('.modal-dialog');
            const handle = modalEl.querySelector('.sheet-handle');
            const header = modalEl.querySelector('.modal-header');
            let y0 = null, dy = 0;
            [handle, header].forEach(el => {
                el.addEventListener('touchstart', e => { y0 = e.touches[0].clientY; dy = 0; dlg.style.transition = 'none'; }, { passive: true });
                el.addEventListener('touchmove', e => {
                    if (y0 === null) return;
                    dy = Math.max(0, e.touches[0].clientY - y0);
                    dlg.style.transform = 'translateY(' + dy + 'px)';
                }, { passive: true });
                el.addEventListener('touchend', () => {
                    if (y0 === null) return;
                    dlg.style.transition = '';
                    dlg.style.transform = '';
                    if (dy > 90) modalPilih.hide();
                    y0 = null;
                });
            });
        })();

        modalEl.addEventListener('click', function (e) {
            const b = e.target.closest('.pil-kelas');
            if (!b || b.disabled || !b.dataset.nilai) return;
            ambilSnapshot();
            let itemBaru = null;
            if (targetGrup) {
                targetGrup.querySelectorAll('.val-tujuan').forEach(i => { i.value = b.dataset.nilai; });
                tampilSnack('Semua siswa ' + targetGrup.dataset.nama + ' diatur');
            } else if (targetInput) {
                targetInput.value = b.dataset.nilai;
                itemBaru = targetInput.closest('.nk-item');
            }
            getar(12);
            segarkan(itemBaru);
            modalPilih.hide();
        });

        // ------------------------------------------------------------ klik di daftar
        document.getElementById('daftarGrup').addEventListener('click', function (e) {
            const grup = e.target.closest('.grup-nk');
            if (!grup) return;
            const btn = e.target.closest('button');

            if (btn && btn.classList.contains('btn-atur-grup')) { bukaPemilih(null, grup); return; }
            if (btn && btn.classList.contains('btn-usulan-grup')) {
                ambilSnapshot();
                const u = grup.dataset.usulan;
                grup.querySelectorAll('.val-tujuan').forEach(i => { i.value = u; });
                getar(15);
                segarkan();
                tampilSnack('Semua siswa ' + grup.dataset.nama + ' → ' + (u === '__purna' ? 'Purna' : (NAMA_KELAS[u] || u)));
                return;
            }
            if (btn && btn.closest('.nk-item')) {
                const item = btn.closest('.nk-item');
                const inp = item.querySelector('.val-tujuan');
                if (btn.dataset.pilih !== undefined) {
                    inp.value = btn.dataset.pilih;
                    getar(10);
                    segarkan(item);
                } else if (btn.dataset.lain) bukaPemilih(inp, null);
                return;
            }
            if (e.target.closest('.grup-head')) grup.classList.toggle('tutup');
        });

        // ------------------------------------------------------------ geser kartu (HP)
        (function () {
            const AMBANG = 80, MAKS = 130;
            let item = null, body = null, bg = null, x0 = 0, y0 = 0, dx = 0, mode = null;

            const daftar = document.getElementById('daftarGrup');

            daftar.addEventListener('touchstart', e => {
                if (window.innerWidth >= 768) return;
                const it = e.target.closest('.nk-item');
                if (!it || e.touches.length !== 1) return;
                item = it;
                body = it.querySelector('.nk-body');
                bg = it.querySelector('.swipe-bg');
                x0 = e.touches[0].clientX;
                y0 = e.touches[0].clientY;
                dx = 0;
                mode = null;
            }, { passive: true });

            daftar.addEventListener('touchmove', e => {
                if (!item) return;
                const t = e.touches[0];
                const mx = t.clientX - x0, my = t.clientY - y0;
                if (mode === null) {
                    if (Math.abs(mx) > 12 && Math.abs(mx) > Math.abs(my) * 1.6) { mode = 'h'; body.classList.add('menggeser'); }
                    else if (Math.abs(my) > 12) { mode = 'v'; }
                }
                if (mode !== 'h') return;
                dx = Math.max(-MAKS, Math.min(MAKS, mx));
                body.style.transform = 'translateX(' + dx + 'px)';
                bg.classList.toggle('arah-kanan', dx > 0);
                bg.classList.toggle('arah-kiri', dx < 0);
                const siap = Math.abs(dx) >= AMBANG;
                if (siap && !bg.classList.contains('siap')) getar(8);
                bg.classList.toggle('siap', siap);
            }, { passive: true });

            function selesai() {
                if (!item) return;
                const it = item, b = body, g = bg, d = dx, m = mode;
                item = body = bg = null;
                b.classList.remove('menggeser');
                b.style.transition = 'transform .22s ease';
                b.style.transform = '';
                setTimeout(() => { b.style.transition = ''; g.classList.remove('arah-kanan', 'arah-kiri', 'siap'); }, 240);
                if (m !== 'h' || Math.abs(d) < AMBANG) return;

                const inp = it.querySelector('.val-tujuan');
                if (d > 0) {
                    const u = inp.dataset.usulan;
                    if (u === '__purna' || NAMA_KELAS[u]) {
                        ambilSnapshot();
                        inp.value = u;
                        getar(20);
                        segarkan(it);
                        tampilSnack(it.querySelector('.nama').textContent + ' → ' + namaTujuan(inp));
                    } else {
                        bukaPemilih(inp, null);   // tidak ada usulan: biar pembina memilih sendiri
                    }
                } else {
                    ambilSnapshot();
                    inp.value = '__tetap';
                    getar(12);
                    segarkan(it);
                    tampilSnack(it.querySelector('.nama').textContent + ' tidak diubah');
                }
            }
            daftar.addEventListener('touchend', selesai);
            daftar.addEventListener('touchcancel', selesai);
        })();

        // petunjuk geser: tampil sekali di HP
        (function () {
            const tip = document.getElementById('tipGeser');
            let sudah = false;
            try { sudah = localStorage.getItem('nk_tip_geser') === '1'; } catch (e) { }
            if (!sudah && window.matchMedia('(pointer: coarse)').matches) tip.classList.add('boleh');
            document.getElementById('tutupTip').addEventListener('click', () => {
                tip.classList.remove('boleh');
                try { localStorage.setItem('nk_tip_geser', '1'); } catch (e) { }
            });
        })();

        // ------------------------------------------------------------ aksi massal
        document.getElementById('btnNaikSemua').addEventListener('click', () => {
            ambilSnapshot();
            nilaiEl.forEach(i => { i.value = i.dataset.usulan; });
            getar(20);
            segarkan();
            tampilSnack('Semua siswa diisi sesuai usulan');
        });
        document.getElementById('btnUsulan').addEventListener('click', () => {
            if (!window.adaPerubahan) return;
            ambilSnapshot();
            nilaiEl.forEach(i => { i.value = '__tetap'; });
            segarkan();
            tampilSnack('Semua perubahan dibatalkan');
        });
        document.getElementById('btnTutupSemua').addEventListener('click', () => {
            const semuaTutup = grupEls.every(g => g.classList.contains('tutup'));
            grupEls.forEach(g => g.classList.toggle('tutup', !semuaTutup));
            document.getElementById('lblTutupSemua').textContent = semuaTutup ? 'Ciutkan kelas' : 'Bentangkan kelas';
        });

        segarkan();

        function esc(t) { const d = document.createElement('div'); d.textContent = t; return d.innerHTML; }

        document.getElementById('btnProses').addEventListener('click', () => {
            const naik = document.getElementById('cNaik').textContent;
            const purna = document.getElementById('cPurna').textContent;
            const tetap = document.getElementById('cTetap').textContent;

            // rincian per kelas asal -> tujuan (hanya yang berubah)
            const rincian = [];
            grupEls.forEach(g => {
                const hitung = {};
                g.querySelectorAll('.val-tujuan').forEach(i => {
                    const j = jenisDari(i);
                    if (j === 'tetap') return;
                    const tujuan = j === 'purna' ? 'Purna' : (NAMA_KELAS[i.value] || i.value);
                    hitung[tujuan] = (hitung[tujuan] || 0) + 1;
                });
                Object.keys(hitung).forEach(t => rincian.push('<li>' + esc(g.dataset.nama) + ' &rarr; <b>' + esc(t) + '</b>: ' + hitung[t] + ' siswa</li>'));
            });

            Swal.fire({
                title: 'Simpan naik kelas?',
                html: '<div style="text-align:left"><ul style="padding-left:20px;margin-bottom:10px;max-height:34vh;overflow-y:auto;">' + rincian.join('') + '</ul>'
                    + '<b>' + naik + '</b> pindah kelas, <b>' + purna + '</b> purna, <b>' + tetap + '</b> tidak diubah.<br>'
                    + '<small class="text-muted">Perubahan langsung berlaku dan tidak bisa dibatalkan otomatis.</small></div>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, simpan',
                cancelButtonText: 'Periksa lagi',
                reverseButtons: true
            }).then(r => {
                if (r.isConfirmed) { window.adaPerubahan = false; document.getElementById('formNaik').submit(); }
            });
        });

        // peringatan bila halaman ditutup padahal ada perubahan yang belum disimpan
        window.addEventListener('beforeunload', ev => {
            if (window.adaPerubahan) { ev.preventDefault(); ev.returnValue = ''; }
        });
    </script>

</body>

</html>
