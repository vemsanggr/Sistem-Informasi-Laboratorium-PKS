<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analisis_cpos', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->time('jam_sampling');
            $table->string('lokasi_tangki');
            $table->decimal('vol_titrasi_ml', 10, 4);
            $table->decimal('normalitas', 10, 6);
            $table->decimal('berat_sampel_g', 10, 4);
            $table->decimal('berat_cawan_basah_g', 10, 4);
            $table->decimal('berat_cawan_kering_g', 10, 4);
            $table->decimal('berat_kertas_awal_g', 10, 4);
            $table->decimal('berat_kertas_akhir_g', 10, 4);
            $table->decimal('dobi', 10, 4);
            $table->timestamps();
        });

        Schema::create('analisis_kernels', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->time('jam_sampling');
            $table->string('lokasi_silo');
            $table->decimal('moisture_pct', 8, 4);
            $table->decimal('dirt_pct', 8, 4);
            $table->decimal('broken_kernel_pct', 8, 4);
            $table->timestamps();
        });

        Schema::create('oil_losses', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('shift', ['Shift 1', 'Shift 2']);
            $table->string('titik_sampel');
            $table->decimal('berat_labu_kosong_g', 10, 4);
            $table->decimal('berat_labu_minyak_g', 10, 4);
            $table->decimal('berat_sampel_kering_g', 10, 4);
            $table->decimal('moisture_pct', 8, 4);
            $table->timestamps();
        });

        Schema::create('kernel_losses', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('shift', ['Shift 1', 'Shift 2']);
            $table->string('titik_sampel');
            $table->decimal('losses_pct', 8, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kernel_losses');
        Schema::dropIfExists('oil_losses');
        Schema::dropIfExists('analisis_kernels');
        Schema::dropIfExists('analisis_cpos');
    }
};
