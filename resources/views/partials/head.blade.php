{{-- Dipasang di <head> setiap halaman: tema otomatis menurut jam lokal (gelap/terang), Tailwind, AOS, sapaan, animasi --}}
{{-- Ikon tab browser (logo sekolah). Urutan: .ico untuk browser lama, SVG untuk yang mendukungnya. --}}
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
{{-- Warna bilah alamat browser HP; diperbarui mengikuti warna langit pada jam sekarang --}}
<meta name="theme-color" content="#eef2ff" id="meta-tema">
@auth
<script>document.documentElement.dataset.palet = @json(auth()->user()->palet ?? 'aurora');</script>
@php
    $wall = \App\Support\TampilanKustom::wallpaper(auth()->user());
    $aksen = \App\Support\TampilanKustom::aksen(auth()->user());
    $kelasTampilan = array_merge($wall['kelas'], $aksen['kelas']);
    $cssTampilan = trim($wall['css'].' '.$aksen['css']);
@endphp
@if($cssTampilan !== '')
{{-- Nilai ini sudah lolos validasi ketat TampilanKustom (hex, https, tanpa kutip/kurung/spasi), jadi aman dicetak apa adanya --}}
<style>:root { {!! $cssTampilan !!} }</style>
@endif
@if($kelasTampilan)
<script>document.documentElement.classList.add(...@json($kelasTampilan));</script>
@endif
@endauth
{{-- Tema dijalankan setelah palet & kelas tampilan user terpasang, supaya latar berjam tidak menimpa pilihan mereka --}}
@include('partials.tema-waktu')
@php
    // Hasil build (npm run build / npm run dev) hanya mengirim CSS yang benar-benar dipakai dan tanpa
    // kompilasi di browser, jauh lebih ringan daripada Tailwind CDN. Bila belum pernah dibuild, halaman
    // tetap tampil normal lewat CDN sebagai cadangan (cukup jalankan npm run build untuk mode ringan).
    $asetBuild = is_file(public_path('hot')) || is_file(public_path('build/manifest.json'));
@endphp
@if($asetBuild)
    @vite(['resources/css/app.css'])
@else
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
@endif
<link rel="preconnect" href="https://unpkg.com">
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
@php
    $ikonWaktu = [
        'pagi'  => \App\Support\Ikon::svg('matahari', 30),
        'siang' => \App\Support\Ikon::svg('matahari', 30),
        'sore'  => \App\Support\Ikon::svg('senja', 30),
        'malam' => \App\Support\Ikon::svg('bulan', 30),
    ];
@endphp
<script>
    var ikonWaktu = @json($ikonWaktu);
    document.addEventListener('DOMContentLoaded', function () {
        if (window.AOS) AOS.init({ duration: 700, once: true, easing: 'ease-out-cubic' });

        // Sapaan sesuai jam di perangkat pengguna (bukan jam server). Batas waktunya sama dengan tema (partials/tema-waktu).
        var waktu = window.TemaWaktu ? TemaWaktu.sekarang() : 'siang';
        var sub = { pagi: 'Siap untuk jadwal ekskul hari ini?', siang: 'Siap untuk jadwal ekskul hari ini?', sore: 'Sudah siap latihan sore ini?', malam: 'Jangan lupa cek pengumuman ekskul sebelum istirahat' };
        document.querySelectorAll('[data-sapaan]').forEach(function (el) {
            el.textContent = 'Selamat ' + waktu + ', ' + el.dataset.nama + '!';
            var ikon = document.createElement('span'); // markup ikon dari server (statis), bukan input pengguna
            ikon.className = 'ml-2 inline-block align-middle opacity-90';
            ikon.innerHTML = ikonWaktu[waktu];
            el.appendChild(ikon);
        });
        // Kilau cahaya pada semua tombol berwarna (jeda acak supaya tidak serempak)
        document.querySelectorAll('button.text-white, a.text-white, .btn-glass').forEach(function (el) {
            if (!el.classList.contains('btn-glass')) el.classList.add('shine');
            el.style.setProperty('--shine-delay', (-Math.random() * 5).toFixed(2) + 's');
        });

        document.querySelectorAll('[data-sapaan-sub]').forEach(function (el) {
            el.textContent = sub[waktu];
        });

        // Jam & suasana langit (halaman yang memasang data-jam-live) langsung terisi, tidak menunggu 20 detik
        if (window.syncJam) { window.syncJam(); }
    });
</script>
@verbatim
<style>
    html { scroll-behavior: smooth; }

    /* ============ WALLPAPER AURORA: warna bergeser pelan ============
   Ganti warna cukup lewat variabel --a1..--a4 (tiap mode punya set sendiri).
   Contoh palet lain (tinggal tempel):
   Sunset : --a1 rgba(251,146,60,.5)  --a2 rgba(244,114,182,.5) --a3 rgba(168,85,247,.45) --a4 rgba(253,224,71,.4)
   Ocean  : --a1 rgba(14,165,233,.5)  --a2 rgba(45,212,191,.45) --a3 rgba(59,130,246,.5)  --a4 rgba(165,243,252,.5)  */
