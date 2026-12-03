<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KaprodiRiwayatController extends Controller
{
    // =====================================
    // RIWAYAT KEPUTUSAN KAPRODI
    // =====================================
    public function riwayatKeputusan(Request $request): View
    {
        abort_unless($request->user()->role === 'kaprodi', 403);

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $baseQuery = DB::table('pengajuan_judul as pengajuan')
            ->join('users as mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
            ->leftJoin('users as dospem_1', 'dospem_1.id', '=', 'pengajuan.dospem_1_id')
            ->leftJoin('users as dospem_2', 'dospem_2.id', '=', 'pengajuan.dospem_2_id')
            ->leftJoin(
                'surat_pengesahan as surat',
                'surat.pengajuan_id',
                '=',
                'pengajuan.id'
            )
            ->where('pengajuan.status', 'ACC Final');

        if (!empty($validated['q'])) {
            $keyword = $validated['q'];

            $baseQuery->where(function ($query) use ($keyword): void {
                $query->where('mahasiswa.name', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa.npm', 'like', '%' . $keyword . '%')
                    ->orWhere('pengajuan.judul', 'like', '%' . $keyword . '%')
                    ->orWhere('surat.nomor_sk', 'like', '%' . $keyword . '%');
            });
        }

        $riwayat = $baseQuery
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
                'surat.tanggal_disetujui',
            ])
            ->latest('pengajuan.updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('kaprodi.riwayat', compact('riwayat'));
    }
}