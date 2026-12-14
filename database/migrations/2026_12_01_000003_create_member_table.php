<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('email', 120)->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('tingkat', 20)->default('Basic');
            $table->unsignedSmallInteger('aktif_sejak');
            $table->string('status', 20)->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member');
    }
};
