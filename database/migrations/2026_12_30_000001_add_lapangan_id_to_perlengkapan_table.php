<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('perlengkapan') && !Schema::hasColumn('perlengkapan', 'lapangan_id')) {
            Schema::table('perlengkapan', function (Blueprint $table) {
                $table->foreignId('lapangan_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('lapangan')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('perlengkapan') && Schema::hasColumn('perlengkapan', 'lapangan_id')) {
            Schema::table('perlengkapan', function (Blueprint $table) {
                $table->dropConstrainedForeignId('lapangan_id');
            });
        }
    }
};
