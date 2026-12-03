<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KaprodiDashboardController extends Controller
{
    // =====================================
    // HALAMAN PENGAJUAN MASUK
    // =====================================
    public function pengajuanMasuk(Request $request): View
    {
        abort_unless($request->user()->role === 'kaprodi', 403);

        $pengajuanMasuk = DB::table('pengajuan_judul as pengajuan')
            ->join('users as mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
            ->leftJoin('users as usulan', 'usulan.id', '=', 'pengajuan.dosen_pilihan_id')
            ->leftJoin('users as dospem_1', 'dospem_1.id', '=', 'pengajuan.dospem_1_id')
            ->leftJoin('users as dospem_2', 'dospem_2.id', '=', 'pengajuan.dospem_2_id')
            ->whereIn('pengajuan.status', [
                'menunggu',
                'Menunggu Persetujuan Kaprodi',
            ])
            ->select([
                'pengajuan.id',
                'pengajuan.judul',
                'pengajuan.abstrak',
                'pengajuan.file_proposal',
                'pengajuan.status',
                'pengajuan.review_ke',
                'pengajuan.created_at',
                'pengajuan.updated_at',
                'pengajuan.dosen_pilihan_id',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm',
                'usulan.name as nama_dosen_pilihan',
                'dospem_1.id as dospem_1_id',
                'dospem_1.name as nama_dospem_1',
                'dospem_2.id as dospem_2_id',
                'dospem_2.name as nama_dospem_2',
            ])
            ->latest('pengajuan.updated_at')
            ->get();

        $daftarDosen = DB::table('users')
            ->where('role', 'dospem')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('kaprodi.pengajuan.index', compact(
            'pengajuanMasuk',
            'daftarDosen'
        ));
    }

    // =====================================
    // DETAIL PENGAJUAN
    // =====================================
    public function show(Request $request, int $pengajuan): View
    {
        abort_unless($request->user()->role === 'kaprodi', 403);

        $detail = DB::table('pengajuan_judul as pengajuan')
            ->join('users as mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
            ->leftJoin('users as usulan', 'usulan.id', '=', 'pengajuan.dosen_pilihan_id')
            ->leftJoin('users as dospem_1', 'dospem_1.id', '=', 'pengajuan.dospem_1_id')
            ->leftJoin('users as dospem_2', 'dospem_2.id', '=', 'pengajuan.dospem_2_id')
            ->leftJoin(
                'surat_pengesahan as surat',
                'surat.pengajuan_id',
                '=',
                'pengajuan.id'
            )
            ->leftJoin(
                'users as dospem_final',
                'dospem_final.id',
                '=',
                'pengajuan.dospem_final_id'
            )
            ->where('pengajuan.id', $pengajuan)
            ->select([
                'pengajuan.id',
                'pengajuan.judul',
                'pengajuan.abstrak',
                'pengajuan.file_proposal',
                'pengajuan.status',
                'pengajuan.review_ke',
                'pengajuan.dosen_pilihan_id',
                'pengajuan.dospem_1_id',
                'pengajuan.dospem_2_id',
                'pengajuan.dospem_final_id',
                'pengajuan.created_at',
                'pengajuan.updated_at',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm',
                'usulan.name as nama_dosen_pilihan',
                'dospem_1.name as nama_dospem_1',
                'dospem_2.name as nama_dospem_2',
                'dospem_final.name as nama_dospem_final',
                'surat.nomor_sk',
                'surat.tanggal_disetujui',
            ])
            ->first();

        abort_if($detail === null, 404);

        $daftarDosen = DB::table('users')
            ->where('role', 'dospem')
            ->orderBy('name')
            ->get(['id', 'name']);

        $catatanRevisi = DB::table('catatan_revisi as catatan')
            ->join('users as dosen', 'dosen.id', '=', 'catatan.dosen_id')
            ->where('catatan.pengajuan_id', $pengajuan)
            ->select([
                'catatan.status',
                'catatan.catatan',
                'catatan.review_ke',
                'catatan.created_at',
                'dosen.name as nama_dosen',
            ])
            ->latest('catatan.created_at')
            ->get();

        $reviewKe = $detail->review_ke ?? 1;

        $reviewDospem1 = null;
        $reviewDospem2 = null;

        if ($detail->dospem_1_id !== null) {
            $reviewDospem1 = DB::table('catatan_revisi')
                ->where('pengajuan_id', $pengajuan)
                ->where('dosen_id', $detail->dospem_1_id)
                ->where('review_ke', $reviewKe)
                ->latest('created_at')
                ->first();
        }

        if ($detail->dospem_2_id !== null) {
            $reviewDospem2 = DB::table('catatan_revisi')
                ->where('pengajuan_id', $pengajuan)
                ->where('dosen_id', $detail->dospem_2_id)
                ->where('review_ke', $reviewKe)
                ->latest('created_at')
                ->first();
        }

        return view('kaprodi.pengajuan.show', compact(
            'detail',
            'daftarDosen',
            'catatanRevisi',
            'reviewDospem1',
            'reviewDospem2'
        ));
    }

    // =====================================
    // PENUNJUKAN DUA DOSEN PEMBIMBING
    // =====================================
    public function tunjukDospem(
        Request $request,
        int $pengajuan
    ): RedirectResponse {
        abort_unless($request->user()->role === 'kaprodi', 403);

        $validated = $request->validate([
            'dospem_1_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'dospem'),
                'different:dospem_2_id',
            ],
            'dospem_2_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'dospem'),
            ],
        ], [
            'dospem_1_id.required' => 'Dosen pembimbing 1 wajib dipilih.',
            'dospem_2_id.required' => 'Dosen pembimbing 2 wajib dipilih.',
            'dospem_1_id.different' => 'Dosen pembimbing 1 dan 2 harus berbeda.',
            'dospem_1_id.exists' => 'Dosen pembimbing 1 tidak valid.',
            'dospem_2_id.exists' => 'Dosen pembimbing 2 tidak valid.',
        ]);

        abort_if(
            (int) $validated['dospem_1_id'] === (int) $validated['dospem_2_id'],
            422,
            'Dosen pembimbing 1 dan 2 harus berbeda.'
        );

        DB::transaction(function () use ($pengajuan, $validated): void {
            $data = DB::table('pengajuan_judul')
                ->where('id', $pengajuan)
                ->lockForUpdate()
                ->first();

            abort_if($data === null, 404);

            abort_unless(
                strtolower(trim($data->status)) === 'menunggu',
                422,
                'Pengajuan ini tidak sedang menunggu penunjukan dosen pembimbing.'
            );

            DB::table('pengajuan_judul')
                ->where('id', $pengajuan)
                ->update([
                    'dospem_1_id' => $validated['dospem_1_id'],
                    'dospem_2_id' => $validated['dospem_2_id'],
                    'status' => 'Menunggu Review Dospem',
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('kaprodi.pengajuan.show', $pengajuan)
            ->with(
                'success',
                'Dua dosen pembimbing berhasil ditetapkan. Pengajuan diteruskan kepada kedua dosen untuk direview.'
            );
    }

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
            ->leftJoin(
                'users as dospem_final',
                'dospem_final.id',
                '=',
                'pengajuan.dospem_final_id'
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
                'dospem_final.name as nama_dospem_final',
                'surat.nomor_sk',
                'surat.tanggal_disetujui',
            ])
            ->latest('pengajuan.updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('kaprodi.riwayat', compact('riwayat'));
    }

    // =====================================
    // DASHBOARD KAPRODI
    // =====================================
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
                ->whereIn('status', [
                    'Menunggu Review Dospem',
                    'ACC Dospem',
                    'revisi',
                ])
                ->count(),

            'siap_disahkan' => DB::table('pengajuan_judul')
                ->where('status', 'Menunggu Persetujuan Kaprodi')
                ->count(),

            'disahkan' => DB::table('pengajuan_judul')
                ->where('status', 'ACC Final')
                ->count(),
        ];

        $activeStatuses = [
            'menunggu',
            'Menunggu Review Dospem',
            'ACC Dospem',
            'revisi',
            'Menunggu Persetujuan Kaprodi',
        ];

        $pengajuanAktif = (clone $baseQuery)
            ->leftJoin(
                'users as dospem_final',
                'dospem_final.id',
                '=',
                'pengajuan.dospem_final_id'
            )
            ->whereIn('pengajuan.status', $activeStatuses)
            ->select([
                'pengajuan.id',
                'pengajuan.judul',
                'pengajuan.abstrak',
                'pengajuan.file_proposal',
                'pengajuan.status',
                'pengajuan.review_ke',
                'pengajuan.created_at',
                'pengajuan.updated_at',
                'pengajuan.dosen_pilihan_id',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm',
                'dospem_1.id as dospem_1_id',
                'dospem_1.name as nama_dospem_1',
                'dospem_2.id as dospem_2_id',
                'dospem_2.name as nama_dospem_2',
                'dospem_final.name as nama_dospem_final',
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
            ->leftJoin(
                'users as dospem_final',
                'dospem_final.id',
                '=',
                'pengajuan.dospem_final_id'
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
                'dospem_final.name as nama_dospem_final',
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

    // =====================================
    // PENGESAHAN JUDUL OLEH KAPRODI
    // WAJIB KEDUA DOSEN ACC
    // =====================================
    public function sahkan(
        Request $request,
        int $pengajuan
    ): RedirectResponse {
        abort_unless($request->user()->role === 'kaprodi', 403);

        DB::transaction(function () use ($pengajuan, $request): void {
            $data = DB::table('pengajuan_judul')
                ->where('id', $pengajuan)
                ->lockForUpdate()
                ->first();

            abort_if($data === null, 404);

            abort_unless(
                $data->status === 'Menunggu Persetujuan Kaprodi',
                422,
                'Pengajuan belum mendapatkan ACC dari kedua dosen pembimbing.'
            );

            abort_unless(
                $data->dospem_1_id !== null &&
                $data->dospem_2_id !== null &&
                $data->dospem_1_id != $data->dospem_2_id,
                422,
                'Dua dosen pembimbing belum ditetapkan dengan benar.'
            );

            $reviewKe = $data->review_ke ?? 1;

            // Periksa keputusan TERAKHIR dari masing-masing dosen.
            // Kedua dosen wajib memiliki keputusan terakhir berupa ACC.
            $dosenSudahAcc = 0;

            foreach ([$data->dospem_1_id, $data->dospem_2_id] as $dosenId) {
                $reviewTerakhir = DB::table('catatan_revisi')
                    ->where('pengajuan_id', $data->id)
                    ->where('dosen_id', $dosenId)
                    ->where('review_ke', $reviewKe)
                    ->latest('created_at')
                    ->latest('id')
                    ->first();

                if ($reviewTerakhir && $reviewTerakhir->status === 'ACC') {
                    $dosenSudahAcc++;
                }
            }

            abort_unless(
                $dosenSudahAcc === 2,
                422,
                'Kedua dosen pembimbing belum memberikan ACC pada putaran review terbaru.'
            );

            $now = now();

            $nomorSk = sprintf(
                'SK/%s/%06d',
                $now->format('Y'),
                $data->id
            );

            DB::table('pengajuan_judul')
                ->where('id', $data->id)
                ->update([
                    'status' => 'ACC Final',
                    'updated_at' => $now,
                ]);

            DB::table('surat_pengesahan')->updateOrInsert(
                ['pengajuan_id' => $data->id],
                [
                    'kaprodi_id' => $request->user()->id,
                    'dospem_1_id' => $data->dospem_1_id,
                    'dospem_2_id' => $data->dospem_2_id,
                    'nomor_sk' => $nomorSk,
                    'tanggal_disetujui' => $now->toDateString(),
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        });

        return redirect()
            ->route('kaprodi.dashboard')
            ->with(
                'success',
                'Judul berhasil disahkan karena kedua dosen pembimbing telah memberikan ACC. Nomor SK berhasil dibuat.'
            );
    }
}
