<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faskes', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jenis');
            $table->text('alamat')->nullable();
            $table->string('jam_buka')->nullable();
            $table->string('jam_tutup')->nullable();
            $table->boolean('rawat_inap')->default(false);
            $table->decimal('latitude', 12, 8);
            $table->decimal('longitude', 12, 8);
            $table->timestamps();
        });

        DB::statement('ALTER TABLE faskes ADD COLUMN geom geometry(Point, 4326)');
    }

    public function down(): void
    {
        Schema::dropIfExists('faskes');
    }
};