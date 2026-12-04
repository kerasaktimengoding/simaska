<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data - SIMASKA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    {{-- Navbar --}}
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-bold text-xl text-amber-600">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-amber-500 text-white text-sm font-extrabold">S</span>
                <span>SIMASKA</span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-amber-600 transition">Beranda</a>
                <a href="#form-kk" class="hover:text-amber-600 transition">Daftar KK &amp; Warga</a>
                <a href="#form-bayar" class="hover:text-amber-600 transition">Bayar Iuran</a>
                <a href="#form-kematian" class="hover:text-amber-600 transition">Lapor Kematian</a>
                <a href="#form-pengumuman" class="hover:text-amber-600 transition">Pengumuman</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ url('/admin') }}"
                   class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold transition">
                    Masuk Admin
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Portal Input Data Mudah</h1>
            <p class="text-sm text-slate-500 mt-1">Isi data dengan cepat tanpa perlu masuk ke panel admin. Semua data otomatis tersimpan ke sistem SIMASKA.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-rose-800 text-sm">
                <p class="font-semibold mb-1">Periksa kembali isian Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 1. Pendaftaran KK & Kepala Keluarga --}}
        <section id="form-kk" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">1. Pendaftaran Kartu Keluarga &amp; Warga</h2>
            <p class="text-xs text-slate-500 mt-1 mb-6">Sekaligus mendaftarkan data KK dan Kepala Keluarga.</p>

            <form action="{{ route('input.household') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nomor KK *</label>
                    <input type="text" name="kk_number" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Nomor Serikat Kematian (Angka)</label>
                    <input type="text" name="union_code" inputmode="numeric" pattern="[0-9]*" placeholder="Contoh: 102938" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">NIK Kepala Keluarga *</label>
                    <input type="text" name="nik" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kepala Keluarga *</label>
                    <input type="text" name="head_of_family" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Kelamin *</label>
                    <select name="gender" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">RT</label>
                        <input type="text" name="rt" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">RW</label>
                        <input type="text" name="rw" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">No. Telepon / WA</label>
                    <input type="text" name="phone" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="2" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition">
                        Simpan Data KK &amp; Warga
                    </button>
                </div>
            </form>
        </section>

        {{-- 2. Input Pembayaran Iuran --}}
        <section id="form-bayar" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">2. Catat Pembayaran Iuran</h2>
            <p class="text-xs text-slate-500 mt-1 mb-6">Nomor pembayaran dibuat otomatis oleh sistem.</p>

            <form action="{{ route('input.payment') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Nomor Serikat Kematian (Angka) *</label>
                    <input id="payment_union_code" type="text" name="union_code" inputmode="numeric" pattern="[0-9]+" required placeholder="Contoh: 102938" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kartu Keluarga *</label>
                    <select id="payment_household_id" name="household_id" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="" data-union-code="">-- Pilih Kepala Keluarga --</option>
                        @foreach ($households as $hh)
                            <option value="{{ $hh->id }}" data-union-code="{{ $hh->union_code ?? '' }}">{{ $hh->head_of_family }} ({{ $hh->kk_number }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Untuk Santunan (Almarhum/ah)</label>
                    <select name="death_report_id" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="">-- Iuran Umum / Pilih Almarhum --</option>
                        @foreach ($deathReports as $dr)
                            <option value="{{ $dr->id }}">{{ $dr->member?->name ?? 'Warga' }} ({{ optional($dr->death_date)->format('d M Y') }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Bayar *</label>
                    <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nominal (Rp) *</label>
                    <input type="number" name="amount" min="1000" step="500" required placeholder="50000" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Metode Pembayaran *</label>
                    <select name="method" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Catatan</label>
                    <input type="text" name="notes" placeholder="Contoh: Iuran bulan ini" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition">
                        Kirim Pembayaran
                    </button>
                </div>
            </form>
        </section>

        {{-- 3. Laporan Kematian --}}
        <section id="form-kematian" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">3. Laporan Kematian Warga</h2>
            <p class="text-xs text-slate-500 mt-1 mb-6">Laporkan berita duka agar pengurus segera memproses santunan.</p>

            <form action="{{ route('input.death') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Warga *</label>
                    <select name="member_id" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="">-- Pilih Warga --</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->nik }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Meninggal *</label>
                    <input type="date" name="death_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tempat Meninggal</label>
                    <input type="text" name="place_of_death" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pelapor *</label>
                    <input type="text" name="reporter_name" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Tambahan</label>
                    <textarea name="notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition">
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </section>

        {{-- 4. Buat Pengumuman --}}
        <section id="form-pengumuman" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">4. Terbitkan Pengumuman</h2>
            <p class="text-xs text-slate-500 mt-1 mb-6">Pengumuman akan langsung tampil di halaman Beranda.</p>

            <form action="{{ route('input.announcement') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Judul Pengumuman *</label>
                    <input type="text" name="title" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
                    <select name="category" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="umum">Umum</option>
                        <option value="iuran">Iuran</option>
                        <option value="kegiatan">Kegiatan</option>
                        <option value="duka">Berita Duka</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Isi Pengumuman *</label>
                    <textarea name="content" rows="3" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition">
                        Terbitkan Pengumuman
                    </button>
                </div>
            </form>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-slate-400 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <span>&copy; {{ date('Y') }} SIMASKA.</span>
            <a href="{{ route('home') }}" class="text-amber-400 hover:text-amber-300 font-semibold">Kembali ke Beranda</a>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const householdSelect = document.getElementById('payment_household_id');
            const unionCodeInput = document.getElementById('payment_union_code');

            if (!householdSelect || !unionCodeInput) return;

            householdSelect.addEventListener('change', function () {
                const selectedOption = householdSelect.options[householdSelect.selectedIndex];
                const code = selectedOption ? selectedOption.getAttribute('data-union-code') : '';
                if (code) {
                    unionCodeInput.value = code;
                }
            });

            unionCodeInput.addEventListener('input', function () {
                const typed = unionCodeInput.value.trim();
                if (!typed) return;

                for (const option of householdSelect.options) {
                    if (option.getAttribute('data-union-code') === typed) {
                        householdSelect.value = option.value;
                        return;
                    }
                }
            });
        });
    </script>
</body>
</html>
