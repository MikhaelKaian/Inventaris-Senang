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
        Schema::create('pemeliharaans', function (Blueprint $table) {
            $table->bigIncrements('id_pemeliharaan');
            
            $table->bigInteger('id_barang')->unsigned();
            $table->foreign('id_barang')->references('id_barang')->on('barangs')->onDelete('cascade');

            $table->string('jenis_pemeliharaan');
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->integer('biaya');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeliharaans');
    }
};
