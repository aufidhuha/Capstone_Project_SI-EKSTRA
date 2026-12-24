<?php
// Data pengguna diambil dari sesi (sudah dicocokkan dengan tabel user oleh AuthFilter)
$namaPengguna = session()->get('pengguna') ?? ucfirst(session()->get('role') ?? '');
$roleUser = session()->get('role') ?? '';

// Kalau pembina, ambil nama ekstranya
$namaEkstraNavbar = '';
if ($roleUser == 'pembina' && !empty(session()->get('id_ekstra'))) {
    $dataEkstraNav = db_connect()
        ->query("SELECT nama_ekstra FROM ekstra WHERE id_ekstra = ?", [session()->get('id_ekstra')])
        ->getRowArray();
    $namaEkstraNavbar = $dataEkstraNav['nama_ekstra'] ?? '';
}
?>

<nav class="topbar">

    <button type="button" class="btn-hamburger" id="btnSidebar" aria-label="Buka menu">
        <i class="bi bi-list"></i>
    </button>

    <div class="topbar-user">
        <img src="<?= base_url('img/icons8-person-32.png') ?>" alt="Profile" class="avatar" width="40" height="40">
        <div class="lh-sm">
            <div class="fw-bold"><?= esc($namaPengguna); ?></div>
            <small class="text-muted">
                <?= $roleUser === 'admin' ? 'Administrator' : 'Pembina' . ($namaEkstraNavbar ? ' &middot; ' . esc($namaEkstraNavbar) : ''); ?>
            </small>
        </div>
    </div>

    <div class="ms-auto">
        <span class="clock-pill">
            <i class="bi bi-calendar-event"></i>
            <span id="clock"></span>
        </span>
    </div>

</nav>

<script>
    function updateClock() {
        const now = new Date();

        const days = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];

        const day = days[now.getDay()];
        const dd = String(now.getDate()).padStart(2, '0');
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const yyyy = now.getFullYear();

        const hh = String(now.getHours()).padStart(2, '0');
        const mi = String(now.getMinutes()).padStart(2, '0');
        const ss = String(now.getSeconds()).padStart(2, '0');

        document.getElementById('clock').innerHTML =
            `${day}, ${dd}-${mm}-${yyyy} ${hh}:${mi}:${ss}`;
    }

    updateClock();
    setInterval(updateClock, 1000);
</script>
