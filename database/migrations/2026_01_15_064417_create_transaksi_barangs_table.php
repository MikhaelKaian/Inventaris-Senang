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
        Schema::create('transaksaksi_barangs', function (Blueprint $table) {
            $table->bigIncrements('id_transaksi');

            $table->bigInteger('id_barang')->unsigned();
            $table->foreign('id_barang')->references('id_barang')->on('barangs')->onDelete('cascade');

            $table->enum('jenis_transakasi', ['barang_masuk', 'barang_keluar']);
            $table->string('jumlah');
            $table->date('tanggal');

            $table->bigInteger('id_users')->unsigned();
            $table->foreign('id_users')->references('id_users')->on('users')->onDelete('cascade');

            $table->bigInteger('id_lokasi')->unsigned();
            $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasis')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_barangs');
    }
};
