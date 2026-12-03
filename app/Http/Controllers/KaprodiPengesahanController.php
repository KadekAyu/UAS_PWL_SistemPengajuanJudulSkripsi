<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KaprodiPengesahanController extends Controller
{
    // =====================================
    // KAPRODI MENGESAHKAN JUDUL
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
                in_array($data->status, [
                    'ACC Dospem',
                    'ACC Dosen',
                    'disetujui',
                ], true),
                422,
                'Pengajuan belum mendapatkan ACC dari dosen pembimbing.'
            );

            abort_unless(
                $data->dospem_1_id !== null && $data->dospem_2_id !== null,
                422,
                'Dospem 1 dan Dospem 2 harus ditunjuk terlebih dahulu.'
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
                'Judul berhasil disahkan dan nomor SK telah dibuat.'
            );
    }
}
