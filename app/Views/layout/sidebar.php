<?php
// Menu aktif ditentukan dari nama halaman (segmen terakhir alamat) yang sedang dibuka
$segmenUri = service('uri')->getSegments();
$halamanAktif = $segmenUri ? end($segmenUri) : '';

if (!function_exists('menuAktif')) {
    function menuAktif($file, $halamanAktif)
    {
        $daftar = (array) $file;
        return in_array($halamanAktif, $daftar, true) ? 'active' : '';
    }
}

$halamanPengaturan = ['data_profil_lembaga', 'data_tahun_ajaran', 'data_user', 'about'];
$halamanSiswaPembina = ['form_siswa_pembina', 'siswa_aktif_pembina', 'siswa_nonaktif_pembina', 'naik_kelas'];
$halamanAbsensi = ['absensi', 'laporan_absensi'];
?>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand text-center">
        <div class="brand-logo">
            <img src="<?= base_url('img/SI-EKSTRA 320.png') ?>" alt="Logo SI-EKSTRA" class="logo-sidebar">
        </div>
        <small class="subtitle d-block">Sistem Ekstrakurikuler</small>
    </div>

    <ul class="nav flex-column sidebar-menu">

        <?php if ($role == 'admin'): ?>

            <li class="menu-label">Menu Utama</li>

            <li class="nav-item">
                <a href="<?= site_url('admin_pembina/dashboard') ?>" class="nav-link <?= menuAktif('dashboard', $halamanAktif); ?>">
                    <i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span>
                </a>
            </li>

            <li class="menu-label">Data Master</li>

            <li class="nav-item">
                <a href="<?= site_url('admin_pembina/data_kelas') ?>" class="nav-link <?= menuAktif('data_kelas', $halamanAktif); ?>">
                    <i class="bi bi-easel"></i> <span>Data Kelas</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= site_url('admin_pembina/data_pembina') ?>" class="nav-link <?= menuAktif('data_pembina', $halamanAktif); ?>">
                    <i class="bi bi-person-workspace"></i> <span>Data Pembina</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= site_url('admin_pembina/data_ekstra') ?>" class="nav-link <?= menuAktif('data_ekstra', $halamanAktif); ?>">
                    <i class="bi bi-list-stars"></i> <span>Ekstrakurikuler</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= site_url('siswa/siswa_admin') ?>" class="nav-link <?= menuAktif('siswa_admin', $halamanAktif); ?>">
                    <i class="bi bi-person-lines-fill"></i> <span>Siswa</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= site_url('admin_pembina/data_statistik') ?>" class="nav-link <?= menuAktif('data_statistik', $halamanAktif); ?>">
                    <i class="bi bi-graph-up-arrow"></i> <span>Statistik</span>
                </a>
            </li>

            <li class="menu-label">Sistem</li>

            <li class="nav-item">
                <?php $bukaPengaturan = in_array($halamanAktif, $halamanPengaturan, true); ?>
                <a class="nav-link has-sub <?= $bukaPengaturan ? 'active-parent' : ''; ?>" data-bs-toggle="collapse"
                    href="#pengaturanAdmin" role="button" aria-expanded="<?= $bukaPengaturan ? 'true' : 'false'; ?>">
                    <i class="bi bi-gear"></i> <span>Pengaturan</span>
                    <i class="bi bi-chevron-down caret"></i>
                </a>

                <div class="collapse sub-menu <?= $bukaPengaturan ? 'show' : ''; ?>" id="pengaturanAdmin">
                    <ul class="list-unstyled mb-0">
                        <li>
                            <a href="<?= site_url('admin_pembina/data_profil_lembaga') ?>" class="nav-link <?= menuAktif('data_profil_lembaga', $halamanAktif); ?>">
                                <i class="bi bi-building-fill"></i> <span>Profil Lembaga</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('admin_pembina/data_tahun_ajaran') ?>" class="nav-link <?= menuAktif('data_tahun_ajaran', $halamanAktif); ?>">
                                <i class="bi bi-calendar-range"></i> <span>Tahun Ajaran</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('admin_pembina/data_user') ?>" class="nav-link <?= menuAktif('data_user', $halamanAktif); ?>">
                                <i class="bi bi-person-gear"></i> <span>Kelola Akun</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('admin_pembina/about') ?>" class="nav-link <?= menuAktif('about', $halamanAktif); ?>">
                                <i class="bi bi-info-circle"></i> <span>About</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

        <?php elseif ($role == 'pembina'): ?>

            <li class="menu-label">Menu Utama</li>

            <li class="nav-item">
                <a href="<?= site_url('admin_pembina/dashboard') ?>" class="nav-link <?= menuAktif('dashboard', $halamanAktif); ?>">
                    <i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <?php $bukaSiswa = in_array($halamanAktif, $halamanSiswaPembina, true); ?>
                <a class="nav-link has-sub <?= $bukaSiswa ? 'active-parent' : ''; ?>" data-bs-toggle="collapse"
                    href="#menuSiswa" role="button" aria-expanded="<?= $bukaSiswa ? 'true' : 'false'; ?>">
                    <i class="bi bi-person"></i> <span>Siswa</span>
                    <i class="bi bi-chevron-down caret"></i>
                </a>

                <div class="collapse sub-menu <?= $bukaSiswa ? 'show' : ''; ?>" id="menuSiswa">
                    <ul class="list-unstyled mb-0">
                        <li>
                            <a href="<?= site_url('siswa/form_siswa_pembina') ?>" class="nav-link <?= menuAktif('form_siswa_pembina', $halamanAktif); ?>">
                                <i class="bi bi-card-list"></i> <span>Form Siswa</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('siswa/siswa_aktif_pembina') ?>" class="nav-link <?= menuAktif('siswa_aktif_pembina', $halamanAktif); ?>">
                                <i class="bi bi-check-circle"></i> <span>Siswa Aktif</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('siswa/siswa_nonaktif_pembina') ?>" class="nav-link <?= menuAktif('siswa_nonaktif_pembina', $halamanAktif); ?>">
                                <i class="bi bi-x-circle"></i> <span>Siswa Non Aktif</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= site_url('siswa/naik_kelas') ?>" class="nav-link <?= menuAktif('naik_kelas', $halamanAktif); ?>">
                                <i class="bi bi-arrow-up-circle"></i> <span>Naik Kelas</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="menu-label">Kehadiran</li>

            <li class="nav-item">
                <a href="<?= site_url('siswa/absensi') ?>" class="nav-link <?= menuAktif('absensi', $halamanAktif); ?>">
                    <i class="bi bi-clipboard-check"></i> <span>Absensi</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= site_url('siswa/laporan_absensi') ?>" class="nav-link <?= menuAktif('laporan_absensi', $halamanAktif); ?>">
                    <i class="bi bi-table"></i> <span>Laporan Kehadiran</span>
                </a>
            </li>

            <li class="menu-label">Akun</li>

            <li class="nav-item">
                <a href="<?= site_url('admin_pembina/data_user_pembina') ?>" class="nav-link <?= menuAktif('data_user_pembina', $halamanAktif); ?>">
                    <i class="bi bi-person-gear"></i> <span>Kelola Akun</span>
                </a>
            </li>

        <?php endif; ?>

    </ul>

    <div class="sidebar-footer">
        <a href="#" class="nav-link btn-logout" id="btnLogout">
            <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
        </a>
    </div>
</aside>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/notif.js') ?>"></script>
<?= function_exists('notifAntriScript') ? notifAntriScript() : ''; ?>
<script>
    document.getElementById("btnLogout").addEventListener("click", function (e) {

        e.preventDefault();

        Swal.fire({
            title: "Konfirmasi Logout",
            text: "Apakah Anda yakin ingin keluar dari SI-EKSTRA?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Logout",
            cancelButtonText: "Batal",
            confirmButtonColor: "#dc3545",
            cancelButtonColor: "#6c757d",
            reverseButtons: true
        }).then((result) => {

            if (result.isConfirmed) {
                window.location.href = "<?= site_url('auth/logout') ?>";
            }

        });

    });

    // sidebar responsif (mobile)
    (function () {
        const tutup = () => document.body.classList.remove('sidebar-open');
        document.getElementById('sidebarBackdrop').addEventListener('click', tutup);
        document.addEventListener('click', function (e) {
            if (e.target.closest('#btnSidebar')) {
                document.body.classList.toggle('sidebar-open');
            }
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });
    })();
</script>
