<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KaprodiDashboardController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->role === 'kaprodi', 403);

        $baseQuery = DB::table('pengajuan_judul as pengajuan')
            ->join('users as mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
            ->leftJoin('users as dospem_1', 'dospem_1.id', '=', 'pengajuan.dospem_1_id')
            ->leftJoin('users as dospem_2', 'dospem_2.id', '=', 'pengajuan.dospem_2_id');

        $statistics = [
            'menunggu_penunjukan' => DB::table('pengajuan_judul')
                ->where('status', 'menunggu')
                ->count(),

            'menunggu_review' => DB::table('pengajuan_judul')
                ->where('status', 'Menunggu Review Dospem')
                ->count(),

            'siap_disahkan' => DB::table('pengajuan_judul')
                ->whereIn('status', ['ACC Dospem', 'ACC Dosen', 'disetujui'])
                ->whereNotNull('dospem_1_id')
                ->whereNotNull('dospem_2_id')
                ->count(),

            'disahkan' => DB::table('pengajuan_judul')
                ->where('status', 'ACC Final')
                ->count(),
        ];

        $activeStatuses = [
            'menunggu',
            'Menunggu Review Dospem',
            'ACC Dospem',
            'ACC Dosen',
            'disetujui',
        ];

        $pengajuanAktif = (clone $baseQuery)
            ->whereIn('pengajuan.status', $activeStatuses)
            ->select([
                'pengajuan.id',
                'pengajuan.judul',
                'pengajuan.abstrak',
                'pengajuan.file_proposal',
                'pengajuan.status',
                'pengajuan.created_at',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm',
                'dospem_1.id as dospem_1_id',
                'dospem_1.name as nama_dospem_1',
                'dospem_2.id as dospem_2_id',
                'dospem_2.name as nama_dospem_2',
            ])
            ->latest('pengajuan.updated_at')
            ->get();

        $riwayat = (clone $baseQuery)
            ->leftJoin(
                'surat_pengesahan as surat',
                'surat.pengajuan_id',
                '=',
                'pengajuan.id'
            )
            ->where('pengajuan.status', 'ACC Final')
            ->select([
                'pengajuan.id',
                'pengajuan.judul',
                'pengajuan.status',
                'pengajuan.updated_at',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm',
                'dospem_1.name as nama_dospem_1',
                'dospem_2.name as nama_dospem_2',
                'surat.nomor_sk',
            ])
            ->latest('pengajuan.updated_at')
            ->limit(8)
            ->get();

        return view('kaprodi.dashboard', compact(
            'statistics',
            'pengajuanAktif',
            'riwayat'
        ));
    }
}
