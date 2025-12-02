<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicle_trips', function (Blueprint $table) {
            $table->id();
            $table->string('no_spj')->unique();
            $table->string('nopol');
            $table->integer('km')->nullable();
            $table->dateTime('scan_keluar_dc')->nullable();
            $table->string('kode_toko')->nullable();
            $table->dateTime('jam_sampai_toko')->nullable();
            $table->integer('km_toko')->nullable();
            $table->dateTime('jam_berangkat_toko')->nullable();
            $table->dateTime('masuk_dc')->nullable();
            $table->timestamps();
            
            $table->index('no_spj');
            $table->index('nopol');
            $table->index('scan_keluar_dc');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_trips');
    }
};
