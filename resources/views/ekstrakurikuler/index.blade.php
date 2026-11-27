<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Ekstrakurikuler</title>
    @include('partials.head')
</head>
<body class="app-bg p-3 sm:p-6">
    <div class="max-w-6xl mx-auto">
        @include('partials.navbar')

        {{-- Hero: pakai public/images/hero.jpg kalau ada, kalau tidak pakai gradient --}}
        @php $heroFoto = file_exists(public_path('images/hero.jpg')) ? asset('images/hero.jpg') : null; @endphp
        <div class="relative overflow-hidden rounded-2xl mb-8 shadow-lg {{ $heroFoto ? 'text-white' : 'hero-glass' }}" data-aos="fade-down">
            <div class="absolute inset-0 {{ $heroFoto ? 'bg-cover bg-center' : '' }}"
                 @if($heroFoto) style="background-image:url('{{ $heroFoto }}')" @endif></div>
            @if($heroFoto)
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-[2px]"></div>
            @endif
            <div class="relative px-5 py-7 sm:px-8 sm:py-10 md:py-12">
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold" data-sapaan data-nama="{{ auth()->user()->sapaan }}">Halo, {{ auth()->user()->sapaan }}!</h1>
                <p class="mt-2 {{ $heroFoto ? 'text-white/90' : 'opacity-80' }}" data-sapaan-sub>Siap untuk jadwal ekskul hari ini?</p>
                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs sm:text-sm">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/60 bg-white/50 px-3 py-1 font-semibold text-slate-800 shadow-sm">
                        <x-ikon nama="jam" :ukuran="13" />
                        <span data-jam-live>--.--</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/50 bg-white/30 px-3 py-1 text-slate-800">
                        Suasana langit <strong class="font-semibold capitalize" data-fase-live>siang</strong>
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Header & Tombol Aksi -->
        <div class="flex flex-wrap gap-3 justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Daftar Ekstrakurikuler</h1>
                <p class="text-gray-600 text-sm">{{ auth()->user()->isStaff() ? 'Kelola ekstrakurikuler sekolah di sini.' : 'Pilih dan daftar ekstrakurikuler sekolahmu di sini.' }}</p>
            </div>
            <div class="flex flex-wrap gap-2 w-full sm:w-auto">
                @if(auth()->user()->isAdmin())
                <a href="{{ route('ekstrakurikuler.create') }}" class="inline-flex items-center justify-center gap-1.5 w-full sm:w-auto text-center bg-emerald-600 text-white px-4 py-2.5 rounded-lg font-semibold hover:bg-emerald-700 transition">
                    + Tambah Ekskul
                </a>
                @else
                <a href="{{ route('komunitas.create') }}" class="inline-flex items-center justify-center gap-1.5 w-full sm:w-auto text-center bg-emerald-600 text-white px-4 py-2.5 rounded-lg font-semibold hover:bg-emerald-700 transition">
                    <x-ikon nama="tunas" :ukuran="16" /> Buat Komunitas
                </a>
                @endif
                <a href="{{ route('pendaftaran.index') }}" class="inline-flex items-center justify-center w-full sm:w-auto text-center bg-gray-700 text-white px-4 py-2.5 rounded-lg font-semibold hover:bg-gray-800 transition">
                    {{ auth()->user()->isStaff() ? 'Lihat Pendaftaran' : 'Pendaftaran Saya' }}
                </a>
            </div>
        </div>

        <!-- Notifikasi Pesan -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif

        @include('ekstrakurikuler._kredensial_baru')

        @include('ekstrakurikuler._kartu_osis')

        @include('ekstrakurikuler._filter')

        {{-- Pencarian cepat: menyaring kartu yang sudah tampil tanpa memuat ulang halaman. Tekan "/" untuk fokus. --}}
        @if(count($ekskuls) > 0)
            <div class="mb-4 flex flex-wrap items-center gap-2" data-cari-wadah>
                <label class="relative flex-1 min-w-0 w-full sm:max-w-md">
                    <span class="sr-only">Cari ekstrakurikuler</span>
                    <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input type="search" data-cari-katalog autocomplete="off" enterkeyhint="search"
                           placeholder="Cari ekskul, pembina, jadwal, atau kategori…"
                           class="w-full pl-10 pr-3 py-2.5 rounded-xl border border-gray-300 bg-white text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </label>
                <p class="text-xs text-gray-600" data-cari-hasil aria-live="polite"></p>
            </div>
        @endif

        <!-- Grid Kartu Ekstrakurikuler -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 sm:gap-6" id="katalog-grid">
            @forelse($ekskuls as $ekskul)
                @php
                    // Teks untuk pencarian cepat: nama, pembina, jenis, kategori, dan jadwal
                    $cariKartu = mb_strtolower(implode(' ', array_filter([
                        $ekskul->nama_tampil,
                        $ekskul->nama_ekstrakurikuler,
                        $ekskul->pembina_tampil,
                        $ekskul->jenisEkskul?->nama,
                        $ekskul->kategoris->pluck('nama')->implode(' '),
                        $ekskul->jadwal->map(fn ($j) => $j->hari.' '.$j->jam_mulai.' '.$j->jam_selesai)->implode(' '),
                    ])));
                @endphp
                <div data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}" class="h-full" data-kartu data-cari="{{ $cariKartu }}">
                <div class="card-hover h-full bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-between">
                    <div>
                        <!-- Status Badge -->
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full {{ $ekskul->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($ekskul->status) }}
                        </span>
                        @if($ekskul->jenisEkskul && $ekskul->jenisEkskul->isKomunitas())
                            <span class="inline-block px-2 py-0.5 ml-1 text-xs rounded-full bg-amber-100 text-amber-800"><x-ikon nama="tunas" :ukuran="12" /> Komunitas &middot; belum resmi</span>
                        @elseif($ekskul->jenisEkskul && $ekskul->jenisEkskul->kode !== 'ekskul')
                            <span class="inline-block px-2 py-0.5 ml-1 text-xs rounded-full bg-purple-100 text-purple-800">@if($ekskul->memakaiCasis())<x-ikon nama="kotak-suara" :ukuran="12" /> @endif{{ $ekskul->jenisEkskul->nama }}</span>
                        @endif
                        @if($ekskul->induk)
                            <span class="inline-block px-2 py-0.5 ml-1 text-xs rounded-full bg-indigo-100 text-indigo-800"><x-ikon nama="panah-atas" :ukuran="12" /> Di bawah {{ $ekskul->induk->nama_tampil }}</span>
                        @endif
                        @if(auth()->user()->isAdmin() && $ekskul->pembinaAktif->isEmpty())
                            <span class="inline-block px-2 py-0.5 ml-1 text-xs rounded-full bg-red-100 text-red-700">Belum ada pembina</span>
                        @endif

                        <div class="flex items-center gap-3 mt-3">
                            <x-logo-ekskul :ekskul="$ekskul" :ukuran="48" />
                            <div class="min-w-0">
                                <h2 class="text-xl font-bold text-gray-900 leading-tight" title="{{ $ekskul->nama_ekstrakurikuler }}">{{ $ekskul->nama_tampil }}</h2>
                                <p class="text-sm text-gray-600 mt-0.5">Pembina: <strong>{{ $ekskul->pembina_tampil }}</strong></p>
                            </div>
                        </div>
                        @if($ekskul->kategoris->isNotEmpty())
                            <div class="flex flex-wrap gap-1 mt-2">
                                @foreach($ekskul->kategoris->sortBy('urutan') as $kat)
                                    <span class="inline-block px-2 py-0.5 text-xs rounded-full bg-sky-100 text-sky-800">{{ $kat->nama }}</span>
                                @endforeach
                            </div>
                        @endif
                        <div class="text-sm text-gray-600">
                            <p class="font-semibold">Jadwal:</p>
                            @forelse($ekskul->jadwal as $j)
                                <p>{{ ucfirst($j->hari) }}, {{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }} WIB</p>
                            @empty
                                <p class="text-gray-400">Belum ada jadwal.</p>
                            @endforelse
                        </div>
                        <p class="text-gray-700 text-sm mt-3">{{ $ekskul->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                    </div>

                    <!-- Tombol Aksi per Kartu -->
                    @php
                        $pengguna = auth()->user();
                        // Pendaftaran terakhir user ini di ekskul ini (hanya siswa yang punya)
                        $ps = $pendaftaranSaya[$ekskul->id] ?? null;
                        $urlDaftar = $ekskul->memakaiCasis() ? route('casis.create', $ekskul->id) : route('pendaftaran.create', ['ekstrakurikuler_id' => $ekskul->id]);

                        // Siswa yang sudah/sedang terdaftar: kartu tidak lagi menjadi kartu "Daftar"
                        $statusKartu = null;
                        if ($ps && $ps->status_anggota === 'aktif') {
                            $statusKartu = match ($ps->status) {
                                'diterima' => ['Kamu anggota aktif', 'bg-emerald-50 text-emerald-700 border-emerald-200', 'centang-lingkar'],
                                'ditolak'  => ['Pendaftaranmu tidak disetujui', 'bg-red-50 text-red-700 border-red-200'],
                                default    => ['Pendaftaranmu menunggu persetujuan', 'bg-amber-50 text-amber-700 border-amber-200', 'jam-pasir'],
                            };
                        } elseif ($ps && $ps->status_anggota === 'dikeluarkan') {
                            $statusKartu = ['Kamu dikeluarkan dari ekskul ini', 'bg-red-50 text-red-700 border-red-200'];
                        }
                    @endphp
                    <div class="mt-6 pt-4 border-t border-gray-100 space-y-2">
                        @if($pengguna->isStaff())
                            {{-- Admin & pembina bukan siswa: tidak mendaftar ekskul, hanya mengelola --}}
                            <a href="{{ route('ekstrakurikuler.show', $ekskul->id) }}" class="block w-full text-center border border-slate-600 text-slate-700 py-2 rounded-lg font-semibold hover:bg-slate-50 transition">
                                Lihat Detail
                            </a>
                            <p class="text-xs text-center text-gray-500">{{ $ekskul->pendaftaran_terbuka ? 'Pendaftaran dibuka' : $ekskul->label_pendaftaran }}</p>
                        @elseif($statusKartu)
                            <p class="text-sm text-center font-semibold border rounded-lg py-2 px-3 {{ $statusKartu[1] }}">@if(isset($statusKartu[2]))<x-ikon :nama="$statusKartu[2]" :ukuran="15" /> @endif{{ $statusKartu[0] }}</p>
                            <a href="{{ route('ekstrakurikuler.show', $ekskul->id) }}" class="block w-full text-center bg-slate-600 text-white py-2 rounded-lg font-semibold hover:bg-slate-700 transition">
                                Lihat Informasi
                            </a>
                        @else
                            <a href="{{ route('ekstrakurikuler.show', $ekskul->id) }}" class="block w-full text-center border border-slate-600 text-slate-700 py-2 rounded-lg font-semibold hover:bg-slate-50 transition">
                                Lihat Detail
                            </a>
                            @if($ekskul->pendaftaran_terbuka)
                                <a href="{{ $urlDaftar }}" class="block w-full text-center bg-emerald-600 text-white py-2 rounded-lg font-semibold hover:bg-emerald-700 transition">
                                    {{ $ps ? 'Daftar Lagi' : 'Daftar Sekarang' }}
                                </a>
                            @else
                                <span class="block w-full text-center bg-gray-200 text-gray-500 py-2 rounded-lg font-semibold cursor-not-allowed select-none">{{ $ekskul->label_pendaftaran }}</span>
                            @endif
                        @endif

                        @can('kelola', $ekskul)
                        <div class="flex space-x-2 pt-1">
                            <a href="{{ route('ekstrakurikuler.edit', $ekskul->id) }}" class="{{ auth()->user()->isAdmin() ? 'w-1/2' : 'w-full' }} text-center bg-indigo-600 text-white py-1.5 rounded-lg text-sm font-semibold hover:bg-indigo-700">
                                Edit
                            </a>
                            @if(auth()->user()->isAdmin())<form action="{{ route('ekstrakurikuler.destroy', $ekskul->id) }}" method="POST" class="w-1/2" onsubmit="return confirm('Yakin hapus ekskul ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-600 text-white py-1.5 rounded-lg text-sm font-semibold hover:bg-red-700">
                                    Hapus
                                </button>
                            </form>@endif
                        </div>
                        @endcan
                    </div>
                </div>
                </div>
            @empty
                <div class="sm:col-span-2 xl:col-span-3 bg-white p-5 sm:p-8 text-center rounded-xl border border-gray-200 text-gray-500">
                    @if($jenisAktif || $kategoriAktif || $statusAktif || $ukuranAktif)
                        Tidak ada ekskul yang cocok dengan saringan ini. <a href="{{ route('ekstrakurikuler.index') }}" class="underline">Reset filter</a>
                    @else
                        Belum ada data ekstrakurikuler. Klik tombol <strong>+ Tambah Ekskul</strong> untuk menambah data.
                    @endif
                </div>
            @endforelse

            {{-- Ditampilkan skrip di bawah saat kata kunci tidak menemukan apa pun --}}
            <div id="katalog-kosong" class="hidden sm:col-span-2 xl:col-span-3 bg-white p-5 sm:p-8 text-center rounded-xl border border-gray-200 text-gray-500">
                Tidak ada ekskul yang cocok dengan kata kunci itu.
                <button type="button" data-cari-reset class="underline font-semibold text-indigo-600 hover:text-indigo-700">Hapus pencarian</button>
            </div>
        </div>

    </div>

    @if(count($ekskuls) > 0)
    <script>
        (function () {
            var wadah = document.querySelector('[data-cari-wadah]');
            if (!wadah) { return; }
            var input = wadah.querySelector('[data-cari-katalog]');
            var hasil = wadah.querySelector('[data-cari-hasil]');
            var grid = document.getElementById('katalog-grid');
            if (!input || !grid) { return; }

            var kartu = Array.prototype.slice.call(grid.querySelectorAll('[data-kartu]'));
            var kosong = document.getElementById('katalog-kosong');
            var jumlah = kartu.length;

            function saring() {
                var kata = input.value.trim().toLowerCase();
                var tampil = 0;
                kartu.forEach(function (k) {
                    var cocok = !kata || (k.getAttribute('data-cari') || k.textContent).toLowerCase().indexOf(kata) !== -1;
                    k.classList.toggle('hidden', !cocok);
                    if (cocok) { tampil++; }
                });
                if (kosong) { kosong.classList.toggle('hidden', tampil !== 0); }
                hasil.textContent = kata ? 'Menampilkan ' + tampil + ' dari ' + jumlah + ' ekskul' : '';
            }

            input.addEventListener('input', saring);
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') { input.value = ''; saring(); }
            });

            var reset = document.querySelector('[data-cari-reset]');
            if (reset) {
                reset.addEventListener('click', function () { input.value = ''; saring(); input.focus(); });
            }

            // Tekan "/" untuk langsung mencari, seperti situs besar
            document.addEventListener('keydown', function (e) {
                if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) { return; }
                var t = document.activeElement;
                if (t && (t.tagName === 'INPUT' || t.tagName === 'TEXTAREA' || t.tagName === 'SELECT' || t.isContentEditable)) { return; }
                e.preventDefault();
                input.focus();
            });
        })();
    </script>
    @endif
</body>
</html>