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
        Schema::create('pemesanans', function (Blueprint $table) {

    $table->id();

    $table->string('id_pemesanan')
          ->unique();

    $table->foreignId('user_id')
          ->nullable()
          ->constrained('users')
          ->nullOnDelete();

    $table->foreignId('paket_foto_id')
          ->constrained('paket_fotos')
          ->cascadeOnDelete();

    $table->foreignId('fotografer_id')
          ->constrained('fotografers')
          ->cascadeOnDelete();


    $table->date('tanggal_booking');

    $table->time('jam_booking');

    $table->integer('total_biaya');

    $table->string('status_pemesanan')
          ->default('Pending');

    $table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};