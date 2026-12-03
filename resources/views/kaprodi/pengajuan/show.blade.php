@php
    $status = strtolower(trim((string) $detail->status));

    $isMenungguPenunjukan = $status === 'menunggu';

    $isSedangDireview = in_array($status, [
        'menunggu review dospem',
        'acc dospem',
        'revisi',
    ], true);

    $isSiapDisahkan = $status === 'acc dosen';
    $isAccFinal = $status === 'acc final';
    $isDitolak = $status === 'ditolak';

    $flowSteps = [
        [
            'title' => 'Mahasiswa mengajukan',
            'description' => 'Judul dan proposal telah diterima.',
            'complete' => true,
            'active' => false,
        ],
        [
            'title' => 'Kaprodi menunjuk dosen',
            'description' => $detail->dospem_1_id && $detail->dospem_2_id
                ? 'Dua dosen pembimbing telah ditunjuk.'
                : 'Menunggu penunjukan dua dosen pembimbing.',
            'complete' => $detail->dospem_1_id !== null
                && $detail->dospem_2_id !== null,
            'active' => $isMenungguPenunjukan,
        ],
        [
            'title' => 'Review dosen pembimbing',
            'description' => match ($status) {
                'menunggu review dospem' => 'Menunggu hasil review kedua dosen.',
                'acc dospem' => 'Salah satu dosen telah memberikan ACC.',
                'revisi' => 'Menunggu perbaikan dari mahasiswa.',
                'ditolak' => 'Pengajuan ditolak oleh dosen pembimbing.',
                'acc dosen', 'acc final' => 'Kedua dosen telah memberikan ACC.',
                default => 'Dimulai setelah dosen ditunjuk.',
            },
            'complete' => in_array($status, [
                'acc dosen',
                'acc final',
                'ditolak',
            ], true),
            'active' => in_array($status, [
                'menunggu review dospem',
                'acc dospem',
                'revisi',
            ], true),
        ],
        [
            'title' => 'Pengesahan Kaprodi',
            'description' => match ($status) {
                'acc final' => 'Judul telah disahkan dan nomor SK tersedia.',
                'acc dosen' => 'Menunggu pengesahan akhir dari Kaprodi.',
                'ditolak' => 'Tidak dilanjutkan karena pengajuan ditolak.',
                default => 'Menunggu persetujuan kedua dosen.',
            },
            'complete' => $isAccFinal,
            'active' => $isSiapDisahkan,
        ],
    ];

    $statusClass = match ($status) {
        'acc final', 'acc dosen' => 'bg-emerald-50 text-emerald-700',
        'acc dospem' => 'bg-sky-50 text-sky-700',
        'menunggu review dospem' => 'bg-indigo-50 text-indigo-700',
        'revisi' => 'bg-orange-50 text-orange-700',
        'ditolak' => 'bg-rose-50 text-rose-700',
        default => 'bg-amber-50 text-amber-700',
    };

    $statusDot = match ($status) {
        'acc final', 'acc dosen' => 'bg-emerald-500',
        'acc dospem' => 'bg-sky-500',
        'menunggu review dospem' => 'bg-indigo-500',
        'revisi' => 'bg-orange-500',
        'ditolak' => 'bg-rose-500',
        default => 'bg-amber-500',
    };

    $fileBasename = $detail->file_proposal
        ? basename($detail->file_proposal)
        : null;

    $displayFilename = $fileBasename
        ? \Illuminate\Support\Str::after($fileBasename, '_')
        : null;

    $cleanFilename = $displayFilename ?: $fileBasename;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengajuan - SISTA</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body class="min-h-screen bg-[#E8F5FF] text-slate-800">

