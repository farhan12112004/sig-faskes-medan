<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class WilayahController extends Controller
{
    public function index()
    {
        $data = DB::table('wilayah')
            ->select(
                'id',
                'nama_area',
                'kategori',
                'luas_ha',
                'keterangan',
                DB::raw('ST_AsGeoJSON(geom) as geometry')
            )
            ->get();

        $features = $data->map(function ($item) {
            return [
                'type' => 'Feature',
                'geometry' => json_decode($item->geometry),
                'properties' => [
                    'id' => $item->id,
                    'nama_area' => $item->nama_area,
                    'kategori' => $item->kategori,
                    'luas_ha' => $item->luas_ha,
                    'keterangan' => $item->keterangan,
                ]
            ];
        });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features
        ]);
    }
}