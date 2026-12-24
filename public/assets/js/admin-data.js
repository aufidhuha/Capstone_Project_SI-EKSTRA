/*
 * Pembantu interaksi halaman data master admin (kelas, pembina, ekstrakurikuler, siswa).
 *
 *   AdminData.cari(input, form)            -> kirim form pencarian otomatis setelah berhenti mengetik,
 *                                              tombol x mengosongkan, fokus kembali ke kotak cari
 *   AdminData.mode({simpan, pill, hapus})  -> ganti tampilan form antara Tambah dan Ubah
 *   AdminData.pilihBaris(tbody, opsi)      -> klik / Enter pada baris memilihnya; klik lagi atau Esc melepas
 */
(function (w, d) {
    'use strict';

    var KUNCI_FOKUS = 'adm-fokus-cari';

    function cari(input, form, tunda) {
        if (!input || !form) return;
        var bungkus = input.closest('.adm-search');
        var timer;

        function tandai() {
            if (bungkus) bungkus.classList.toggle('has-value', input.value !== '');
        }
        function kirim() {
            try { w.sessionStorage.setItem(KUNCI_FOKUS, input.name); } catch (e) { }
            form.submit();
        }

        input.addEventListener('input', function () {
            tandai();
            clearTimeout(timer);
            timer = setTimeout(kirim, tunda || 450);
        });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); clearTimeout(timer); kirim(); }
        });

        var x = bungkus && bungkus.querySelector('.adm-clear');
        if (x) x.addEventListener('click', function () {
            input.value = '';
            tandai();
            kirim();
        });

        tandai();

        // setelah halaman dimuat ulang oleh pencarian: kursor kembali ke akhir teks
        // (tidak dipaksa saat pengguna hanya pindah halaman, supaya keyboard HP tidak muncul sendiri)
        try {
            if (w.sessionStorage.getItem(KUNCI_FOKUS) === input.name) {
                w.sessionStorage.removeItem(KUNCI_FOKUS);
                input.focus();
                var n = input.value.length;
                input.setSelectionRange(n, n);
            }
        } catch (e) { }
    }

    function mode(o) {
        function isiPill(ubah, teks) {
            o.pill.className = 'adm-mode' + (ubah ? ' is-ubah' : '');
            o.pill.textContent = '';
            var dot = d.createElement('span');
            dot.className = 'dot';
            var label = d.createElement('span');
            label.className = 'adm-mode__teks';
            label.textContent = teks;
            o.pill.appendChild(dot);
            o.pill.appendChild(label);
        }
        return {
            ubah: function (nama) {
                o.simpan.name = 'ubah';
                o.simpan.innerHTML = '<i class="bi bi-check2-circle"></i> Simpan Perubahan';
                o.simpan.classList.remove('btn-primary');
                o.simpan.classList.add('btn-warning');
                if (o.hapus) o.hapus.disabled = false;
                isiPill(true, 'Mengubah data: ' + nama);
            },
            tambah: function () {
                o.simpan.name = 'simpan';
                o.simpan.innerHTML = '<i class="bi bi-plus-circle"></i> Tambah';
                o.simpan.classList.remove('btn-warning');
                o.simpan.classList.add('btn-primary');
                if (o.hapus) o.hapus.disabled = true;
                isiPill(false, 'Menambah data baru');
            }
        };
    }

    function pilihBaris(tbody, opsi) {
        var terpilih = null;

        function lepas(tanpaCallback) {
            if (!terpilih) return;
            terpilih.classList.remove('is-selected');
            terpilih.setAttribute('aria-selected', 'false');
            terpilih = null;
            if (!tanpaCallback && opsi.onLepas) opsi.onLepas();
        }
        function pilih(tr) {
            if (terpilih) {
                terpilih.classList.remove('is-selected');
                terpilih.setAttribute('aria-selected', 'false');
            }
            terpilih = tr;
            tr.classList.add('is-selected');
            tr.setAttribute('aria-selected', 'true');
            if (opsi.onPilih) opsi.onPilih(tr.dataset, tr);
        }
        function tangani(tr, dariTombol) {
            if (terpilih === tr && !dariTombol) lepas(); else pilih(tr);
        }

        tbody.addEventListener('click', function (e) {
            var tr = e.target.closest('tr.adm-row');
            if (!tr || !tbody.contains(tr)) return;
            if (e.target.closest('a, input, select, label, form')) return;
            tangani(tr, !!e.target.closest('.btn-ubah'));
        });
        tbody.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            var tr = e.target.closest('tr.adm-row');
            if (!tr || e.target !== tr) return;
            e.preventDefault();
            tangani(tr, false);
        });
        d.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape' || !terpilih) return;
            if (e.target.closest && e.target.closest('.modal, .swal2-container')) return;
            lepas();
        });

        return { lepas: lepas, ada: function () { return terpilih !== null; } };
    }

    // pada layar kecil, form ada jauh di atas tabel: bawa pengguna ke sana
    function keForm(el) {
        if (!el) return;
        var r = el.getBoundingClientRect();
        if (w.innerWidth < 992 || r.top < 0) {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    w.AdminData = { cari: cari, mode: mode, pilihBaris: pilihBaris, keForm: keForm };
})(window, document);
