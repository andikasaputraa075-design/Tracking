<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('uang_masuks', function (Blueprint $table) {
            // kolom id_saldo ditambahkan untuk menggantikan saldo_id yang dibuat di migrasi awal
            $table->unsignedBigInteger('id_saldo')->after('id'); 
            $table->foreign('id_saldo')->references('id')->on('saldos')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('uang_masuks', function (Blueprint $table) {
            $table->dropForeign(['id_saldo']);
            $table->dropColumn('id_saldo');
        });
    }
};