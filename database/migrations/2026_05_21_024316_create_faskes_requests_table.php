<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faskes_requests', function (Blueprint $table) {
            $table->id();

            $table->enum('request_type', ['tambah', 'edit', 'hapus']);
            $table->unsignedBigInteger('faskes_id')->nullable();

            $table->string('nama')->nullable();
            $table->string('jenis')->nullable();
            $table->text('alamat')->nullable();
            $table->string('jam_buka')->nullable();
            $table->string('jam_tutup')->nullable();
            $table->boolean('rawat_inap')->default(false);
            $table->decimal('latitude', 12, 8)->nullable();
            $table->decimal('longitude', 12, 8)->nullable();

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faskes_requests');
    }
};