<div class="page-layout min-h-screen md:flex">

    <x-sidebar-kaprodi />

    <main class="main-content min-w-0 flex-1">

        <x-topbar-kaprodi>
            <span>Ketua Program Studi</span>
            <span class="text-slate-300">›</span>
            <a href="{{ route('kaprodi.pengajuan.index') }}"
               class="hover:text-sky-700">
                Pengajuan Masuk
            </a>
            <span class="text-slate-300">›</span>
            <span class="font-medium text-slate-700">
                Detail Pengajuan
            </span>
        </x-topbar-kaprodi>

        <div class="mx-auto max-w-6xl space-y-4 p-4 md:p-5">

            <!-- HEADER -->
            <header>
                <h1 class="text-xl font-bold tracking-tight text-slate-800">
                    Detail Pengajuan
                </h1>
                <p class="mt-1 text-xs text-slate-500">
                    Tinjau pengajuan mahasiswa, tentukan dua dosen pembimbing,
                    dan lakukan pengesahan setelah keduanya memberikan ACC.
                </p>
            </header>

            <!-- NOTIFIKASI -->
            @if (session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- ALUR PENGAJUAN -->
            <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <h2 class="mb-3 text-xs font-bold text-slate-800">
                    Alur Pengajuan
                </h2>

                <ol class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($flowSteps as $index => $step)
                        @php
                            $stepTone = $step['complete']
                                ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                                : ($step['active']
                                    ? 'border-sky-200 bg-sky-50 text-sky-700'
                                    : 'border-slate-200 bg-slate-50 text-slate-500');

                            $stepMarker = $step['complete']
                                ? 'bg-emerald-600 text-white'
                                : ($step['active']
                                    ? 'bg-sky-600 text-white'
                                    : 'bg-slate-200 text-slate-500');
                        @endphp

                        <li class="rounded-lg border p-3 {{ $stepTone }}">
                            <div class="flex items-start gap-2.5">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[10px] font-bold {{ $stepMarker }}">
                                    {{ $index + 1 }}
                                </span>

                                <div>
                                    <p class="text-[11px] font-bold">
                                        {{ $step['title'] }}
                                    </p>
                                    <p class="mt-1 text-[10px] leading-relaxed opacity-80">
                                        {{ $step['description'] }}
                                    </p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>

            <!-- INFORMASI PENGAJUAN -->
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

                <!-- KOLOM UTAMA -->
                <div class="space-y-4 lg:col-span-2">

                    <!-- IDENTITAS DAN JUDUL -->
                    <section class="rounded-xl border border-sky-100 bg-white p-4 shadow-sm">

                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
                            <div>
                                <p class="mb-1 text-[10px] font-semibold uppercase tracking-wide text-slate-400">
                                    Status Saat Ini
                                </p>

                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[10px] font-semibold {{ $statusClass }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>
                                    {{ $detail->status }}
                                </span>
                            </div>

                            <div class="text-right">
                                <p class="mb-1 text-[10px] font-semibold uppercase tracking-wide text-slate-400">
                                    Tanggal Kirim
                                </p>
                                <p class="text-xs font-medium text-slate-700">
                                    {{ \Illuminate\Support\Carbon::parse($detail->created_at)->format('d M Y, H:i') }}
                                </p>
                            </div>
                        </div>

                        <!-- IDENTITAS MAHASISWA -->
                        <div class="mb-4 grid grid-cols-1 gap-3 border-b border-slate-100 pb-3 sm:grid-cols-2">
                            <div>
                                <h3 class="mb-1 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                    Mahasiswa
                                </h3>
                                <p class="text-xs font-semibold text-slate-800">
                                    {{ $detail->nama_mahasiswa }}
                                </p>
                            </div>

                            <div>
                                <h3 class="mb-1 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                    NPM
                                </h3>
                                <p class="text-xs font-semibold text-slate-800">
                                    {{ $detail->npm }}
                                </p>
                            </div>
                        </div>

                        <!-- JUDUL SKRIPSI -->
                        <div class="mb-4">
                            <h3 class="mb-1.5 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                Judul Skripsi
                            </h3>
                            <p class="text-sm font-semibold leading-relaxed text-slate-800">
                                {{ $detail->judul }}
                            </p>
                        </div>

                        <!-- ABSTRAK -->
                        <div>
                            <h3 class="mb-1.5 text-[10px] font-bold uppercase tracking-wide text-slate-400">
                                Abstrak / Latar Belakang
                            </h3>
                            <div class="whitespace-pre-line rounded-lg border border-slate-100 bg-slate-50 px-3.5 py-3 text-xs leading-relaxed text-slate-600">
                                {{ $detail->abstrak ?: 'Abstrak belum tersedia.' }}
                            </div>
                        </div>
                    </section>

                    <!-- HASIL REVIEW DOSEN -->
                    <section class="rounded-xl border border-sky-100 bg-white p-4 shadow-sm">

                        <div class="mb-3 flex items-center justify-between gap-2 border-b border-slate-100 pb-2">
                            <h2 class="text-sm font-bold text-slate-800">
                                Hasil Review Dosen
                            </h2>

                            <span class="rounded-full bg-sky-50 px-2.5 py-1 text-[10px] font-semibold text-sky-700">
                                {{ $catatanRevisi->count() }} review
                            </span>
                        </div>

                        @if ($catatanRevisi->isNotEmpty())
                            <div class="space-y-3">
                                @foreach ($catatanRevisi as $review)
                                    @php
                                        $reviewTone = match (strtolower($review->status)) {
                                            'acc' => 'bg-emerald-50 text-emerald-700',
                                            'revisi' => 'bg-amber-50 text-amber-700',
                                            'ditolak' => 'bg-rose-50 text-rose-700',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                    @endphp

                                    <article class="rounded-lg border border-slate-100 bg-slate-50 p-3">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div>
                                                <p class="text-xs font-semibold text-slate-800">
                                                    {{ $review->nama_dosen }}
                                                </p>
                                                <p class="mt-0.5 text-[10px] text-slate-400">
                                                    {{ \Illuminate\Support\Carbon::parse($review->created_at)->format('d M Y, H:i') }}
                                                </p>
                                            </div>

                                            <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $reviewTone }}">
                                                {{ $review->status }}
                                            </span>
                                        </div>

                                        <p class="mt-3 whitespace-pre-line break-words text-xs leading-relaxed text-slate-600">
                                            {{ $review->catatan ?: 'Tidak ada catatan tambahan.' }}
                                        </p>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="rounded-lg bg-slate-50 px-4 py-5 text-center text-xs text-slate-500">
                                Belum ada hasil review dari Dosen Pembimbing.
                            </p>
                        @endif
                    </section>

                </div>

                <!-- KOLOM SAMPING -->
                <div class="space-y-4">

                    <!-- DOSEN PILIHAN DAN PEMBIMBING -->
                    <section class="rounded-xl border border-sky-100 bg-white p-4 shadow-sm">

                        <h3 class="mb-3 border-b border-slate-100 pb-2 text-xs font-bold text-slate-800">
                            Dosen Pembimbing
                        </h3>

                        <div class="space-y-3">

                            <div>
                                <p class="mb-1 text-[10px] text-slate-400">
                                    Dosen Pilihan Mahasiswa
                                </p>
                                <p class="text-xs font-semibold text-slate-700">
                                    {{ $detail->nama_dosen_pilihan ?? '-' }}
                                </p>
                            </div>

                            <div class="border-t border-slate-100 pt-3">
                                <p class="mb-1 text-[10px] text-slate-400">
                                    Dosen Pembimbing 1
                                </p>
                                <p class="text-xs font-semibold text-slate-700">
                                    {{ $detail->nama_dospem_1 ?? 'Belum ditunjuk' }}
                                </p>
                            </div>

                            <div class="border-t border-slate-100 pt-3">
                                <p class="mb-1 text-[10px] text-slate-400">
                                    Dosen Pembimbing 2
                                </p>
                                <p class="text-xs font-semibold text-slate-700">
                                    {{ $detail->nama_dospem_2 ?? 'Belum ditunjuk' }}
                                </p>
                            </div>

                        </div>
                    </section>

                    <!-- BERKAS PROPOSAL -->
                    <section class="rounded-xl border border-sky-100 bg-white p-4 shadow-sm">

                        <h3 class="mb-3 border-b border-slate-100 pb-2 text-xs font-bold text-slate-800">
                            Berkas Proposal
                        </h3>

                        @if ($detail->file_proposal)
                            <div class="mb-3 flex min-w-0 items-center gap-2 rounded-lg bg-slate-50 p-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-[10px] font-bold text-rose-500">
                                    PDF
                                </div>

                                <p class="truncate text-xs font-medium text-slate-600"
                                   title="{{ $fileBasename }}">
                                    {{ $cleanFilename }}
                                </p>
                            </div>

                            <a href="{{ asset('storage/' . $detail->file_proposal) }}"
                               target="_blank"
                               rel="noopener"
                               class="flex w-full items-center justify-center gap-2 rounded-lg border border-sky-200 bg-white px-3 py-2.5 text-xs font-semibold text-sky-600 shadow-sm transition hover:bg-sky-50 hover:text-sky-700">

                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                     stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542-7-4.477 0-8.268-2.943-9.542-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                                Buka File PDF
                            </a>
                        @else
                            <div class="rounded-lg bg-slate-50 px-3 py-4 text-center">
                                <p class="text-xs text-slate-400">
                                    Berkas proposal belum tersedia.
                                </p>
                            </div>
                        @endif

                    </section>

                    <!-- PROSES KAPRODI -->
                    <section class="rounded-xl border border-sky-100 bg-white p-4 shadow-sm">

                        <!-- PENUNJUKAN DUA DOSPEM -->
                        @if ($isMenungguPenunjukan)

                            <h3 class="mb-3 border-b border-slate-100 pb-2 text-xs font-bold text-slate-800">
                                Penunjukan Dosen Pembimbing
                            </h3>

                            <p class="mb-3 text-xs leading-relaxed text-slate-500">
                                Pilih dua dosen pembimbing untuk memeriksa pengajuan judul mahasiswa.
                                Kaprodi dapat mempertimbangkan dosen pilihan mahasiswa atau memilih dosen lainnya.
                            </p>

                            <form id="formTunjukDospem"
                                  action="{{ route('kaprodi.pengajuan.tunjuk-dospem', $detail->id) }}"
                                  method="POST">
                                @csrf

                                <label for="dospem_1_id"
                                       class="mb-2 block text-xs font-semibold text-slate-600">
                                    Dosen Pembimbing 1
                                </label>

                                <select id="dospem_1_id"
                                        name="dospem_1_id"
                                        required
                                        class="mb-3 w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-700 focus:border-sky-400 focus:ring-sky-400">

                                    <option value="">Pilih dosen pembimbing 1</option>

                                    @foreach ($daftarDosen as $dosen)
                                        <option value="{{ $dosen->id }}"
                                            @selected(old('dospem_1_id') == $dosen->id)>
                                            {{ $dosen->name }}
                                            @if ($dosen->id == ($detail->dosen_pilihan_id ?? null))
                                                (Pilihan Mahasiswa)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>

                                <label for="dospem_2_id"
                                       class="mb-2 block text-xs font-semibold text-slate-600">
                                    Dosen Pembimbing 2
                                </label>

                                <select id="dospem_2_id"
                                        name="dospem_2_id"
                                        required
                                        class="mb-3 w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-700 focus:border-sky-400 focus:ring-sky-400">

                                    <option value="">Pilih dosen pembimbing 2</option>

                                    @foreach ($daftarDosen as $dosen)
                                        <option value="{{ $dosen->id }}"
                                            @selected(old('dospem_2_id') == $dosen->id)>
                                            {{ $dosen->name }}
                                            @if ($dosen->id == ($detail->dosen_pilihan_id ?? null))
                                                (Pilihan Mahasiswa)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>

                                <p id="pesanDosenSama"
                                   class="mb-3 hidden text-[11px] text-red-600">
                                    Dosen Pembimbing 1 dan 2 tidak boleh sama.
                                </p>

                                <button type="button"
                                        onclick="bukaModalTunjuk()"
                                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-sky-600 px-3 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-sky-700">
                                    Tunjuk Dosen Pembimbing
                                </button>
                            </form>

                        <!-- REVIEW DOSEN -->
                        @elseif ($isSedangDireview)

                            <h3 class="mb-3 border-b border-slate-100 pb-2 text-xs font-bold text-slate-800">
                                Review Dosen Pembimbing
                            </h3>

                            <div class="rounded-lg border border-sky-200 bg-sky-50 p-3">
                                <p class="text-xs font-semibold text-sky-800">
                                    {{ $status === 'acc dospem'
                                        ? 'Salah Satu Dosen Telah ACC'
                                        : ($status === 'revisi'
                                            ? 'Menunggu Revisi Mahasiswa'
                                            : 'Menunggu Review Dosen') }}
                                </p>

                                <p class="mt-2 text-[11px] leading-relaxed text-sky-700">
                                    @if ($status === 'acc dospem')
                                        Salah satu dosen pembimbing telah memberikan ACC.
                                        Pengajuan masih menunggu keputusan dosen pembimbing lainnya.
                                    @elseif ($status === 'revisi')
                                        Pengajuan memerlukan perbaikan dari mahasiswa
                                        sebelum proses review dapat dilanjutkan.
                                    @else
                                        Kedua dosen pembimbing telah ditunjuk.
                                        Pengajuan sedang menunggu keputusan review dari dosen pembimbing.
                                    @endif
                                </p>
                            </div>

                        <!-- PENGESAHAN -->
                        @elseif ($isSiapDisahkan)

                            <h3 class="mb-3 border-b border-slate-100 pb-2 text-xs font-bold text-slate-800">
                                Pengesahan Judul
                            </h3>

                            <div class="mb-3 rounded-lg border border-emerald-200 bg-emerald-50 p-3">
                                <p class="text-xs font-semibold text-emerald-800">
                                    Kedua Dosen Pembimbing Telah ACC
                                </p>

                                <p class="mt-1 text-[11px] leading-relaxed text-emerald-700">
                                    Pengajuan telah mendapatkan persetujuan dari kedua dosen pembimbing
                                    dan dapat diproses untuk pengesahan akhir.
                                </p>
                            </div>

                            <form id="formSahkanJudul"
                                  action="{{ route('kaprodi.pengajuan.sahkan', $detail->id) }}"
                                  method="POST">
                                @csrf

                                <button type="button"
                                        onclick="document.getElementById('modalSahkanJudul').showModal()"
                                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-sky-600 px-3 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-sky-700">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                         stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M5 13l4 4L19 7"/>
                                    </svg>

                                    Sahkan Judul
                                </button>
                            </form>

                        <!-- SUDAH DISAHKAN -->
                        @elseif ($isAccFinal)

                            <h3 class="mb-3 border-b border-slate-100 pb-2 text-xs font-bold text-slate-800">
                                Pengesahan Judul
                            </h3>

                            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-xs text-emerald-800">
                                <p class="font-bold">
                                    Judul Telah Disahkan
                                </p>

                                <p class="mt-1 text-[11px] text-emerald-700">
                                    Nomor SK:
                                    <span class="font-semibold">
                                        {{ $detail->nomor_sk ?? '-' }}
                                    </span>
                                </p>

                                @if ($detail->tanggal_disetujui)
                                    <p class="mt-1 text-[11px] text-emerald-700">
                                        Tanggal Pengesahan:
                                        {{ \Illuminate\Support\Carbon::parse($detail->tanggal_disetujui)->format('d M Y') }}
                                    </p>
                                @endif
                            </div>

                        <!-- DITOLAK -->
                        @elseif ($isDitolak)

                            <h3 class="mb-3 border-b border-slate-100 pb-2 text-xs font-bold text-slate-800">
                                Status Pengajuan
                            </h3>

                            <div class="rounded-lg border border-rose-200 bg-rose-50 p-3">
                                <p class="text-xs font-semibold text-rose-800">
                                    Pengajuan Ditolak
                                </p>
                                <p class="mt-1 text-[11px] leading-relaxed text-rose-700">
                                    Pengajuan ini tidak dapat dilanjutkan karena mendapatkan keputusan penolakan dari dosen pembimbing.
                                </p>
                            </div>

                        @else

                            <h3 class="mb-3 border-b border-slate-100 pb-2 text-xs font-bold text-slate-800">
                                Status Pengajuan
                            </h3>

                            <div class="rounded-lg bg-slate-50 px-3 py-4 text-center">
                                <p class="text-xs leading-relaxed text-slate-500">
                                    Pengajuan ini belum dapat diproses untuk pengesahan.
                                    Silakan periksa status dan catatan review dosen.
                                </p>
                            </div>

                        @endif

                    </section>

                </div>
            </div>
        </div>
    </main>
</div>

<!-- MODAL KONFIRMASI PENUNJUKAN -->
<dialog id="modalTunjukDospem"
        aria-labelledby="judulModalTunjuk"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-slate-900/50">

    <div class="p-6 text-center">

        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-sky-100 text-sky-600">
            <svg class="h-7 w-7" fill="none" stroke="currentColor"
                 stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM19 8v6m-3-3h6"/>
            </svg>
        </div>

        <h2 id="judulModalTunjuk"
            class="text-lg font-bold text-slate-900">
            Konfirmasi Penunjukan Dosen
        </h2>

        <p class="mt-3 text-sm leading-6 text-slate-500">
            Apakah Anda yakin ingin menunjuk:
        </p>

        <div class="mt-3 rounded-lg bg-sky-50 p-3 text-left">
            <p class="text-[10px] font-semibold uppercase text-slate-400">
                Dosen Pembimbing 1
            </p>
            <p id="namaDospem1Modal" class="text-sm font-bold text-sky-700"></p>

            <p class="mb-1 mt-3 text-[10px] font-semibold uppercase text-slate-400">
                Dosen Pembimbing 2
            </p>
            <p id="namaDospem2Modal" class="text-sm font-bold text-sky-700"></p>
        </div>

        <p class="mt-3 text-xs leading-relaxed text-slate-500">
            Penunjukan ini akan diteruskan kepada kedua dosen untuk proses review.
        </p>

        <div class="mt-6 flex gap-3">
            <button type="button"
                    onclick="document.getElementById('modalTunjukDospem').close()"
                    class="flex-1 rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Batal
            </button>

            <button type="button"
                    onclick="konfirmasiTunjuk()"
                    class="flex-1 rounded-lg bg-sky-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
                Ya, Tunjuk
            </button>
        </div>
    </div>
</dialog>

<!-- MODAL KONFIRMASI PENGESAHAN -->
<dialog id="modalSahkanJudul"
        aria-labelledby="judulModalSahkan"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border-0 bg-white p-0 shadow-2xl backdrop:bg-slate-900/50">

    <div class="p-6 text-center">

        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
            <svg class="h-7 w-7" fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round"
                 stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M9 12l2 2 4-4"/>
                <circle cx="12" cy="12" r="9"/>
            </svg>
        </div>

        <h2 id="judulModalSahkan"
            class="text-lg font-bold text-slate-900">
            Konfirmasi Pengesahan Judul
        </h2>

        <p class="mt-3 text-sm leading-6 text-slate-500">
            Apakah Anda yakin ingin mengesahkan judul skripsi
            <span class="font-bold text-sky-700">
                {{ $detail->nama_mahasiswa }}
            </span>
            dan menerbitkan nomor SK?
        </p>

        <div class="mt-6 flex gap-3">
            <button type="button"
                    onclick="document.getElementById('modalSahkanJudul').close()"
                    class="flex-1 rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Batal
            </button>

            <button type="button"
                    onclick="konfirmasiSahkan(this)"
                    class="flex-1 rounded-lg bg-sky-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
                Ya, Sahkan Judul
            </button>
        </div>
    </div>
</dialog>

<script>
    function bukaModalTunjuk() {
        const form = document.getElementById('formTunjukDospem');
        const dospem1 = document.getElementById('dospem_1_id');
        const dospem2 = document.getElementById('dospem_2_id');
        const pesan = document.getElementById('pesanDosenSama');

        if (!form.reportValidity()) {
            return;
        }

        if (dospem1.value === dospem2.value) {
            pesan.classList.remove('hidden');
            return;
        }

        pesan.classList.add('hidden');

        document.getElementById('namaDospem1Modal').textContent =
            dospem1.options[dospem1.selectedIndex].text.trim();

        document.getElementById('namaDospem2Modal').textContent =
            dospem2.options[dospem2.selectedIndex].text.trim();

        document.getElementById('modalTunjukDospem').showModal();
    }

    function konfirmasiTunjuk() {
        const form = document.getElementById('formTunjukDospem');

        if (!form || !form.reportValidity()) {
            return;
        }

        const dospem1 = document.getElementById('dospem_1_id').value;
        const dospem2 = document.getElementById('dospem_2_id').value;

        if (dospem1 === dospem2) {
            document.getElementById('pesanDosenSama').classList.remove('hidden');
            document.getElementById('modalTunjukDospem').close();
            return;
        }

        document.getElementById('modalTunjukDospem').close();
        form.requestSubmit();
    }

    function konfirmasiSahkan(button) {
        const form = document.getElementById('formSahkanJudul');

        if (!form) return;

        button.disabled = true;
        button.textContent = 'Memproses...';

        document.getElementById('modalSahkanJudul').close();
        form.requestSubmit();
    }
</script>

</body>
</html>
