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
        Schema::create('ppid_layanans', function (Blueprint $table) {
            $table->id();
            $table->string('name');                  // "Permohonan Informasi Publik"
            $table->string('hari');                  // "Senin - Jumat"
            $table->time('jam_buka')->nullable();    // 08:00
            $table->time('jam_tutup')->nullable();   // 15:00
            $table->string('biaya')->default('Gratis'); // teks bebas: "Gratis", "Rp 500/lembar"
            $table->text('keterangan')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppid_layanans');
    }
};