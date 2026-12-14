<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perlengkapan', function (Blueprint $table) {
            if (!Schema::hasColumn('perlengkapan', 'merek')) {
                $table->string('merek', 80)->nullable()->after('nama');
            }
            if (!Schema::hasColumn('perlengkapan', 'stok_tersedia')) {
                $table->unsignedInteger('stok_tersedia')->default(1)->after('tarif');
            }
            if (!Schema::hasColumn('perlengkapan', 'stok_disewa')) {
                $table->unsignedInteger('stok_disewa')->default(0)->after('stok_tersedia');
            }
        });
    }

    public function down(): void
    {
        Schema::table('perlengkapan', function (Blueprint $table) {
            $columns = array_filter(['merek', 'stok_tersedia', 'stok_disewa'], fn ($col) => Schema::hasColumn('perlengkapan', $col));
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
