<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pelanggan')) {
            Schema::create('pelanggan', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->string('email', 150);
                $table->string('telepon', 30);
                $table->text('alamat');
                $table->enum('level_member', ['Basic', 'Gold', 'VIP'])
                      ->default('Basic');
                $table->timestamp('dibuat_pada')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
