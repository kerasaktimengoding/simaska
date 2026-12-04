<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMASKA - Sistem Informasi Manajemen Santunan Kematian</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    {{-- Navbar --}}
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5 font-bold text-xl text-amber-600">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-amber-500 text-white text-sm font-extrabold">S</span>
                <span>SIMASKA</span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#beranda" class="hover:text-amber-600 transition">Beranda</a>
                <a href="#statistik" class="hover:text-amber-600 transition">Statistik</a>
                <a href="#pengumuman" class="hover:text-amber-600 transition">Pengumuman</a>
                <a href="#dokumen" class="hover:text-amber-600 transition">Dokumen</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('input.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-lg border border-amber-500 text-amber-600 hover:bg-amber-50 text-sm font-semibold transition">
                    Input Data
                </a>
                <a href="{{ url('/admin') }}"
                   class="inline-flex items-center px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold shadow-sm transition">
                    Masuk Admin
                </a>
            </div>
        </div>
    </header>

    {{-- Beranda / Hero --}}
    <section id="beranda" class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-amber-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <div class="max-w-3xl">
                <span class="inline-block px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-semibold tracking-wide uppercase mb-4">
                    Sistem Informasi Warga &amp; Santunan Kematian
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    Transparansi Iuran, Keanggotaan, dan Santunan Warga dalam Satu Portal
                </h1>
                <p class="mt-5 text-base sm:text-lg text-slate-300 leading-relaxed">
                    SIMASKA memudahkan pengurus dan warga memantau data keanggotaan, saldo kas, pengumuman resmi, serta dokumen publik secara real-time.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('input.index') }}" class="px-6 py-3 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm shadow transition">
                        Input Data Mudah
                    </a>
                    <a href="#pengumuman" class="px-6 py-3 rounded-lg bg-white/10 hover:bg-white/20 text-white font-semibold text-sm transition">
                        Lihat Pengumuman
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Statistik --}}
    <section id="statistik" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <h2 class="text-2xl font-bold text-slate-900">Ringkasan Data Terkini</h2>
            <p class="text-sm text-slate-500 mt-1">Data tersinkronisasi langsung dari panel admin SIMASKA.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kartu Keluarga Aktif</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($stats['households'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Warga Terdaftar</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($stats['members'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Saldo Kas</p>
                <p class="mt-2 text-3xl font-extrabold text-emerald-600">Rp {{ number_format($stats['cash_balance'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Santunan Tersalurkan</p>
                <p class="mt-2 text-3xl font-extrabold text-amber-600">Rp {{ number_format($stats['disbursements'], 0, ',', '.') }}</p>
            </div>
        </div>
    </section>

    {{-- Riwayat Iuran per Almarhum/ah --}}
    <section id="riwayat-santunan" class="pb-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-slate-900">Riwayat Kas Santunan per Almarhum/ah</h2>
            <p class="text-sm text-slate-500 mt-1">Rekap dana terkumpul dan daftar warga yang telah membayar iuran santunan.</p>
        </div>

        @if ($deathFundSummaries->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 p-10 text-center text-slate-500 text-sm bg-white">
                Belum ada data laporan kematian.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($deathFundSummaries as $dr)
                    @php
                        $totalCollected = $dr->payments->sum('amount');
                    @endphp
                    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
                            <div>
                                <a href="{{ route('death.detail', $dr) }}" class="text-lg font-bold text-slate-900 hover:text-amber-600 transition">
                                    {{ $dr->member?->name ?? 'Warga' }} &rarr;
                                </a>
                                <p class="text-xs text-slate-500 mt-0.5">Wafat: {{ optional($dr->death_date)->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-slate-400 uppercase font-semibold">Total Terkumpul</span>
                                <p class="text-lg font-extrabold text-emerald-600">Rp {{ number_format($totalCollected, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                Riwayat Pembayaran Warga ({{ $dr->payments->count() }})
                            </p>
                            @if ($dr->payments->isEmpty())
                                <p class="text-xs text-slate-400 italic">Belum ada pembayaran iuran untuk almarhum/ah ini.</p>
                            @else
                                <ul class="divide-y divide-slate-100 text-sm max-h-48 overflow-y-auto">
                                    @foreach ($dr->payments as $pay)
                                        <li class="py-2 flex items-center justify-between gap-2">
                                            <div>
                                                <span class="font-medium text-slate-800">{{ $pay->household?->head_of_family ?? 'Warga' }}</span>
                                                <span class="text-xs text-slate-400 ml-1">({{ optional($pay->payment_date)->format('d M Y') }})</span>
                                            </div>
                                            <span class="font-semibold text-slate-700">Rp {{ number_format($pay->amount, 0, ',', '.') }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Pengumuman --}}
    <section id="pengumuman" class="py-16 bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10">
                <h2 class="text-2xl font-bold text-slate-900">Pengumuman Terbaru</h2>
                <p class="text-sm text-slate-500 mt-1">Informasi resmi dari pengurus SIMASKA.</p>
            </div>

            @if ($announcements->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-300 p-10 text-center text-slate-500 text-sm">
                    Belum ada pengumuman yang diterbitkan.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($announcements as $item)
                        <article class="rounded-xl border border-slate-200 p-6 bg-slate-50/60 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 uppercase">
                                        {{ $item->category ?? 'Umum' }}
                                    </span>
                                    <span class="text-xs text-slate-400">
                                        {{ optional($item->published_at ?? $item->created_at)->format('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-slate-900">{{ $item->title }}</h3>
                                <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $item->content }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Dokumen Publik --}}
    <section id="dokumen" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <h2 class="text-2xl font-bold text-slate-900">Dokumen &amp; Laporan Publik</h2>
            <p class="text-sm text-slate-500 mt-1">Dokumen resmi yang dapat diakses oleh warga.</p>
        </div>

        @if ($documents->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 p-10 text-center text-slate-500 text-sm bg-white">
                Belum ada dokumen publik yang diunggah.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($documents as $doc)
                    <div class="bg-white rounded-xl border border-slate-200 p-5 flex items-start justify-between gap-4">
                        <div>
                            <span class="text-xs font-semibold uppercase text-amber-600">{{ $doc->category ?? 'Dokumen' }}</span>
                            <h3 class="font-bold text-slate-900 mt-1">{{ $doc->title }}</h3>
                            @if ($doc->description)
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $doc->description }}</p>
                            @endif
                        </div>
                        @if ($doc->file_path)
                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank"
                               class="shrink-0 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-amber-500 hover:text-white text-slate-700 text-xs font-semibold transition">
                                Unduh
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-slate-400 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <p class="text-white font-bold text-lg">SIMASKA</p>
                <p class="text-xs mt-1">Sistem Informasi Manajemen Santunan Kematian &amp; Iuran Warga.</p>
            </div>
            <div class="flex items-center gap-6 text-sm">
                <a href="#beranda" class="hover:text-white transition">Beranda</a>
                <a href="#statistik" class="hover:text-white transition">Statistik</a>
                <a href="#pengumuman" class="hover:text-white transition">Pengumuman</a>
                <a href="#dokumen" class="hover:text-white transition">Dokumen</a>
                <a href="{{ url('/admin') }}" class="text-amber-400 hover:text-amber-300 font-semibold transition">Panel Admin</a>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 pt-6 border-t border-slate-800 text-xs text-center text-slate-500">
            &copy; {{ date('Y') }} SIMASKA. Seluruh hak cipta dilindungi.
        </div>
    </footer>

</body>
</html>
