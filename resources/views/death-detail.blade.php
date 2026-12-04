<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Santunan - {{ $deathReport->member?->name ?? 'Warga' }} - SIMASKA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-bold text-xl text-amber-600">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-amber-500 text-white text-sm font-extrabold">S</span>
                <span>SIMASKA</span>
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-semibold transition">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
        {{-- Detail Almarhum/ah --}}
        <section class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-6">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 uppercase mb-2">
                        Data Almarhum / Almarhumah
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        {{ $deathReport->member?->name ?? 'Warga' }}
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        NIK: {{ $deathReport->member?->nik ?? '-' }} &bull; KK: {{ $deathReport->member?->household?->head_of_family ?? '-' }}
                    </p>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Dana Terkumpul</p>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-1">
                        Rp {{ number_format($deathReport->payments->sum('amount'), 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 pt-6 text-sm">
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold">Tanggal Meninggal</p>
                    <p class="font-semibold text-slate-800 mt-1">{{ optional($deathReport->death_date)->format('d M Y') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold">Tempat Meninggal</p>
                    <p class="font-semibold text-slate-800 mt-1">{{ $deathReport->place_of_death ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold">Penyebab</p>
                    <p class="font-semibold text-slate-800 mt-1">{{ $deathReport->cause_of_death ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold">Pelapor</p>
                    <p class="font-semibold text-slate-800 mt-1">{{ $deathReport->reporter_name ?? '-' }}</p>
                </div>
            </div>

            @if ($deathReport->notes)
                <div class="mt-6 pt-4 border-t border-slate-100 text-sm">
                    <p class="text-xs text-slate-400 uppercase font-semibold">Catatan</p>
                    <p class="text-slate-700 mt-1">{{ $deathReport->notes }}</p>
                </div>
            @endif
        </section>

        {{-- Riwayat Pembayaran Warga --}}
        <section class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Riwayat Pembayaran Warga ({{ $deathReport->payments->count() }})</h2>
                    <p class="text-xs text-slate-500 mt-1">Daftar warga yang telah menyetorkan iuran santunan untuk almarhum/ah ini.</p>
                </div>
                <a href="{{ route('input.index') }}#form-bayar" class="px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold transition">
                    + Bayar Iuran
                </a>
            </div>

            @if ($deathReport->payments->isEmpty())
                <p class="text-sm text-slate-500 italic py-6 text-center border border-dashed border-slate-200 rounded-xl">
                    Belum ada warga yang menyetorkan iuran untuk almarhum/ah ini.
                </p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs uppercase text-slate-400">
                                <th class="py-3 pr-4">No. Pembayaran</th>
                                <th class="py-3 pr-4">Kode Serikat</th>
                                <th class="py-3 pr-4">Kepala Keluarga</th>
                                <th class="py-3 pr-4">Tanggal</th>
                                <th class="py-3 pr-4">Metode</th>
                                <th class="py-3 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($deathReport->payments as $pay)
                                <tr>
                                    <td class="py-3 pr-4 font-mono text-xs text-slate-600">{{ $pay->payment_number }}</td>
                                    <td class="py-3 pr-4 font-semibold text-slate-700">{{ $pay->union_code ?? '-' }}</td>
                                    <td class="py-3 pr-4 font-medium text-slate-900">{{ $pay->household?->head_of_family ?? 'Warga' }}</td>
                                    <td class="py-3 pr-4 text-slate-500">{{ optional($pay->payment_date)->format('d M Y') }}</td>
                                    <td class="py-3 pr-4 uppercase text-xs text-slate-500">{{ $pay->method }}</td>
                                    <td class="py-3 text-right font-bold text-emerald-600">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>

</body>
</html>
