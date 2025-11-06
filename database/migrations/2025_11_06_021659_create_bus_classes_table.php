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
        Schema::create('bus_classes', function (Blueprint $table) {
            $table->id();
            $table->string('bus_class');
            $table->integer('harga');
            $table->string('deskripsi');
            $table->string('foto')->nullable();
            $table->string('video')->nullable();    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bus_classes');
    }
};
