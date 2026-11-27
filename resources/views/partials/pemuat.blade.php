{{--
    Pemuat halaman khas aplikasi + tombol "kembali ke atas".

    Elemennya disisipkan oleh skrip kecil ini (bukan markup di tiap halaman) supaya SEMUA halaman ikut,
    termasuk halaman yang ditulis langsung tanpa layout. Pemuat baru tampil bila halaman memang lambat
    (lebih dari 300 ms); halaman yang selesai lebih cepat tidak pernah menampilkannya. Ringan:
      - hanya transform & opacity yang dianimasikan (tidak memicu layout ulang),
      - warnanya memakai langit berjam (--bg-base) dan aksen palet (--p1..--p3),
      - elemen disembunyikan setelah halaman siap, bukan animation loop abadi,
      - pengguna "kurangi gerakan" mendapat versi diam.
--}}
@verbatim
<style>
    /* ============ PEMUAT HALAMAN ============ */
    .pemuat {
        position: fixed; inset: 0; z-index: 9999;
        display: grid; place-content: center; justify-items: center; gap: 1.05rem;
        padding: 1.5rem;
        background:
            radial-gradient(circle at 50% 38%, rgb(var(--p1-rgb) / .20), transparent 62%),
            var(--bg-base, #eef2ff);
        background-color: #eef2ff;
        /* Tersembunyi sampai skrip menandainya .tampil (hanya saat halaman butuh waktu) */
        opacity: 0; visibility: hidden; pointer-events: none;
        transition: opacity .3s ease, visibility .3s ease;
    }
    .pemuat.tampil { opacity: 1; visibility: visible; }

    .pemuat-ini { position: relative; width: 78px; height: 78px; display: grid; place-items: center; }
    .pemuat-cincin {
        position: absolute; inset: 0; border-radius: 50%;
        background: conic-gradient(from 0deg, transparent 0 16%, rgb(var(--p1-rgb) / .95) 42%, rgb(var(--p3-rgb) / .9) 68%, transparent 90%);
        -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 4px), #000 calc(100% - 3px));
        mask: radial-gradient(farthest-side, transparent calc(100% - 4px), #000 calc(100% - 3px));
        animation: pemuatPutar 1.1s linear infinite;
    }
    .pemuat-serpihan {
        width: 34px; height: 34px;
        clip-path: polygon(0 24%, 24% 0, 100% 0, 100% 76%, 76% 100%, 0 100%);
        background: linear-gradient(150deg, rgb(var(--p1-rgb)), rgb(var(--p2-rgb)) 55%, rgb(var(--p3-rgb)));
        box-shadow: 0 10px 24px -8px rgb(var(--p1-rgb) / .85);
        animation: pemuatDenyut 1.5s ease-in-out infinite;
    }
    .pemuat-label {
        margin: 0; font-size: .8rem; font-weight: 600; letter-spacing: .02em; color: #475569;
        display: inline-flex; gap: .18rem;
    }
    .pemuat-label::after { content: '…'; animation: pemuatKedip 1.2s ease-in-out infinite; }
    html.dark .pemuat-label { color: #cbd5e1; }

    .pemuat-garis {
        width: 148px; height: 4px; border-radius: 9999px; overflow: hidden;
        background: rgb(var(--p1-rgb) / .18);
    }
    .pemuat-garis i {
        display: block; width: 42%; height: 100%; border-radius: inherit;
        background: linear-gradient(90deg, rgb(var(--p1-rgb)), rgb(var(--p2-rgb)));
        animation: pemuatJalan 1.15s ease-in-out infinite;
    }

    @keyframes pemuatPutar { to { transform: rotate(1turn); } }
    @keyframes pemuatDenyut {
        0%, 100% { transform: scale(.82) rotate(-6deg); }
        50%      { transform: scale(1) rotate(6deg); }
    }
    @keyframes pemuatJalan {
        0%   { transform: translateX(-115%); }
        100% { transform: translateX(265%); }
    }
    @keyframes pemuatKedip { 0%, 100% { opacity: .2; } 50% { opacity: 1; } }

    /* ============ TOMBOL KEMBALI KE ATAS ============ */
    .ke-atas {
        position: fixed; z-index: 30; cursor: pointer; padding: 0;
        right: max(1rem, env(safe-area-inset-right));
        bottom: max(1rem, env(safe-area-inset-bottom));
        width: 2.75rem; height: 2.75rem; border-radius: 9999px;
        display: inline-flex; align-items: center; justify-content: center;
        color: #fff; border: 1px solid rgba(255, 255, 255, .55);
        background: linear-gradient(140deg, rgb(var(--p1-rgb) / .95), rgb(var(--p2-rgb) / .9));
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .4), 0 14px 28px -12px rgb(var(--p1-rgb) / .9);
        opacity: 0; visibility: hidden; transform: translateY(10px);
        transition: opacity .25s ease, transform .25s ease, visibility .25s ease;
    }
    .ke-atas.tampil { opacity: 1; visibility: visible; transform: none; }
    .ke-atas:hover { transform: translateY(-2px); }
    .ke-atas:active { transform: translateY(0) scale(.95); }
    .ke-atas:focus-visible { outline: 2px solid rgb(var(--p2-rgb)); outline-offset: 3px; }

    @media (prefers-reduced-motion: reduce) {
        .pemuat-cincin, .pemuat-serpihan, .pemuat-garis i, .pemuat-label::after { animation: none; }
        .pemuat-garis i { width: 100%; transform: none; }
        .ke-atas { transition: none; }
    }
    @media print { .pemuat, .ke-atas { display: none !important; } }
</style>
<script>
    (function () {
        var root = document.documentElement;

        // ---------- Pemuat halaman ----------
        var pemuat = document.createElement('div');
        pemuat.className = 'pemuat';
        pemuat.id = 'pemuat-halaman';
        pemuat.setAttribute('role', 'status');
        pemuat.setAttribute('aria-live', 'polite');
        pemuat.setAttribute('aria-label', 'Memuat halaman');
        pemuat.innerHTML =
            '<div class="pemuat-ini" aria-hidden="true"><span class="pemuat-cincin"></span><span class="pemuat-serpihan"></span></div>' +
            '<p class="pemuat-label">Menyiapkan halaman</p>' +
            '<span class="pemuat-garis" aria-hidden="true"><i></i></span>';

        // ---------- Tombol kembali ke atas ----------
        var keAtas = document.createElement('button');
        keAtas.type = 'button';
        keAtas.className = 'ke-atas';
        keAtas.setAttribute('aria-label', 'Kembali ke atas');
        keAtas.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>';
        keAtas.addEventListener('click', function () {
            var halus = !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
            window.scrollTo({ top: 0, behavior: halus ? 'smooth' : 'auto' });
        });

        function pasangAntarmuka() {
            if (!document.body || document.getElementById('pemuat-halaman')) { return; }
            document.body.insertBefore(pemuat, document.body.firstChild);
            document.body.appendChild(keAtas);
            periksaGulir();
        }

        if (document.body) {
            pasangAntarmuka();
        } else if (window.MutationObserver) {
            var pantau = new MutationObserver(function () {
                if (document.body) { pantau.disconnect(); pasangAntarmuka(); }
            });
            pantau.observe(root, { childList: true });
        } else {
            document.addEventListener('DOMContentLoaded', pasangAntarmuka);
        }

        // ---------- Tampilkan pemuat hanya bila halaman butuh waktu ----------
        // Tidak ada durasi tampil minimum: halaman yang selesai sebelum 300 ms tidak pernah menampilkan
        // pemuat sama sekali, jadi halaman cepat tetap terasa cepat.
        var AMBANG = 300; // ms
        var timerTampil = null;

        function tampilkanPemuat() {
            if (!pemuat.parentNode) { return; }
            clearTimeout(timerTampil);
            pemuat.classList.add('tampil');
        }

        function halamanSiap() {
            clearTimeout(timerTampil);
            pemuat.classList.remove('tampil');
        }

        if (document.readyState === 'complete') {
            halamanSiap();
        } else {
            timerTampil = setTimeout(tampilkanPemuat, AMBANG);
            window.addEventListener('load', halamanSiap);
            setTimeout(halamanSiap, 8000); // jaring pengaman bila ada aset yang gagal dimuat
        }

        window.addEventListener('pageshow', function (e) {
            if (e.persisted) { halamanSiap(); }
        });

        // ---------- Tampilkan saat pindah halaman, juga hanya bila navigasi terasa lambat ----------
        function tautanLayak(a) {
            if (!a || a.target === '_blank' || a.hasAttribute('download')) { return false; }
            var href = a.getAttribute('href');
            if (!href || href.charAt(0) === '#') { return false; }
            if (/^(javascript|mailto|tel):/i.test(href)) { return false; }
            var url;
            try { url = new URL(a.href, location.href); } catch (e) { return false; }
            if (url.origin !== location.origin) { return false; }
            // Tautan ke bagian tertentu di halaman yang sama tidak memuat ulang halaman
            if (url.pathname === location.pathname && url.search === location.search && url.hash) { return false; }
            return true;
        }
        document.addEventListener('click', function (e) {
            if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }
            var a = e.target && e.target.closest ? e.target.closest('a') : null;
            if (!tautanLayak(a)) { return; }
            // Diperiksa lagi setelah semua penangan lain selesai, supaya klik yang dibatalkan (mis. konfirmasi)
            // atau tautan yang ditangani skrip tidak memunculkan pemuat.
            setTimeout(function () {
                if (e.defaultPrevented) { return; }
                tampilkanPemuat();
                // Navigasi bisa dibatalkan (mis. konfirmasi ditolak atau koneksi putus): jangan menutup layar
                setTimeout(halamanSiap, 12000);
            }, AMBANG);
        });
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (form && form.target && form.target !== '_self') { return; }
            setTimeout(function () {
                if (e.defaultPrevented) { return; }
                tampilkanPemuat();
                setTimeout(halamanSiap, 12000);
            }, AMBANG);
        });

        // ---------- Tombol kembali ke atas: muncul setelah halaman digulir ----------
        var tombolTampil = false;
        function periksaGulir() {
            var perlu = window.scrollY > 480;
            if (perlu !== tombolTampil) {
                tombolTampil = perlu;
                keAtas.classList.toggle('tampil', perlu);
            }
        }
        window.addEventListener('scroll', periksaGulir, { passive: true });
    })();
</script>
@endverbatim
