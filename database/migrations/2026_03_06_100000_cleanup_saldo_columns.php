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
        // remove the old "saldo_id" column from uang_masuks if it still exists
        if (Schema::hasTable('uang_masuks')) {
            Schema::table('uang_masuks', function (Blueprint $table) {
                if (Schema::hasColumn('uang_masuks', 'saldo_id')) {
                    $table->dropForeign(['saldo_id']);
                    $table->dropColumn('saldo_id');
                }
            });
        }

        // ensure correct foreign key name on uang_keluars (should already be id_saldo)
        if (Schema::hasTable('uang_keluars')) {
            Schema::table('uang_keluars', function (Blueprint $table) {
                // nothing to do here; future rename could be added if needed
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('uang_masuks')) {
            Schema::table('uang_masuks', function (Blueprint $table) {
                if (! Schema::hasColumn('uang_masuks', 'saldo_id')) {
                    $table->foreignId('saldo_id')->after('id')->constrained('saldos')->onDelete('cascade');
                }
            });
        }
    }
};
