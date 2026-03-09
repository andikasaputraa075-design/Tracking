<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uang_masuks', function (Blueprint $table) {
            $table->id(); // otomatis bigint unsigned auto_increment primary key
            $table->foreignId('saldo_id')->constrained('saldos'); // foreign key ke tabel saldos
            $table->bigInteger('nominal');
            $table->date('tanggal_uang_masuk');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uang_masuks');
    }
};