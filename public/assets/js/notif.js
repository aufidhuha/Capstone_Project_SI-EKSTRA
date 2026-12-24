/*
 * SI-EKSTRA — notifikasi seragam berbasis SweetAlert2 (pengganti alert()/confirm() bawaan browser).
 * Dimuat setelah sweetalert2 (lihat layout/sidebar.php dan config/notif.php).
 *
 *   Notif.sukses('Data berhasil disimpan')            -> menutup sendiri
 *   Notif.galat('Password lama salah')
 *   Notif.peringatan('Pilih data terlebih dahulu!')
 *   Notif.tampil('success', 'Judul', 'Teks', 'halaman.php')   -> pindah halaman setelah ditutup
 *   Notif.konfirmasi({judul, teks}).then(ya => ...)
 *   Notif.hapus().then(ya => ...)
 *   Notif.kirimHapus(tombolSubmit)                    -> kirim form dengan name tombol itu
 *
 * Di HP (lebar <= 575px) kotak tampil sebagai lembar dari bawah layar dan bisa ditarik ke bawah
 * untuk menutup; di desktop tampil di tengah seperti dialog logout.
 */
(function (w) {
    'use strict';

    var WARNA = { utama: '#3b4fe4', batal: '#6c757d', bahaya: '#dc3545' };
    var JUDUL = { success: 'Berhasil', error: 'Gagal', warning: 'Perhatian', info: 'Informasi', question: 'Konfirmasi' };

    function hp() { return w.matchMedia('(max-width: 575.98px)').matches; }
    function getar(p) { try { if (navigator.vibrate) navigator.vibrate(p); } catch (e) { } }

    // Semua Swal.fire({...}) di aplikasi otomatis: lembar bawah di HP, tengah di desktop.
    function pasangPatch() {
        if (!w.Swal || w.Swal.__notifPatch) return;
        var asli = w.Swal.fire;
        w.Swal.fire = function (a) {
            var arg = arguments;
            if (a && typeof a === 'object' && !Array.isArray(a)) {
                arg = Array.prototype.slice.call(arguments);
                arg[0] = Object.assign({ position: hp() ? 'bottom' : 'center', heightAuto: false }, a);
            }
            return asli.apply(w.Swal, arg);
        };
        w.Swal.__notifPatch = true;
    }

    function pindah(tujuan) {
        if (!tujuan) return;
        if (tujuan === '__kembali') { w.history.back(); return; }
        w.location.replace(tujuan);
    }

    function tampil(tipe, judul, teks, tujuan) {
        pasangPatch();
        var sukses = tipe === 'success';
        getar(sukses ? 15 : [30, 40, 30]);
        return w.Swal.fire({
            icon: tipe,
            title: judul || JUDUL[tipe] || '',
            text: teks || '',
            confirmButtonText: 'OK',
            confirmButtonColor: WARNA.utama,
            timer: sukses ? 2400 : undefined,
            timerProgressBar: sukses,
            didOpen: function (p) {
                if (!sukses) return;
                // geser/tahan = timer berhenti sementara supaya sempat dibaca
                p.addEventListener('mouseenter', w.Swal.stopTimer);
                p.addEventListener('mouseleave', w.Swal.resumeTimer);
                p.addEventListener('touchstart', w.Swal.stopTimer, { passive: true });
            }
        }).then(function () { pindah(tujuan); });
    }

    function konfirmasi(o) {
        o = o || {};
        pasangPatch();
        return w.Swal.fire({
            icon: o.ikon || 'question',
            title: o.judul || 'Konfirmasi',
            text: o.teks || '',
            showCancelButton: true,
            confirmButtonText: o.ya || 'Ya',
            cancelButtonText: o.batal || 'Batal',
            reverseButtons: true,
            focusCancel: !!o.bahaya,
            confirmButtonColor: o.bahaya ? WARNA.bahaya : WARNA.utama,
            cancelButtonColor: WARNA.batal
        }).then(function (r) { return r.isConfirmed; });
    }

    function hapus(teks) {
        return konfirmasi({
            ikon: 'warning',
            judul: 'Yakin ingin menghapus data ini?',
            teks: teks || 'Data yang dihapus tidak dapat dikembalikan.',
            ya: 'Ya, hapus',
            batal: 'Batal',
            bahaya: true
        });
    }

    // kirim form seolah tombol submit-nya ditekan (name/value tombol ikut terkirim)
    function kirimHapus(btn) {
        var f = btn && btn.form;
        if (!f) return;
        var h = document.createElement('input');
        h.type = 'hidden';
        h.name = btn.name || 'hapus';
        h.value = btn.value || '1';
        f.appendChild(h);
        f.submit();
    }

    // pesan dari server (PHP) yang ditunda sampai halaman siap; ditampilkan berurutan
    function antri(daftar) {
        var p = Promise.resolve();
        (daftar || []).forEach(function (n) {
            p = p.then(function () { return tampil(n.tipe, n.judul, n.pesan, n.tujuan); });
        });
        return p;
    }

    // ---- tarik ke bawah dari bagian atas lembar (HP) untuk menutup ----
    (function () {
        var popup = null, y0 = 0, dy = 0;

        document.addEventListener('touchstart', function (e) {
            if (!hp()) return;
            var p = e.target.closest && e.target.closest('.swal2-popup');
            if (!p) return;
            if (e.touches[0].clientY - p.getBoundingClientRect().top > 56) return; // hanya area pegangan
            popup = p; y0 = e.touches[0].clientY; dy = 0;
            p.style.transition = 'none';
        }, { passive: true });

        document.addEventListener('touchmove', function (e) {
            if (!popup) return;
            dy = Math.max(0, e.touches[0].clientY - y0);
            popup.style.transform = 'translateY(' + dy + 'px)';
        }, { passive: true });

        function lepas() {
            if (!popup) return;
            var p = popup; popup = null;
            p.style.transition = 'transform .2s ease';
            if (dy > 90) {
                p.classList.add('notif-seret');
                p.style.transform = 'translateY(110%)';
                setTimeout(function () { if (w.Swal) w.Swal.close(); }, 160);
            } else {
                p.style.transform = '';
            }
        }
        document.addEventListener('touchend', lepas);
        document.addEventListener('touchcancel', lepas);
    })();

    pasangPatch();

    w.Notif = {
        tampil: tampil,
        sukses: function (t, tujuan) { return tampil('success', 'Berhasil', t, tujuan); },
        galat: function (t, tujuan) { return tampil('error', 'Gagal', t, tujuan); },
        peringatan: function (t, tujuan) { return tampil('warning', 'Perhatian', t, tujuan); },
        info: function (t, tujuan) { return tampil('info', 'Informasi', t, tujuan); },
        konfirmasi: konfirmasi,
        hapus: hapus,
        kirimHapus: kirimHapus,
        antri: antri
    };
})(window);
