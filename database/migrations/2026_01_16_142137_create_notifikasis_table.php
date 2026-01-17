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
        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id('id_notifikasi');
            
            $table->bigInteger('id_users')->unsigned();
            $table->foreign('id_users')->references('id_users')->on('users')->onDelete('cascade');

            $table->string('jenis_notifikasi');
            $table->text('pensan');
            $table->text('status_notifikasi');
            $table->date('tgl_notifikasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasis');
    }
};
