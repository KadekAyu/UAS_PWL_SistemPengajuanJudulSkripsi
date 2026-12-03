<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Masuk - SISTA</title>

    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body class="min-h-screen bg-[#E8F5FF] text-slate-800">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <x-sidebar-kaprodi />

    <!-- KONTEN UTAMA -->
    <main class="min-w-0 flex-1">

        <!-- TOPBAR -->
        <x-topbar-kaprodi />

        <div class="p-4 md:p-6">

            <!-- NOTIFIKASI -->
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- JUDUL HALAMAN -->
            <header class="mb-5">
                <p class="text-[10px] font-bold uppercase tracking-widest text-sky-700">
                    Ketua Program Studi
                </p>

                <h1 class="mt-1 text-2xl font-bold text-sky-900">
                    Pengajuan Masuk
                </h1>

                <p class="mt-1 text-xs text-slate-500">
                    Periksa pengajuan mahasiswa dan tetapkan dosen pembimbing.
                </p>
            </header>

            <!-- DAFTAR PENGAJUAN -->
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white">

                <div class="flex items-center justify-between gap-3 px-4 py-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">
                            Daftar Pengajuan
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Pengajuan yang menunggu penetapan dosen pembimbing.
                        </p>
                    </div>

                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                        {{ $pengajuanMasuk->count() }} Pengajuan
                    </span>
                </div>

                <div class="border-t border-slate-100">

                    @if ($pengajuanMasuk->isEmpty())

                        <div class="py-10 text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100">
                                <i data-lucide="inbox" class="h-6 w-6 text-slate-400"></i>
                            </div>

                            <h3 class="mt-3 text-sm font-semibold text-slate-700">
                                Belum Ada Pengajuan
                            </h3>

                            <p class="mt-1 text-xs text-slate-500">
                                Pengajuan mahasiswa akan ditampilkan di sini.
                            </p>
                        </div>

                    @else

                        <div class="divide-y divide-slate-100">

                            @foreach ($pengajuanMasuk as $pengajuan)

                                <details class="group">

                                    <!-- RINGKASAN PENGAJUAN -->
                                    <summary class="grid cursor-pointer list-none gap-3 px-4 py-4 hover:bg-sky-50/50 md:grid-cols-[minmax(150px,1fr)_minmax(280px,2fr)_150px_90px] md:items-center [&::-webkit-details-marker]:hidden">

                                        <div>
                                            <p class="text-sm font-semibold text-slate-800">
                                                {{ $pengajuan->nama_mahasiswa }}
                                            </p>

                                            <p class="mt-1 text-[11px] text-slate-400">
                                                {{ $pengajuan->npm }}
                                            </p>
                                        </div>

                                        <p class="text-sm leading-5 text-slate-700"
                                           title="{{ $pengajuan->judul }}">
                                            {{ $pengajuan->judul }}
                                        </p>

                                        <span class="w-fit rounded-full bg-amber-50 px-3 py-1 text-[10px] font-semibold text-amber-700">
                                            {{ $pengajuan->status }}
                                        </span>

                                        <span class="inline-flex w-fit items-center gap-1.5 rounded-lg bg-sky-100 px-3 py-2 text-xs font-semibold text-sky-700 group-open:bg-slate-600 group-open:text-white">

                                            <i data-lucide="eye" class="h-4 w-4"></i>

                                            <span class="group-open:hidden">
                                                Tinjau
                                            </span>

                                            <span class="hidden group-open:inline">
                                                Tutup
                                            </span>
                                        </span>

                                    </summary>

                                    <!-- DETAIL PENGAJUAN -->
                                    <div class="border-t border-slate-100 bg-slate-50/70 p-4">

                                        <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_280px]">

                                            <!-- INFORMASI MAHASISWA -->
                                            <div class="rounded-lg border border-slate-200 bg-white p-4">

                                                <div class="flex flex-wrap items-center justify-between gap-2">

                                                    <p class="text-[10px] font-bold uppercase tracking-widest text-sky-600">
                                                        Detail Pengajuan
                                                    </p>

                                                    <p class="text-[11px] text-slate-400">
                                                        Diajukan
                                                        {{ \Illuminate\Support\Carbon::parse($pengajuan->created_at)->format('d M Y') }}
                                                    </p>

                                                </div>

                                                <h3 class="mt-2 text-sm font-bold leading-6 text-slate-900">
                                                    {{ $pengajuan->judul }}
                                                </h3>

                                                <p class="mt-2 text-xs leading-6 text-slate-600">
                                                    {{ $pengajuan->abstrak ?: 'Abstrak belum tersedia.' }}
                                                </p>

                                                <!-- DOSEN PILIHAN MAHASISWA -->
                                                <div class="mt-4 rounded-lg border border-sky-100 bg-sky-50/60 p-3">

                                                    <p class="text-[10px] font-bold uppercase tracking-wider text-sky-700">
                                                        Preferensi Dosen Mahasiswa
                                                    </p>

                                                    <p class="mt-1 text-xs font-semibold text-slate-700">
                                                        {{ $pengajuan->nama_dosen_pilihan ?: 'Tidak memilih dosen' }}
                                                    </p>

                                                    <p class="mt-1 text-[10px] leading-4 text-slate-500">
                                                        Pilihan ini hanya sebagai referensi dan bukan penetapan dosen pembimbing.
                                                    </p>

                                                </div>

                                                <!-- DOSEN YANG SUDAH DITETAPKAN -->
                                                @if ($pengajuan->dospem_1_id || $pengajuan->dospem_2_id)

                                                    <div class="mt-4 grid gap-2 sm:grid-cols-2">

                                                        <div class="rounded-lg bg-slate-50 px-3 py-2.5">

                                                            <p class="text-[10px] text-slate-400">
                                                                Pembimbing 1
                                                            </p>

                                                            <p class="mt-1 text-xs font-semibold text-slate-700">
                                                                {{ $pengajuan->nama_dospem_1 ?? '-' }}
                                                            </p>

                                                        </div>

                                                        <div class="rounded-lg bg-slate-50 px-3 py-2.5">

                                                            <p class="text-[10px] text-slate-400">
                                                                Pembimbing 2
                                                            </p>

                                                            <p class="mt-1 text-xs font-semibold text-slate-700">
                                                                {{ $pengajuan->nama_dospem_2 ?? '-' }}
                                                            </p>

                                                        </div>

                                                    </div>

                                                @endif

                                                <!-- FILE PROPOSAL -->
                                                @if ($pengajuan->file_proposal)

                                                    <a href="{{ \Illuminate\Support\Facades\Storage::url($pengajuan->file_proposal) }}"
                                                       target="_blank"
                                                       rel="noopener"
                                                       class="mt-4 inline-flex items-center gap-2 rounded-lg border border-sky-200 px-3 py-2 text-xs font-semibold text-sky-700 transition hover:bg-sky-50">

                                                        <i data-lucide="file-text" class="h-4 w-4"></i>

                                                        Lihat Proposal PDF

                                                    </a>

                                                @endif

                                            </div>

                                            <!-- FORM PENETAPAN DOSEN -->
                                            <div>

                                                @if ($pengajuan->status === 'menunggu')

                                                    <form action="{{ route('kaprodi.pengajuan.tunjuk-dospem', $pengajuan->id) }}"
                                                          method="POST"
                                                          class="h-fit rounded-lg border border-slate-200 bg-white p-4">

                                                        @csrf

                                                        <p class="flex items-center gap-2 text-sm font-bold text-slate-900">

                                                            <i data-lucide="users" class="h-4 w-4 text-sky-600"></i>

                                                            Penetapan Pembimbing

                                                        </p>

                                                        <p class="mt-1 text-[11px] leading-5 text-slate-500">
                                                            Tentukan dua dosen pembimbing untuk mahasiswa.
                                                        </p>

                                                        <!-- PEMBIMBING 1 -->
                                                        <label class="mt-4 block text-xs font-semibold text-slate-600">

                                                            Dosen Pembimbing 1

                                                            <select name="dospem_1_id"
                                                                    required
                                                                    class="mt-2 w-full rounded-lg border-slate-200 text-xs text-slate-700 focus:border-sky-400 focus:ring-sky-400">

                                                                <option value="">
                                                                    Pilih Pembimbing 1
                                                                </option>

                                                                @foreach ($daftarDosen as $dosen)

                                                                    <option value="{{ $dosen->id }}"
                                                                        {{ old('dospem_1_id') == $dosen->id ? 'selected' : '' }}>

                                                                        {{ $dosen->name }}

                                                                    </option>

                                                                @endforeach

                                                            </select>

                                                        </label>

                                                        <!-- PEMBIMBING 2 -->
                                                        <label class="mt-4 block text-xs font-semibold text-slate-600">

                                                            Dosen Pembimbing 2

                                                            <select name="dospem_2_id"
                                                                    required
                                                                    class="mt-2 w-full rounded-lg border-slate-200 text-xs text-slate-700 focus:border-sky-400 focus:ring-sky-400">

                                                                <option value="">
                                                                    Pilih Pembimbing 2
                                                                </option>

                                                                @foreach ($daftarDosen as $dosen)

                                                                    <option value="{{ $dosen->id }}"
                                                                        {{ old('dospem_2_id') == $dosen->id ? 'selected' : '' }}>

                                                                        {{ $dosen->name }}

                                                                    </option>

                                                                @endforeach

                                                            </select>

                                                        </label>

                                                        <!-- TOMBOL SIMPAN -->
                                                        <button type="submit"
                                                                onclick="return confirm('Tetapkan kedua dosen pembimbing dan teruskan pengajuan untuk proses review?')"
                                                                class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-sky-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-sky-700">

                                                            <i data-lucide="check" class="h-4 w-4"></i>

                                                            Tetapkan Pembimbing

                                                        </button>

                                                    </form>

                                                @else

                                                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4">

                                                        <p class="flex items-center gap-2 text-sm font-bold text-emerald-800">

                                                            <i data-lucide="check-circle" class="h-4 w-4"></i>

                                                            Dosen Telah Ditetapkan

                                                        </p>

                                                        <p class="mt-2 text-xs leading-5 text-emerald-700">
                                                            Pengajuan sudah diteruskan ke proses review dosen pembimbing.
                                                        </p>

                                                    </div>

                                                @endif

                                            </div>

                                        </div>

                                    </div>

                                </details>

                            @endforeach

                        </div>

                    @endif

                </div>

            </section>

        </div>

    </main>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>

</body>
</html>