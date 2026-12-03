@php
    $isDashboard = request()->routeIs('kaprodi.dashboard');
    $isPengajuan = request()->routeIs('kaprodi.pengajuan.*');
    $isRiwayat = request()->routeIs('kaprodi.riwayat');
@endphp

<!-- SIDEBAR KAPRODI -->
<aside class="flex min-h-screen w-full flex-col border-r border-sky-100 bg-white md:min-h-screen md:w-60 md:shrink-0 md:overflow-y-auto">

    <!-- LOGO -->
    <div class="px-5 py-5">
        <p class="text-2xl font-black tracking-tight text-sky-600">
            SISTA
        </p>

        <p class="mt-1 text-[8px] font-semibold uppercase tracking-widest text-slate-400">
            Portal Skripsi Ketua Program Studi
        </p>
    </div>

    <!-- NAVIGASI -->
    <nav class="flex gap-2 overflow-x-auto px-3 pb-3 md:flex-1 md:flex-col">

        <p class="px-4 pb-1 pt-2 text-[10px] font-semibold uppercase tracking-widest text-slate-400">
            Ruang Akademik
        </p>

        <!-- Menu Dashboard -->
        <a href="{{ route('kaprodi.dashboard') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-2.5 text-xs font-semibold {{ $isDashboard ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-slate-50' }} transition">

            <i data-lucide="layout-grid" class="h-4 w-4 shrink-0"></i>

            <span>Dashboard</span>
        </a>

        <!-- Menu Pengajuan Masuk -->
        <a href="{{ route('kaprodi.pengajuan.index') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-2.5 text-xs font-semibold {{ $isPengajuan ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-slate-50' }} transition">

            <i data-lucide="file-check-2" class="h-4 w-4 shrink-0"></i>

            <span>Pengajuan Masuk</span>
        </a>

        <!-- Menu Riwayat Keputusan -->
        <a href="{{ route('kaprodi.riwayat') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-2.5 text-xs font-semibold {{ $isRiwayat ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-slate-50' }} transition">

            <i data-lucide="clock-3" class="h-4 w-4 shrink-0"></i>

            <span>Riwayat Keputusan</span>
        </a>

    </nav>

    <!-- LOGOUT -->
    <div class="border-t border-slate-100 p-3 md:mt-auto">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-xl px-4 py-2.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">

                <i data-lucide="log-out" class="h-4 w-4 shrink-0"></i>

                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>

<script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) {
            window.lucide.createIcons();
        }
    });

    if (window.lucide) {
        window.lucide.createIcons();
    }
</script>
