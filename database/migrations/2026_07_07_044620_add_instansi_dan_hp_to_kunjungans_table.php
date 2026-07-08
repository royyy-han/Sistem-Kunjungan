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
    Schema::table('kunjungans', function (Blueprint $table) {
        $table->string('asal_instansi')->nullable()->after('nama');
        $table->string('no_hp')->nullable()->after('asal_instansi');
    });
}

public function down(): void
{
    Schema::table('kunjungans', function (Blueprint $table) {
        $table->dropColumn(['asal_instansi', 'no_hp']);
    });
}
};
