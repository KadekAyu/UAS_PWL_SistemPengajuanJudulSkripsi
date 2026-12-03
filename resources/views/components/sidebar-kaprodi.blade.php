@php
    $isDashboard = request()->routeIs('kaprodi.dashboard');
    $isPengajuan = request()->routeIs('kaprodi.pengajuan.*');
    $isRiwayat = request()->routeIs('kaprodi.riwayat');
@endphp

<!-- SIDEBAR KAPRODI -->
<aside class="flex h-screen w-full shrink-0 flex-col border-r border-sky-100 bg-white md:sticky md:top-0 md:w-60 md:overflow-y-auto">

    <!-- LOGO -->
    <div class="shrink-0 px-5 py-5">
        <p class="text-2xl font-black tracking-tight text-sky-600">
            SISTA
        </p>

        <p class="mt-1 text-[8px] font-semibold uppercase tracking-widest text-slate-400">
            Portal Skripsi Ketua Program Studi
        </p>
    </div>

    <!-- NAVIGASI -->
    <nav class="flex flex-1 flex-col gap-2 overflow-y-auto px-3 pb-3">

        <p class="px-4 pb-1 pt-2 text-[10px] font-semibold uppercase tracking-widest text-slate-400">
            Ruang Akademik
        </p>

        <!-- Dashboard -->
        <a href="{{ route('kaprodi.dashboard') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-2.5 text-xs font-semibold transition {{ $isDashboard ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-slate-50' }}">

            <i data-lucide="layout-grid" class="h-4 w-4 shrink-0"></i>

            <span>Dashboard</span>
        </a>

        <!-- Pengajuan Masuk -->
        <a href="{{ route('kaprodi.pengajuan.index') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-2.5 text-xs font-semibold transition {{ $isPengajuan ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-slate-50' }}">

            <i data-lucide="file-check-2" class="h-4 w-4 shrink-0"></i>

            <span>Pengajuan Masuk</span>
        </a>

        <!-- Riwayat Keputusan -->
        <a href="{{ route('kaprodi.riwayat') }}"
           class="flex shrink-0 items-center gap-3 rounded-xl px-4 py-2.5 text-xs font-semibold transition {{ $isRiwayat ? 'bg-sky-50 text-sky-600' : 'text-slate-600 hover:bg-slate-50' }}">

            <i data-lucide="clock-3" class="h-4 w-4 shrink-0"></i>

            <span>Riwayat Keputusan</span>
        </a>

    </nav>

    <!-- LOGOUT -->
    <div class="mt-auto shrink-0 border-t border-slate-100 p-3">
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
