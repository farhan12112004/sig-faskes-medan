<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faskes;
use App\Models\FaskesRequest;
use App\Services\FaskesBufferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FaskesRequestAdminController extends Controller
{
    public function index()
    {
        $requests = FaskesRequest::orderByRaw("
            CASE
                WHEN status = 'pending' THEN 1
                WHEN status = 'approved' THEN 2
                ELSE 3
            END
        ")
        ->latest()
        ->get();

        return view('admin.requests.index', compact('requests'));
    }

    public function approve($id, FaskesBufferService $bufferService)
    {
        $requestData = FaskesRequest::findOrFail($id);

        if ($requestData->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah divalidasi.');
        }

        DB::transaction(function () use ($requestData, $bufferService) {
            if ($requestData->request_type === 'tambah') {
                $faskes = Faskes::create([
                    'nama' => $requestData->nama,
                    'jenis' => $requestData->jenis,
                    'alamat' => $requestData->alamat,
                    'jam_buka' => $requestData->jam_buka,
                    'jam_tutup' => $requestData->jam_tutup,
                    'rawat_inap' => $requestData->rawat_inap ?? false,
                    'latitude' => $requestData->latitude,
                    'longitude' => $requestData->longitude,
                ]);

                $bufferService->updatePointGeometry($faskes);
                $bufferService->recreateBuffer($faskes);
            }

            if ($requestData->request_type === 'edit') {
                $faskes = Faskes::findOrFail($requestData->faskes_id);

                $faskes->update([
                    'nama' => $requestData->nama,
                    'jenis' => $requestData->jenis,
                    'alamat' => $requestData->alamat,
                    'jam_buka' => $requestData->jam_buka,
                    'jam_tutup' => $requestData->jam_tutup,
                    'rawat_inap' => $requestData->rawat_inap ?? false,
                    'latitude' => $requestData->latitude,
                    'longitude' => $requestData->longitude,
                ]);

                $bufferService->updatePointGeometry($faskes);
                $bufferService->recreateBuffer($faskes);
            }

            if ($requestData->request_type === 'hapus') {
                $bufferService->deleteBuffer($requestData->faskes_id);

                Faskes::where('id', $requestData->faskes_id)->delete();
            }

            $requestData->update([
                'status' => 'approved',
                'catatan_admin' => 'Disetujui oleh admin.',
            ]);
        });

        return back()->with('success', 'Pengajuan berhasil disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $requestData = FaskesRequest::findOrFail($id);

        if ($requestData->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah divalidasi.');
        }

        $requestData->update([
            'status' => 'rejected',
            'catatan_admin' => $request->catatan_admin ?? 'Ditolak oleh admin.',
        ]);

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }
}