:root {
    --bg-base: linear-gradient(135deg, #eef2ff 0%, #f5f3ff 45%, #ecfeff 100%);
    --a1: rgba(129, 140, 248, .55);  /* indigo muda */
    --a2: rgba(244, 114, 182, .40);  /* pink */
    --a3: rgba(56, 189, 248, .45);   /* biru langit */
    --a4: rgba(196, 181, 253, .55);  /* lavender */
    --p1-rgb: 99 102 241; --p2-rgb: 168 85 247; --p3-rgb: 56 189 248; /* warna aksen tombol/judul */
}
html.dark {
    --bg-base: #060816;
    --a1: rgba(79, 70, 229, .65);    /* indigo */
    --a2: rgba(168, 85, 247, .55);   /* ungu */
    --a3: rgba(37, 99, 235, .55);    /* biru */
    --a4: rgba(14, 165, 233, .35);   /* cyan */
}
.app-bg { min-height: 100vh; background: var(--bg-base); background-attachment: fixed; }
.app-bg::before {
    content: ''; position: fixed; inset: -25%; z-index: -1; pointer-events: none;
    background:
        radial-gradient(circle at 15% 20%, var(--a1), transparent 42%),
        radial-gradient(circle at 85% 25%, var(--a2), transparent 44%),
        radial-gradient(circle at 55% 85%, var(--a3), transparent 48%),
        radial-gradient(circle at 8% 85%, var(--a4), transparent 40%);
    will-change: transform;
    animation: auroraMove 24s ease-in-out infinite alternate;
}
/* Bintang kecil berkedip (mode gelap saja) */
html.dark .app-bg::after {
    content: ''; position: fixed; inset: 0; z-index: -1; pointer-events: none;
    background-image:
        radial-gradient(1.5px 1.5px at 12% 18%, #fff, transparent),
        radial-gradient(1px 1px at 28% 64%, #c7d2fe, transparent),
        radial-gradient(1.5px 1.5px at 44% 32%, #fff, transparent),
        radial-gradient(1px 1px at 61% 78%, #e0e7ff, transparent),
        radial-gradient(1.5px 1.5px at 73% 14%, #fff, transparent),
        radial-gradient(1px 1px at 86% 52%, #c7d2fe, transparent),
        radial-gradient(1px 1px at 93% 86%, #fff, transparent),
        radial-gradient(1.5px 1.5px at 7% 82%, #e0e7ff, transparent);
    animation: twinkle 5s ease-in-out infinite alternate;
}
@keyframes auroraMove {
    0%   { transform: translate3d(0, 0, 0) scale(1) rotate(0deg); }
    50%  { transform: translate3d(3%, -4%, 0) scale(1.12) rotate(6deg); }
    100% { transform: translate3d(-4%, 3%, 0) scale(1.05) rotate(-5deg); }
}
@keyframes auroraHue { from { filter: hue-rotate(var(--hue-dari, -25deg)); } to { filter: hue-rotate(var(--hue-ke, 45deg)); } }
@keyframes twinkle { from { opacity: .25; } to { opacity: .85; } }
@keyframes gradientShift {
    0%   { background-position: 0% 50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Kartu di semua halaman jadi kaca buram, aurora tembus samar di belakangnya */
.app-bg .bg-white { background-color: rgba(255, 255, 255, .78); backdrop-filter: blur(12px); }
html.dark .app-bg .bg-white { background-color: rgba(30, 41, 59, .62); }

/* ============ HALAMAN LOGIN / REGISTER ============ */
.login-pane { background: transparent; }
@media (min-width: 1024px) {
    .login-pane { background: linear-gradient(to left, rgba(255, 255, 255, .5), rgba(255, 255, 255, 0)); }
    html.dark .login-pane { background: linear-gradient(to left, rgba(6, 8, 22, .55), rgba(6, 8, 22, 0)); }
}
.pane-soft {
    background: rgba(255, 255, 255, .3);
    backdrop-filter: blur(20px) saturate(140%);
    border-radius: 2rem;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .5);
}
html.dark .pane-soft { background: rgba(15, 23, 42, .38); box-shadow: inset 0 1px 0 rgba(255, 255, 255, .08); }

.field-glass {
    width: 100%; margin-top: .35rem; padding: .7rem 1rem; border-radius: .9rem;
    color: #1e1b4b; background: rgba(255, 255, 255, .4);
    border: 1px solid rgba(255, 255, 255, .7); backdrop-filter: blur(8px);
    transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
}
.field-glass::placeholder { color: rgba(55, 65, 81, .5); }
.field-glass:focus {
    outline: none; background: rgba(255, 255, 255, .6); border-color: rgba(129, 140, 248, .9);
    box-shadow: 0 0 0 4px rgba(129, 140, 248, .25), 0 8px 24px -8px rgba(99, 102, 241, .5);
}
html.dark .field-glass { background: rgba(255, 255, 255, .07); border-color: rgba(255, 255, 255, .16); color: #e0e7ff; }
html.dark .field-glass::placeholder { color: rgba(226, 232, 240, .4); }
html.dark .field-glass:focus {
    background: rgba(255, 255, 255, .12); border-color: rgba(165, 180, 252, .8);
    box-shadow: 0 0 0 4px rgba(129, 140, 248, .2), 0 8px 28px -8px rgba(99, 102, 241, .6);
}
.field-glass:-webkit-autofill { -webkit-box-shadow: 0 0 0 100px rgba(224, 231, 255, .95) inset; -webkit-text-fill-color: #1e1b4b; }
html.dark .field-glass:-webkit-autofill { -webkit-box-shadow: 0 0 0 100px #1e1b4b inset; -webkit-text-fill-color: #e0e7ff; }

/* Tombol serpihan kaca */
.btn-glass {
    position: relative; overflow: hidden; isolation: isolate; width: 100%;
    padding: .85rem 1rem; border-radius: 1rem; font-weight: 700; letter-spacing: .03em; color: #fff;
    background: linear-gradient(135deg, rgb(var(--p1-rgb) / .78), rgb(var(--p2-rgb) / .68) 55%, rgb(var(--p3-rgb) / .62));
    border: 1px solid rgba(255, 255, 255, .55);
    backdrop-filter: blur(12px) saturate(170%);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .65), inset 0 -12px 24px rgba(30, 27, 75, .25), 0 14px 34px -10px rgb(var(--p1-rgb) / .7);
    text-shadow: 0 1px 8px rgba(30, 27, 75, .5);
    transition: transform .25s ease, box-shadow .25s ease;
}
.btn-glass::before { /* retakan / serpihan kaca */
    content: ''; position: absolute; inset: 0; z-index: -1;
    background:
        linear-gradient(115deg, transparent 0 18%, rgba(255, 255, 255, .32) 18% 19.5%, transparent 19.5% 43%, rgba(255, 255, 255, .16) 43% 44%, transparent 44% 71%, rgba(255, 255, 255, .28) 71% 72.5%, transparent 72.5%),
        linear-gradient(200deg, rgba(255, 255, 255, .22), transparent 38%);
}
.btn-glass::after { /* kilau yang menyapu: otomatis berkala, lebih cepat saat hover */
    content: ''; position: absolute; top: -20%; bottom: -20%; left: -60%; width: 38%; z-index: -1;
    background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .6), transparent);
    transform: skewX(-20deg);
    animation: shineSweep 5s ease-in-out infinite; animation-delay: var(--shine-delay, 0s);
}
.btn-glass:hover { transform: translateY(-2px); box-shadow: inset 0 1px 0 rgba(255, 255, 255, .7), inset 0 -12px 24px rgba(30, 27, 75, .25), 0 20px 44px -10px rgb(var(--p1-rgb) / .85); }
.btn-glass:hover::after { animation-duration: 1.4s; }
.btn-glass:active { transform: translateY(0) scale(.98); }

/* Dekorasi: serpihan kaca, bola kaca, kilau */
.shard {
    position: absolute; animation: floaty 10s ease-in-out infinite;
    background: linear-gradient(135deg, rgba(255, 255, 255, .6), rgba(255, 255, 255, .08) 70%);
    backdrop-filter: blur(6px);
}
html.dark .shard { background: linear-gradient(135deg, rgba(255, 255, 255, .2), rgba(255, 255, 255, .03) 70%); }
.shard-1 { width: 8rem;  height: 11rem; left: 5%;   top: 10%;    clip-path: polygon(50% 0, 100% 35%, 80% 100%, 8% 75%); }
.shard-2 { width: 6rem;  height: 8rem;  left: 18%;  bottom: 8%;  clip-path: polygon(0 20%, 70% 0, 100% 70%, 30% 100%); animation-delay: -3s; }
.shard-3 { width: 10rem; height: 7rem;  left: 52%;  top: 6%;     clip-path: polygon(0 40%, 60% 0, 100% 55%, 35% 100%); animation-delay: -5s; }
.shard-4 { width: 7rem;  height: 10rem; right: 6%;  top: 40%;    clip-path: polygon(40% 0, 100% 30%, 70% 100%, 0 65%); animation-delay: -2s; }
.shard-5 { width: 5rem;  height: 6rem;  right: 22%; bottom: 6%;  clip-path: polygon(0 30%, 55% 0, 100% 60%, 40% 100%); animation-delay: -7s; }
.sparkle { position: absolute; color: #a5b4fc; font-size: 1.1rem; animation: twinkle 3s ease-in-out infinite alternate; }
html.dark .sparkle { color: #e0e7ff; }
.orb {
    width: 14rem; height: 14rem; border-radius: 9999px; animation: floaty 6s ease-in-out infinite;
    background: radial-gradient(circle at 30% 25%, rgba(255, 255, 255, .95), rgba(255, 255, 255, .25) 28%, rgba(99, 102, 241, .55) 62%, rgba(168, 85, 247, .6));
    box-shadow: inset -20px -30px 50px rgba(30, 27, 75, .35), 0 40px 80px -20px rgba(99, 102, 241, .6);
}
.text-aurora {
    background: linear-gradient(90deg, rgb(var(--p1-rgb)), rgb(var(--p2-rgb)), rgb(var(--p3-rgb)), rgb(var(--p1-rgb))); background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text; color: transparent; animation: gradientShift 8s linear infinite;
}

/* ---- Kartu melayang saat hover ---- */
    .card-hover { transition: transform .25s ease, box-shadow .25s ease; }
    .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 35px -10px rgba(79, 70, 229, .3); }

    /* ---- Badge status (pill) ---- */
    .badge-pill {
        display: inline-flex; align-items: center; gap: .4rem;
        padding: .25rem .75rem; border-radius: 9999px;
        font-size: .75rem; font-weight: 600; border: 1px solid transparent;
    }
    .badge-pill .dot { width: .45rem; height: .45rem; border-radius: 9999px; background: currentColor; }
    .badge-pending  { background: #fef9c3; color: #854d0e; border-color: #fde68a; animation: softPulse 2.2s ease-in-out infinite; }
    .badge-pending .dot { animation: dotPulse 1.4s ease-in-out infinite; }
    .badge-diterima { background: #d1fae5; color: #047857; border-color: #a7f3d0; }
    .badge-ditolak  { background: #fee2e2; color: #b91c1c; border-color: #fecaca; }
    @keyframes softPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(250, 204, 21, .45); }
        50%      { box-shadow: 0 0 0 6px rgba(250, 204, 21, 0); }
    }
    @keyframes dotPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%      { opacity: .4; transform: scale(.7); }
    }

    /* ---- Melayang (login) ---- */
    @keyframes floaty {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50%      { transform: translateY(-16px) rotate(3deg); }
    }
    .float-slow { animation: floaty 6s ease-in-out infinite; }
    .blob { position: absolute; border-radius: 9999px; filter: blur(60px); opacity: .45; animation: floaty 12s ease-in-out infinite; }
    .blob-1 { width: 22rem; height: 22rem; background: #a5b4fc; top: -6rem; left: -6rem; }
    .blob-2 { width: 20rem; height: 20rem; background: #f0abfc; bottom: -7rem; right: -5rem; animation-delay: 3s; }

    .glass {
        background: rgba(255, 255, 255, .75);
        backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, .6);
        box-shadow: 0 20px 40px -15px rgba(79, 70, 229, .25);
    }
    html.dark .glass { background: rgba(15, 23, 42, .72); border-color: rgba(148, 163, 184, .2); }

    .hero-fallback {
        background: linear-gradient(135deg, rgb(var(--p1-rgb)), rgb(var(--p2-rgb)), rgb(var(--p3-rgb)));
        background-size: 200% 200%;
        animation: gradientShift 12s ease infinite;
    }

    /* ---- Tombol ikon bulat (pengaturan, kotak masuk, keluar): ikon SVG mewarisi warna teks ---- */
    .theme-btn {
        display: inline-flex; align-items: center; justify-content: center; flex: none; padding: 0; cursor: pointer;
        width: 2.25rem; height: 2.25rem; border-radius: 9999px; text-decoration: none;
        color: #475569; border: 1px solid rgba(148, 163, 184, .5); background: rgba(255, 255, 255, .7);
        transition: transform .2s ease, color .2s ease, background .2s ease, border-color .2s ease, box-shadow .2s ease;
    }
    .theme-btn:hover, .theme-btn.is-active {
        color: rgb(var(--p1-rgb)); background: rgb(var(--p1-rgb) / .12); border-color: rgb(var(--p1-rgb) / .5);
    }
    .theme-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 16px -8px rgb(var(--p1-rgb) / .6); }
    .theme-btn:active { transform: translateY(0) scale(.94); }
    .theme-btn:focus-visible { outline: 2px solid rgb(var(--p1-rgb)); outline-offset: 2px; }
    .theme-btn svg { transition: transform .4s cubic-bezier(.2, .8, .2, 1); }
    .theme-btn:hover .ico-putar { transform: rotate(60deg); }  /* roda gigi berputar pelan */
    .theme-btn:hover .ico-kotak { transform: translateY(1px); } /* kotak masuk "menerima" */
    html.dark .theme-btn { color: #cbd5e1; background: rgba(30, 41, 59, .8); }
    html.dark .theme-btn:hover, html.dark .theme-btn.is-active { color: #e0e7ff; background: rgb(var(--p1-rgb) / .3); border-color: rgb(var(--p1-rgb) / .6); }
    .theme-fixed { position: fixed; top: 1rem; right: 1rem; z-index: 50; }

    /* ---- Saklar tema: matahari <-> bulan, murni CSS (tanpa emoji) ----
       Siang  = langit biru, matahari di kiri, awan di kanan.
       Malam  = langit gelap, bulan berkawah di kanan, bintang berkedip di kiri.
       Ukuran diatur lewat variabel di bawah; posisi bola dihitung dari lebar saklar. */
    .theme-switch {
        --ts-w: 4rem; --ts-h: 2.25rem; --ts-knob: 1.75rem; --ts-gap: 3px; --kw: var(--ts-knob);
        position: relative; flex: none; padding: 0; overflow: hidden; isolation: isolate; cursor: pointer;
        width: var(--ts-w); height: var(--ts-h); border-radius: 9999px; -webkit-tap-highlight-color: transparent;
        border: 1px solid rgba(255, 255, 255, .75); background-clip: padding-box; /* langit tidak bocor lewat tepi tembus pandang */
        background-image: linear-gradient(180deg, #38bdf8 0%, #7dd3fc 55%, #bae6fd 100%);
        box-shadow: inset 0 2px 6px rgba(3, 105, 161, .35), 0 8px 18px -10px rgba(14, 165, 233, .9);
        transition: border-color .4s ease, box-shadow .4s ease, transform .2s ease;
    }
    .theme-switch::before { /* langit malam: memudar masuk di atas langit siang */
        content: ''; position: absolute; inset: 0; z-index: -1; opacity: 0; transition: opacity .5s ease;
        background: linear-gradient(180deg, #060816 0%, #1e1b4b 58%, #3730a3 100%);
    }
    .theme-switch:hover { transform: translateY(-1px); }
    .theme-switch:active { --kw: 2.1rem; transform: translateY(0); } /* bola memanjang saat ditekan */
    .theme-switch:focus-visible { outline: 2px solid rgb(var(--p1-rgb)); outline-offset: 2px; }

    .ts-knob {
        position: absolute; top: var(--ts-gap); left: var(--ts-gap); width: var(--kw); height: var(--ts-knob); border-radius: 9999px; overflow: hidden;
        background: radial-gradient(circle at 35% 30%, #fffbe0 0%, #fde047 45%, #f59e0b 100%); /* matahari */
        box-shadow: 0 0 0 3px rgba(255, 255, 255, .3), 0 0 14px 3px rgba(251, 191, 36, .7), inset -2px -3px 5px rgba(217, 119, 6, .45);
        transition: left .5s cubic-bezier(.34, 1.4, .5, 1), width .2s ease, box-shadow .5s ease;
    }
    .ts-knob::before { /* bulan: memudar masuk di atas matahari */
        content: ''; position: absolute; inset: 0; border-radius: inherit; opacity: 0; transition: opacity .5s ease;
        background: radial-gradient(circle at 35% 30%, #ffffff 0%, #e2e8f0 55%, #94a3b8 135%);
    }
    .ts-crater {
        position: absolute; border-radius: 9999px; opacity: 0; transition: opacity .5s ease;
        background: rgba(100, 116, 139, .38); box-shadow: inset 1px 1px 2px rgba(51, 65, 85, .35);
    }
    .ts-crater-1 { width: .42rem; height: .42rem; top: .3rem;  left: .95rem; }
    .ts-crater-2 { width: .28rem; height: .28rem; top: .95rem; left: .42rem; }
    .ts-crater-3 { width: .2rem;  height: .2rem;  top: 1.1rem; left: 1.05rem; }

    .ts-cloud, .ts-star { position: absolute; pointer-events: none; }
    .ts-cloud { /* tiga gumpalan bulat + alas datar */
        right: .5rem; bottom: .5rem; width: 1.3rem; height: .7rem;
        background:
            radial-gradient(circle .2rem at .31rem .47rem, #fff 94%, transparent 100%),
            radial-gradient(circle .28rem at .66rem .31rem, #fff 94%, transparent 100%),
            radial-gradient(circle .2rem at 1rem .47rem, #fff 94%, transparent 100%),
            linear-gradient(#fff, #fff) .31rem .47rem / .69rem .2rem no-repeat;
        filter: drop-shadow(0 1px 1px rgba(3, 105, 161, .3));
        transition: transform .5s cubic-bezier(.2, .8, .2, 1), opacity .4s ease;
    }
    .ts-star {
        width: 2px; height: 2px; border-radius: 9999px; background: #fff; box-shadow: 0 0 4px 1px rgba(255, 255, 255, .8);
        opacity: 0; transform: scale(.3); transition: transform .5s ease, opacity .4s ease;
    }
    .ts-star-1 { left: .6rem;  top: .6rem; }
    .ts-star-2 { left: 1.15rem; top: 1.25rem; animation-delay: -1.2s; }
    .ts-star-3 { left: 1.75rem; top: .5rem; width: 3px; height: 3px; animation-delay: -2.1s; }

    html.dark .theme-switch {
        border-color: rgba(255, 255, 255, .16);
        box-shadow: inset 0 2px 8px rgba(0, 0, 0, .65), 0 8px 20px -10px rgba(99, 102, 241, .9);
    }
    html.dark .theme-switch::before { opacity: 1; }
    html.dark .ts-knob {
        left: calc(100% - var(--kw) - var(--ts-gap));
        box-shadow: 0 0 0 3px rgba(199, 210, 254, .16), 0 0 16px 4px rgba(165, 180, 252, .5), inset -3px -4px 6px rgba(71, 85, 105, .45);
    }
    html.dark .ts-knob::before, html.dark .ts-crater { opacity: 1; }
    html.dark .ts-cloud { opacity: 0; transform: translateY(.9rem); }
    html.dark .ts-star { opacity: 1; transform: scale(1); animation: twinkle 2.6s ease-in-out infinite alternate; }

    /* ---- Mode gelap: petakan warna Tailwind yang dipakai di view ---- */
    html.dark { color-scheme: dark; }
    html.dark body { color: #e2e8f0; }
    html.dark .bg-white { background-color: #1e293b; }
    html.dark .bg-gray-50 { background-color: #172033; }
    html.dark .bg-gray-100 { background-color: #1e293b; }
    html.dark .bg-gray-200 { background-color: #334155; }
    html.dark .bg-indigo-50 { background-color: #1e1b4b; }
    html.dark .hover\:bg-gray-50:hover { background-color: #273449; }
    html.dark .hover\:bg-gray-300:hover { background-color: #475569; }
    html.dark .hover\:bg-indigo-50:hover { background-color: #312e81; }
    html.dark .text-gray-900, html.dark .text-gray-800 { color: #f1f5f9; }
    html.dark .text-gray-700 { color: #e2e8f0; }
    html.dark .text-gray-600 { color: #cbd5e1; }
    html.dark .text-gray-500, html.dark .text-gray-400 { color: #94a3b8; }
    html.dark .text-indigo-700 { color: #a5b4fc; }
    html.dark .bg-amber-50 { background-color: #3b2a0a; }
    html.dark .border-amber-300, html.dark .border-amber-200 { border-color: #92660f; }
    html.dark .text-amber-900 { color: #fde68a; }
    html.dark .border-gray-100, html.dark .border-gray-200, html.dark .border-gray-300 { border-color: #334155; }
    html.dark input, html.dark textarea, html.dark select:not(.status-select) {
        background-color: #0f172a; color: #e2e8f0; border-color: #475569;
    }
    html.dark input::placeholder, html.dark textarea::placeholder { color: #64748b; }

    @media (prefers-reduced-motion: reduce) {
        * { animation: none !important; transition: none !important; }
    }

    /* ============ KILAU PADA SEMUA TOMBOL (cahaya lewat) ============ */
    .shine { position: relative; overflow: hidden; isolation: isolate; }
    /* Kilau hanya berjalan di perangkat berpenunjuk presisi (desktop) dan saat disorot.
       Sebelumnya semua tombol berwarna terus-menerus menggambar animasi di HP (boros baterai & GPU). */
    .shine::after {
        content: ''; position: absolute; top: -30%; bottom: -30%; left: -60%; width: 35%; z-index: 1; pointer-events: none;
        background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .55), transparent);
        transform: skewX(-20deg); opacity: 0;
    }
    @media (hover: hover) and (pointer: fine) {
        .shine::after {
            opacity: 1; animation: shineSweep 6s ease-in-out infinite; animation-delay: var(--shine-delay, 0s);
        }
        .shine:hover::after, .shine:focus-visible::after { animation-duration: 1.1s; }
    }
    @keyframes shineSweep { 0% { left: -60%; } 40%, 100% { left: 140%; } }

    /* ============ PALET WARNA PILIHAN USER (Pengaturan) ============ */
    html[data-palet="sunset"] { --bg-base: linear-gradient(135deg, #fff7ed 0%, #fdf2f8 45%, #faf5ff 100%); --a1: rgba(251,146,60,.5); --a2: rgba(244,114,182,.45); --a3: rgba(168,85,247,.4); --a4: rgba(253,224,71,.4); --p1-rgb: 249 115 22; --p2-rgb: 236 72 153; --p3-rgb: 168 85 247; }
    html.dark[data-palet="sunset"] { --bg-base: #0c0710; --a1: rgba(234,88,12,.55); --a2: rgba(219,39,119,.5); --a3: rgba(126,34,206,.55); --a4: rgba(250,204,21,.22); }
    html[data-palet="ocean"] { --bg-base: linear-gradient(135deg, #ecfeff 0%, #eff6ff 45%, #f0fdfa 100%); --a1: rgba(14,165,233,.5); --a2: rgba(45,212,191,.45); --a3: rgba(59,130,246,.5); --a4: rgba(165,243,252,.5); --p1-rgb: 14 165 233; --p2-rgb: 20 184 166; --p3-rgb: 59 130 246; }
    html.dark[data-palet="ocean"] { --bg-base: #04101a; --a1: rgba(2,132,199,.6); --a2: rgba(13,148,136,.5); --a3: rgba(37,99,235,.55); --a4: rgba(34,211,238,.28); }
    html[data-palet="sakura"] { --bg-base: linear-gradient(135deg, #fdf2f8 0%, #fff1f2 45%, #faf5ff 100%); --a1: rgba(244,114,182,.5); --a2: rgba(251,113,133,.4); --a3: rgba(192,132,252,.45); --a4: rgba(251,207,232,.6); --p1-rgb: 236 72 153; --p2-rgb: 244 114 182; --p3-rgb: 192 132 252; }
    html.dark[data-palet="sakura"] { --bg-base: #12070f; --a1: rgba(219,39,119,.55); --a2: rgba(225,29,72,.4); --a3: rgba(147,51,234,.5); --a4: rgba(244,114,182,.25); }
    html[data-palet="forest"] { --bg-base: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 45%, #f7fee7 100%); --a1: rgba(52,211,153,.5); --a2: rgba(163,230,53,.4); --a3: rgba(45,212,191,.45); --a4: rgba(187,247,208,.6); --p1-rgb: 16 185 129; --p2-rgb: 20 184 166; --p3-rgb: 132 204 22; }
    html.dark[data-palet="forest"] { --bg-base: #04100a; --a1: rgba(5,150,105,.6); --a2: rgba(101,163,13,.4); --a3: rgba(13,148,136,.5); --a4: rgba(52,211,153,.25); }

    /* ============ AKSEN KUSTOM (seluruh situs) ============
       Warna polos/gradasi menggantikan warna palet. Letaknya setelah aturan palet supaya menang (spesifisitas sama). */
    html.has-aksen-warna { --p1-rgb: var(--ak-1-rgb); --p2-rgb: var(--ak-2-rgb); --p3-rgb: var(--ak-3-rgb); }

    /* ============ WALLPAPER FOTO SENDIRI ============ */
    html.has-wall .app-bg { background: var(--wall) center / cover no-repeat fixed; }
    html.has-wall .app-bg::before { display: none; }
    html.has-wall .app-bg::after,
    html.dark.has-wall .app-bg::after {
        content: ''; position: fixed; inset: 0; z-index: -1; pointer-events: none; animation: none;
        background: rgba(255, 255, 255, .35); backdrop-filter: blur(3px);
    }
    html.dark.has-wall .app-bg::after { background: rgba(6, 8, 22, .55); }

    /* Wallpaper warna polos / gradasi: warnanya sudah disesuaikan di server supaya teks tetap terbaca */
    html.has-wall-warna .app-bg { background: var(--wall-warna-terang) fixed; }
    html.dark.has-wall-warna .app-bg { background: var(--wall-warna-gelap) fixed; }
    html.has-wall-warna .app-bg::before,
    html.has-wall-warna .app-bg::after,
    html.dark.has-wall-warna .app-bg::after { display: none; }

    /* Wallpaper pola berulang (mis. batik): tidak diburamkan supaya motifnya tetap tajam */
    html.has-wall.wall-ulang .app-bg { background: var(--wall) top left / auto repeat fixed; }
    html.has-wall.wall-ulang .app-bg::after,
    html.dark.has-wall.wall-ulang .app-bg::after { backdrop-filter: none; background: rgba(255, 255, 255, .55); }
    html.dark.has-wall.wall-ulang .app-bg::after { background: rgba(6, 8, 22, .6); }

    /* Wallpaper GIF: tanpa blur (hemat GPU); pengguna "kurangi gerakan" mendapat latar diam */
    html.wall-anim.has-wall .app-bg::after,
    html.dark.wall-anim.has-wall .app-bg::after { backdrop-filter: none; }
    @media (prefers-reduced-motion: reduce) {
        html.has-wall.wall-anim .app-bg { background: var(--bg-base); }
    }

    /* ============ NAVBAR: tenggelam ke atas di halaman non-utama ============ */
    .nav-sunk {
        position: fixed; top: 0; left: 0; right: 0; z-index: 40; padding: .75rem 1.5rem 0; pointer-events: none;
        transform: translateY(-100%); transition: transform .35s cubic-bezier(.2, .8, .2, 1);
    }
    .nav-sunk .nav-bar { pointer-events: auto; max-width: 72rem; margin: 0 auto; }
    .nav-sunk .nav-handle {
        pointer-events: auto; position: absolute; left: 50%; bottom: -1.5rem; transform: translateX(-50%);
        width: 3.2rem; height: 1.5rem; border-radius: 0 0 1rem 1rem; border: 1px solid rgba(148, 163, 184, .4); border-top: none;
        background: rgba(255, 255, 255, .8); backdrop-filter: blur(10px); color: #475569; font-size: .85rem; line-height: 1; cursor: pointer;
    }
    html.dark .nav-sunk .nav-handle { background: rgba(30, 41, 59, .8); color: #cbd5e1; }
    .nav-sunk:hover, .nav-sunk:focus-within, .nav-sunk.open { transform: translateY(0); }

    /* Dropdown navbar (Notifikasi / Task / Tautan) harus tampil di atas konten halaman. .nav-bar memakai
       backdrop-filter + animasi AOS sehingga menjadi stacking context sendiri; tanpa z-index di pembungkusnya,
       hero/kartu yang datang sesudahnya menimpa panel dropdown. Di bawah 50 supaya modal tetap di atasnya. */
    .nav-wrap:not(.nav-sunk) { position: relative; z-index: 45; }

    /* ============ HERO / BANNER: kaca bening yang menyatu dengan wallpaper ============ */
    .hero-glass {
        color: #1e1b4b;
        background: linear-gradient(135deg, rgb(var(--p1-rgb) / .26), rgb(var(--p2-rgb) / .20), rgb(var(--p3-rgb) / .26));
        background-size: 200% 200%; animation: gradientShift 14s ease infinite;
        backdrop-filter: blur(16px) saturate(150%);
        border: 1px solid rgba(255, 255, 255, .65);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .7), 0 18px 40px -18px rgb(var(--p1-rgb) / .45);
    }
    html.dark .hero-glass {
        color: #f1f5f9;
        background: linear-gradient(135deg, rgb(var(--p1-rgb) / .34), rgb(var(--p2-rgb) / .26), rgb(var(--p3-rgb) / .34));
        background-size: 200% 200%;
        border-color: rgba(255, 255, 255, .14);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .10), 0 18px 40px -18px rgba(0, 0, 0, .6);
    }

    /* ============ NAVBAR: 4 gaya pilihan user ============ */
    .nav-bar { padding: .75rem 1rem; font-size: .875rem; border-radius: .85rem; border: 1px solid rgba(148, 163, 184, .35); transition: background .25s ease, box-shadow .25s ease; }
    .nav-melayang { background: rgba(255, 255, 255, .78); backdrop-filter: blur(12px); box-shadow: 0 8px 24px -12px rgb(var(--p1-rgb) / .35); }
    html.dark .nav-melayang { background: rgba(30, 41, 59, .7); border-color: rgba(148, 163, 184, .2); }
    .nav-kaca { background: rgba(255, 255, 255, .3); backdrop-filter: blur(22px) saturate(160%); border-color: rgba(255, 255, 255, .65); border-radius: 1.25rem;
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, .7), 0 10px 30px -14px rgb(var(--p1-rgb) / .5); }
    html.dark .nav-kaca { background: rgba(15, 23, 42, .35); border-color: rgba(255, 255, 255, .14);
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, .08), 0 10px 30px -14px rgba(0, 0, 0, .6); }
    .nav-solid { background: #fff; border-radius: .6rem; border-bottom: 3px solid rgb(var(--p1-rgb)); box-shadow: 0 1px 2px rgba(15, 23, 42, .08); }
    html.dark .nav-solid { background: #1e293b; border-color: rgba(148, 163, 184, .2); border-bottom-color: rgb(var(--p1-rgb)); }
    .nav-ringkas { background: rgba(255, 255, 255, .78); backdrop-filter: blur(12px); padding: .35rem 1rem; font-size: .8rem; border-radius: 1.25rem; }
    html.dark .nav-ringkas { background: rgba(30, 41, 59, .7); border-color: rgba(148, 163, 184, .2); }
    @media (min-width: 1024px) { .nav-ringkas { border-radius: 9999px; } }
    .nav-ringkas .nav-tab { padding: .35rem .6rem; }

    /* ============ NAVBAR: tata letak responsif ============
       HP & tablet (< 1024px): baris 1 = foto profil + tombol aksi, baris 2 = menu yang bisa digeser (seperti GitHub).
       Laptop & desktop (>= 1024px): satu baris = foto profil | menu | tombol aksi. Menu yang kepanjangan
       tidak turun ke baris baru, tetapi digeser dengan panah atau sentuhan (seperti YouTube / Pinterest). */
    .nav-grid {
        display: grid; align-items: center; gap: .5rem .75rem;
        grid-template-columns: auto minmax(0, 1fr);
        grid-template-areas: "avatar actions" "links links";
    }
    @media (min-width: 1024px) {
        .nav-grid { gap: .75rem 1rem; grid-template-columns: auto minmax(0, 1fr) auto; grid-template-areas: "avatar links actions"; }
    }
    /* Kolom kiri navbar: logo sekolah + foto profil. Nama ringkas sekolah baru tampil di layar >= 640px. */
    .nav-ident { grid-area: avatar; display: flex; align-items: center; gap: .6rem; min-width: 0; }
    .nav-brand { display: inline-flex; align-items: center; gap: .45rem; border-radius: .6rem; padding-right: .25rem; text-decoration: none; color: #1e1b4b; font-weight: 800; font-size: .85rem; letter-spacing: .01em; line-height: 1; white-space: nowrap; transition: transform .2s ease; }
    .nav-brand:hover { transform: scale(1.03); }
    .nav-brand:focus-visible { outline: 2px solid rgb(var(--p1-rgb)); outline-offset: 2px; }
    .nav-brand-teks { display: none; }
    @media (min-width: 640px) { .nav-brand-teks { display: inline; } }
    html.dark .nav-brand { color: #e0e7ff; }
    .nav-ident .nav-avatar { padding-left: 2px; }
    .nav-avatar {
        grid-area: avatar; display: inline-flex; border-radius: 9999px; padding: 2px;
        border: 2px solid transparent; transition: border-color .2s ease, transform .2s ease;
    }
    .nav-avatar, .nav-tab { text-decoration: none; }
    .nav-avatar:hover { border-color: rgb(var(--p1-rgb) / .5); transform: scale(1.04); }
    .nav-avatar.is-active { border-color: rgb(var(--p1-rgb)); }
    .nav-avatar:focus-visible, .nav-arrow:focus-visible { outline: 2px solid rgb(var(--p1-rgb)); outline-offset: 2px; }
    .nav-tab:focus-visible { outline: 2px solid rgb(var(--p1-rgb)); outline-offset: -2px; } /* di dalam, supaya tidak terpotong area geser */
    .nav-actions { grid-area: actions; justify-self: end; display: flex; align-items: center; gap: .4rem; }

    .nav-links { grid-area: links; position: relative; min-width: 0; }
    .nav-scroll {
        --fade-kiri: 0px; --fade-kanan: 0px;
        position: relative; display: flex; align-items: center; gap: .15rem;
        overflow-x: auto; overscroll-behavior-x: contain; scrollbar-width: none; -webkit-overflow-scrolling: touch;
        -webkit-mask-image: linear-gradient(to right, transparent, #000 var(--fade-kiri), #000 calc(100% - var(--fade-kanan)), transparent);
        mask-image: linear-gradient(to right, transparent, #000 var(--fade-kiri), #000 calc(100% - var(--fade-kanan)), transparent);
    }
    .nav-scroll::-webkit-scrollbar { display: none; }
    .nav-links.can-l .nav-scroll { --fade-kiri: 2.75rem; }
    .nav-links.can-r .nav-scroll { --fade-kanan: 2.75rem; }

    .nav-tab {
        position: relative; flex: none; white-space: nowrap; display: inline-flex; align-items: center; gap: .3rem;
        padding: .5rem .7rem; border-radius: .6rem; font-weight: 500; color: #475569;
        transition: background .2s ease, color .2s ease;
    }
    .nav-tab::after { /* garis bawah penanda halaman aktif */
        content: ''; position: absolute; left: .7rem; right: .7rem; bottom: .15rem; height: 2px; border-radius: 9999px;
        background: rgb(var(--p1-rgb)); transform: scaleX(0); transition: transform .25s ease;
    }
    .nav-tab:hover { background: rgb(var(--p1-rgb) / .12); color: #1e1b4b; }
    .nav-tab.is-active { color: #4338ca; font-weight: 600; }
    .nav-tab.is-active::after { transform: scaleX(1); }
    .nav-tab-alert { color: #dc2626; font-weight: 600; }
    .nav-tab-alert:hover { color: #b91c1c; }
    html.dark .nav-tab { color: #cbd5e1; }
    html.dark .nav-tab:hover { background: rgba(255, 255, 255, .09); color: #fff; }
    html.dark .nav-tab.is-active { color: #c7d2fe; }
    html.dark .nav-tab-alert { color: #f87171; }
    html.dark .nav-tab-alert:hover { color: #fca5a5; }
    .nav-badge {
        min-width: 1.15rem; padding: .05rem .35rem; border-radius: 9999px; text-align: center;
        font-size: .68rem; font-weight: 700; line-height: 1.1rem; background: #dc2626; color: #fff;
    }

    /* Panah geser menu: hanya muncul bila menu memang terpotong */
    .nav-arrow {
        position: absolute; top: 50%; z-index: 2; width: 1.85rem; height: 1.85rem; border-radius: 9999px;
        display: inline-flex; align-items: center; justify-content: center; color: #334155;
        background: rgba(255, 255, 255, .92); border: 1px solid rgba(148, 163, 184, .5); box-shadow: 0 2px 8px rgba(15, 23, 42, .15);
        opacity: 0; pointer-events: none; transition: opacity .2s ease, background .2s ease;
        transform: translateY(-50%);
    }
    .nav-arrow:hover { background: #fff; }
    .nav-arrow-kiri { left: 0; }
    .nav-arrow-kanan { right: 0; }
    .nav-links.can-l .nav-arrow-kiri, .nav-links.can-r .nav-arrow-kanan { opacity: 1; pointer-events: auto; }
    html.dark .nav-arrow { color: #e2e8f0; background: rgba(30, 41, 59, .95); border-color: rgba(148, 163, 184, .35); }
    html.dark .nav-arrow:hover { background: #334155; }
    @media (hover: none) { .nav-arrow { display: none; } } /* layar sentuh cukup digeser dengan jari */

    /* Tombol keluar: ikon merah, tulisannya baru tampil di layar lebar */
    .nav-logout { color: #dc2626; gap: .35rem; }
    .nav-logout:hover { transform: none; color: #b91c1c; background: rgba(220, 38, 38, .12); border-color: rgba(220, 38, 38, .45); box-shadow: 0 8px 16px -8px rgba(220, 38, 38, .55); }
    html.dark .nav-logout { color: #f87171; }
    html.dark .nav-logout:hover { color: #fca5a5; background: rgba(248, 113, 113, .16); border-color: rgba(248, 113, 113, .5); }
    .nav-logout-label { display: none; font-size: .8rem; font-weight: 600; }
    @media (min-width: 1280px) {
        .nav-logout { width: auto; padding: 0 .85rem; }
        .nav-logout-label { display: inline; }
    }

    /* Aksen warna: navbar ikut diwarnai (lapisan tipis, teks tetap terbaca) */
    html.has-aksen-warna .nav-bar { background-image: linear-gradient(135deg, rgb(var(--p1-rgb) / .16), rgb(var(--p2-rgb) / .10), rgb(var(--p3-rgb) / .16)); }
    html.dark.has-aksen-warna .nav-bar { background-image: linear-gradient(135deg, rgb(var(--p1-rgb) / .28), rgb(var(--p2-rgb) / .20), rgb(var(--p3-rgb) / .28)); }

    /* Aksen gambar/pola: sapaan dan kartu OSIS memakai gambar penuh. Lapisan gelap 60% menjaga teks putih tetap >= 4,5:1 (sama seperti kartu profil). */
    html.has-aksen-gambar .hero-glass, html.dark.has-aksen-gambar .hero-glass {
        color: #fff; animation: none; border-color: rgba(255, 255, 255, .25);
        background: linear-gradient(rgba(15, 23, 42, .60), rgba(15, 23, 42, .60)), var(--aksen-gambar);
        box-shadow: 0 18px 40px -18px rgba(15, 23, 42, .7);
    }
    html.has-aksen-gambar .hero-glass [class*="opacity-"] { opacity: 1; }

    /* Navbar tetap bersih supaya menu terbaca; motifnya dipasang sebagai pita di tepi bawah */
    html.has-aksen-gambar .nav-bar { position: relative; }
    html.has-aksen-gambar .nav-bar::after {
        content: ''; position: absolute; left: 1rem; right: 1rem; bottom: 0; height: 8px; pointer-events: none;
        border-radius: 9999px 9999px 0 0; background: var(--aksen-gambar);
    }
    html.has-aksen-gambar .nav-ringkas::after { height: 4px; }

    /* ============ KARTU PROFIL: 3 gaya x aksen warna (teks dijaga tetap kontras) ============ */
    .pk { position: relative; overflow: hidden; border-radius: 1.25rem; --pk-rgb: var(--p1-rgb); }
    .pk-muted { opacity: .78; }

    .pk-kaca {
        color: #1e1b4b;
        background: linear-gradient(135deg, rgb(var(--pk-rgb) / .22), rgb(var(--pk-rgb) / .08));
        backdrop-filter: blur(16px) saturate(150%);
        border: 1px solid rgba(255, 255, 255, .65);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .7), 0 18px 40px -18px rgb(var(--pk-rgb) / .55);
    }
    html.dark .pk-kaca {
        color: #f1f5f9;
        background: linear-gradient(135deg, rgb(var(--pk-rgb) / .30), rgb(var(--pk-rgb) / .10));
        border-color: rgba(255, 255, 255, .14);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .10), 0 18px 40px -18px rgba(0, 0, 0, .6);
    }

    /* Gradasi: lapisan gelap 40% di atas warna aksen menjamin rasio kontras teks putih minimal 4,5:1 */
    .pk-gradasi {
        color: #fff;
        background:
            linear-gradient(rgba(15, 23, 42, .40), rgba(15, 23, 42, .40)),
            linear-gradient(135deg, rgb(var(--pk-rgb)), rgb(var(--pk-rgb) / .75));
        box-shadow: 0 18px 40px -18px rgb(var(--pk-rgb) / .7);
    }

    .pk-polos {
        color: #1e1b4b; background: #fff;
        border: 1px solid rgba(148, 163, 184, .35); border-top: 5px solid rgb(var(--pk-rgb));
        box-shadow: 0 10px 24px -14px rgba(15, 23, 42, .35);
    }
    html.dark .pk-polos { color: #f1f5f9; background: #1e293b; border-color: rgba(148, 163, 184, .25); border-top-color: rgb(var(--pk-rgb)); }

    .pk-chip { display: inline-flex; align-items: center; gap: .35rem; padding: .2rem .7rem; border-radius: 9999px; font-size: .75rem; font-weight: 600; }
    .pk-kaca .pk-chip, .pk-polos .pk-chip { background: rgb(var(--pk-rgb) / .15); border: 1px solid rgb(var(--pk-rgb) / .35); }
    .pk-gradasi .pk-chip, .pk-kustom .pk-chip { background: rgba(255, 255, 255, .2); border: 1px solid rgba(255, 255, 255, .35); }

    /* Aksen kustom (gradasi atau gambar/pola): latar dari variabel --pk-latar, teks putih. Kontras dijaga di TampilanKustom. */
    .pk-kustom { color: #fff; background: var(--pk-latar); box-shadow: 0 18px 40px -18px rgba(15, 23, 42, .7); }
    .pk-kustom .pk-muted { opacity: .9; }

    /* ============ RESPONSIF MOBILE ============
       Dipasang paling akhir supaya aturan di sini menang atas aturan desktop di atasnya.
       Titik patah mengikuti Tailwind: sm = 640px, md = 768px, lg = 1024px. */

    /* Pengaman: tidak ada halaman yang boleh bisa digeser ke samping karena satu elemen kelebihan lebar
       (mis. animasi AOS yang masuk dari samping). "clip" bukan "hidden" supaya tidak membuat wadah scroll baru. */
    body { overflow-x: clip; overflow-wrap: break-word; }

    /* HP: efek berat dimatikan supaya hemat baterai & tidak patah-patah */
    @media (max-width: 767px) {
        .app-bg .bg-white { backdrop-filter: none; -webkit-backdrop-filter: none; background-color: rgba(255, 255, 255, .92); }
        html.dark .app-bg .bg-white { background-color: rgba(30, 41, 59, .9); }
        /* Panel dropdown menimpa konten: tanpa blur ia harus solid, kalau tidak teks di belakangnya tembus */
        #pesan-task-panel, html.dark #pesan-task-panel { background-color: #fff; }
        html.dark #pesan-task-panel { background-color: #1e293b; }
        .app-bg::before { animation: auroraMove 24s ease-in-out infinite alternate; } /* tanpa animasi hue-rotate (filter) */
        .hero-glass { animation: none; }
    }

    /* Layar sentuh tidak punya hover sungguhan: jangan sisakan kartu yang terangkat setelah disentuh */
    @media (hover: none) {
        .card-hover:hover { transform: none; box-shadow: none; }
        .btn-glass:hover { transform: none; }
    }

    /* Isian formulir minimal 16px di HP: kalau lebih kecil, iOS Safari memperbesar halaman sendiri saat isian disentuh.
       (:not(...) dipakai untuk menaikkan spesifisitas supaya menang atas kelas Tailwind seperti text-sm.) */
    @media (max-width: 767px) {
        input:not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="color"]):not([type="file"]):not([type="hidden"]),
        select:not([data-x]), textarea:not([data-x]) { font-size: 16px; }
    }

    /* Layar sentuh: area sentuh tombol ikon & menu navbar lebih lega */
    @media (pointer: coarse) {
        .theme-btn { width: 2.4rem; height: 2.4rem; }
        .nav-tab { padding-top: .65rem; padding-bottom: .65rem; }
        .nav-sunk .nav-handle { height: 1.9rem; bottom: -1.9rem; width: 4rem; }
    }

    /* Navbar di HP */
    @media (max-width: 639px) {
        .nav-sunk { padding: .5rem .75rem 0; }
        .nav-bar { padding: .6rem .75rem; }
        .nav-actions { gap: .3rem; }
        /* Panel Notifikasi/Task/Tautan: di HP tombolnya ada di tengah navbar, jadi panel selebar 20rem yang menempel
           ke tombol terpotong di tepi kiri layar. Lepaskan dari tombol dan bentangkan selebar navbar. */
        #pesan-task { position: static; }
        #pesan-task-panel { left: .5rem; right: .5rem; top: 100%; width: auto; max-width: none; margin-top: .5rem; }
        #pesan-task-panel [data-pt-panel] { max-height: 60vh; }
    }
    /* HP sangat kecil (<= 359px, mis. 320px): tombol aksi navbar dirapatkan supaya tidak menabrak logo */
    @media (max-width: 359px) {
        .theme-btn { width: 2.25rem; height: 2.25rem; }
        .nav-actions { gap: .2rem; }
        .nav-bar { padding-left: .55rem; padding-right: .55rem; }
        .nav-ident { gap: .3rem; }
        .nav-brand { padding-right: 0; }
    }

    /* Tabel lebar: geser ke samping di dalam kartunya, bukan menjepit kolom sampai kata terpotong */
    .overflow-x-auto { -webkit-overflow-scrolling: touch; overscroll-behavior-x: contain; }
    @media (max-width: 767px) {
        .overflow-x-auto > table { min-width: 36rem; }
        .overflow-x-auto > table th, .overflow-x-auto > table td { padding-left: .6rem; padding-right: .6rem; }
    }

    /* Bar tab (Informasi, Struktur, ...): bisa digeser tanpa batang scroll */
    .overflow-x-auto[class*="border-b"] { scrollbar-width: none; }
    .overflow-x-auto[class*="border-b"]::-webkit-scrollbar { display: none; }

    /* Lightbox galeri: tinggi layar dinamis supaya tidak tertutup bar alamat browser HP */
    #lb-gambar { max-height: 70dvh; }

    /* ============ POLESAN AKHIR: latar penuh di semua perangkat, takik, tipografi judul ============ */
    /* Tinggi layar HP berubah saat bilah alamat muncul/hilang; svh/dvh menjaga latar tetap penuh tanpa "lompat". */
    .app-bg { min-height: 100vh; min-height: 100svh; }
    @supports (height: 100dvh) { .app-bg { min-height: 100dvh; } }

    /* Cegah iOS memperbesar teks sendiri saat HP diputar; ukuran huruf tetap sesuai desain. */
    html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }

    /* Judul panjang tidak menyisakan satu kata menggantung di baris terakhir. */
    @supports (text-wrap: balance) { h1, h2 { text-wrap: balance; } }

    /* Teks yang diblok terasa menyatu dengan warna aksen. */
    ::selection { background: rgb(var(--p1-rgb) / .28); }
    html.dark ::selection { background: rgb(var(--p1-rgb) / .45); color: #fff; }

    /* HP berponi atau lanskap: isi tidak menempel ke tepi lengkung layar. */
    @media (max-width: 639px) {
        body.app-bg {
            padding-left: max(.75rem, env(safe-area-inset-left));
            padding-right: max(.75rem, env(safe-area-inset-right));
            padding-bottom: max(.75rem, env(safe-area-inset-bottom));
        }
    }
</style>
@endverbatim
@include('partials.tema-waktu-style')
@include('partials.ikon-style')
@include('partials.pemuat')
