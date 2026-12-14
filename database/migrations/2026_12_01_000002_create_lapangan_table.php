<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lapangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('jenis_permukaan', 80);
            $table->string('ukuran', 80)->default('Ukuran Standar');
            $table->string('status', 30)->default('Tersedia');
            $table->unsignedInteger('tarif_per_jam')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lapangan');
    }
};
