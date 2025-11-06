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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemesan');
            $table->integer('nomor_identitas');
            $table->integer('nomor_telepon');
            $table->foreignId('bus_class_id')->constrained('bus_classes')->onDelete('cascade');
            $table->date('tanggal_keberangkatan');
            $table->integer('jumlah_penumpang');
            $table->integer('jumlah_lansia')->default(0);
            $table->integer('total_bayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
