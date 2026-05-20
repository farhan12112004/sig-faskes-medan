<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayah', function (Blueprint $table) {
            $table->id();
            $table->string('nama_area');
            $table->string('kategori')->nullable();
            $table->decimal('luas_ha', 12, 2)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE wilayah ADD COLUMN geom geometry(MultiPolygon, 4326)');
        DB::statement('CREATE INDEX wilayah_geom_idx ON wilayah USING GIST (geom)');
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayah');
    }
};