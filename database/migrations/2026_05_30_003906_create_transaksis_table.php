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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->string('no_bon', 50)->unique();
            $table->dateTime('tanggal_waktu');
            $table->unsignedBigInteger('id_kasir');
            $table->unsignedBigInteger('id_member')->nullable();
            $table->decimal('voucher', 12, 2)->default(0);
            $table->decimal('ppn', 12, 2)->default(0);
            $table->decimal('total_bayar', 12, 2);
            $table->decimal('uang_tunai', 12, 2);
            $table->decimal('kembalian', 12, 2);
            $table->integer('poin_transaksi')->default(0);
            $table->timestamps();

            $table->foreign('id_kasir')->references('id_kasir')->on('kasir')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('id_member')->references('id_member')->on('member')->cascadeOnUpdate()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
