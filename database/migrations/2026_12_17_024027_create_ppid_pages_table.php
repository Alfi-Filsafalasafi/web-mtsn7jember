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
        Schema::create('ppid_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // 'profil' atau 'visi-misi'
            $table->string('title');          // "Profil PPID", "Visi Misi PPID"
            $table->longText('content')->nullable(); // WYSIWYG
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppid_pages');
    }
};