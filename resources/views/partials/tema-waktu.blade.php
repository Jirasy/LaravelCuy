{{--
    Mesin tema berbasis jam lokal PERANGKAT (bukan jam server). Dipasang di <head> lewat partials.head,
    jadi dijalankan sebelum halaman tampil dan tidak ada kedip warna.

    Hasilnya di <html>:
      - class "dark"        -> mode gelap (malam)
      - data-waktu          -> tampilan yang dipakai: pagi | siang | sore | malam
      - data-fase           -> suasana langit: tengah-malam | subuh | pagi | siang | sore | senja | malam
      - variabel --bg-base & --a1..--a4 -> gradasi latar yang bergeser halus tiap jam

    Aturan:
      - Otomatis: 04.00-10.59 pagi, 11.00-14.59 siang, 15.00-17.59 sore, 18.00-03.59 malam (sama dengan sapaan dashboard).
      - Latar bergeser mengikuti jam (lihat LANGIT): 00-03 hitam-biru-ungu, 04-05 fajar, 06-10 biru pagi,
        11-14 biru terang, 15-17 jingga sore, 18-19 lembayung, 20-23 indigo malam. Nilainya diinterpolasi
        per menit supaya perpindahannya tidak terasa melompat.
      - Saklar matahari/bulan = ganti SEMENTARA: berlaku sampai pergantian terang/gelap berikutnya (jam 18.00 / 04.00),
        lalu kembali otomatis. Ubah SEMENTARA ke false kalau pilihan manual ingin permanen.
      - Palet pilihan user (sunset/ocean/sakura/forest) dan wallpaper sendiri tidak ditimpa; latar berjam hanya untuk palet "aurora".
--}}
<script>
    (function () {
        var root = document.documentElement;
        var KUNCI = 'tema-sementara';
        var BATAS = { pagi: 4, siang: 11, sore: 15, malam: 18 }; // jam lokal, format 24 jam
        var SEMENTARA = true;

        function waktuDariJam(jam) {
            if (jam >= BATAS.malam || jam < BATAS.pagi) { return 'malam'; }
            if (jam >= BATAS.sore) { return 'sore'; }
            if (jam >= BATAS.siang) { return 'siang'; }
            return 'pagi';
        }

        // Kapan tampilan alami berganti terang <-> gelap berikutnya (epoch ms)
        function pergantianBerikut(sekarang) {
            var t = new Date(sekarang.getTime());
            if (waktuDariJam(sekarang.getHours()) === 'malam') {
                t.setHours(BATAS.pagi, 0, 0, 0);
                if (t <= sekarang) { t.setDate(t.getDate() + 1); }
            } else {
                t.setHours(BATAS.malam, 0, 0, 0);
            }
            return t.getTime();
        }

        // ===================== LANGIT BERJAM =====================
        // Tiga warna langit untuk tiap pukul (atas, tengah, bawah layar). Perpindahan antar-jam dihaluskan
        // dengan interpolasi per menit, jadi latar bergeser pelan seperti langit sungguhan.
        var LANGIT = [
            ['#040510', '#0a1330', '#1c1040'], // 00.00 tengah malam: hitam-biru-ungu
            ['#040611', '#0a1533', '#1d1145'], // 01.00
            ['#03040e', '#081027', '#150c36'], // 02.00
            ['#05071a', '#0e1a3f', '#221543'], // 03.00 dini hari
            ['#7f8fc9', '#c3c0e2', '#ffdcc0'], // 04.00 fajar: ungu lembut, ufuk keemasan
            ['#a8bce8', '#e6d3dc', '#ffd9b0'], // 05.00 subuh
            ['#79b6ee', '#c7e6ff', '#ffe9cc'], // 06.00 matahari terbit: biru + hangat
            ['#a9d3ff', '#dcefff', '#fff4e3'], // 07.00 pagi
            ['#b4d8ff', '#dcefff', '#f2fbff'], // 08.00
            ['#b2d7ff', '#d8efff', '#eefaff'], // 09.00
            ['#b8ddff', '#def2ff', '#f2fcff'], // 10.00
            ['#bfe3ff', '#e1f4ff', '#f7fdff'], // 11.00 siang
            ['#c6e7ff', '#e7f7ff', '#ffffff'], // 12.00
            ['#c8e6ff', '#e9f6ff', '#fffdf6'], // 13.00
            ['#d2e3ff', '#edf3ff', '#fff6e8'], // 14.00
            ['#ffe2c2', '#ffe3d4', '#ffe0ee'], // 15.00 sore
            ['#ffcfa6', '#ffc6ba', '#f8c0e2'], // 16.00
            ['#ef9f79', '#e287a5', '#c286d3'], // 17.00 senja keemasan
            ['#3a2150', '#5a2a55', '#8a4258'], // 18.00 matahari terbenam (mode gelap mulai)
            ['#2a1a45', '#421f4f', '#6a3352'], // 19.00 lembayung
            ['#1a1138', '#2c1748', '#432752'], // 20.00 malam
            ['#120f2e', '#211845', '#352151'], // 21.00
            ['#0b0a24', '#171337', '#261848'], // 22.00
            ['#060716', '#0d1231', '#1a1040']  // 23.00
        ];

        // Langit netral saat saklar manual dipakai di luar waktunya (mis. mode gelap saat siang)
        var LANGIT_GELAP_MANUAL = ['#070a1c', '#120f30', '#1d1545'];
        var LANGIT_TERANG_MANUAL = ['#e9eeff', '#f2efff', '#e8f5ff'];

        // Suasana langit untuk label (jam & sapaan), lebih rinci dari data-waktu
        var FASE = [
            { batas: 4, kode: 'tengah-malam', nama: 'tengah malam' },
            { batas: 6, kode: 'subuh', nama: 'subuh' },
            { batas: 11, kode: 'pagi', nama: 'pagi' },
            { batas: 15, kode: 'siang', nama: 'siang' },
            { batas: 18, kode: 'sore', nama: 'sore' },
            { batas: 20, kode: 'senja', nama: 'senja' },
            { batas: 24, kode: 'malam', nama: 'malam' }
        ];

        function faseDariJam(jam) {
            for (var i = 0; i < FASE.length; i++) {
                if (jam < FASE[i].batas) { return FASE[i]; }
            }
            return FASE[FASE.length - 1];
        }

        function hexKeRgb(hex) {
            var n = parseInt(hex.slice(1), 16);
            return [(n >> 16) & 255, (n >> 8) & 255, n & 255];
        }

        function rgbKeHex(c) {
            return '#' + c.map(function (v) {
                var s = v.toString(16);
                return s.length === 1 ? '0' + s : s;
            }).join('');
        }

        function rgbTeks(c, alfa) {
            return alfa === undefined ? 'rgb(' + c.join(' ') + ')' : 'rgba(' + c.join(',') + ',' + alfa + ')';
        }

        function campur(a, b, t) {
            return [
                Math.round(a[0] + (b[0] - a[0]) * t),
                Math.round(a[1] + (b[1] - a[1]) * t),
                Math.round(a[2] + (b[2] - a[2]) * t)
            ];
        }

        var LANGIT_RGB = LANGIT.map(function (tiga) { return tiga.map(hexKeRgb); });
        var GELAP_MANUAL_RGB = LANGIT_GELAP_MANUAL.map(hexKeRgb);
        var TERANG_MANUAL_RGB = LANGIT_TERANG_MANUAL.map(hexKeRgb);

        // Samakan kecerahan dengan mode yang sedang dipakai. Saat mendekati pergantian terang/gelap (04.00 atau 18.00)
        // dua jam di sebelahnya bisa berbeda terang/gelap; tanpa ini, pukul 03.30 di mode gelap jadi terlalu pucat
        // (teks putih tidak terbaca), dan pukul 17.30 di mode terang jadi terlalu gelap (teks gelap tidak terbaca).
        function sesuaikanKecerahan(c, gelap) {
            var hsl = rgbKeHsl(c);
            var terang = gelap ? Math.min(hsl[2], .34) : Math.max(hsl[2], .60);
            return hslKeRgb(hsl[0], gelap ? Math.min(hsl[1], .85) : hsl[1], terang);
        }

        function langitSekarang(tanggal, gelap) {
            var menit = tanggal.getHours() * 60 + tanggal.getMinutes() + tanggal.getSeconds() / 60;
            var jam = Math.floor(menit / 60) % 24;
            var fraksi = (menit - jam * 60) / 60;
            var dari = LANGIT_RGB[jam].map(function (warna) { return sesuaikanKecerahan(warna, gelap); });
            var ke = LANGIT_RGB[(jam + 1) % 24].map(function (warna) { return sesuaikanKecerahan(warna, gelap); });
            return dari.map(function (warna, i) { return campur(warna, ke[i], fraksi); });
        }

        // Cahaya aurora malam: warna langit dinaikkan kecerlangannya supaya berkilau di latar gelap
        function rgbKeHsl(c) {
            var r = c[0] / 255, g = c[1] / 255, b = c[2] / 255;
            var maks = Math.max(r, g, b), min = Math.min(r, g, b);
            var h = 0, s = 0, l = (maks + min) / 2;
            if (maks !== min) {
                var d = maks - min;
                s = l > .5 ? d / (2 - maks - min) : d / (maks + min);
                if (maks === r) { h = (g - b) / d + (g < b ? 6 : 0); }
                else if (maks === g) { h = (b - r) / d + 2; }
                else { h = (r - g) / d + 4; }
                h *= 60;
            }
            return [h, s, l];
        }

        function hslKeRgb(h, s, l) {
            h = ((h % 360) + 360) % 360 / 360;
            if (s === 0) { var v = Math.round(l * 255); return [v, v, v]; }
            var q = l < .5 ? l * (1 + s) : l + s - l * s;
            var p = 2 * l - q;
            function kanal(t) {
                if (t < 0) { t += 1; }
                if (t > 1) { t -= 1; }
                if (t < 1 / 6) { return p + (q - p) * 6 * t; }
                if (t < 1 / 2) { return q; }
                if (t < 2 / 3) { return p + (q - p) * (2 / 3 - t) * 6; }
                return p;
            }
            return [Math.round(kanal(h + 1 / 3) * 255), Math.round(kanal(h) * 255), Math.round(kanal(h - 1 / 3) * 255)];
        }

        // Empat warna cahaya aurora: dari warna langit, hue-nya dilebarkan supaya latar punya kedalaman
        // (biru + ungu + teal saat siang; indigo + ungu + magenta saat malam) tanpa terlihat kotor.
        function auroraDari(langit, gelap) {
            var atas = rgbKeHsl(langit[0]);
            var tengah = rgbKeHsl(langit[1]);
            var bawah = rgbKeHsl(langit[2]);
            var l = gelap ? .58 : .76;
            var s = gelap ? .72 : .82;
            return [
                hslKeRgb(tengah[0], s, l),
                hslKeRgb(tengah[0] + 52, s, l + .03),
                hslKeRgb(atas[0] - 34, s, l - .02),
                hslKeRgb(bawah[0] + 20, s * .85, l + .05)
            ];
        }

        function hapusLangit() {
            ['--bg-base', '--a1', '--a2', '--a3', '--a4', '--hue-dari', '--hue-ke'].forEach(function (nama) {
                root.style.removeProperty(nama);
            });
            root.removeAttribute('data-fase');
        }

        function terapkanLangit() {
            // Palet pilihan user & wallpaper sendiri punya latar sendiri: jangan ditimpa
            var palet = root.getAttribute('data-palet');
            var adaWallpaper = root.classList.contains('has-wall') || root.classList.contains('has-wall-warna');
            if ((palet && palet !== 'aurora') || adaWallpaper) { hapusLangit(); return; }

            var sekarang = new Date();
            var jam = sekarang.getHours();
            var alamiGelap = waktuDariJam(jam) === 'malam';
            var gelap = root.classList.contains('dark');
            var langit = langitSekarang(sekarang, gelap);

            if (gelap && !alamiGelap) { langit = GELAP_MANUAL_RGB; }
            else if (!gelap && alamiGelap) { langit = TERANG_MANUAL_RGB; }

            var aurora = auroraDari(langit, gelap);
            var kuat = gelap ? .58 : .46;
            var gaya = root.style;
            gaya.setProperty('--bg-base', 'linear-gradient(160deg, ' + rgbTeks(langit[0]) + ' 0%, ' + rgbTeks(langit[1]) + ' 52%, ' + rgbTeks(langit[2]) + ' 100%)');
            gaya.setProperty('--a1', rgbTeks(aurora[0], kuat));
            gaya.setProperty('--a2', rgbTeks(aurora[1], kuat - .05));
            gaya.setProperty('--a3', rgbTeks(aurora[2], kuat + .04));
            gaya.setProperty('--a4', rgbTeks(aurora[3], kuat - .02));
            gaya.setProperty('--hue-dari', gelap ? '-16deg' : '-6deg');
            gaya.setProperty('--hue-ke', gelap ? '20deg' : '8deg');

            var fase = faseDariJam(jam);
            root.setAttribute('data-fase', fase.kode);

            // Bilah alamat browser HP ikut warna langit paling atas
            var meta = document.getElementById('meta-tema');
            if (meta) { meta.setAttribute('content', rgbKeHex(langit[0])); }
        }

        // Cadangan di memori halaman bila localStorage diblokir (saklar tetap berfungsi, hanya tidak bertahan setelah muat ulang)
        var memori = null;

        // Pilihan manual ('gelap' | 'terang') yang masih berlaku, atau null = otomatis
        function bacaPilihan() {
            var data;
            try { var teks = localStorage.getItem(KUNCI); data = teks ? JSON.parse(teks) : null; } catch (e) { data = memori; }
            if (data && (data.mode === 'gelap' || data.mode === 'terang') && Date.now() < data.sampai) { return data.mode; }
            if (data) { simpanPilihan(null); } // sudah lewat masa berlakunya
            return null;
        }

        function simpanPilihan(mode) {
            memori = mode === null ? null : {
                mode: mode,
                sampai: SEMENTARA ? pergantianBerikut(new Date()) : Number.MAX_SAFE_INTEGER
            };
            try {
                if (memori === null) { localStorage.removeItem(KUNCI); } else { localStorage.setItem(KUNCI, JSON.stringify(memori)); }
            } catch (e) { /* diblokir: cukup memori */ }
        }

        function setAttr(nama, nilai) {
            if (root.getAttribute(nama) !== nilai) { root.setAttribute(nama, nilai); }
        }

        function terapkan() {
            var asli = waktuDariJam(new Date().getHours());
            var pilihan = bacaPilihan();
            var gelap = pilihan ? pilihan === 'gelap' : asli === 'malam';
            // Dipaksa terang saat malam -> pakai tampilan siang; dipaksa gelap saat siang -> tampilan malam
            var tampil = gelap ? 'malam' : (asli === 'malam' ? 'siang' : asli);

            root.classList.toggle('dark', gelap);
            setAttr('data-waktu', tampil);
            setAttr('data-waktu-asli', asli);
            setAttr('data-tema-manual', pilihan ? 'ya' : 'tidak');
            terapkanLangit();
            window.syncThemeSwitch();
            window.syncJam();
        }

        // Status saklar untuk pembaca layar (aria-checked = mode gelap aktif) + tooltip yang menjelaskan keadaannya
        window.syncThemeSwitch = function () {
            var gelap = root.classList.contains('dark');
            var info = root.getAttribute('data-tema-manual') === 'ya'
                ? 'Tema diganti manual, kembali otomatis saat pergantian waktu. Klik untuk membalik.'
                : 'Tema otomatis mengikuti jam perangkat (sekarang ' + (root.getAttribute('data-waktu-asli') || '') + '). Klik untuk menggantinya.';
            document.querySelectorAll('[data-theme-switch]').forEach(function (el) {
                el.setAttribute('aria-checked', gelap ? 'true' : 'false');
                el.setAttribute('title', info);
            });
        };

        // Jam & suasana langit untuk elemen bertanda data-jam-live / data-fase-live
        window.syncJam = function () {
            var sekarang = new Date();
            var jam = ('0' + sekarang.getHours()).slice(-2) + '.' + ('0' + sekarang.getMinutes()).slice(-2);
            var fase = faseDariJam(sekarang.getHours());
            document.querySelectorAll('[data-jam-live]').forEach(function (el) { el.textContent = jam; });
            document.querySelectorAll('[data-fase-live]').forEach(function (el) {
                el.textContent = fase.nama;
                el.setAttribute('data-fase', fase.kode);
            });
        };

        window.toggleTheme = function () {
            var inginGelap = !root.classList.contains('dark');
            var alamiGelap = waktuDariJam(new Date().getHours()) === 'malam';
            // Kalau pilihannya sama dengan tampilan alami saat ini, kembali ke otomatis
            simpanPilihan(inginGelap === alamiGelap ? null : (inginGelap ? 'gelap' : 'terang'));
            terapkan();
        };

        // Dipakai halaman lain bila butuh tahu waktu lokal (mis. sapaan)
        window.TemaWaktu = {
            sekarang: function () { return waktuDariJam(new Date().getHours()); },
            fase: function () { return faseDariJam(new Date().getHours()).kode; },
            faseNama: function () { return faseDariJam(new Date().getHours()).nama; },
            langit: function () { return langitSekarang(new Date(), root.classList.contains('dark')); },
            terapkan: terapkan
        };

        try { localStorage.removeItem('theme'); } catch (e) { /* kunci lama (gelap/terang permanen) sudah tidak dipakai */ }
        terapkan();

        // Tetap segar tanpa muat ulang: tiap 20 detik (geseran langit + jam), saat tab dibuka lagi, dan saat kembali lewat tombol "back"
        setInterval(terapkan, 20000);
        document.addEventListener('visibilitychange', function () { if (!document.hidden) { terapkan(); } });
        window.addEventListener('pageshow', function (e) { if (e.persisted) { terapkan(); } });
        document.addEventListener('DOMContentLoaded', function () { window.syncThemeSwitch(); window.syncJam(); });
    })();
</script>
