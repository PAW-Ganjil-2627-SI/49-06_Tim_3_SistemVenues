<?php

use App\StatusPelatih;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelatih', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelatih');
            $table->string('lisensi')->unique();
            $table->string('jenis_lisensi');
            $table->string('cabang_olahraga');
            $table->enum('status', array_column(StatusPelatih::cases(), 'value'))->default(StatusPelatih::Tersedia->value);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelatih');
    }
};