@php
    $user = auth()->user();
    $dosenPilihan = old('dosen_pilihan_id', $pengajuan->dosen_pilihan_id);
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revisi Pengajuan - SISTA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#E8F5FF] text-slate-800">

    <div class="min-h-screen md:flex">

        <x-sidebar-mahasiswa />

        <div class="min-w-0 flex-1 flex flex-col">

            <x-topbar-mahasiswa>
                <span>Mahasiswa</span>
                <span class="text-slate-300">›</span>
                <a href="{{ route('mahasiswa.riwayat') }}" class="hover:underline">
                    Riwayat Pengajuan
                </a>
                <span class="text-slate-300">›</span>
                <span class="font-semibold text-slate-800">
                    Revisi Pengajuan
                </span>
            </x-topbar-mahasiswa>

            <main class="flex-1 p-4 md:p-6 max-w-4xl mx-auto space-y-5 w-full">

                <!-- HEADER -->
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-slate-800">
                        Form Revisi Pengajuan Judul
                    </h1>
                    <p class="mt-1 text-xs text-slate-500">
                        Perbarui informasi judul dan berkas proposal sesuai catatan Dosen Pembimbing.
                    </p>
                </div>

                <!-- SUCCESS MESSAGE -->
                @if (session('success'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- ERROR MESSAGE -->
                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                        <p class="mb-1 font-bold">Pengajuan belum dapat diperbarui:</p>
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- INFORMASI DOSEN PEMBIMBING -->
                <section class="rounded-xl border border-sky-100 bg-white p-4 shadow-sm">

                    <h2 class="mb-3 text-xs font-bold text-slate-800">
                        Tim Pembimbing
                    </h2>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <p class="mb-1 text-[10px] text-slate-400">
                                Pembimbing 1
                            </p>
                            <p class="text-xs font-semibold text-slate-700">
                                {{ $pengajuan->dospem_1_nama ?? 'Belum ditetapkan' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-1 text-[10px] text-slate-400">
                                Pembimbing 2
                            </p>
                            <p class="text-xs font-semibold text-slate-700">
                                {{ $pengajuan->dospem_2_nama ?? 'Belum ditetapkan' }}
                            </p>
                        </div>

                    </div>

                    <p class="mt-3 border-t border-slate-100 pt-3 text-[10px] leading-5 text-slate-400">
                        Dosen pembimbing tetap mengikuti penunjukan Kaprodi dan tidak dapat diubah melalui form revisi ini.
                    </p>

                </section>

                <!-- FORM REVISI -->
                <form
                    action="{{ route('mahasiswa.pengajuan.update', $pengajuan->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-4 rounded-2xl border border-sky-100 bg-white p-5 shadow-sm"
                >

                    @csrf
                    @method('PUT')

                    <!-- JUDUL -->
                    <div>
                        <label for="judul" class="mb-1.5 block text-xs font-bold text-slate-700">
                            Judul Skripsi <span class="text-rose-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="judul"
                            name="judul"
                            value="{{ old('judul', $pengajuan->judul) }}"
                            required
                            placeholder="Masukkan judul skripsi"
                            class="w-full rounded-xl border border-sky-200 px-4 py-2.5 text-xs text-slate-700 outline-none transition focus:border-sky-500 focus:ring-1 focus:ring-sky-500"
                        >

                        @error('judul')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ABSTRAK -->
                    <div>
                        <label for="abstrak" class="mb-1.5 block text-xs font-bold text-slate-700">
                            Abstrak / Latar Belakang <span class="text-rose-500">*</span>
                        </label>

                        <textarea
                            id="abstrak"
                            name="abstrak"
                            rows="5"
                            required
                            placeholder="Jelaskan latar belakang, tujuan, dan gambaran singkat penelitian..."
                            class="w-full resize-y rounded-xl border border-sky-200 px-4 py-2.5 text-xs leading-5 text-slate-700 outline-none transition focus:border-sky-500 focus:ring-1 focus:ring-sky-500"
                        >{{ old('abstrak', $pengajuan->abstrak) }}</textarea>

                        @error('abstrak')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- PILIHAN DOSEN -->
                    <div class="border-t border-slate-100 pt-4">

                        <h2 class="mb-1 text-xs font-bold text-slate-800">
                            Preferensi Dosen
                        </h2>

                        <p class="mb-3 text-[11px] leading-5 text-slate-500">
                            Kamu dapat memilih satu dosen sebagai preferensi pembimbing. Pilihan ini hanya menjadi pertimbangan Kaprodi dan tidak mengubah dosen pembimbing yang telah ditetapkan.
                        </p>

                        <label for="dosen_pilihan_id" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Dosen Pilihan
                            <span class="text-slate-400">(Opsional)</span>
                        </label>

                        <select
                            id="dosen_pilihan_id"
                            name="dosen_pilihan_id"
                            class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-xs text-slate-700 outline-none transition focus:border-sky-500 focus:ring-1 focus:ring-sky-500"
                        >
                            <option value="">Tidak memilih dosen</option>

                            @foreach ($dosenList as $dosen)
                                <option
                                    value="{{ $dosen->id }}"
                                    {{ (string) $dosenPilihan === (string) $dosen->id ? 'selected' : '' }}
                                >
                                    {{ $dosen->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('dosen_pilihan_id')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- UPLOAD PROPOSAL -->
                    <div class="space-y-3 rounded-2xl border border-sky-100 bg-sky-50/50 p-4">

                        <div>
                            <label for="file_proposal" class="block text-xs font-bold text-slate-700">
                                Berkas Proposal PDF Baru
                                <span class="text-slate-400">(Opsional)</span>
                            </label>

                            <p class="mt-1 text-[11px] text-slate-500">
                                Unggah proposal PDF baru jika ingin memperbarui berkas sebelumnya.
                            </p>
                        </div>

                        <!-- FILE LAMA -->
                        @if ($pengajuan->file_proposal)
                            <div class="flex items-center gap-3 rounded-xl border border-sky-200 bg-white p-3">

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-xs font-bold text-rose-600">
                                    PDF
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-semibold text-slate-700">
                                        {{ basename($pengajuan->file_proposal) }}
                                    </p>

                                    <a
                                        href="{{ asset('storage/' . $pengajuan->file_proposal) }}"
                                        target="_blank"
                                        class="mt-1 inline-block text-[11px] text-sky-600 hover:underline"
                                    >
                                        Lihat proposal sebelumnya
                                    </a>
                                </div>

                            </div>
                        @endif

                        <!-- FILE BARU -->
                        <div class="flex items-center gap-3 rounded-xl border border-sky-200 bg-white p-3">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-xs font-bold text-sky-600">
                                PDF
                            </div>

                            <div class="min-w-0 flex-1">
                                <input
                                    type="file"
                                    id="file_proposal"
                                    name="file_proposal"
                                    accept=".pdf,application/pdf"
                                    class="w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-sky-700 hover:file:bg-sky-100"
                                >

                                <p id="file-name" class="mt-1 text-[10px] text-slate-400">
                                    Format PDF • Maksimal 5 MB
                                </p>
                            </div>

                        </div>

                        @error('file_proposal')
                            <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror

                        <p class="text-[10px] text-slate-400">
                            Biarkan kosong jika tidak ingin mengganti file PDF yang lama.
                        </p>

                    </div>

                    <!-- BUTTONS -->
                    <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-4 sm:flex-row">

                        <a
                            href="{{ route('mahasiswa.pengajuan.show', $pengajuan->id) }}"
                            class="rounded-xl bg-slate-100 px-5 py-2.5 text-center text-xs font-semibold text-slate-700 transition hover:bg-slate-200"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="rounded-xl bg-sky-600 px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-sky-700"
                        >
                            Simpan & Kirim Revisi
                        </button>

                    </div>

                </form>

            </main>

        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        const fileInput = document.getElementById('file_proposal');
        const fileName = document.getElementById('file-name');

        if (fileInput) {
            fileInput.addEventListener('change', function () {
                const file = this.files[0];

                if (!file) {
                    fileName.textContent = 'Format PDF • Maksimal 5 MB';
                    return;
                }

                fileName.textContent = file.name + ' (' +
                    (file.size / 1024 / 1024).toFixed(2) + ' MB)';
            });
        }
    </script>

</body>
</html>
