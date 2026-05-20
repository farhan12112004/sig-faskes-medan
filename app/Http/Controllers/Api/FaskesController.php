<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faskes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FaskesController extends Controller
{
    public function index()
    {
        return response()->json(Faskes::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jenis' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $faskes = Faskes::create([
            'nama' => $request->nama,
            'jenis' => $request->jenis,
            'alamat' => $request->alamat,
            'jam_buka' => $request->jam_buka,
            'jam_tutup' => $request->jam_tutup,
            'rawat_inap' => $request->rawat_inap ?? false,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        DB::statement(
            'UPDATE faskes SET geom = ST_SetSRID(ST_MakePoint(longitude, latitude), 4326) WHERE id = ?',
            [$faskes->id]
        );

        return response()->json([
            'message' => 'Data faskes berhasil ditambahkan',
            'data' => $faskes
        ], 201);
    }

    public function show($id)
    {
        return response()->json(Faskes::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $faskes = Faskes::findOrFail($id);

        $faskes->update($request->only([
            'nama',
            'jenis',
            'alamat',
            'jam_buka',
            'jam_tutup',
            'rawat_inap',
            'latitude',
            'longitude',
        ]));

        DB::statement(
            'UPDATE faskes SET geom = ST_SetSRID(ST_MakePoint(longitude, latitude), 4326) WHERE id = ?',
            [$faskes->id]
        );

        return response()->json([
            'message' => 'Data faskes berhasil diperbarui',
            'data' => $faskes
        ]);
    }

    public function destroy($id)
    {
        $faskes = Faskes::findOrFail($id);
        $faskes->delete();

        return response()->json([
            'message' => 'Data faskes berhasil dihapus'
        ]);
    }
}