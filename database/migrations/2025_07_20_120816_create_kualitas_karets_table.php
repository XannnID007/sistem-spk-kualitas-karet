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
        Schema::create('kualitas_karet', function (Blueprint $table) {
            $table->id('karet_id');
            $table->string('kode_batch');
            $table->decimal('elastisitas', 5, 2); // 0-100
            $table->decimal('ketebalan', 8, 2); // dalam mm
            $table->decimal('kekuatan_tarik', 8, 2); // dalam MPa
            $table->decimal('ketahanan_suhu', 8, 2); // dalam Celsius
            $table->decimal('kadar_air', 5, 2); // dalam persen
            $table->enum('hasil_kualitas', ['Baik', 'Sedang', 'Buruk'])->nullable();
            $table->decimal('akurasi_prediksi', 5, 2)->nullable(); // confidence score
            $table->unsignedBigInteger('user_id');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->index(['kode_batch', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kualitas_karet');
    }
};
