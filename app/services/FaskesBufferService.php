<?php

namespace App\Services;

use App\Models\Faskes;
use Illuminate\Support\Facades\DB;

class FaskesBufferService
{
    public function getRadiusByJenis(string $jenis): int
    {
        $jenis = strtolower($jenis);

        if (str_contains($jenis, 'rumah sakit')) {
            return 2000;
        }

        if (str_contains($jenis, 'puskesmas')) {
            return 1500;
        }

        if (str_contains($jenis, 'klinik')) {
            return 1000;
        }

        if (str_contains($jenis, 'dokter')) {
            return 1000;
        }

        if (str_contains($jenis, 'laboratorium')) {
            return 750;
        }

        if (str_contains($jenis, 'apotek')) {
            return 500;
        }

        return 500;
    }

    public function updatePointGeometry(Faskes $faskes): void
    {
        DB::statement(
            "UPDATE faskes
             SET geom = ST_SetSRID(ST_MakePoint(longitude::numeric, latitude::numeric), 4326)
             WHERE id = ?",
            [$faskes->id]
        );
    }

    public function recreateBuffer(Faskes $faskes): void
    {
        $radius = $this->getRadiusByJenis($faskes->jenis);

        DB::table('wilayah')
            ->where('faskes_id', $faskes->id)
            ->whereRaw("kategori ILIKE '%Buffer%'")
            ->delete();

        DB::statement("
            INSERT INTO wilayah
            (faskes_id, nama_area, kategori, luas_ha, keterangan, geom, created_at, updated_at)
            VALUES (
                ?,
                ?,
                ?,
                ROUND((
                    ST_Area(
                        ST_Buffer(
                            ST_Transform(
                                ST_SetSRID(ST_MakePoint(?, ?), 4326),
                                32647
                            ),
                            ?
                        )
                    ) / 10000
                )::numeric, 2),
                ?,
                ST_Multi(
                    ST_Force2D(
                        ST_Transform(
                            ST_Buffer(
                                ST_Transform(
                                    ST_SetSRID(ST_MakePoint(?, ?), 4326),
                                    32647
                                ),
                                ?
                            ),
                            4326
                        )
                    )
                ),
                NOW(),
                NOW()
            )
        ", [
            $faskes->id,
            'Buffer ' . $faskes->nama,
            'Buffer Jangkauan Faskes - ' . $faskes->jenis,
            $faskes->longitude,
            $faskes->latitude,
            $radius,
            'Buffer otomatis berdasarkan kategori ' . $faskes->jenis . ' dengan radius ' . $radius . ' meter',
            $faskes->longitude,
            $faskes->latitude,
            $radius,
        ]);
    }

    public function deleteBuffer(int $faskesId): void
    {
        DB::table('wilayah')
            ->where('faskes_id', $faskesId)
            ->whereRaw("kategori ILIKE '%Buffer%'")
            ->delete();
    }
}