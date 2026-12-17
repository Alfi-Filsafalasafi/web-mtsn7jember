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
        Schema::create('ppid_regulasis', function (Blueprint $table) {
            $table->id();
            $table->string('title');                   // "Undang-Undang No. 14 Tahun 2008 tentang KIP"
            $table->text('description')->nullable();   // deskripsi singkat
            $table->string('file');                    // path file PDF regulasi
            $table->date('published_at')->nullable();  // tanggal terbit
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppid_regulasis');
    }
};