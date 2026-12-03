<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KaprodiPengajuanController extends Controller
{
    /**
     * Menampilkan daftar pengajuan yang menunggu penunjukan dosen.
     */
    public function pengajuanMasuk(Request $request): View
    {
        abort_unless($request->user()->role === 'kaprodi', 403);

        $pengajuanMasuk = DB::table('pengajuan_judul as pengajuan')
            ->join('users as mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
            ->leftJoin('users as dosen_pilihan', 'dosen_pilihan.id', '=', 'pengajuan.dosen_pilihan_id')
            ->leftJoin('users as dospem_1', 'dospem_1.id', '=', 'pengajuan.dospem_1_id')
            ->leftJoin('users as dospem_2', 'dospem_2.id', '=', 'pengajuan.dospem_2_id')
            ->where('pengajuan.status', 'menunggu')
            ->select([
                'pengajuan.id',
                'pengajuan.judul',
                'pengajuan.abstrak',
                'pengajuan.file_proposal',
                'pengajuan.status',
                'pengajuan.created_at',
                'pengajuan.dosen_pilihan_id',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm',
                'dosen_pilihan.name as nama_dosen_pilihan',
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

    /**
     * Menampilkan detail pengajuan.
     */
    public function show(Request $request, int $pengajuan): View
    {
        abort_unless($request->user()->role === 'kaprodi', 403);

        $detail = DB::table('pengajuan_judul as pengajuan')
            ->join('users as mahasiswa', 'mahasiswa.id', '=', 'pengajuan.mahasiswa_id')
            ->leftJoin('users as dosen_pilihan', 'dosen_pilihan.id', '=', 'pengajuan.dosen_pilihan_id')
            ->leftJoin('users as dospem_1', 'dospem_1.id', '=', 'pengajuan.dospem_1_id')
            ->leftJoin('users as dospem_2', 'dospem_2.id', '=', 'pengajuan.dospem_2_id')
            ->leftJoin('surat_pengesahan as surat', 'surat.pengajuan_id', '=', 'pengajuan.id')
            ->where('pengajuan.id', $pengajuan)
            ->select([
                'pengajuan.id',
                'pengajuan.judul',
                'pengajuan.abstrak',
                'pengajuan.file_proposal',
                'pengajuan.status',
                'pengajuan.created_at',
                'pengajuan.updated_at',
                'pengajuan.dosen_pilihan_id',
                'pengajuan.dospem_1_id',
                'pengajuan.dospem_2_id',
                'mahasiswa.name as nama_mahasiswa',
                'mahasiswa.npm',
                'dosen_pilihan.name as nama_dosen_pilihan',
                'dospem_1.name as nama_dospem_1',
                'dospem_2.name as nama_dospem_2',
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
                'catatan.created_at',
                'dosen.name as nama_dosen',
            ])
            ->latest('catatan.created_at')
            ->get();

        return view('kaprodi.pengajuan.show', compact(
            'detail',
            'daftarDosen',
            'catatanRevisi'
        ));
    }

    /**
     * Kaprodi menunjuk dua dosen pembimbing.
     */
    public function tunjukDospem(Request $request, int $pengajuan): RedirectResponse
    {
        abort_unless($request->user()->role === 'kaprodi', 403);

        $validated = $request->validate([
            'dospem_1_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'dospem'),
            ],
            'dospem_2_id' => [
                'required',
                'integer',
                'different:dospem_1_id',
                Rule::exists('users', 'id')->where('role', 'dospem'),
            ],
        ], [
            'dospem_1_id.required' => 'Pilih Dosen Pembimbing 1.',
            'dospem_1_id.exists' => 'Dosen Pembimbing 1 tidak valid.',
            'dospem_2_id.required' => 'Pilih Dosen Pembimbing 2.',
            'dospem_2_id.exists' => 'Dosen Pembimbing 2 tidak valid.',
            'dospem_2_id.different' => 'Dosen Pembimbing 1 dan 2 harus berbeda.',
        ]);

        DB::transaction(function () use ($pengajuan, $validated): void {
            $data = DB::table('pengajuan_judul')
                ->where('id', $pengajuan)
                ->lockForUpdate()
                ->first();

            abort_if($data === null, 404);

            abort_unless(
                strtolower(trim($data->status)) === 'menunggu',
                422,
                'Pengajuan ini tidak dapat menerima penunjukan dosen.'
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
            ->with('success', 'Dosen Pembimbing 1 dan 2 berhasil ditunjuk. Pengajuan diteruskan untuk proses review.');
    }
}
