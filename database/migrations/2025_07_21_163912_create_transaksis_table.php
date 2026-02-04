<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->bigIncrements('id_transaksi');
            $table->unsignedBigInteger('id');
            $table->string('kode_transaksi')->unique();
            $table->enum('metode_bayar', ['tunai', 'qris', 'debit', 'ewallet'])->default('tunai');
            $table->decimal('total', 12, 2);
            $table->decimal('bayar', 12, 2);
            $table->decimal('kembalian', 12, 2);
            $table->timestamps();

            $table->foreign('id')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
