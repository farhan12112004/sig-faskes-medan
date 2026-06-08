<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FaskesRequest;
use Illuminate\Http\Request;

class FaskesRequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'request_type' => 'required|in:tambah,edit,hapus',

            'faskes_id' => 'nullable|required_if:request_type,edit,hapus|exists:faskes,id',

            'nama' => 'nullable|required_unless:request_type,hapus|string|max:255',
            'jenis' => 'nullable|required_unless:request_type,hapus|string|max:255',
            'alamat' => 'nullable|string',
            'jam_buka' => 'nullable|string|max:20',
            'jam_tutup' => 'nullable|string|max:20',
            'rawat_inap' => 'nullable|boolean',

            'latitude' => 'nullable|required_unless:request_type,hapus|numeric',
            'longitude' => 'nullable|required_unless:request_type,hapus|numeric',
        ]);

        $validated['status'] = 'pending';

        $data = FaskesRequest::create($validated);

        return response()->json([
            'message' => 'Pengajuan berhasil dikirim dan menunggu validasi admin.',
            'data' => $data,
        ], 201);
    }

    public function show($id)
    {
        $data = FaskesRequest::findOrFail($id);

        return response()->json($data);
    }
}